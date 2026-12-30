<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\GalleryController as PublicGalleryController;
use App\Models\Gallery;
use App\Models\GalleryAlbum;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class GalleryController extends Controller
{
    /**
     * Display paginated gallery albums for admins.
     */
    public function index(): View
    {
        return app(PublicGalleryController::class)->index();
    }

    /**
     * Display paginated photos of an album for admins.
     */
    public function show(string $slug): View
    {
        return app(PublicGalleryController::class)->show($slug);
    }

    /**
     * Store a newly created gallery album and its images.
     */
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $currentYear = now()->year;

        $validated = $request->validateWithBag('createGallery', [
            'title' => ['required', 'string', 'max:255'],
            'month' => ['required', Rule::in(['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'])],
            'year' => ['required', 'integer', 'min:1990', 'max:'.$currentYear],
            'upload_mode' => ['nullable', 'in:single,multiple'],
            'images' => ['required', 'array', 'min:1', 'max:15'],
            'images.*' => ['required', 'image', 'mimes:jpeg,png,jpg,webp'],
        ], [
            'images.max' => 'You can upload a maximum of 15 images.',
        ]);

        $this->ensureDateNotInFuture($validated['month'], (int) $validated['year'], 'createGallery');

        if (($validated['upload_mode'] ?? 'multiple') === 'single' && count($request->file('images', [])) > 1) {
            throw ValidationException::withMessages([
                'images' => ['Single image mode allows only 1 image.'],
            ])->errorBag('createGallery');
        }

        DB::transaction(function () use ($request, $validated): void {
            $album = GalleryAlbum::create([
                'title' => $validated['title'],
                'event_date' => $validated['month'] . ' ' . $validated['year'],
            ]);

            foreach ($request->file('images', []) as $index => $file) {
                Gallery::create([
                    'album_id' => $album->id,
                    'image_path' => $this->storeUploadedImage($file),
                    'is_cover' => $index === 0,
                ]);
            }
        });

        $message = 'Gallery album added successfully.';

        if ($request->expectsJson()) {
            session()->flash('success', $message);

            return response()->json([
                'redirect' => route('admin.gallery.index'),
            ]);
        }

        return redirect()->route('admin.gallery.index')->with('success', $message);
    }

    /**
     * Update the specified gallery album and optionally add or remove images.
     */
    public function update(Request $request, GalleryAlbum $album): RedirectResponse|JsonResponse
    {
        $currentYear = now()->year;

        $validated = $request->validateWithBag('editGallery', [
            'title' => ['required', 'string', 'max:255'],
            'month' => ['required', Rule::in(['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'])],
            'year' => ['required', 'integer', 'min:1990', 'max:'.$currentYear],
        ]);

        $this->ensureDateNotInFuture($validated['month'], (int) $validated['year'], 'editGallery');

        $album->update([
            'title' => $validated['title'],
            'event_date' => $validated['month'] . ' ' . $validated['year'],
        ]);

        $message = 'Gallery album updated successfully.';
        $slug = Str::slug($album->title) . '-' . $album->id;

        if ($request->expectsJson()) {
            session()->flash('success', $message);

            return response()->json([
                'redirect' => route('admin.gallery.show', $slug),
            ]);
        }

        return redirect()->route('admin.gallery.show', $slug)->with('success', $message);
    }

    /**
     * Remove the specified gallery album and its images from storage.
     */
    public function destroy(Request $request, GalleryAlbum $album): RedirectResponse|JsonResponse
    {
        $album->load('galleries');

        foreach ($album->galleries as $gallery) {
            $this->deleteStoredImage($gallery->image_path);
        }

        $album->delete();

        $message = 'Gallery album deleted successfully.';

        if ($request->expectsJson()) {
            session()->flash('success', $message);

            return response()->json([
                'redirect' => route('admin.gallery.index'),
            ]);
        }

        return redirect()->route('admin.gallery.index')->with('success', $message);
    }

    /**
     * Add one or more photos to an existing gallery album.
     */
    public function storePhotos(Request $request, GalleryAlbum $album): RedirectResponse|JsonResponse
    {
        $validated = $request->validateWithBag('addPhotos', [
            'upload_mode' => ['nullable', 'in:single,multiple'],
            'images' => ['required', 'array', 'min:1', 'max:15'],
            'images.*' => ['required', 'image', 'mimes:jpeg,png,jpg,webp'],
        ], [
            'images.max' => 'You can upload a maximum of 15 images.',
        ]);

        if (($validated['upload_mode'] ?? 'multiple') === 'single' && count($request->file('images', [])) > 1) {
            throw ValidationException::withMessages([
                'images' => ['Single image mode allows only 1 image.'],
            ])->errorBag('addPhotos');
        }

        DB::transaction(function () use ($request, $album): void {
            $hasCover = $album->galleries()->where('is_cover', true)->exists();

            foreach ($request->file('images', []) as $index => $file) {
                Gallery::create([
                    'album_id' => $album->id,
                    'image_path' => $this->storeUploadedImage($file),
                    'is_cover' => ! $hasCover && $index === 0,
                ]);
            }
        });

        $message = 'Photos added successfully.';
        $slug = Str::slug($album->title) . '-' . $album->id;

        if ($request->expectsJson()) {
            session()->flash('success', $message);

            return response()->json([
                'redirect' => route('admin.gallery.show', $slug),
            ]);
        }

        return redirect()->route('admin.gallery.show', $slug)->with('success', $message);
    }

    /**
     * Set a specific photo as the cover photo for the album.
     */
    public function setCoverPhoto(GalleryAlbum $album, Gallery $gallery): RedirectResponse
    {
        abort_if($gallery->album_id !== $album->id, 404);

        DB::transaction(function () use ($album, $gallery): void {
            $album->galleries()->update(['is_cover' => false]);
            $gallery->update(['is_cover' => true]);
        });

        $slug = Str::slug($album->title) . '-' . $album->id;

        return redirect()
            ->route('admin.gallery.show', $slug)
            ->with('success', 'Cover photo updated successfully.');
    }

    /**
     * Delete multiple selected photos from an album.
     */
    public function destroyPhotos(Request $request, GalleryAlbum $album): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'photo_ids' => ['required', 'array', 'min:1'],
            'photo_ids.*' => ['integer'],
        ]);

        $photos = $album->galleries()->whereIn('id', $validated['photo_ids'])->get();

        foreach ($photos as $photo) {
            $this->deleteStoredImage($photo->image_path);
            $photo->delete();
        }

        $message = 'Photos deleted successfully.';

        if (! $album->galleries()->exists()) {
            $album->delete();

            if ($request->expectsJson()) {
                session()->flash('success', $message);

                return response()->json([
                    'redirect' => route('admin.gallery.index'),
                ]);
            }

            return redirect()->route('admin.gallery.index')->with('success', $message);
        }

        if (! $album->galleries()->where('is_cover', true)->exists()) {
            $nextCover = $album->galleries()->orderBy('id')->first();

            if ($nextCover !== null) {
                $nextCover->update(['is_cover' => true]);
            }
        }

        $slug = Str::slug($album->title) . '-' . $album->id;

        if ($request->expectsJson()) {
            session()->flash('success', $message);

            return response()->json([
                'redirect' => route('admin.gallery.show', $slug),
            ]);
        }

        return redirect()->route('admin.gallery.show', $slug)->with('success', $message);
    }

    /**
     * Delete a single photo from an album.
     */
    public function destroyPhoto(GalleryAlbum $album, Gallery $gallery): RedirectResponse
    {
        abort_if($gallery->album_id !== $album->id, 404);

        $this->deleteStoredImage($gallery->image_path);
        $gallery->delete();

        if (! $album->galleries()->exists()) {
            $album->delete();

            return redirect()
                ->route('admin.gallery.index')
                ->with('success', 'Photo deleted successfully.');
        }

        if (! $album->galleries()->where('is_cover', true)->exists()) {
            $nextCover = $album->galleries()->orderBy('id')->first();

            if ($nextCover !== null) {
                $nextCover->update(['is_cover' => true]);
            }
        }

        $slug = Str::slug($album->title) . '-' . $album->id;

        return redirect()
            ->route('admin.gallery.show', $slug)
            ->with('success', 'Photo deleted successfully.');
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
     * Move an uploaded image into public/images/gallery and return its relative path.
     */
    private function storeUploadedImage(UploadedFile $file): string
    {
        $directory = public_path('images/gallery');
        File::ensureDirectoryExists($directory);

        $extension = $file->extension() ?: $file->getClientOriginalExtension() ?: 'jpg';
        $filename = Str::uuid()->toString() . '.' . $extension;
        $file->move($directory, $filename);

        return 'images/gallery/' . $filename;
    }

    /**
     * Delete a stored image file from public/images/gallery or public storage.
     */
    private function deleteStoredImage(string $imagePath): void
    {
        if (str_starts_with($imagePath, 'images/gallery/')) {
            File::delete(public_path($imagePath));

            return;
        }

        if (str_starts_with($imagePath, 'storage/')) {
            Storage::disk('public')->delete(substr($imagePath, strlen('storage/')));
        }
    }
}
