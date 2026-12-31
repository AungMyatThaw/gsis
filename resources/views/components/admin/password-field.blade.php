@props([
    'name' => 'password',
    'label' => '(6 to 100 characters)',
    'id',
    'bag',
    'maxlength' => 100,
    'placeholder' => '••••••••',
])

<div class="app-field password-field-wrapper">
    <label for="{{ $id }}">Password <span class="app-required" aria-hidden="true">*</span> <span
            class="alert-pw-text">{{ $label }}</span></label>
    <div class="app-password-input">
        <input type="password" id="{{ $id }}" name="{{ $name }}"
            value="{{ $errors->hasBag($bag) ? old($name) : '' }}" placeholder="{{ $placeholder }}"
            maxlength="{{ $maxlength }}" autocomplete="new-password" required>
        <button type="button" class="btn-toggle-pw" title="Show/Hide password" aria-label="Toggle password visibility">
            <i class="ti ti-eye-closed" aria-hidden="true"></i>
        </button>
    </div>
    @error($name, $bag)
        <p class="app-error">{{ $message }}</p>
    @enderror
</div>
