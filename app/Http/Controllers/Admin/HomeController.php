<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomeCarouselPhoto;
use Illuminate\Support\Facades\Gate;

class HomeController extends Controller
{
    public function index()
    {
        abort_unless(Gate::allows('manage-home-carousel'), 403);

        $carouselPhotos = HomeCarouselPhoto::query()
            ->orderBy('display_order')
            ->orderBy('id')
            ->get();

        return view('pages.index', [
            'carouselPhotos' => $carouselPhotos,
            'canManageCarousel' => true,
        ]);
    }
}
