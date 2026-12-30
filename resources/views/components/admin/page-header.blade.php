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

    <div class="dash-title-row">
        <h1 class="dash-title">{{ $title }}</h1>

        @isset($info)
            <div class="dash-info">
                <button type="button" class="dash-info-btn" aria-label="Information about {{ $title }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round"
                        class="icon icon-tabler icons-tabler-outline icon-tabler-info-circle" aria-hidden="true">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0" />
                        <path d="M12 9h.01" />
                        <path d="M11 12h1v4h1" />
                    </svg>
                </button>
                <div class="dash-info-tip" role="tooltip">{{ $info }}</div>
            </div>
        @endisset
    </div>

    @if ($subtitle)
        <p class="dash-subtitle">{{ $subtitle }}</p>
    @endif
</header>
