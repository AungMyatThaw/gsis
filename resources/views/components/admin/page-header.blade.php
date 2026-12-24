@props(['title', 'second_title' => null, 'subtitle' => null, 'items' => null])

@php
    $breadcrumbItems =
        $items ??
        array_values(
            array_filter([
                ['label' => 'Home', 'url' => route('admin.home.index')],
                ['label' => $title, 'url' => $second_title !== null ? route('admin.students.index') : null],
                $second_title !== null ? ['label' => $second_title] : null,
            ]),
        );
@endphp

<header class="dash-header">
    <x-breadcrumb class="dash-breadcrumb" :items="$breadcrumbItems" />

    <h1 class="dash-title">{{ $title }}</h1>

    @if ($subtitle)
        <p class="dash-subtitle">{{ $subtitle }}</p>
    @endif
</header>


{{-- <header class="dash-header">
    <nav class="dash-breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('admin.home.index') }}">Home</a>
        <span aria-hidden="true">&gt;</span>
        @if ($second_title !== null)
            <a href="{{ route('admin.students.index') }}">{{ $title }}</a>
            <span aria-hidden="true">&gt;</span>
        @else
            <span>{{ $title }}</span>
        @endif
        <span>{{ $second_title }}</span>
    </nav>

    <h1 class="dash-title">{{ $title }}</h1>

    @if ($subtitle)
        <p class="dash-subtitle">{{ $subtitle }}</p>
    @endif
</header> --}}
