@extends('layouts.app')

@section('title', 'Latest News')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/pagination.css') }}">
<link rel="stylesheet" href="{{ asset('css/news.css') }}">
@endsection

@section('content')
@php
$isAdmin = request()->routeIs('admin.*') && auth()->check() && in_array(auth()->user()->role, ['super_admin', 'page_admin'], true);
@endphp

<main class="gsis-news-page">
    <div class="news-container">

        <header class="news-header">
            <nav class="news-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ $isAdmin ? route('admin.home.index') : route('home') }}">Home</a>
                <span aria-hidden="true">&gt;</span>
                <span>Latest News</span>
            </nav>

            <h1 class="news-title">Latest News</h1>
            <p class="news-subtitle">
                Stay updated with announcements, school events, and stories from Global Stars International School.
            </p>
        </header>

        @if ($isAdmin)
        <div class="news-admin-toolbar">
            <button type="button" class="btn-news-add" data-news-create-open>
                <i class="ti ti-plus" aria-hidden="true"></i>
                <span>Add News</span>
            </button>

            <div class="news-select-bar" id="newsSelectBar">
                <div class="news-select-pill">
                    <div class="news-select-pill__check">
                        <span class="gsis-tooltip gsis-tooltip--bottom" data-tooltip="Select all" style="display: inline-flex;">
                            <input
                                type="checkbox"
                                class="news-select-pill__checkbox"
                                data-news-select-all
                                aria-label="Select all news"
                            >
                        </span>
                        <span data-news-selected-count>0 selected</span>
                    </div>

                    <button
                        type="button"
                        class="news-select-pill__delete gsis-tooltip gsis-tooltip--bottom"
                        data-news-delete-confirm
                        data-tooltip="Delete selected"
                        aria-label="Delete selected news"
                        disabled
                    >
                        <i class="ti ti-trash" aria-hidden="true"></i>
                    </button>
                </div>

                <button
                    type="button"
                    class="news-select-cancel"
                    data-news-delete-cancel
                    aria-label="Clear selection"
                    hidden
                >
                    <i class="ti ti-x" aria-hidden="true"></i>
                    <span>Clear</span>
                </button>
            </div>
        </div>
        @endif

        {{-- News Grid: 3 columns (9 cards per page) --}}
        <div
            class="news-grid {{ $isAdmin ? 'is-delete-mode' : '' }}"
            id="newsGrid"
            @if ($isAdmin) data-all-news-ids='@json($allNewsIds ?? [])' @endif>
            @forelse ($newsList as $news)
            @php
            $coverImage = $news->coverImage?->image_path ?? $news->images->first()?->image_path ?? 'images/gallery/image6.jpeg';
            $detailsUrl = $isAdmin ? route('admin.news.show', $news) : route('news.details', $news);
            @endphp

            <article
                class="news-card gsis-card-shadow"
                @if ($isAdmin) data-news-card="{{ $news->id }}" @endif>
                @if ($isAdmin)
                <label class="news-card-select" aria-label="Select {{ $news->title }}">
                    <input
                        type="checkbox"
                        class="news-card-checkbox"
                        value="{{ $news->id }}"
                        data-news-checkbox>
                </label>
                @endif

                <div class="news-card-media">
                    <img
                        src="{{ asset($coverImage) }}"
                        alt="{{ $news->title }}">
                </div>

                <div class="news-card-body">
                    <div class="news-card-title-wrap gsis-tooltip" data-tooltip="{{ $news->title }}">
                        <h2 class="news-card-title">{{ $news->title }}</h2>
                    </div>
                    <p class="news-card-date">{{ $news->published_at?->format('M Y') ?? $news->created_at?->format('M Y') }}</p>
                    <div class="news-card-text">{!! $news->content !!}</div>
                    <a href="{{ $detailsUrl }}" class="news-see-more">
                        <span>see more</span>
                        <span class="news-see-more-icons" aria-hidden="true">&gt;&gt;</span>
                    </a>
                </div>
            </article>
            @empty
            <p class="news-empty">No news articles yet.</p>
            @endforelse
        </div>

        <x-pagination :paginator="$newsList" />

    </div>
</main>

@if ($isAdmin)
<x-admin.latest-news.delete />
<x-admin.latest-news.add />
@endif
@endsection

@section('scripts')
<script src="{{ asset('js/news.js') }}" defer></script>
@if ($isAdmin)
<script src="{{ asset('js/admin/news.js') }}" defer></script>
@endif
@endsection