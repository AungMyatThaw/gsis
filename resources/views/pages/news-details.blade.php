@extends('layouts.app')

@section('title', 'News Details')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/news.css') }}">
@endsection

@section('content')
@php
    // Maximum 6 images: 1 cover photo + up to 5 gallery images
    $allImages = array_slice($images ?? [
        'images/gallery/image6.jpeg',
        'images/gallery/image1.jpeg',
        'images/gallery/image2.jpeg',
        'images/gallery/image3.jpeg',
        'images/gallery/image4.jpeg',
        'images/gallery/image5.jpeg',
    ], 0, 6);

    $coverImage = $allImages[0] ?? null;
    $galleryImages = array_slice($allImages, 1);
    $galleryCount = count($galleryImages);
@endphp

<main class="gsis-news-page">
    <div class="news-details-container">

        {{-- Breadcrumb --}}
        <nav class="news-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ (auth()->check() && in_array(auth()->user()->role, ['super_admin', 'page_admin'], true)) ? route('admin.home.index') : route('home') }}">Home</a>
            <span aria-hidden="true">&gt;</span>
            <a href="{{ route('news') }}">Latest News</a>
            <span aria-hidden="true">&gt;</span>
            <span>News Details</span>
        </nav>

        {{-- Top Cover Photo --}}
        @if ($coverImage)
            <figure class="news-details-cover gsis-card-shadow cursor-pointer" data-news-lightbox="true">
                <img
                    src="{{ asset($coverImage) }}"
                    alt="News cover photo"
                >
            </figure>
        @endif

        {{-- Heading & Body Text --}}
        <article class="news-details-article">
            <h1 class="news-details-title">LOREM IPSUM DOLOR SIT AMET</h1>

            <div class="news-details-body">
                <p>
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.
                </p>
                <p>
                    Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum. Curabitur pretium tincidunt lacus. Nulla gravida orci a odio. Nullam varius, turpis et commodo pharetra, est eros bibendum elit, nec luctus magna felis sollicitudin mauris.
                </p>
                <p>
                    Integer in mauris eu nibh euismod gravida. Duis ac tellus et risus vulputate vehicula. Donec lobortis risus a elit. Etiam tempor. Ut ullamcorper, ligula eu tempor congue, eros est euismod turpis, id tincidunt sapien risus a quam. Maecenas fermentum consequat mi.
                </p>
            </div>
        </article>

        {{-- Bottom Gallery Grid (up to 5 images: supports 5, 4, 3, 2, 1 layouts) --}}
        @if ($galleryCount > 0)
            <section class="news-details-gallery news-gallery-count-{{ $galleryCount }}" aria-label="News photo gallery">
                @foreach ($galleryImages as $index => $imagePath)
                    <figure class="news-gallery-item gsis-card-shadow cursor-pointer" data-news-lightbox="true">
                        <img
                            src="{{ asset($imagePath) }}"
                            alt="News gallery image {{ $index + 1 }}"
                        >
                    </figure>
                @endforeach
            </section>
        @endif

    </div>
</main>

{{-- Lightbox --}}
<div id="newsLightbox"
    class="hidden fixed inset-0 z-50 bg-black/90 backdrop-blur-sm items-center justify-center">

    <button id="newsLightboxClose"
        class="btn btn-circle btn-lg btn-ghost text-white absolute top-5 right-5 z-10"
        aria-label="Close lightbox">
        ✕
    </button>

    <button id="newsLightboxPrev"
        class="btn btn-circle btn-lg btn-ghost text-white absolute left-5 z-10"
        aria-label="Previous image">
        ❮
    </button>

    <img id="newsLightboxImg" src="" alt=""
        class="max-w-[85vw] max-h-[80vh] object-contain rounded-lg shadow-2xl">

    <button id="newsLightboxNext"
        class="btn btn-circle btn-lg btn-ghost text-white absolute right-5 z-10"
        aria-label="Next image">
        ❯
    </button>

    <span id="newsLightboxCounter"
        class="absolute bottom-6 left-1/2 -translate-x-1/2 text-white text-sm bg-black/60 px-5 py-2 rounded-full">
        1 / {{ count($allImages) }}
    </span>
</div>
@endsection

@section('scripts')
    <script src="{{ asset('js/news.js') }}" defer></script>
@endsection
