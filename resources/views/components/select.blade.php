@props([
    'name',
    'id' => null,
    'label' => null,
    'options' => [],
    'selected' => null,
    'placeholder' => null,
    'variant' => 'default', // default | filter
    'bag' => 'default',
    'searchable' => false,
    'required' => false,
    'disabled' => false,
    'hint' => null,
    'fieldClass' => '',
])

@php
    $selectId = $id ?? \Illuminate\Support\Str::slug($name, '-');
    $triggerId = $selectId . '-trigger';
    $isFilter = $variant === 'filter';

    $bagHasErrors = $errors->hasBag($bag) && $errors->getBag($bag)->any();
    $hasError = $bagHasErrors && $errors->getBag($bag)->has($name);

    // Filters should read from request(), forms should respect old()
    // only when the matching error bag actually has errors.
    $value = $isFilter ? $selected : ($bagHasErrors ? old($name, $selected) : $selected);

    $rawOptions =
        $options instanceof \Illuminate\Support\Collection ? $options->all() : (is_array($options) ? $options : []);

    $isList = array_is_list($rawOptions);

    $optionList = collect($rawOptions)
        ->map(function ($option, $key) use ($isList) {
            if (is_array($option)) {
                return [
                    'value' => (string) ($option['value'] ?? ''),
                    'label' => (string) ($option['label'] ?? ''),
                ];
            }

            return [
                'value' => $isList ? (string) $option : (string) $key,
                'label' => (string) $option,
            ];
        })
        ->values();

    $hasValue = (string) $value !== '';
    $displayValue = $placeholder ?? '';

    if ($hasValue) {
        $displayValue = (string) $value;

        foreach ($optionList as $option) {
            if ((string) $value === $option['value']) {
                $displayValue = $option['label'];
                break;
            }
        }
    } elseif (!$placeholder && $optionList->isNotEmpty()) {
        $displayValue = $optionList->first()['label'];
    }
@endphp

<div class="gsis-field {{ $isFilter ? 'gsis-field--filter' : '' }} {{ $fieldClass }}">
    @if (!$isFilter && $label)
        <label for="{{ $triggerId }}" class="gsis-field-label">
            {{ $label }}

            @if ($required)
                <span class="gsis-field-required" aria-hidden="true">*</span>
            @endif
        </label>
    @endif

    <div class="gsis-dropdown" data-dropdown>
        <button type="button" id="{{ $triggerId }}"
            class="gsis-dropdown-trigger {{ $hasError ? 'gsis-select--error' : '' }} {{ $hasValue ? 'has-value' : '' }}"
            data-dropdown-trigger aria-haspopup="listbox" aria-expanded="false"
            aria-controls="{{ $selectId }}-menu"
            @if ($attributes->has('aria-label')) aria-label="{{ $attributes->get('aria-label') }}" @endif
            @if ($hasError) aria-invalid="true" @endif @disabled($disabled)>
            <span class="gsis-dropdown-value" data-dropdown-value>{{ $displayValue }}</span>

            <span class="gsis-select-chevron" aria-hidden="true">
                <svg viewBox="0 0 20 20" fill="none">
                    <path d="M5 7.5 10 12.5 15 7.5" stroke="currentColor" stroke-width="1.7"
                        stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </span>
        </button>

        <div class="gsis-dropdown-menu" data-dropdown-menu hidden>
            @if ($searchable)
                <div class="gsis-dropdown-search">
                    <i class="ti ti-search gsis-dropdown-search-icon" aria-hidden="true"></i>
                    <input type="text" class="gsis-dropdown-search-input" data-dropdown-search
                        placeholder="Search..." aria-label="Search {{ $label ?? 'options' }}"
                        autocomplete="off" spellcheck="false">
                </div>
            @endif

            <ul class="gsis-dropdown-options" id="{{ $selectId }}-menu" role="listbox" tabindex="-1"
                data-dropdown-options @if ($label) aria-label="{{ $label }}" @endif></ul>

            <p class="gsis-dropdown-empty" data-dropdown-empty hidden>No results found.</p>
        </div>

        <select id="{{ $selectId }}" name="{{ $name }}"
            {{ $attributes->class(['gsis-select-native']) }}
            @required($required) @disabled($disabled) @if ($hasError) aria-invalid="true" @endif
            tabindex="-1" aria-hidden="true">
            @if ($placeholder)
                <option value="" @selected((string) $value === '')>
                    {{ $placeholder }}
                </option>
            @endif

            @foreach ($optionList as $option)
                <option value="{{ $option['value'] }}" @selected((string) $value === $option['value'])>
                    {{ $option['label'] }}
                </option>
            @endforeach

            {{ $slot }}
        </select>
    </div>

    @if ($hint && !$isFilter)
        <p class="gsis-field-hint">{{ $hint }}</p>
    @endif

    @error($name, $bag)
        <p class="gsis-field-error">{{ $message }}</p>
    @enderror
</div>
