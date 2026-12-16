@extends('layouts.app')

@section('title', $folder->folder_name . ' - Library')

@section('styles')
    <link href="{{ asset('css/library.css') }}" rel="stylesheet">
@endsection

@php
    // Convert bytes to MB (e.g. 2.45 MB)
    $formatSize = function ($bytes) {
        if (!is_numeric($bytes) || $bytes <= 0) {
            return '—';
        }
        $mb = $bytes / 1048576;
        return $mb < 0.01 ? '< 0.01 MB' : number_format($mb, 2) . ' MB';
    };
@endphp

@section('content')
<main class="gsis-library-page gsis-bg-gradient">
    <div class="library-container">
        <header class="library-header">
            <nav class="library-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span aria-hidden="true">&gt;</span>
                <a href="{{ route('library.index') }}">Library</a>
                <span aria-hidden="true">&gt;</span>
                <span>{{ $folder->folder_name }}</span>
            </nav>
            <h1 class="library-title">{{ $folder->folder_name }}</h1>
            <p class="library-subtitle">Verified as {{ $studentName }}. You can read assigned books below.</p>
        </header>

        <div class="library-list gsis-card-shadow">
            @if ($books->isNotEmpty())
                <div class="library-row library-row-head" aria-hidden="true">
                    <span class="library-col-name">File name</span>
                    <span class="library-col-size">Size</span>
                    <span class="library-col-date">Created</span>
                    <span class="library-col-action"></span>
                </div>
            @endif

            @forelse ($books as $book)
                <div class="library-row">
                    <span class="library-col-name">
                        <i class="ti ti-file-type-pdf" aria-hidden="true"></i>
                        <span class="library-file-name">{{ $book->book_name }}</span>
                    </span>
                    <span class="library-col-size">{{ $formatSize($book->file_size ?? null) }}</span>
                    <span class="library-col-date">{{ optional($book->created_at)->format('M d, Y') ?? '—' }}</span>
                    <span class="library-col-action">
                        <a class="btn-library-view" href="{{ route('library.reader', [$folder, $book]) }}">Read Book</a>
                    </span>
                </div>
            @empty
                <div class="library-empty">
                    <h2>No books in this folder</h2>
                    <p>Please check back later.</p>
                </div>
            @endforelse
        </div>
    </div>
</main>
@endsection