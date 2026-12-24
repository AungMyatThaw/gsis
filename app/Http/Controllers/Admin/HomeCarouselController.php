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
        ];
    }

    public function store(Request $request)
    {
        $this->ensureCanManage();

        $request->validateWithBag('add_carousel', [
            'image' => ['required', 'image', 'mimes:jpeg,jpg,png,webp,gif', 'max:4096'],
        ], $this->messages());

        HomeCarouselPhoto::create([
            'image_path' => $this->storeImage($request->file('image')),
            'display_order' => (int) HomeCarouselPhoto::max('display_order') + 1,
        ]);

        return redirect()->route('admin.home.index')->with('success', 'Carousel photo added.');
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
