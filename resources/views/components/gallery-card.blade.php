@props(['image'])

<div class="card gallery-card gsis-card-shadow bg-base-100 border border-base-200
            transition-all duration-300 rounded-lg">

    <figure class="image-container cursor-pointer">
        <img
            src="{{ asset($image['path']) }}"
            alt="{{ $image['title'] }}"
        >
    </figure>

    <div class="card-body gap-1">
        {{ $slot }}
    </div>

</div>