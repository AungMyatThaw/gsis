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
        return $mb < 0.01 ? '0.01 MB' : number_format($mb, 2) . ' MB';
    };
@endphp

@once
    <style>

        .btn-library-view {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            border-radius: 8px;
            color: #243b82;
            background: #eef2ff;
            text-decoration: none;
            font-size: 1.2rem;
            transition: all 0.2s ease;
        }

        .btn-library-view:hover {
            background: #243b82;
            color: white;
        }
        a.library-row-link { text-decoration: none; color: inherit; cursor: pointer; }
        a.library-row-link:hover { background: #f3f4f6; }

    </style>
@endonce
@section('content')
<main class="gsis-library-page gsis-bg-gradient">
    <div class="library-container">
        <header class="library-header">
            <nav class="library-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span aria-hidden="true">&gt;</span>
                <a href="{{ ($activeType ?? $folder->access_type) === 'advanced' ? route('library.advanced') : route('library.index') }}">Library</a>
                <span aria-hidden="true">&gt;</span>
                <span>{{ $folder->folder_name }}</span>
            </nav>
            <h1 class="library-title">{{ $folder->folder_name }}</h1>
            <p class="library-subtitle">Verified as {{ $studentName }}. You can read assigned books below.</p>
        </header>
        @include('components.library.books-table')
    </div>
</main>
@endsection
@section('scripts')
<script src="{{ asset('js/library-table.js') }}" defer></script>
@endsection
