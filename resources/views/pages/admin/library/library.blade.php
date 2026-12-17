@extends('layouts.app')

@section('title', 'Admin Library')

@section('styles')
    <link href="{{ asset('css/library.css') }}" rel="stylesheet">
    <style>
        .library-admin-grid { display: grid; gap: 1.5rem; }
        .library-panel { background: var(--gsis-surface); border: 1px solid var(--gsis-border); border-radius: 1rem; padding: 1.5rem; box-shadow: 0 10px 24px rgba(17,24,39,0.06); }
        .library-panel-header { display:flex; align-items:flex-start; justify-content:space-between; gap:1rem; margin-bottom:1rem; flex-wrap:wrap; }
        .library-panel-title { font-family: var(--font-serif); font-size:1.35rem; font-weight:700; color:var(--gsis-primary); margin:0; }
        .library-panel-sub { margin:0.3rem 0 0; color:var(--gsis-text-muted); font-size:0.9rem; }
        .library-folder-meta { display:flex; gap:0.5rem; flex-wrap:wrap; margin-top:0.75rem; }
        .library-pill { display:inline-flex; align-items:center; gap:0.35rem; padding:0.3rem 0.8rem; border-radius:9999px; background:#EEF2FA; color:var(--gsis-primary); font-size:0.78rem; font-weight:600; }
        .library-pill.accent { background: rgba(232,93,69,0.12); color: var(--gsis-accent); }
        .library-folder-card { text-decoration:none; color:inherit; display:block; transition: transform .2s ease, border-color .2s ease; }
        .library-folder-card:hover { transform: translateY(-3px); border-color: rgba(36,59,130,0.25); }
        .library-folder-card-top { display:flex; align-items:center; justify-content:space-between; gap:1rem; }
        .library-folder-icon { width:3rem; height:3rem; border-radius:0.9rem; background:#EEF2FA; color:var(--gsis-primary); display:flex; align-items:center; justify-content:center; font-size:1.5rem; flex-shrink:0; margin-inline: auto;}
        .library-alert { margin-bottom:1.5rem; padding:1rem 1.25rem; border-radius:0.85rem; border:1px solid #BBF7D0; background:#F0FDF4; color:#166534; font-weight:600; }
    </style>
@endsection

@section('content')
<main class="gsis-library-page gsis-bg-gradient">
    <div class="library-container">
        <header class="library-header">
            <nav class="library-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span aria-hidden="true">&gt;</span>
                <span>Admin Library</span>
            </nav>
            <h1 class="library-title">Library Management</h1>
            <p class="library-subtitle">Create folders and manage books and class assignments for each library folder.</p>
        </header>

        <div class="library-admin-toolbar" style="justify-content:flex-end;">
            <a href="{{ route('admin.library.folders.create') }}" class="btn-library-view" style="text-decoration:none;">
                <i class="ti ti-folder-plus" aria-hidden="true"></i>
                <span>Create Folder</span>
            </a>
        </div>

        @if (session('success'))
            <div class="library-alert">{{ session('success') }}</div>
        @endif

        <div class="library-list gsis-card-shadow" style="margin-top:1.25rem;">
            @if ($folders->isNotEmpty())
                <div class="library-row library-row-head library-row--5cols" aria-hidden="true">
                    <span class="library-col-name">Folder</span>
                    <span class="library-col-size">Books</span>
                    <span class="library-col-size">Classes</span>
                    <span class="library-col-date">Latest Update</span>
                    <span class="library-col-action"></span>
                </div>
            @endif

            @forelse ($folders as $folder)  
                @php
                    $latestUpdate = $folder->latest_book_created_at
                        ? \Illuminate\Support\Carbon::parse($folder->latest_book_created_at)
                        : $folder->created_at;
                    if ($folder->created_at && $latestUpdate && $folder->created_at->gt($latestUpdate)) {
                        $latestUpdate = $folder->created_at;
                    }
                @endphp
                <div class="library-row library-row--5cols">
                    <span class="library-col-name">
                        <i class="ti ti-folder" aria-hidden="true"></i>
                        <span class="library-file-name">{{ $folder->folder_name }}</span>
                    </span>
                    <span class="library-col-size">{{ $folder->books_count }} {{ \Illuminate\Support\Str::plural('book', $folder->books_count) }}</span>
                    <span class="library-col-size">{{ $folder->classes_count }} {{ \Illuminate\Support\Str::plural('class', $folder->classes_count) }}</span>
                    <span class="library-col-date">{{ optional($latestUpdate)->format('M d, Y') ?? '-' }}</span>
                    <span class="library-col-action">
                        <a class="btn-library-view" href="{{ route('admin.library.folders.show', $folder) }}" style="text-decoration:none;">Manage</a>
                    </span>
                </div>
            @empty
                <div class="library-empty">
                    <h2>No folders yet</h2>
                    <p>Create your first library folder to get started.</p>
                </div>
            @endforelse
        </div>
    </div>
</main>
@endsection
