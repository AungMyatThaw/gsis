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
            <div class="gallery-stack-layer gallery-stack-layer-back" aria-hidden="true">
                <img src="{{ asset($galleryImages[2]) }}" alt="">
            </div>
        @endif

        <div class="gallery-stack-layer gallery-stack-layer-mid" aria-hidden="true">
            <img src="{{ asset($galleryImages[1]) }}" alt="">
        </div>

        <div class="card gallery-card is-stacked gsis-card-shadow bg-base-100 border border-base-200 transition-all duration-300 rounded-lg">
            <a href="{{ $albumUrl }}" class="block" aria-label="{{ $image['title'] }} ({{ $imageCount }} photos)">
                <figure class="image-container">
                    <img
                        src="{{ asset($galleryImages[0]) }}"
                        alt="{{ $image['title'] }}"
                    >
                    <span class="gallery-stack-badge">
                        <i class="ti ti-photo" aria-hidden="true"></i>
                        <span>{{ $imageCount }} Photos</span>
                    </span>
                </figure>
            </a>

            <div class="card-body gap-1">
                <a href="{{ $albumUrl }}" class="block no-underline text-inherit">
                    {{ $slot }}
                </a>

                @isset($actions)
                    {{ $actions }}
                @endisset
            </div>
        </div>
    </div>
@else
    <div class="card gallery-card gsis-card-shadow bg-base-100 border border-base-200
                transition-all duration-300 rounded-lg">

        <figure class="image-container cursor-pointer" data-lightbox="true">
            <img
                src="{{ asset($galleryImages[0]) }}"
                alt="{{ $image['title'] }}"
            >
        </figure>

        <div class="card-body gap-1">
            @if ($isAdminRoute)
                <a href="{{ $albumUrl }}" class="block no-underline text-inherit">
                    {{ $slot }}
                </a>
            @else
                {{ $slot }}
            @endif

            @isset($actions)
                {{ $actions }}
            @endisset
        </div>

    </div>
@endif
