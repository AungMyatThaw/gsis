@props(['title', 'subtitle' => null])

<header class="dash-header">
    <nav class="dash-breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span aria-hidden="true">&gt;</span>
        <span>{{ $title }}</span>
    </nav>

    <h1 class="dash-title">{{ $title }}</h1>

    @if ($subtitle)
        <p class="dash-subtitle">{{ $subtitle }}</p>
    @endif
</header>
