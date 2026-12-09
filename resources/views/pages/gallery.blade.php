@extends('layouts.app')

@section('title', 'Gallery')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/gallery.css') }}">
@endsection

@section('content')

<main class="gsis-gallery-page gsis-bg-gradient">
    <div class="gallery-container">

        {{-- Gallery heading --}}
        <header class="gallery-header">
            <nav class="gallery-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span aria-hidden="true">&gt;</span>
                <span>Gallery</span>
            </nav>

            <h1 class="gallery-title">Our Photo Gallery</h1>
            <p class="gallery-subtitle">
                Explore our collection of photographs.
            </p>
        </header>

        {{-- Gallery grid --}}
        <div class="gallery-grid">

            @foreach ($images as $image)

                <x-gallery-card :image="$image">

                    <h2 class="gallery-card-title">
                        {{ $image['title'] }}
                    </h2>

                    <p class="gallery-card-date">
                        {{ $image['date'] }}
                    </p>

                </x-gallery-card>

            @endforeach

        </div>

        {{-- Pagination UI (shown only when there is more than one page) --}}
        @php
            $hasMorePages = $images instanceof \Illuminate\Pagination\AbstractPaginator
                ? $images->hasPages()
                : count($images) > 9;
        @endphp

        @if ($hasMorePages)
            <div class="gallery-pagination">

                <div class="join">

                    <button class="join-item btn btn-outline" disabled>
                        &laquo;
                    </button>

                    <button class="join-item btn btn-primary">
                        1
                    </button>

                    <button class="join-item btn btn-outline">
                        2
                    </button>

                    <button class="join-item btn btn-outline">
                        3
                    </button>

                    <button class="join-item btn btn-outline">
                        ...
                    </button>

                    <button class="join-item btn btn-outline">
                        &raquo;
                    </button>

                </div>

            </div>
        @endif

    </div>
</main>

    {{-- Lightbox --}}
    <div id="lightbox"
        class="hidden fixed inset-0 z-50
           bg-black/90 backdrop-blur-sm
           items-center justify-center">

        {{-- Close button --}}
        <button id="lightbox-close"
            class="btn btn-circle btn-lg btn-ghost
               text-white absolute top-5 right-5 z-10">
            ✕
        </button>

        {{-- Previous button --}}
        <button id="lightbox-prev" class="btn btn-circle btn-lg btn-ghost
               text-white absolute left-5 z-10">
            ❮
        </button>

        {{-- Selected image --}}
        <img id="lightbox-img" src="" alt=""
            class="max-w-[85vw] max-h-[80vh]
               object-contain rounded-lg shadow-2xl">

        {{-- Next button --}}
        <button id="lightbox-next" class="btn btn-circle btn-lg btn-ghost
               text-white absolute right-5 z-10">
            ❯
        </button>

        {{-- Image counter --}}
        <span id="lightbox-counter"
            class="absolute bottom-6 left-1/2
               -translate-x-1/2
               text-white text-sm font-quicksand
               bg-black/60 px-5 py-2 rounded-full">
            1 / 9
        </span>

    </div>

@endsection

@section('scripts')
    <script src="{{ asset('js/gallery.js') }}"></script>
@endsection
