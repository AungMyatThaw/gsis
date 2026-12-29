@extends('layouts.app')

@section('title', 'Latest News')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/news.css') }}">
@endsection

@section('content')
    <main class="gsis-news-page">
        <div class="news-container">

            <header class="news-header">
                <x-breadcrumb class="news-breadcrumb" :items="[['label' => 'Information'], ['label' => 'Latest News']]" />

                <h1 class="news-title">Latest News</h1>
                <p class="news-subtitle">
                    Stay updated with announcements, school events, and stories from Global Stars International School.
                </p>
            </header>

            @php
                $perPage = 9;
                $totalCards = 27;
                $totalPages = (int) ceil($totalCards / $perPage);
                $currentPage = max(1, min($totalPages, (int) request()->query('page', 1)));
                $start = ($currentPage - 1) * $perPage + 1;
                $end = min($totalCards, $start + $perPage - 1);
            @endphp

            {{-- News Grid: 3 columns (9 cards per page, 27 total) --}}
            <div class="news-grid">
                @for ($i = $start; $i <= $end; $i++)
                    <article class="news-card gsis-card-shadow">
                        <div class="news-card-media">
                            <img src="{{ asset('images/gallery/image6.jpeg') }}" alt="Heading {{ $i }}">
                        </div>

                        <div class="news-card-body">
                            <h2 class="news-card-title">Heading {{ $i }}</h2>
                            <p class="news-card-text">
                                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut
                                labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco
                                laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in
                                voluptate velit esse cillum dolore eu fugiat nulla pariatur.
                            </p>
                            <a href="{{ route('news.details') }}" class="news-see-more">
                                <span>SEE MORE</span>
                                <span class="news-see-more-icons" aria-hidden="true">&gt;&gt;</span>
                            </a>
                        </div>
                    </article>
                @endfor
            </div>

            {{-- Pagination UI (shown only when cards are more than 9) --}}
            @if ($totalCards > $perPage)
                <div class="news-pagination">
                    <div class="join">
                        @if ($currentPage <= 1)
                            <button class="join-item btn btn-outline" disabled aria-label="Previous page">
                                &laquo;
                            </button>
                        @else
                            <a href="{{ route('news', ['page' => $currentPage - 1]) }}" class="join-item btn btn-outline"
                                aria-label="Previous page">
                                &laquo;
                            </a>
                        @endif

                        @for ($page = 1; $page <= $totalPages; $page++)
                            <a href="{{ route('news', ['page' => $page]) }}"
                                class="join-item btn {{ $page === $currentPage ? 'btn-primary' : 'btn-outline' }}">
                                {{ $page }}
                            </a>
                        @endfor

                        @if ($currentPage >= $totalPages)
                            <button class="join-item btn btn-outline" disabled aria-label="Next page">
                                &raquo;
                            </button>
                        @else
                            <a href="{{ route('news', ['page' => $currentPage + 1]) }}" class="join-item btn btn-outline"
                                aria-label="Next page">
                                &raquo;
                            </a>
                        @endif
                    </div>
                </div>
            @endif

        </div>
    </main>
@endsection
