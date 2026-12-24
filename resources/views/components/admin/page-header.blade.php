@props(['title', 'second_title' => null, 'subtitle' => null])

<header class="dash-header">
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
</header>
