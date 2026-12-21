@props([
    'text',
    'position' => 'top',
    'color' => null,
])

<div
    {{ $attributes->class([
        'tooltip',
        "tooltip-{$position}",
        $color ? "tooltip-{$color}" : '',
    ]) }}
    data-tip="{{ $text }}"
>
    {{ $slot }}
</div>
