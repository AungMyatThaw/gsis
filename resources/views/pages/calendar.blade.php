@extends('layouts.app')

@section('title', 'Academic Calendars')

@section('styles')
    <link href="{{ asset('css/calendar.css') }}" rel="stylesheet">
@endsection

@section('content')
<main class="gsis-calendar-page">
    <div class="calendar-container">

        <header class="calendar-header">
            <nav class="calendar-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span aria-hidden="true">&gt;</span>
                <span>Academic Calendars</span>
            </nav>

            <h1 class="calendar-title">Academic Calendars</h1>
            <p class="calendar-subtitle">
                Explore term dates, school holidays, and key academic events at Global Stars International School.
            </p>
        </header>

        @if (collect($calendars)->flatten(1)->isEmpty())

            <div class="calendar-empty">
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
                        <article class="calendar-card">
                            <button
                                type="button"
                                onclick="openCalendar('{{ asset($calendar['fileURL']) }}', '{{ ucfirst($category) }} - {{ $calendar['year'] }}')"
                                class="calendar-preview-btn"
                                aria-label="Preview {{ ucfirst($category) }} {{ $calendar['year'] }} Calendar"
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

                            <span class="calendar-category-badge">{{ ucfirst($category) }}</span>

                            <h2 class="calendar-card-title">{{ $calendar['year'] }}</h2>

                            <button
                                type="button"
                                onclick="openCalendar('{{ asset($calendar['fileURL']) }}', '{{ ucfirst($category) }} - {{ $calendar['year'] }}')"
                                class="btn-calendar-view"
                            >
                                <i class="ti ti-eye" aria-hidden="true"></i>
                                <span>View Calendar</span>
                            </button>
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
