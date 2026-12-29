@props(['title', 'second_title' => null, 'subtitle' => null, 'items' => null])

@php
    $breadcrumbItems =
        $items ??
        array_values(array_filter([['label' => $title], $second_title !== null ? ['label' => $second_title] : null]));
@endphp

<header class="dash-header">
    <x-breadcrumb class="dash-breadcrumb" :items="$breadcrumbItems" />

    <h1 class="dash-title">{{ $title }}</h1>

    @if ($subtitle)
        <p class="dash-subtitle">{{ $subtitle }}</p>
    @endif
</header>
