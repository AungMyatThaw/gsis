<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\NewsController as PublicNewsController;
use App\Models\News;
use App\Models\NewsImage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class NewsController extends Controller
{
    /**
     * Display paginated news articles for admins.
     */
    public function index(): View
    {
        return app(PublicNewsController::class)->index();
    }

    /**
     * Display a single news article for admins.
     */
    public function show(News $news): View
    {
        return app(PublicNewsController::class)->show($news);
    }

    /**
     * Store a newly created news article with cover image and up to 5 normal images.
     */
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $currentYear = now()->year;

        $validated = $request->validateWithBag('createNews', [
            'title' => ['required', 'string', 'max:255'],
            'month' => ['required', Rule::in(['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'])],
            'year' => ['required', 'integer', 'min:1990', 'max:'.$currentYear],
            'content' => ['required', 'string'],
            'cover_image' => ['required', 'image', 'mimes:jpeg,png,jpg,webp'],
            'images' => ['nullable', 'array', 'max:5'],
            'images.*' => ['required', 'image', 'mimes:jpeg,png,jpg,webp'],
        ], [
            'cover_image.required' => 'Please select a cover image.',
            'images.max' => 'You can upload a maximum of 5 normal images.',
        ]);

        $this->ensureDateNotInFuture($validated['month'], (int) $validated['year'], 'createNews');

        $sanitizedContent = $this->sanitizeContent($validated['content']);

        if (trim(strip_tags($sanitizedContent)) === '') {
            throw ValidationException::withMessages([
                'content' => ['Please enter news content.'],
            ])->errorBag('createNews');
        }

        $publishedAt = Carbon::createFromFormat('d M Y', '01 '.$validated['month'].' '.$validated['year'])->startOfDay();

        DB::transaction(function () use ($request, $validated, $sanitizedContent, $publishedAt): void {
            $news = News::create([
                'title' => $validated['title'],
                'content' => $sanitizedContent,
                'published_at' => $publishedAt,
                'created_by' => auth()->id(),
                'updated_by' => auth()->id(),
            ]);

            if ($request->hasFile('cover_image')) {
                NewsImage::create([
                    'news_id' => $news->id,
                    'image_path' => $this->storeUploadedImage($request->file('cover_image')),
                    'is_cover' => true,
                ]);
            }

            $newFiles = $request->file('images', []);
            $imageOrder = $validated['image_order'] ?? [];

            if ($imageOrder !== []) {
                $existingNormalImages = $news->images()
                    ->where('is_cover', false)
                    ->get()
                    ->keyBy('id');

                $orderedPaths = [];
                $usedExistingIds = [];
                $usedNewIndices = [];

                foreach ($imageOrder as $token) {
                    if (str_starts_with($token, 'existing:')) {
                        $existingId = (int) substr($token, 9);
                        if ($existingNormalImages->has($existingId) && ! in_array($existingId, $usedExistingIds, true)) {
                            $orderedPaths[] = $existingNormalImages->get($existingId)->image_path;
                            $usedExistingIds[] = $existingId;
                        }
                    } elseif (str_starts_with($token, 'new:')) {
                        $newIndex = (int) substr($token, 4);
                        if (isset($newFiles[$newIndex]) && ! in_array($newIndex, $usedNewIndices, true)) {
                            $orderedPaths[] = $this->storeUploadedImage($newFiles[$newIndex]);
                            $usedNewIndices[] = $newIndex;
                        }
                    }
                }

                foreach ($existingNormalImages as $existingId => $existingImg) {
                    if (! in_array($existingId, $usedExistingIds, true)) {
                        $orderedPaths[] = $existingImg->image_path;
                    }
                }

                foreach ($newFiles as $newIndex => $file) {
                    if (! in_array($newIndex, $usedNewIndices, true)) {
                        $orderedPaths[] = $this->storeUploadedImage($file);
                    }
                }

                $news->images()->where('is_cover', false)->delete();

                foreach ($orderedPaths as $path) {
                    NewsImage::create([
                        'news_id' => $news->id,
                        'image_path' => $path,
                        'is_cover' => false,
                    ]);
                }
            } else {
                foreach ($newFiles as $file) {
                    NewsImage::create([
                        'news_id' => $news->id,
                        'image_path' => $this->storeUploadedImage($file),
                        'is_cover' => false,
                    ]);
                }
            }
        });

        $message = 'News article added successfully.';

        if ($request->expectsJson()) {
            session()->flash('success', $message);

            return response()->json([
                'redirect' => route('admin.news.index'),
            ]);
        }

        return redirect()->route('admin.news.index')->with('success', $message);
    }

    /**
     * Update the specified news article, its cover image, and normal images (max 5).
     */
    public function update(Request $request, News $news): RedirectResponse|JsonResponse
    {
        $currentYear = now()->year;

        $validated = $request->validateWithBag('editNews', [
            'title' => ['required', 'string', 'max:255'],
            'month' => ['required', Rule::in(['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'])],
            'year' => ['required', 'integer', 'min:1990', 'max:'.$currentYear],
            'content' => ['required', 'string'],
            'cover_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp'],
            'remove_image_ids' => ['nullable', 'array'],
            'remove_image_ids.*' => ['integer'],
            'image_order' => ['nullable', 'array'],
            'image_order.*' => ['string'],
            'images' => ['nullable', 'array', 'max:5'],
            'images.*' => ['required', 'image', 'mimes:jpeg,png,jpg,webp'],
        ], [
            'images.max' => 'You can upload a maximum of 5 normal images.',
        ]);

        $this->ensureDateNotInFuture($validated['month'], (int) $validated['year'], 'editNews');

        $sanitizedContent = $this->sanitizeContent($validated['content']);

        if (trim(strip_tags($sanitizedContent)) === '') {
            throw ValidationException::withMessages([
                'content' => ['Please enter news content.'],
            ])->errorBag('editNews');
        }

        $removeIds = array_map('intval', $validated['remove_image_ids'] ?? []);
        $existingNormalCount = $news->images()
            ->where('is_cover', false)
            ->whereNotIn('id', $removeIds)
            ->count();
        $newNormalCount = count($request->file('images', []));

        if ($existingNormalCount + $newNormalCount > 5) {
            throw ValidationException::withMessages([
                'images' => ['A news article can have a maximum of 5 normal images.'],
            ])->errorBag('editNews');
        }

        $publishedAt = Carbon::createFromFormat('d M Y', '01 '.$validated['month'].' '.$validated['year'])->startOfDay();

        DB::transaction(function () use ($request, $news, $validated, $sanitizedContent, $removeIds, $publishedAt): void {
            $news->update([
                'title' => $validated['title'],
                'content' => $sanitizedContent,
                'published_at' => $publishedAt,
                'updated_by' => auth()->id(),
            ]);

            if ($request->hasFile('cover_image')) {
                $oldCovers = $news->images()->where('is_cover', true)->get();
                foreach ($oldCovers as $oldCover) {
                    $this->deleteImageFile($oldCover->image_path);
                    $oldCover->delete();
                }

                NewsImage::create([
                    'news_id' => $news->id,
                    'image_path' => $this->storeUploadedImage($request->file('cover_image')),
                    'is_cover' => true,
                ]);
            }

            if ($removeIds !== []) {
                $imagesToDelete = $news->images()
                    ->where('is_cover', false)
                    ->whereIn('id', $removeIds)
                    ->get();

                foreach ($imagesToDelete as $image) {
                    $this->deleteImageFile($image->image_path);
                    $image->delete();
                }
            }

            $newFiles = $request->file('images', []);
            $imageOrder = $validated['image_order'] ?? [];

            if ($imageOrder !== []) {
                $existingNormalImages = $news->images()
                    ->where('is_cover', false)
                    ->get()
                    ->keyBy('id');

                $orderedPaths = [];
                $usedExistingIds = [];
                $usedNewIndices = [];

                foreach ($imageOrder as $token) {
                    if (str_starts_with($token, 'existing:')) {
                        $existingId = (int) substr($token, 9);
                        if ($existingNormalImages->has($existingId) && ! in_array($existingId, $usedExistingIds, true)) {
                            $orderedPaths[] = $existingNormalImages->get($existingId)->image_path;
                            $usedExistingIds[] = $existingId;
                        }
                    } elseif (str_starts_with($token, 'new:')) {
                        $newIndex = (int) substr($token, 4);
                        if (isset($newFiles[$newIndex]) && ! in_array($newIndex, $usedNewIndices, true)) {
                            $orderedPaths[] = $this->storeUploadedImage($newFiles[$newIndex]);
                            $usedNewIndices[] = $newIndex;
                        }
                    }
                }

                foreach ($existingNormalImages as $existingId => $existingImg) {
                    if (! in_array($existingId, $usedExistingIds, true)) {
                        $orderedPaths[] = $existingImg->image_path;
                    }
                }

                foreach ($newFiles as $newIndex => $file) {
                    if (! in_array($newIndex, $usedNewIndices, true)) {
                        $orderedPaths[] = $this->storeUploadedImage($file);
                    }
                }

                $news->images()->where('is_cover', false)->delete();

                foreach ($orderedPaths as $path) {
                    NewsImage::create([
                        'news_id' => $news->id,
                        'image_path' => $path,
                        'is_cover' => false,
                    ]);
                }
            } else {
                foreach ($newFiles as $file) {
                    NewsImage::create([
                        'news_id' => $news->id,
                        'image_path' => $this->storeUploadedImage($file),
                        'is_cover' => false,
                    ]);
                }
            }
        });

        $message = 'News article updated successfully.';

        if ($request->expectsJson()) {
            session()->flash('success', $message);

            return response()->json([
                'redirect' => route('admin.news.show', $news),
            ]);
        }

        return redirect()->route('admin.news.show', $news)->with('success', $message);
    }

    /**
     * Bulk delete selected news articles and their images.
     */
    public function bulkDestroy(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'news_ids' => ['required', 'array', 'min:1'],
            'news_ids.*' => ['integer', 'exists:news,id'],
        ]);

        $newsItems = News::with('images')
            ->whereIn('id', $validated['news_ids'])
            ->get();

        DB::transaction(function () use ($newsItems): void {
            foreach ($newsItems as $news) {
                foreach ($news->images as $image) {
                    $this->deleteImageFile($image->image_path);
                }
                $news->delete();
            }
        });

        $message = 'Selected news articles deleted successfully.';

        if ($request->expectsJson()) {
            session()->flash('success', $message);

            return response()->json([
                'redirect' => route('admin.news.index'),
            ]);
        }

        return redirect()->route('admin.news.index')->with('success', $message);
    }

    /**
     * Ensure the selected month and year are not in the future.
     */
    private function ensureDateNotInFuture(string $month, int $year, string $errorBag): void
    {
        $selectedDate = Carbon::createFromFormat('d M Y', '01 '.$month.' '.$year)->startOfMonth();

        if ($selectedDate->gt(now()->startOfMonth())) {
            throw ValidationException::withMessages([
                'month' => ['Month cannot be in the future.'],
            ])->errorBag($errorBag);
        }
    }

    /**
     * Sanitize rich-text HTML content to safe formatting tags.
     */
    private function sanitizeContent(string $html): string
    {
        $allowedTags = '<p><br><b><strong><i><em><u><h1><h2><h3><h4><ul><ol><li><a><div>';
        $cleaned = strip_tags($html, $allowedTags);

        return trim($cleaned);
    }

    /**
     * Store an uploaded news image in public/images/news and return its relative path.
     */
    private function storeUploadedImage(UploadedFile $file): string
    {
        $directory = public_path('images/news');
        File::ensureDirectoryExists($directory);

        $extension = $file->getClientOriginalExtension() ?: 'jpg';
        $filename = Str::uuid()->toString().'.'.$extension;
        $file->move($directory, $filename);

        return 'images/news/'.$filename;
    }

    /**
     * Delete a stored news image file from public/images/news if it exists.
     */
    private function deleteImageFile(string $relativePath): void
    {
        if (! str_starts_with($relativePath, 'images/news/')) {
            return;
        }

        $fullPath = public_path($relativePath);
        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }
    }
}
