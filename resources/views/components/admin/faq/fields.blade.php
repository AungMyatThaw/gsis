@props(['prefix', 'bag'])

<div class="app-field">
    <label for="{{ $prefix }}-question">Question <span class="app-required" aria-hidden="true">*</span></label>
    <input type="text" id="{{ $prefix }}-question" name="question"
        value="{{ $errors->hasBag($bag) ? old('question') : '' }}" maxlength="255" required>
    @error('question', $bag)
        <p class="app-error">{{ $message }}</p>
    @enderror
</div>

<div class="app-field">
    <label for="{{ $prefix }}-answer">Answer <span class="app-required" aria-hidden="true">*</span></label>
    <textarea id="{{ $prefix }}-answer" name="answer" rows="5" required>{{ $errors->hasBag($bag) ? old('answer') : '' }}</textarea>
    @error('answer', $bag)
        <p class="app-error">{{ $message }}</p>
    @enderror
</div>
