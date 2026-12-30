@props(['image'])

@php
$galleryImages = $image['images'] ?? [$image['path']];
$imageCount = count($galleryImages);
$isMultiple = $imageCount > 1;
$hasThirdLayer = $imageCount >= 3;
$isAdminRoute = request()->routeIs('admin.*') && auth()->check() && in_array(auth()->user()->role, ['super_admin', 'page_admin'], true);
$albumUrl = $isAdminRoute ? route('admin.gallery.show', $image['slug']) : route('gallery.show', $image['slug']);
@endphp

@if ($isMultiple)
<div class="gallery-card-stack {{ $hasThirdLayer ? 'has-three-stacks' : 'has-two-stacks' }} group">

    @if ($hasThirdLayer)
    <div class="gallery-stack-layer gallery-stack-layer-back" aria-hidden="true"></div>
    @endif

    <div class="gallery-stack-layer gallery-stack-layer-mid" aria-hidden="true"></div>

    <div class="card gallery-card is-stacked gsis-card-shadow bg-base-100 border border-base-200 transition-all duration-300 rounded-lg" @if ($isAdminRoute) data-gallery-card="{{ $image['id'] }}" @endif>
        <div class="gallery-card-top-right">
            <span class="gsis-badge gsis-badge--accent gallery-stack-badge">
                <i class="ti ti-photo" aria-hidden="true"></i>
                <span>{{ $imageCount }} Photos</span>
            </span>

            @if ($isAdminRoute)
                <button
                    type="button"
                    class="btn-gallery-delete-icon gsis-tooltip gsis-tooltip--bottom"
                    data-gallery-delete-open
                    data-album-title="{{ $image['title'] }}"
                    data-delete-url="{{ route('admin.gallery.destroy', $image['id']) }}"
                    data-tooltip="Delete album"
                    aria-label="Delete {{ $image['title'] }}"
                >
                    <i class="ti ti-trash" aria-hidden="true"></i>
                </button>
            @endif
        </div>

        <a href="{{ $albumUrl }}" class="block" aria-label="{{ $image['title'] }} ({{ $imageCount }} photos)">
            <figure class="image-container">
                <img
                    src="{{ asset($galleryImages[0]) }}"
                    alt="{{ $image['title'] }}">
            </figure>
        </a>

        <div class="card-body">
            <a href="{{ $albumUrl }}" class="gallery-card-info gsis-tooltip no-underline text-inherit" data-tooltip="{{ $image['title'] }}">
                {{ $slot }}
            </a>
        </div>
    </div>
</div>
@else
<div class="card gallery-card gsis-card-shadow bg-base-100 border border-base-200
                transition-all duration-300 rounded-lg" @if ($isAdminRoute) data-gallery-card="{{ $image['id'] }}" @endif>
    @if ($isAdminRoute)
        <div class="gallery-card-top-right">
            <button
                type="button"
                class="btn-gallery-delete-icon gsis-tooltip gsis-tooltip--bottom"
                data-gallery-delete-open
                data-album-title="{{ $image['title'] }}"
                data-delete-url="{{ route('admin.gallery.destroy', $image['id']) }}"
                data-tooltip="Delete album"
                aria-label="Delete {{ $image['title'] }}"
            >
                <i class="ti ti-trash" aria-hidden="true"></i>
            </button>
        </div>
    @endif

    <figure class="image-container cursor-pointer" data-lightbox="true">
        <img
            src="{{ asset($galleryImages[0]) }}"
            alt="{{ $image['title'] }}">
    </figure>

    <div class="card-body">
        @if ($isAdminRoute)
        <a href="{{ $albumUrl }}" class="gallery-card-info gsis-tooltip no-underline text-inherit" data-tooltip="{{ $image['title'] }}">
            {{ $slot }}
        </a>
        @else
        <div class="gallery-card-info gsis-tooltip" data-tooltip="{{ $image['title'] }}">
            {{ $slot }}
        </div>
        @endif
    </div>

</div>
@endif