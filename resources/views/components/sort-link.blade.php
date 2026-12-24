@props([
    'label',
    'sortKey',
    'sort' => null,
    'direction' => 'desc',
    'hrefBase' => '',
    'fragment' => 'library-table',
])

@php
    $isActive = $sort === $sortKey;
    $nextDirection = ($isActive && $direction === 'asc') ? 'desc' : 'asc';
    $indicator = $isActive ? ($direction === 'asc' ? '▲' : '▼') : '↕';
    $separator = str_contains($hrefBase, '?') ? '&' : '?';
    $href = $hrefBase . $separator . 'sort=' . urlencode($sortKey) . '&direction=' . $nextDirection . ($fragment ? '#' . $fragment : '');
@endphp

<a class="library-sort-link" href="{{ $href }}" data-no-page-loader>
    {{ $label }}
    <span class="library-sort-indicator">{{ $indicator }}</span>
</a>

@once
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (window.location.hash === '#library-table') {
                const el = document.getElementById('library-table');
                if (el) {
                    setTimeout(function () {
                        el.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }, 60);
                }
            }
        });
    </script>
@endonce
