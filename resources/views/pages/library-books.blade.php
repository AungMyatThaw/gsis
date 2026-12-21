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

        <div id="library-table" class="library-list gsis-card-shadow">
            @if ($books->isNotEmpty())
                <div class="library-row library-row-head library-row--5cols" aria-hidden="true">
                    <span class="library-col-no">No.</span>
                    <span class="library-col-name">
                        <x-sort-link label="File name" sort-key="book_name" :sort="$sort" :direction="$direction" :href-base="route('library.books', $folder)" />
                    </span>
                    <span class="library-col-type">File Type</span>
                    <span class="library-col-size">Size</span>
                    <span class="library-col-date">
                        <x-sort-link label="Created" sort-key="created_at" :sort="$sort" :direction="$direction" :href-base="route('library.books', $folder)" />
                    </span>
                    <span class="library-col-action"></span>
                </div>
            @endif

            @forelse ($books as $book)
                @php
                    $ext = strtolower((string) ($book->file_type ?: pathinfo((string) $book->book_path, PATHINFO_EXTENSION)));
                    $icon = match ($ext) {
                        'pdf' => 'ti-file-type-pdf',
                        'doc', 'docx' => 'ti-file-type-docx',
                        'ppt', 'pptx' => 'ti-file-type-ppt',
                        'xls', 'xlsx', 'csv' => 'ti-file-type-xls',
                        'jpg', 'jpeg', 'png', 'gif', 'webp' => 'ti-photo',
                        'txt' => 'ti-file-text',
                        default => 'ti-file',
                    };
                    $actionLabel = $ext === 'pdf' ? 'Read Book' : (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true) ? 'View Image' : 'Open File');

                    $fileTypeLabel = match ($ext) {
                        'pdf' => 'PDF Document',
                        'doc' => 'Word Document',
                        'docx' => 'Word Document',
                        'xls' => 'Excel Spreadsheet',
                        'xlsx' => 'Excel Spreadsheet',
                        'ppt' => 'Powerpoint Presentation',
                        'pptx' => 'Powerpoint Presentation',
                        'jpg', 'jpeg', 'png', 'gif', 'webp' => 'Image',
                        'txt' => 'Text File',
                        'csv' => 'CSV File',
                        default => strtoupper($ext ?: '-'), 
                    };
                @endphp
                <div class="library-row library-row--5cols">
                    <span class="library-col-no">{{ ($books->firstItem() ?? 0) + $loop->index }}</span>
                    <span class="library-col-name">
                        <i class="ti {{ $icon }}" aria-hidden="true"></i>
                        <x-tooltip :text="$book->book_name" position="top" style="display:inline-block; min-width:0; max-width:100%;"><span class="library-file-name">{{ $book->book_name }}</span></x-tooltip>
                    </span>
                    <span class="library-col-type">{{ $fileTypeLabel }}</span>
                    <span class="library-col-size">{{ $formatSize($book->file_size ?? null) }}</span>
                    <span class="library-col-date">{{ optional($book->created_at)->format('M d, Y') ?? '-' }}</span>
                    <span class="library-col-action">
                        <x-tooltip text="{{ $actionLabel }}" position="top" style="display:inline-flex;">
                            <a
                                class="library-action-btn"
                                href="{{ route('library.reader', [$folder, $book]) }}"
                                aria-label="{{ $actionLabel }}"
                                style="text-decoration:none; border-radius:9999px;"
                            >
                                <i class="ti ti-eye"></i>
                            </a>
                        </x-tooltip>
                    </span>
                </div>
            @empty
                <div class="library-empty">
                    <h2>No books in this folder</h2>
                    <p>Please check back later.</p>
                </div>
            @endforelse

            @if ($books->hasPages())
                <div class="library-pagination">
                    {{ $books->links() }}
                </div>
            @endif
        </div>
    </div>
</main>
@endsection