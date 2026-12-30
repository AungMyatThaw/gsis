<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomeCarouselPhoto;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Gate;

class HomeCarouselController extends Controller
{
    private function ensureCanManage(): void
    {
        abort_unless(Gate::allows('manage-home-carousel'), 403);
    }

    private function messages(): array
    {
        return [
            'image.required' => 'Please choose an image.',
            'image.image' => 'The file must be an image.',
            'image.mimes' => 'Use a JPG, PNG, WEBP or GIF image.',
            'image.max' => 'The image must be 4 MB or smaller.',
            'images.required' => 'Please upload at least one photo.',
            'images.min' => 'Please upload at least one photo.',
            'images.max' => 'You can upload a maximum of 4 photos.',
            'images.*.image' => 'Each file must be an image.',
            'images.*.mimes' => 'Use JPG, PNG, WEBP or GIF images.',
            'images.*.max' => 'Each image must be 4 MB or smaller.',
        ];
    }

    public function store(Request $request)
    {
        $this->ensureCanManage();

        $validated = $request->validateWithBag('add_carousel', [
            'remove_photo_ids' => ['nullable', 'array'],
            'remove_photo_ids.*' => ['integer', 'exists:home_carousel_photos,id'],
            'image_order' => ['nullable', 'array'],
            'image_order.*' => ['string'],
            'images' => ['nullable', 'array', 'max:4'],
            'images.*' => ['required', 'image', 'mimes:jpeg,jpg,png,webp,gif', 'max:4096'],
        ], $this->messages());

        $removeIds = array_map('intval', $validated['remove_photo_ids'] ?? []);
        $remainingExisting = HomeCarouselPhoto::query()
            ->whereNotIn('id', $removeIds)
            ->orderBy('display_order')
            ->orderBy('id')
            ->get()
            ->keyBy('id');

        $newFiles = $request->file('images', []);

        if ($remainingExisting->count() + count($newFiles) === 0) {
            return back()
                ->withErrors(['images' => 'Please upload at least one photo.'], 'add_carousel');
        }

        if ($remainingExisting->count() + count($newFiles) > 4) {
            return back()
                ->withErrors(['images' => 'You can upload a maximum of 4 photos.'], 'add_carousel');
        }

        if ($removeIds !== []) {
            $toDelete = HomeCarouselPhoto::whereIn('id', $removeIds)->get();
            foreach ($toDelete as $photo) {
                $this->deleteImage($photo->image_path);
                $photo->delete();
            }
        }

        $imageOrder = $validated['image_order'] ?? [];
        $orderCounter = 0;
        $usedExisting = [];
        $usedNew = [];

        foreach ($imageOrder as $token) {
            if (str_starts_with($token, 'existing:')) {
                $id = (int) substr($token, 9);
                if ($remainingExisting->has($id) && ! in_array($id, $usedExisting, true)) {
                    $orderCounter++;
                    $remainingExisting->get($id)->update(['display_order' => $orderCounter]);
                    $usedExisting[] = $id;
                }
            } elseif (str_starts_with($token, 'new:')) {
                $idx = (int) substr($token, 4);
                if (isset($newFiles[$idx]) && ! in_array($idx, $usedNew, true)) {
                    $orderCounter++;
                    HomeCarouselPhoto::create([
                        'image_path' => $this->storeImage($newFiles[$idx]),
                        'display_order' => $orderCounter,
                    ]);
                    $usedNew[] = $idx;
                }
            }
        }

        foreach ($remainingExisting as $id => $photo) {
            if (! in_array($id, $usedExisting, true)) {
                $orderCounter++;
                $photo->update(['display_order' => $orderCounter]);
            }
        }

        foreach ($newFiles as $idx => $file) {
            if (! in_array($idx, $usedNew, true)) {
                $orderCounter++;
                HomeCarouselPhoto::create([
                    'image_path' => $this->storeImage($file),
                    'display_order' => $orderCounter,
                ]);
            }
        }

        return redirect()->route('admin.home.index')->with('success', 'Carousel photos updated.');
    }

    public function update(Request $request, HomeCarouselPhoto $homeCarouselPhoto)
    {
        $this->ensureCanManage();

        $request->validateWithBag('edit_carousel', [
            'image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp,gif', 'max:4096'],
        ], $this->messages());

        if ($request->hasFile('image')) {
            $this->deleteImage($homeCarouselPhoto->image_path);
            $homeCarouselPhoto->image_path = $this->storeImage($request->file('image'));
        }

        $homeCarouselPhoto->save();

        return redirect()->route('admin.home.index')->with('success', 'Carousel photo updated.');
    }

    public function destroy(HomeCarouselPhoto $homeCarouselPhoto)
    {
        $this->ensureCanManage();

        $this->deleteImage($homeCarouselPhoto->image_path);
        $homeCarouselPhoto->delete();

        return redirect()->route('admin.home.index')->with('success', 'Carousel photo deleted.');
    }

    private function storeImage(UploadedFile $file): string
    {
        $directory = public_path('images/home');
        File::ensureDirectoryExists($directory);

        $filename = 'hero-'.$file->hashName();
        $file->move($directory, $filename);

        return 'images/home/'.$filename;
    }

    private function deleteImage(?string $imagePath): void
    {
        // Only delete files inside images/home so shared gallery/register
        // images can never be removed by mistake.
        if (! $imagePath || ! str_starts_with($imagePath, 'images/home/')) {
            return;
        }

        $fullPath = public_path($imagePath);

        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }
    }
}
