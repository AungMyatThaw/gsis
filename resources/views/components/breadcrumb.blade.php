@props([
    'items' => [],
    'class' => '',
    'homeUrl' => null,
    'home' => true,
])

@php
    $isAdminUser = auth()->check() && in_array(auth()->user()->role, ['super_admin', 'page_admin'], true);
    $resolvedHomeUrl = $homeUrl ?? ($isAdminUser ? route('admin.home.index') : route('home'));

    $breadcrumbItems = [];
    foreach ($items as $item) {
        $breadcrumbItems[] = is_string($item) ? ['label' => $item] : $item;
    }

    // Always prepend Home as a link unless the first item is already Home.
    if ($home && (($breadcrumbItems[0]['label'] ?? null) !== 'Home')) {
        array_unshift($breadcrumbItems, [
            'label' => 'Home',
            'url' => $resolvedHomeUrl,
        ]);
    }
@endphp

<nav class="{{ $class }}" aria-label="Breadcrumb">
    @foreach ($breadcrumbItems as $item)
        @php
            $isCurrentPage = $loop->last;
        @endphp

        @if (! $isCurrentPage && ! empty($item['url']))
            <a href="{{ $item['url'] }}">{{ $item['label'] }}</a>
        @else
            <span @if ($isCurrentPage) aria-current="page" @endif>{{ $item['label'] }}</span>
        @endif

        @unless ($isCurrentPage)
            <span aria-hidden="true">&gt;</span>
        @endunless
    @endforeach
</nav>
