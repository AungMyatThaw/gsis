@extends('layouts.app')

@section('title', 'Gallery')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/gallery.css') }}">
@endsection

@section('content')

@php
    $isAdmin = request()->routeIs('admin.*') && auth()->check() && in_array(auth()->user()->role, ['super_admin', 'page_admin'], true);
@endphp

<main class="gsis-gallery-page gsis-bg-gradient">
    <div class="gallery-container">

        {{-- Gallery heading --}}
        <header class="gallery-header">
            <nav class="gallery-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ $isAdmin ? route('admin.home.index') : route('home') }}">Home</a>
                <span aria-hidden="true">&gt;</span>
                <span>Gallery</span>
            </nav>

            <h1 class="gallery-title">Our Photo Gallery</h1>
            <p class="gallery-subtitle">
                Explore our collection of photographs.
            </p>
        </header>

        @if ($isAdmin)
            <div class="gallery-admin-toolbar">
                <button type="button" class="btn-gallery-add" data-gallery-create-open>
                    <i class="ti ti-plus" aria-hidden="true"></i>
                    <span>Add Gallery</span>
                </button>
            </div>
        @endif

        {{-- Gallery grid --}}
        <div class="gallery-grid">

            @forelse ($images as $image)

                <x-gallery-card :image="$image">

                    <h2 class="gallery-card-title">
                        {{ $image['title'] }}
                    </h2>

                    <p class="gallery-card-date">
                        {{ $image['date'] }}
                    </p>

                    @if ($isAdmin)
                        <x-slot:actions>
                            <div class="gallery-card-actions">
                                <button
                                    type="button"
                                    class="btn-gallery-delete"
                                    data-gallery-delete-open
                                    data-album-title="{{ $image['title'] }}"
                                    data-delete-url="{{ route('admin.gallery.destroy', $image['id']) }}"
                                >
                                    <i class="ti ti-trash" aria-hidden="true"></i>
                                    <span>Delete</span>
                                </button>
                            </div>
                        </x-slot:actions>
                    @endif

                </x-gallery-card>

            @empty
                <p class="gallery-empty">No gallery albums yet.</p>
            @endforelse

        </div>

        <x-pagination :paginator="$images" />

    </div>
</main>

    @if ($isAdmin)
        <x-admin.gallery.create />
        <x-admin.gallery.delete />

        <dialog id="gallery-mode-confirm-modal" class="gallery-modal gallery-modal--confirm">
            <div class="gallery-modal-box gallery-modal-box--sm">
                <div class="gallery-modal-header">
                    <h2 class="gallery-modal-title">Switch Upload Mode</h2>
                    <button type="button" class="gallery-modal-close" data-mode-confirm-cancel aria-label="Close modal">
                        <i class="ti ti-x" aria-hidden="true"></i>
                    </button>
                </div>

                <div class="gallery-modal-body">
                    <p class="gallery-delete-text">
                        Are you sure you want to switch to Single Image mode? All uploaded photos except the first image will be removed.
                    </p>
                </div>

                <div class="gallery-modal-actions">
                    <button type="button" class="btn-gallery-cancel" data-mode-confirm-cancel>Cancel</button>
                    <button type="button" class="btn-gallery-danger" data-mode-confirm-accept>Switch Mode</button>
                </div>
            </div>
        </dialog>
    @endif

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
    @if ($isAdmin)
        <script src="{{ asset('js/admin/gallery.js') }}" defer></script>
    @endif
@endsection
