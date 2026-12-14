@props(['name', 'label', 'id', 'bag', 'type' => 'text', 'placeholder' => '', 'maxlength' => 255])

<div class="app-field">
    <label for="{{ $id }}">{{ $label }}</label>
    <input type="{{ $type }}" id="{{ $id }}" name="{{ $name }}"
        value="{{ $type !== 'password' && $errors->hasBag($bag) ? old($name) : '' }}" placeholder="{{ $placeholder }}"
        maxlength="{{ $maxlength }}" required>
    @error($name, $bag)
        <p class="app-error">{{ $message }}</p>
    @enderror
</div>
