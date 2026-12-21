@props(['prefix', 'bag'])

<div class="app-field">
    <label for="{{ $prefix }}-image">Photo</label>
    <input type="file" id="{{ $prefix }}-image" name="image" accept="image/jpeg,image/png,image/webp,image/gif"
        @required($prefix === 'add')>
    @if ($prefix === 'edit')
        <p class="app-modal-text">Leave empty to keep the current photo.</p>
    @endif
    @error('image', $bag)
        <p class="app-error">{{ $message }}</p>
    @enderror
</div>
