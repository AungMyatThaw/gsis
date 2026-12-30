@props(['prefix', 'bag', 'photos' => collect()])

<div class="app-field" data-carousel-upload-field>
    <div data-carousel-remove-ids></div>
    <div data-carousel-order-inputs></div>

    <div class="app-upload-header">
        <label for="{{ $prefix }}-image">
            Photos <span class="app-required" aria-hidden="true">*</span>
        </label>
        <span class="app-upload-counter" data-carousel-counter>{{ $photos->count() }} / 4 photos</span>
    </div>

    <div
        class="app-dropzone {{ $photos->count() >= 4 ? 'is-disabled' : '' }}"
        data-carousel-dropzone
        data-max-files="4"
        tabindex="0"
        role="button"
        aria-label="Upload carousel photos"
        aria-disabled="{{ $photos->count() >= 4 ? 'true' : 'false' }}"
    >
        <i class="ti ti-photo-plus app-dropzone-icon" aria-hidden="true"></i>
        <span class="app-dropzone-title">Drag &amp; drop photos here</span>
        <span class="app-dropzone-hint">or click to add up to 4 photos (JPG, PNG, WEBP, GIF)</span>
    </div>

    <input
        type="file"
        id="{{ $prefix }}-image"
        name="images[]"
        accept="image/jpeg,image/png,image/webp,image/gif"
        multiple
        hidden
        data-carousel-file-input
    >

    <div class="app-file-list" data-carousel-preview-list @if ($photos->isEmpty()) hidden @endif>
        @foreach ($photos as $photo)
            <div class="app-file-row" draggable="true" data-existing-photo-id="{{ $photo->id }}">
                <span class="app-file-drag" aria-hidden="true">
                    <i class="ti ti-grip-vertical"></i>
                </span>
                <div class="app-file-thumb">
                    <img src="{{ asset($photo->image_path) }}" alt="Carousel photo {{ $loop->iteration }}">
                </div>
                <div class="app-file-meta">
                    <span class="app-file-name">{{ basename($photo->image_path) }}</span>
                </div>
                <button
                    type="button"
                    class="app-file-remove"
                    data-remove-existing-carousel="{{ $photo->id }}"
                    aria-label="Remove image"
                >
                    <i class="ti ti-trash" aria-hidden="true"></i>
                </button>
            </div>
        @endforeach
    </div>

    @error('images', $bag)
        <p class="app-error">{{ $message }}</p>
    @enderror
</div>
