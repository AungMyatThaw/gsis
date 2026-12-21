<?php

namespace Database\Seeders;

use App\Models\HomeCarouselPhoto;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class HomeCarouselPhotoSeeder extends Seeder
{
    public function run(): void
    {
        if (HomeCarouselPhoto::query()->exists()) {
            return;
        }

        $sources = [
            ['from' => 'images/register/gsisSchool.jpeg', 'to' => 'images/home/hero-1.jpeg'],
            ['from' => 'images/gallery/image3.jpeg', 'to' => 'images/home/hero-2.jpeg'],
            ['from' => 'images/gallery/image8.jpeg', 'to' => 'images/home/hero-3.jpeg'],
        ];

        File::ensureDirectoryExists(public_path('images/home'));

        foreach ($sources as $index => $source) {
            $from = public_path($source['from']);
            $to = public_path($source['to']);

            if (! File::exists($from)) {
                continue;
            }

            if (! File::exists($to)) {
                File::copy($from, $to);
            }

            HomeCarouselPhoto::create([
                'image_path' => $source['to'],
                'display_order' => $index + 1,
            ]);
        }
    }
}
