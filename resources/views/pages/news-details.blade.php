@extends('layouts.app')

@section('title', $news->title)

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/news.css') }}">
@endsection

@section('content')
@php
    $isAdmin = request()->routeIs('admin.*') && auth()->check() && in_array(auth()->user()->role, ['super_admin', 'page_admin'], true);

    $coverModel = $news->images->firstWhere('is_cover', true) ?? $news->images->first();
    $normalModels = $news->images
        ->filter(fn ($img) => $coverModel ? $img->id !== $coverModel->id : true)
        ->take(5)
        ->values();

    $coverImage = $coverModel?->image_path;
    $galleryImages = $normalModels->pluck('image_path')->all();
    $galleryCount = count($galleryImages);
    $totalLightboxImages = ($coverImage ? 1 : 0) + $galleryCount;
@endphp

<main class="gsis-news-page">
    <div class="news-details-container">

        <div class="news-details-topbar">
            {{-- Breadcrumb --}}
            <nav class="news-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ $isAdmin ? route('admin.home.index') : route('home') }}">Home</a>
                <span aria-hidden="true">&gt;</span>
                <a href="{{ $isAdmin ? route('admin.news.index') : route('news') }}">Latest News</a>
                <span aria-hidden="true">&gt;</span>
                <span>{{ $news->title }}</span>
            </nav>

            @if ($isAdmin)
                <button type="button" class="btn-news-edit" data-news-edit-open>
                    <i class="ti ti-pencil" aria-hidden="true"></i>
                    <span>Edit News</span>
                </button>
            @endif
        </div>

        {{-- Top Cover Photo --}}
        @if ($coverImage)
            <figure class="news-details-cover gsis-card-shadow cursor-pointer" data-news-lightbox="true">
                <img
                    src="{{ asset($coverImage) }}"
                    alt="{{ $news->title }} cover photo"
                >
            </figure>
        @endif

        {{-- Heading & Body Text --}}
        <article class="news-details-article">
            <h1 class="news-details-title">{{ $news->title }}</h1>
            <p class="news-details-date">{{ $news->published_at?->format('M Y') ?? $news->created_at?->format('M Y') }}</p>

            <div class="news-details-body">
                {!! $news->content !!}
            </div>
        </article>

        {{-- Bottom Gallery Grid (up to 5 images: supports 5, 4, 3, 2, 1 layouts) --}}
        @if ($galleryCount > 0)
            <section class="news-details-gallery news-gallery-count-{{ $galleryCount }}" aria-label="News photo gallery">
                @foreach ($galleryImages as $index => $imagePath)
                    <figure class="news-gallery-item gsis-card-shadow cursor-pointer" data-news-lightbox="true">
                        <img
                            src="{{ asset($imagePath) }}"
                            alt="{{ $news->title }} gallery image {{ $index + 1 }}"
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
        1 / {{ max(1, $totalLightboxImages) }}
    </span>
</div>

@if ($isAdmin)
    <x-admin.latest-news.edit :news="$news" :cover-image="$coverImage" :normal-models="$normalModels" />
@endif
@endsection

@section('scripts')
    <script src="{{ asset('js/news.js') }}" defer></script>
    @if ($isAdmin)
        <script src="{{ asset('js/admin/news.js') }}" defer></script>
    @endif
@endsection
