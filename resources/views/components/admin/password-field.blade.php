@props(['name' => 'password', 'label' => 'Password', 'id', 'bag', 'maxlength' => 100, 'placeholder' => '••••••••'])

<div class="app-field password-field-wrapper">
    <label for="{{ $id }}">{{ $label }}</label>
    <div class="app-password-input">
        <input type="password" id="{{ $id }}" name="{{ $name }}"
            value="{{ $errors->hasBag($bag) ? old($name) : '' }}" placeholder="{{ $placeholder }}"
            maxlength="{{ $maxlength }}" autocomplete="new-password" required>
        <button type="button" class="btn-toggle-pw" title="Show/Hide password" aria-label="Toggle password visibility">
            <i class="fa-solid fa-eye" aria-hidden="true"></i>
        </button>
    </div>
    @error($name, $bag)
        <p class="app-error">{{ $message }}</p>
    @enderror
</div>
