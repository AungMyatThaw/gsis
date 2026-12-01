@extends('layouts.app')

@section('title', 'Gallery')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/gallery.css') }}">
@endsection

@section('content')

    <div class="container mx-auto px-8 md:px-16 lg:px-32 py-10">

        {{-- Gallery heading --}}
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-base-content">
                Our Photo Gallery
            </h1>

            <p class="text-base-content/60 mt-2">
                Explore our collection of photographs.
            </p>
        </div>

        {{-- Gallery grid --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

            @foreach ($images as $image)
                <x-gallery-card :image="$image">

                    <h2 class="card-title text-md font-quicksand">
                        {{ $image['title'] }}
                    </h2>

                    <p class="text-sm text-base-content/60 font-quicksand">
                        {{ $image['date'] }}
                    </p>

                </x-gallery-card>
            @endforeach

        </div>

        {{-- Pagination UI --}}
        <div class="flex justify-center mt-10 mb-8">

            <div class="join">

                <button class="join-item btn btn-outline" disabled>
                    «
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
                    »
                </button>

            </div>

        </div>

    </div>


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
