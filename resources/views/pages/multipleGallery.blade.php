@extends('layouts.app')

@section('title', $album['title'] . ' - Gallery')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/gallery.css') }}">
@endsection

@section('content')
@php
    $isAdmin = request()->routeIs('admin.*') && auth()->check() && in_array(auth()->user()->role, ['super_admin', 'page_admin'], true);
@endphp

<main class="gsis-gallery-page gsis-bg-gradient">
    <div class="gallery-container">

        {{-- Multiple Gallery Header --}}
        <header class="gallery-header">
            <nav class="gallery-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ $isAdmin ? route('admin.home.index') : route('home') }}">Home</a>
                <span aria-hidden="true">&gt;</span>
                <a href="{{ $isAdmin ? route('admin.gallery.index') : route('gallery') }}">Gallery</a>
                <span aria-hidden="true">&gt;</span>
                <span>{{ $album['title'] }}</span>
            </nav>

            <div class="multiple-title-row">
                <h1 class="gallery-title">{{ $album['title'] }}</h1>

                @if ($isAdmin)
                    <button
                        type="button"
                        class="multiple-title-edit-btn"
                        data-gallery-edit-open
                        data-album-title="{{ $album['title'] }}"
                        data-album-month="{{ $album['month'] }}"
                        data-album-year="{{ $album['year'] }}"
                        data-update-url="{{ route('admin.gallery.update', $album['id']) }}"
                        aria-label="Edit album title and date"
                    >
                        <i class="ti ti-edit" aria-hidden="true"></i>
                    </button>
                @endif
            </div>

            <p class="gallery-subtitle">
                {{ $album['date'] }} &bull; {{ $album['total_photos'] }} Photos
            </p>
        </header>

        @if ($isAdmin)
            <nav
                class="multiple-gallery-admin-nav"
                data-album-id="{{ $album['id'] }}"
                data-all-photo-ids='@json($album['all_photo_ids'])'
                aria-label="Album photo actions"
            >
                <div class="multiple-gallery-admin-nav__inner multiple-gallery-admin-nav__inner--end">
                    <div class="multiple-nav-actions">
                        <button type="button" class="multiple-nav-btn" data-album-add-open>
                            <i class="ti ti-plus" aria-hidden="true"></i>
                            <span>Add Photos</span>
                        </button>

                        <div class="multiple-select-bar" id="multipleSelectBar">
                            <div class="multiple-select-pill">
                                <div class="multiple-select-pill__check">
                                    <span class="gsis-tooltip gsis-tooltip--bottom" data-tooltip="Select all" style="display: inline-flex;">
                                        <input
                                            type="checkbox"
                                            class="multiple-select-pill__checkbox"
                                            data-album-select-all
                                            aria-label="Select all photos"
                                        >
                                    </span>
                                    <span data-selected-count>0 selected</span>
                                </div>

                                <button
                                    type="button"
                                    class="multiple-select-pill__delete gsis-tooltip gsis-tooltip--bottom"
                                    data-album-delete-photos
                                    data-tooltip="Delete selected"
                                    aria-label="Delete selected photos"
                                    disabled
                                >
                                    <i class="ti ti-trash" aria-hidden="true"></i>
                                </button>
                            </div>

                            <button
                                type="button"
                                class="multiple-select-cancel"
                                data-album-edit-cancel
                                aria-label="Clear selection"
                                hidden
                            >
                                <i class="ti ti-x" aria-hidden="true"></i>
                                <span>Clear</span>
                            </button>
                        </div>
                    </div>
                </div>
            </nav>
        @endif

        {{-- Album Images Grid --}}
        <div class="gallery-grid {{ $isAdmin ? 'is-select-mode' : '' }}">
            @foreach ($photos as $index => $photo)
                <div class="multiple-gallery-item {{ $isAdmin ? 'multiple-gallery-card' : '' }}">
                    @if ($isAdmin && $photo->is_cover)
                        <span class="multiple-gallery-cover-badge">Cover</span>
                    @endif

                    <figure class="image-container multiple-gallery-image {{ $isAdmin ? 'multiple-gallery-card-media' : 'gsis-card-shadow' }} cursor-pointer" data-lightbox="true">
                        @if ($isAdmin)
                            <label class="multiple-gallery-select" aria-label="Select photo {{ $index + 1 }}">
                                <input
                                    type="checkbox"
                                    class="multiple-gallery-checkbox"
                                    value="{{ $photo->id }}"
                                    data-photo-checkbox
                                >
                            </label>
                        @endif

                        <img
                            src="{{ asset($photo->image_path) }}"
                            alt="{{ $album['title'] }} - Photo {{ $index + 1 }}"
                        >
                    </figure>

                    @if ($isAdmin)
                        <div class="multiple-gallery-card-footer">
                            @if (! $photo->is_cover)
                                <form method="POST" action="{{ route('admin.gallery.photos.cover', [$album['id'], $photo->id]) }}" data-photo-cover-form>
                                    @csrf
                                    @method('PATCH')
                                    <button
                                        type="submit"
                                        class="multiple-card-cover-btn gsis-tooltip"
                                        data-tooltip="Set as cover"
                                        aria-label="Set as cover"
                                    >
                                        <i class="ti ti-photo-star" aria-hidden="true"></i>
                                    </button>
                                </form>
                            @endif

                            <button
                                type="button"
                                class="multiple-card-fullview-btn gsis-tooltip"
                                data-photo-fullview="{{ $index }}"
                                data-tooltip="Full image view"
                                aria-label="Full image view"
                            >
                                <i class="ti ti-maximize" aria-hidden="true"></i>
                            </button>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        <x-pagination :paginator="$photos" />

    </div>
