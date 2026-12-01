<?php

namespace App\Http\Controllers;

class GalleryController extends Controller
{
    public function index()
    {
        $images =  [
        ['path' => 'images/gallery/image1.jpeg', 'title' => 'Planting Day', 'date' => '2024'],
        ['path' => 'images/gallery/image2.jpeg', 'title' => 'Graduation and Prize giving', 'date' => '2025'],
        ['path' => 'images/gallery/image3.jpeg', 'title' => 'Graduation and Prize giving', 'date' => '2024'],
        ['path' => 'images/gallery/image4.jpeg', 'title' => 'Water Festival (Thingyan)', 'date' => '2024'],
        ['path' => 'images/gallery/image5.jpeg', 'title' => 'Christmas', 'date' => '2025'],
        ['path' => 'images/gallery/image6.jpeg', 'title' => 'Excursion', 'date' => '2026'],
        ['path' => 'images/gallery/image7.jpeg', 'title' => 'Emergency Drill', 'date' => '2026'],
        ['path' => 'images/gallery/image8.jpeg', 'title' => 'Graduation and Prize giving', 'date' => '2026'],
        ['path' => 'images/gallery/image9.jpeg', 'title' => 'Dance', 'date' => '2026'],
    ];

        return view('pages.gallery', compact('images'));
    }
}