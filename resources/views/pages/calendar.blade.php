
@extends('layouts.app')

@section('title', 'Academic Calendars')

@section('content')

<div class="mx-auto max-w-6xl px-6 py-12">

    <h1>Academic Calendars</h1>

    @if (collect($calendars)->flatten(1)->isEmpty())

        <div class="empty-news">
            <img
                src="{{ asset('assets/gif/news/Isometric Laptop.svg') }}"
                alt="Coming soon"
                class="news-gif"
            >

            <h2>Coming Soon!</h2>

            <p>We're preparing our academic calendars.</p>
        </div>

    @else

        <div class="mt-8 flex flex-wrap justify-center gap-8">

            @foreach ($calendars as $category => $items)

                @foreach ($items as $calendar)

                    <div class="flex w-full max-w-[280px] flex-col items-center gap-3">

                        <button
                            type="button"
                            onclick="openCalendar('{{ asset($calendar['fileURL']) }}', '{{ $calendar['year'] }}')"
                            class="flex w-full justify-center overflow-hidden rounded-lg shadow hover:shadow-lg transition"
                        >
                            @if (!empty($calendar['image']))
                                <img
                                    src="{{ asset($calendar['image']) }}"
                                    alt="{{ $calendar['year'] }} Calendar"
                                    class="w-50 hover:scale-105 transition duration-300"
                                >
                            @else
                                <div class="w-full h-[500px] flex flex-col items-center justify-center gap-2 bg-gray-100 text-gray-500 hover:scale-105 transition duration-300">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 2v6h6M9 13h6M9 17h6" />
                                    </svg>
                                    <span class="text-sm font-medium">PDF Calendar</span>
                                </div>
                            @endif
                        </button>

                        <p class="font-semibold text-center">
                            {{ ucfirst($category) }} - {{ $calendar['year'] }}
                        </p>

                    </div>

                @endforeach

            @endforeach

        </div>

        <!-- PDF Modal -->
        <div
            id="calendarModal"
            class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 p-4"
            onclick="if(event.target === this) closeCalendar()"
        >

            <div class="bg-white w-full max-w-5xl h-[85vh] rounded-lg overflow-hidden flex flex-col">

                <iframe
                    id="calendarFrame"
                    class="w-full flex-1"
                    src=""
                    title="Academic Calendar PDF"
                ></iframe>

            </div>

        </div>


    @endif

</div>

@endsection

@section('scripts')
    <script src="{{ asset('js/calendar.js') }}"></script>
@endsection