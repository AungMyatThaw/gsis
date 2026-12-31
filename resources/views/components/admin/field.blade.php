@props(['name', 'label', 'id', 'bag', 'type' => 'text', 'placeholder' => '', 'maxlength' => 255, 'digits' => false, 'max' => null, 'hint' => null])

<div class="app-field">
    <label for="{{ $id }}">{{ $label }} <span class="app-required" aria-hidden="true">*</span>@if ($hint) <span class="alert-pw-text">{{ $hint }}</span>@endif</label>
    <input type="{{ $digits ? 'tel' : $type }}" id="{{ $id }}" name="{{ $name }}"
        value="{{ $type !== 'password' && $errors->hasBag($bag) ? old($name) : '' }}" placeholder="{{ $placeholder }}"
        maxlength="{{ $maxlength }}"
        @if ($max) max="{{ $max }}" @endif
        @if ($digits) inputmode="numeric" pattern="[0-9]{7,12}" data-digits-only @endif
        required>
    @error($name, $bag)
        <p class="app-error">{{ $message }}</p>
    @enderror
</div>
