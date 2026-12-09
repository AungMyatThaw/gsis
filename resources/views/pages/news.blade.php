@extends('layouts.app')

@section('title', 'Latest News')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/news.css') }}">
@endsection

@section('content')
<main class="gsis-news-page">
    <div class="news-container">

        <header class="news-header">
            <nav class="news-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span aria-hidden="true">&gt;</span>
                <span>Latest News</span>
            </nav>

            <h1 class="news-title">Latest News</h1>
            <p class="news-subtitle">
                Stay updated with announcements, school events, and stories from Global Stars International School.
            </p>
        </header>

        @php
            $news = $news ?? [];
        @endphp

        @if (empty($news))

            <div class="empty-news gsis-card-shadow">
                <img
                    src="{{ asset('assets/gif/news/Isometric Laptop.svg') }}"
                    alt="Coming soon"
                    class="news-gif"
                >

                <h2>Coming Soon!</h2>

                <p>
                    We're preparing exciting news and updates.
                    Stay tuned!
                </p>
            </div>

        @else

            <div class="news-grid">
                @foreach ($news as $article)
                    <article class="news-card gsis-card-shadow">
                        @if (!empty($article['image']))
                            <div class="news-card-media">
                                <img src="{{ asset($article['image']) }}" alt="{{ $article['title'] ?? 'News image' }}">
                            </div>
                        @endif
                        <h2 class="news-card-title">{{ $article['title'] ?? '' }}</h2>
                        <p class="news-card-text">{{ $article['excerpt'] ?? '' }}</p>
                    </article>
                @endforeach
            </div>

        @endif

    </div>
</main>
@endsection