</main>

@if ($isAdmin)
    <x-admin.gallery.edit />

    <dialog id="album-add-photos-modal" class="gallery-modal" @if ($errors->hasBag('addPhotos')) data-open="true" @endif>
        <form method="POST" action="{{ route('admin.gallery.photos.store', $album['id']) }}" enctype="multipart/form-data" class="gallery-modal-box" novalidate>
            @csrf

            <div class="gallery-modal-header">
                <h2 class="gallery-modal-title">Add Photos</h2>
                <button type="button" class="gallery-modal-close" data-gallery-modal-close aria-label="Close modal">
                    <i class="ti ti-x" aria-hidden="true"></i>
                </button>
            </div>

            <div class="gallery-modal-body">
                <div class="gallery-field">
                    <label>Upload Mode</label>
                    <div class="gallery-mode-group" data-upload-mode-group>
                        <label class="gallery-mode-option">
                            <input type="radio" name="upload_mode" value="single" @checked(old('upload_mode') === 'single')>
                            <span>Single Image</span>
                        </label>
                        <label class="gallery-mode-option">
                            <input type="radio" name="upload_mode" value="multiple" @checked(old('upload_mode', 'multiple') === 'multiple')>
                            <span>Multiple Images</span>
                        </label>
                    </div>
                </div>

                <div class="gallery-field" data-gallery-upload-field>
                    <label for="album-add-images">Photos</label>
                    <div class="gallery-dropzone" data-gallery-dropzone data-max-files="15">
                        <input
                            type="file"
                            id="album-add-images"
                            name="images[]"
                            class="gallery-dropzone-input"
                            accept="image/jpeg,image/png,image/jpg,image/webp"
                            multiple
                            required
                        >
                        <i class="ti ti-cloud-upload gallery-dropzone-icon" aria-hidden="true"></i>
                        <p class="gallery-dropzone-text">Drag &amp; drop photos here, or <span>click to browse</span></p>
                        <p class="gallery-dropzone-sub" data-dropzone-status>You can upload up to 15 images (JPG, PNG, WEBP).</p>
                    </div>

                    <div class="gallery-file-list" data-dropzone-list></div>
                    <p class="gallery-error" data-dropzone-error hidden></p>

                    @error('images', 'addPhotos')
                        <p class="gallery-error">{{ $message }}</p>
                    @enderror
                    @error('images.*', 'addPhotos')
                        <p class="gallery-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="gallery-modal-actions">
                <button type="button" class="btn-gallery-cancel" data-gallery-modal-close>Cancel</button>
                <button type="submit" class="btn-gallery-save" data-gallery-submit>Confirm</button>
            </div>
        </form>
    </dialog>

    <dialog id="album-delete-photos-modal" class="gallery-modal">
        <form id="album-delete-photos-form" method="POST" action="{{ route('admin.gallery.photos.bulk-destroy', $album['id']) }}" class="gallery-modal-box gallery-modal-box--sm">
            @csrf
            @method('DELETE')
            <div id="album-delete-photo-ids"></div>

            <div class="gallery-modal-header">
                <h2 class="gallery-modal-title">Delete Photos</h2>
                <button type="button" class="gallery-modal-close" data-gallery-modal-close aria-label="Close modal">
                    <i class="ti ti-x" aria-hidden="true"></i>
                </button>
            </div>

            <div class="gallery-modal-body">
                <p class="gallery-delete-text">
                    Are you sure you want to delete <strong id="album-delete-count">0</strong> selected photo(s)? They will be permanently removed.
                </p>

                <div class="gallery-delete-progress" data-delete-progress hidden>
                    <div class="gallery-delete-progress-head">
                        <span>Deleting...</span>
                        <span data-delete-percent>0%</span>
                    </div>
                    <div class="gallery-file-bar">
                        <div class="gallery-file-bar-fill gallery-delete-bar-fill" data-delete-bar style="width: 0%;"></div>
                    </div>
                </div>
            </div>

            <div class="gallery-modal-actions">
                <button type="button" class="btn-gallery-cancel" data-gallery-modal-close>Cancel</button>
                <button type="submit" class="btn-gallery-danger">Delete</button>
            </div>
        </form>
    </dialog>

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
        1 / {{ $photos->count() }}
    </span>

</div>

@endsection

@section('scripts')
    <script src="{{ asset('js/gallery.js') }}"></script>
    @if ($isAdmin)
        <script src="{{ asset('js/admin/gallery.js') }}" defer></script>
    @endif
@endsection
