<?php

namespace App\Http\Controllers;

use App\Models\HomeCarouselPhoto;

class HomeController extends Controller
{
    public function index()
    {
        $carouselPhotos = HomeCarouselPhoto::query()
            ->orderBy('display_order')
            ->orderBy('id')
            ->get();

        return view('pages.index', [
            'carouselPhotos' => $carouselPhotos,
            'canManageCarousel' => false,
        ]);
    }
}
