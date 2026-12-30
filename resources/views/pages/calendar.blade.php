@extends('layouts.app')

@section('title', 'Academic Calendars')

@section('styles')
    <link href="{{ asset('css/calendar.css') }}" rel="stylesheet">
@endsection

@section('content')
<main class="gsis-calendar-page gsis-bg-gradient">
    <div class="calendar-container">

        <header class="calendar-header">
            <nav class="calendar-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ (auth()->check() && in_array(auth()->user()->role, ['super_admin', 'page_admin'], true)) ? route('admin.home.index') : route('home') }}">Home</a>
                <span aria-hidden="true">&gt;</span>
                <span>Academic Calendars</span>
            </nav>

            <h1 class="calendar-title">Academic Calendars</h1>
            <p class="calendar-subtitle">
                Explore term dates, school holidays, and key academic events at Global Stars International School.
            </p>
        </header>

        <div class="calendar-toolbar">
            <div class="calendar-filter" data-calendar-filter>
                <span class="calendar-filter-label">Academic Year</span>
                <div class="calendar-filter-dropdown">
                    <button
                        type="button"
                        class="calendar-filter-trigger"
                        data-calendar-filter-trigger
                        aria-haspopup="listbox"
                        aria-expanded="false"
                    >
                        <span class="calendar-filter-value">{{ $year ?? 'All Years' }}</span>
                        <i class="ti ti-chevron-down calendar-filter-caret" aria-hidden="true"></i>
                    </button>

                    <div class="calendar-filter-menu" data-calendar-filter-menu role="listbox" aria-label="Filter by academic year">
                        <a
                            href="{{ route('calendar.filter', ['type' => $type ?? 'all']) }}"
                            class="calendar-filter-option {{ empty($year) ? 'is-selected' : '' }}"
                            role="option"
                            aria-selected="{{ empty($year) ? 'true' : 'false' }}"
                        >
                            <span>All Years</span>
                            @if (empty($year))
                                <i class="ti ti-check" aria-hidden="true"></i>
                            @endif
                        </a>

                        @foreach ($academicYears as $academicYear)
                            <a
                                href="{{ route('calendar.filter', ['type' => $type ?? 'all', 'year' => $academicYear->year_name]) }}"
                                class="calendar-filter-option {{ ($year ?? null) === $academicYear->year_name ? 'is-selected' : '' }}"
                                role="option"
                                aria-selected="{{ ($year ?? null) === $academicYear->year_name ? 'true' : 'false' }}"
                            >
                                <span>{{ $academicYear->year_name }}</span>
                                @if (($year ?? null) === $academicYear->year_name)
                                    <i class="ti ti-check" aria-hidden="true"></i>
                                @endif
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        @if (collect($calendars)->flatten(1)->isEmpty())

            <div class="calendar-empty gsis-card-shadow">
                <img
                    src="{{ asset('assets/gif/news/Isometric Laptop.svg') }}"
                    alt="Coming soon"
                >
                <h2>Coming Soon!</h2>
                <p>We're preparing our academic calendars.</p>
            </div>

        @else

            <div class="calendar-grid">
                @foreach ($calendars as $category => $items)
                    @foreach ($items as $calendar)
                        <article class="calendar-card gsis-card-shadow">
                            <button
                                type="button"
                                onclick="openCalendar('{{ asset($calendar['fileURL']) }}', @js($calendar['title'] . ' · ' . $calendar['category'] . ' · ' . $calendar['year']))"
                                class="calendar-preview-btn"
                                aria-label="Preview {{ $calendar['title'] }} Calendar"
                            >
                                @if (!empty($calendar['image']))
                                    <img
                                        src="{{ asset($calendar['image']) }}"
                                        alt="{{ $calendar['year'] }} Calendar"
                                    >
                                @else
                                    <div class="calendar-pdf-placeholder">
                                        <i class="ti ti-file-type-pdf" aria-hidden="true"></i>
                                        <span>PDF Calendar</span>
                                    </div>
                                @endif
                            </button>

                            <span class="gsis-badge gsis-badge--soft-accent calendar-category-badge">{{ $calendar['year'] }}</span>

                            <p class="calendar-card-title">{{ $calendar['title'] }}</p>
                            <p class="calendar-card-meta">{{ $calendar['category'] }}</p>
                        </article>
                    @endforeach
                @endforeach
            </div>

            {{-- PDF Modal --}}
            <div
                id="calendarModal"
                class="calendar-modal"
                role="dialog"
                aria-modal="true"
                aria-labelledby="calendarModalTitle"
                onclick="if (event.target === this) closeCalendar()"
            >
                <div class="calendar-modal-dialog">
                    <div class="calendar-modal-header">
                        <h3 class="calendar-modal-title" id="calendarModalTitle">Academic Calendar</h3>
                        <button
                            type="button"
                            class="calendar-modal-close"
                            onclick="closeCalendar()"
                            aria-label="Close calendar modal"
                        >
                            <i class="ti ti-x" aria-hidden="true"></i>
                        </button>
                    </div>

                    <iframe
                        id="calendarFrame"
                        class="calendar-modal-frame"
                        src=""
                        title="Academic Calendar PDF"
                    ></iframe>
                </div>
            </div>

        @endif

    </div>
</main>
@endsection

@section('scripts')
    <script src="{{ asset('js/calendar.js') }}" defer></script>
@endsection
