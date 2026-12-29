@extends('layouts.app')

@section('title', $folder->folder_name . ' - Library Management')

@section('styles')
    <link href="{{ asset('css/library.css') }}" rel="stylesheet">
    <style>
        /* Center the header (higher specificity so load order can't override it) */

        .library-admin-grid {
            display: grid;
            gap: 1.5rem;
            min-width: 0;
        }

        .library-panel {
            background: var(--gsis-surface);
            border: 1px solid var(--gsis-border);
            border-radius: 1rem;
            padding: 1.5rem;
            box-shadow: 0 10px 24px rgba(17, 24, 39, 0.06);
            min-width: 0;
        }

        .library-panel-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 1rem;
            flex-wrap: wrap;
        }

        .library-panel-title {
            font-family: var(--font-serif);
            font-size: 1.35rem;
            font-weight: 700;
            color: var(--gsis-primary);
            margin: 0;
        }

        .library-panel-sub {
            margin: 0.3rem 0 0;
            color: var(--gsis-text-muted);
            font-size: 0.9rem;
        }

        .library-folder-meta {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
            margin-top: 0.75rem;
            align-items: center;
            justify-content: center;
        }

        .library-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.3rem 0.8rem;
            border-radius: 0.65rem;
            background: #EEF2FA;
            color: var(--gsis-primary);
            font-size: 0.78rem;
            font-weight: 600;
        }

        .library-pill.accent {
            background: rgba(232, 93, 69, 0.12);
            color: var(--gsis-accent);
        }

        .library-divider {
            border: 0;
            border-top: 1px solid var(--gsis-border);
            margin: 1.25rem 0;
        }

        .library-section-title {
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--gsis-primary);
            margin: 0 0 0.85rem;
        }

        .library-form-grid {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 0.85rem;
            align-items: end;
        }

        .library-upload-grid {
            display: grid;
            grid-template-columns: 1fr 1fr auto;
            gap: 0.85rem;
            align-items: end;
        }

        .library-form-grid>*,
        .library-upload-grid>* {
            min-width: 0;
        }

        @media (max-width: 768px) {

            .library-form-grid,
            .library-upload-grid {
                grid-template-columns: 1fr;
            }
        }

        .library-classes {
            display: flex;
            flex-wrap: wrap;
            gap: 0.65rem 1rem;
        }

        .library-class-option {
            display: inline-flex;
            align-items: center;
            gap: 0.55rem;
            padding: 0.55rem 0.85rem;
            border: 1px solid var(--gsis-border);
            border-radius: 0.75rem;
            background: #fff;
            color: var(--gsis-text);
            font-size: 0.88rem;
            font-weight: 500;
            cursor: pointer;
            max-width: 100%;
            min-width: 0;
        }

        .library-class-option span {
            min-width: 0;
            overflow-wrap: anywhere;
        }

        .library-class-option input {
            width: 1rem;
            height: 1rem;
            accent-color: var(--gsis-primary);
        }

        .library-books {
            list-style: none;
            margin: 0;
            padding: 0;
            display: grid;
            gap: 0.6rem;
        }

        .library-book-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 0.9rem;
            border: 1px solid var(--gsis-border);
            border-radius: 0.75rem;
            background: #F8FAFC;
            color: var(--gsis-text);
            min-width: 0;
        }

        .library-book-item>i {
            color: var(--gsis-accent);
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        .library-book-name {
            flex: 1;
            min-width: 0;
            overflow-wrap: anywhere;
        }

        .library-container .library-header .library-folder-meta {
            display: flex;
            justify-content: flex-start !important;
            align-items: center;
            width: 100%;
            margin-left: 0;
        }

        @media (max-width: 640px) {
            .library-book-item {
                flex-wrap: wrap;
            }

            .library-book-name {
                flex: 1;
                min-width: calc(100% - 2rem);
            }

            .library-book-meta {
                flex-wrap: wrap;
                padding-left: 1.9rem;
                gap: 0.5rem 1rem;
            }
        }

        .library-empty-inline {
            margin: 0;
            color: var(--gsis-text-muted);
            font-size: 0.9rem;
        }

        .library-alert {
            margin-bottom: 1.5rem;
            padding: 1rem 1.25rem;
            border-radius: 0.85rem;
            border: 1px solid #BBF7D0;
            background: #F0FDF4;
            color: #166534;
            font-weight: 600;
        }

        .library-file-button {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.65rem 1rem;
            background: #EEF2FA;
            color: var(--gsis-primary);
            border: none;
            border-radius: 0.5rem;
            cursor: pointer;
            font: inherit;
            font-weight: 600;
            white-space: nowrap;
        }

        .library-file-button:hover {
            background: #E0E7F5;
        }

        .library-delete-btn {
            border-color: #FCA5A5;
            color: #DC2626;
            transition: all 0.2s ease;
        }

        .library-delete-btn:hover {
            background-color: #DC2626;
            border-color: #DC2626;
            color: #FFFFFF !important;
        }

        .library-classes {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .library-class-group {
            display: flex;
            flex-wrap: nowrap;
            align-items: center;
            gap: 0.75rem;
            width: 100%;
        }

        @keyframes gradience-slide {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        .gradience {
            background: linear-gradient(90deg, #243B82, #5B8DEF, #243B82) !important;
            background-size: 200% 100% !important;
            animation: gradience-slide 1.5s ease infinite;
            color: #fff !important;
            border-color: transparent !important;
        }

        .class-label-short {
            display: none;
        }

        @media (max-width: 768px) {
            .class-label-full {
                display: none;
            }

            .class-label-short {
                display: inline;
            }

            .library-class-group {
                flex-wrap: wrap;
            }

            .library-class-group .library-class-option {
                flex: 0 0 calc(25% - 0.75rem);
                justify-content: center;
            }
        }

        @media (max-width: 420px) {
            .library-class-group .library-class-option {
                flex: 0 0 calc(33.333% - 0.75rem);
            }
        }

        .js-book-row {
            cursor: pointer;
        }

        .admin-library-folder-page {
            padding-top: 0 !important;
        }

        .admin-library-folder-page .library-header {
            margin-top: 0;
        }

        .library-viewer-modal {
            position: fixed;
            inset: 0;
            z-index: 80;
            display: none;
            align-items: center;
            justify-content: center;
            background-color: rgba(17, 24, 39, 0.7);
            padding: 1rem;
        }

        .library-viewer-modal.is-open {
            display: flex;
        }

        .library-viewer-dialog {
            background-color: var(--gsis-surface);
            width: 100%;
            max-width: 1024px;
            height: 85vh;
            border-radius: 1rem;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35);
        }

        .library-viewer-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 0.9rem 1.25rem;
            border-bottom: 1px solid var(--gsis-border);
            background-color: var(--gsis-bg);
        }

        .library-viewer-title {
            font-family: var(--font-serif);
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--gsis-primary);
            margin: 0;
            min-width: 0;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .library-viewer-close {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 2.25rem;
            height: 2.25rem;
            flex-shrink: 0;
            border-radius: 0.65rem;
            border: 1px solid var(--gsis-border);
            background-color: var(--gsis-surface);
            color: var(--gsis-primary);
            cursor: pointer;
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        .library-viewer-close:hover {
            background-color: var(--gsis-primary);
            color: #FFFFFF;
        }

        .library-viewer-frame {
            width: 100%;
            flex: 1 1 auto;
            border: none;
            background: #ffffff;
        }
    </style>
@endsection

@php
    // Convert bytes to MB (e.g. 2.45 MB)
    $formatSize = function ($bytes) {
        if (!is_numeric($bytes) || $bytes <= 0) {
            return 'Ã¢‚¬€';
        }
        $mb = $bytes / 1048576;
        return $mb < 0.01 ? ' 0.01 MB' : number_format($mb, 2) . ' MB';
    };
@endphp

@section('content')
    <main class="gsis-library-page gsis-bg-gradient admin-library-folder-page">
        <div class="library-container">
            <header class="library-header">
                <x-breadcrumb class="library-breadcrumb" :items="[
                    ['label' => 'Information'],
                    [
                        'label' => 'Admin Library',
                        'url' => route('admin.library.index', ['type' => $folder->access_type]),
                    ],
                    ['label' => $folder->folder_name],
                ]" />
                <h1 class="library-title">{{ $folder->folder_name }}</h1>
                <p class="library-subtitle">Manage this folder's name, class assignments, and uploaded books.</p>
                <div class="library-folder-meta" style="justify-content:flex-start;">
                    <span class="library-pill"><i class="ti {{ $folder->isFree() ? 'ti-book' : 'ti-lock' }}"
                            aria-hidden="true"></i>{{ $folder->isFree() ? 'Free Resources' : 'Advanced' }}</span>
                    <span class="library-pill"><i class="ti ti-book-2" aria-hidden="true"></i>{{ $folder->books->count() }}
                        {{ \Illuminate\Support\Str::plural('book', $folder->books->count()) }}</span>
                    @if ($folder->isAdvanced())
                        <span class="library-pill accent"><i class="ti ti-users"
                                aria-hidden="true"></i>{{ $folder->classes->count() }}
                            {{ \Illuminate\Support\Str::plural('class', $folder->classes->count()) }} assigned</span>
                    @endif
                </div>
            </header>

            <div class="library-admin-grid">
                <section class="library-panel">
                    <div class="library-panel-header">
                        <div>
                            <div style="display:flex; align-items:center; gap:0.5rem;">
                                <h2 class="library-panel-title">Folder Settings</h2>
                                <x-tooltip :text="$folder->isAdvanced()
                                    ? 'Rename this folder and control which classes can access it.'
                                    : 'Rename this free resource folder.'" position="top" style="display:inline-flex;">
                                    <i class="ti ti-info-circle"
                                        style="color:var(--gsis-text-muted); font-size:1rem; cursor:help;"></i>
                                </x-tooltip>
                            </div>
                            <!-- <p class="library-panel-sub">{{ $folder->isAdvanced() ? 'Rename this folder and control which classes can access it.' : 'Rename this free resource folder.' }}</p> -->
                        </div>
                    </div>

                    <h3 class="library-section-title">Folder Name</h3>
                    @php $folderRenameHasError = $errors->libraryFolderUpdate->has('folder_name'); @endphp
                    <div id="folder-rename-wrap" style="margin-bottom:1.25rem;">
                        <div id="folder-rename-display"
                            style="display:{{ $folderRenameHasError ? 'none' : 'flex' }}; align-items:center; gap:0.75rem; flex-wrap:wrap;">
                            <span style="font-weight:600; color:var(--gsis-text);">{{ $folder->folder_name }}</span>
                            <button type="button" class="library-action-btn" id="folder-rename-toggle"
                                style="padding:0.45rem 0.85rem; font-size:0.82rem; gap: 0.5rem;">
                                <i class="ti ti-pencil"></i>
                                <span>Rename</span>
                            </button>
                        </div>
                        <form id="folder-rename-form" action="{{ route('admin.library.folders.update', $folder) }}"
                            method="POST" style="display:{{ $folderRenameHasError ? 'block' : 'none' }}; margin:0;"
                            data-no-page-loader>
                            @csrf
                            @method('PUT')
                            <div class="library-form-field" style="margin:0;">
                                <label for="folder_name_{{ $folder->id }}">Rename Folder</label>
                                <div class="folder-rename-input-row">
                                    <div class="folder-rename-input-wrap">
                                        <input type="text" id="folder_name_{{ $folder->id }}" name="folder_name"
                                            value="{{ old('folder_name', $folder->folder_name) }}" maxlength="250"
                                            required>
                                        <p class="library-form-error" id="folder-rename-error"
                                            style="display:{{ $folderRenameHasError ? 'block' : 'none' }}; margin:0.35rem 0 0;">
                                            {{ $folderRenameHasError ? $errors->libraryFolderUpdate->first('folder_name') : '' }}
                                        </p>
                                    </div>
                                    <div class="folder-rename-actions">
                                        <button type="submit" class="library-action-btn" id="save-btn">Save Name</button>
                                        <button type="button" class="library-action-btn"
                                            id="folder-rename-cancel">Cancel</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>


                    @if ($folder->isAdvanced())
                        <hr class="library-divider">

                        <h3 class="library-section-title">Class Assignment</h3>
                        <form id="folder-assign-form" action="{{ route('admin.library.folders.assign', $folder) }}"
                            method="POST" data-no-page-loader>
                            @csrf
                            <div class="library-form-field">

                                <div class="library-form-actions"
                                    style="justify-content:space-between; align-items:center; width: 100%; margin:0 0 0.85rem; flex-wrap:wrap; gap:0.75rem;">
                                    <label style="min-width:0;">Assign to Classes</label>
                                    <button type="submit" class="library-action-btn" id="update-assign"
                                        style="max-width:100%;">Update Assignment</button>
                                </div>
                                <div class="library-classes">


                                    {{-- Row 1: Preschool to Primary-6 --}}
                                    <div class="library-class-group">
                                        @foreach ($classes->whereIn('grade', ['Preschool', 'Primary-1', 'Primary-2', 'Primary-3', 'Primary-4', 'Primary-5', 'Primary-6']) as $class)
                                            <label class="library-class-option">
                                                <input type="checkbox" name="class_ids[]" value="{{ $class->id }}"
                                                    {{ $folder->classes->contains('id', $class->id) ? 'checked' : '' }}>
                                                @php(
    $__shortGrade = match ($class->grade) {
        'Preschool' => 'Pre',
        'Primary-1' => 'P-1',
        'Primary-2' => 'P-2',
        'Primary-3' => 'P-3',
        'Primary-4' => 'P-4',
        'Primary-5' => 'P-5',
        'Primary-6' => 'P-6',
        'Secondary-1' => 'S-1',
        'Secondary-2' => 'S-2',
        'Secondary-3' => 'S-3',
        'IGCSE O Level' => 'O Lvl',
        'Pre-IGCSE' => 'Pre-IGCSE',
        default => $class->grade
    }
)
                                                <span class="class-label-full">{{ $class->grade }}</span>
                                                <span class="class-label-short">{{ $__shortGrade }}</span>
                                            </label>
                                        @endforeach
                                    </div>

                                    {{-- Row 2: Secondary-1 to Secondary-3 --}}
                                    <div class="library-class-group">
                                        @foreach ($classes->whereIn('grade', ['Secondary-1', 'Secondary-2', 'Secondary-3']) as $class)
                                            <label class="library-class-option">
                                                <input type="checkbox" name="class_ids[]" value="{{ $class->id }}"
                                                    {{ $folder->classes->contains('id', $class->id) ? 'checked' : '' }}>
                                                @php(
    $__shortGrade = match ($class->grade) {
        'Preschool' => 'Pre',
        'Primary-1' => 'P-1',
        'Primary-2' => 'P-2',
        'Primary-3' => 'P-3',
        'Primary-4' => 'P-4',
        'Primary-5' => 'P-5',
        'Primary-6' => 'P-6',
        'Secondary-1' => 'S-1',
        'Secondary-2' => 'S-2',
        'Secondary-3' => 'S-3',
        'IGCSE O Level' => 'O Lvl',
        'Pre-IGCSE' => 'Pre-IGCSE',
        default => $class->grade
    }
)
                                                <span class="class-label-full">{{ $class->grade }}</span>
                                                <span class="class-label-short">{{ $__shortGrade }}</span>
                                            </label>
                                        @endforeach
                                    </div>

                                    {{-- Row 3: IGCSE --}}
                                    <div class="library-class-group">
                                        @foreach ($classes->whereIn('grade', ['Pre-IGCSE', 'IGCSE O Level']) as $class)
                                            <label class="library-class-option">
                                                <input type="checkbox" name="class_ids[]" value="{{ $class->id }}"
                                                    {{ $folder->classes->contains('id', $class->id) ? 'checked' : '' }}>
                                                @php(
    $__shortGrade = match ($class->grade) {
        'Preschool' => 'Pre',
        'Primary-1' => 'P-1',
        'Primary-2' => 'P-2',
        'Primary-3' => 'P-3',
        'Primary-4' => 'P-4',
        'Primary-5' => 'P-5',
        'Primary-6' => 'P-6',
        'Secondary-1' => 'S-1',
        'Secondary-2' => 'S-2',
        'Secondary-3' => 'S-3',
        'IGCSE O Level' => 'O Lvl',
        'Pre-IGCSE' => 'Pre-IGCSE',
        default => $class->grade
    }
)
                                                <span class="class-label-full">{{ $class->grade }}</span>
                                                <span class="class-label-short">{{ $__shortGrade }}</span>
                                            </label>
                                        @endforeach
                                    </div>

                                </div>
                                @error('class_ids', 'libraryAssign')
                                    <p class="library-form-error">{{ $message }}</p>
                                @enderror
                            </div>

                        </form>
                    @endif
                </section>

                <section class="library-panel">
                    <div class="library-panel-header">
                        <div>
                            <div style="display:flex; align-items:center; gap:0.5rem;">
                                <h2 class="library-panel-title">Books</h2>
                                <x-tooltip text="Upload files and manage the books in this folder." position="top"
                                    style="display:inline-flex;">
                                    <i class="ti ti-info-circle"
                                        style="color:var(--gsis-text-muted); font-size:1rem; cursor:help;"></i>
                                </x-tooltip>
                            </div>
                            <!-- <p class="library-panel-sub">Upload files and manage the books in this folder.</p> -->
                        </div>
                    </div>

                    <div style="display:flex; align-items:center; gap:0.5rem;">
                        <h3 class="library-section-title" style="margin:0;">Upload Book</h3>
                        <x-tooltip
                            text="Upload any supported file (small or large). Files are uploaded in chunks for reliable progress."
                            position="top" style="display:inline-flex;">
                            <i class="ti ti-info-circle"
                                style="color:var(--gsis-text-muted); font-size:1rem; cursor:help;"></i>
                        </x-tooltip>
                    </div>
                    <!-- <p class="library-panel-sub" style="margin-bottom:0.85rem;">Upload any supported file (small or large). Files are uploaded in chunks for reliable progress.</p> -->
                    <form class="library-chunk-upload-form"
                        data-chunk-url="{{ route('admin.library.folders.books.chunk', $folder) }}" data-no-page-loader>
                        @csrf
                        <div class="library-upload-grid">
                            <div class="library-form-field" style="margin:0;">
                                <label for="book_name_{{ $folder->id }}">Book Name</label>
                                <input type="text" id="book_name_{{ $folder->id }}" name="book_name"
                                    maxlength="250" placeholder="Enter book name" required>
                            </div>
                            <div class="library-form-field" style="margin:0;">
                                <label for="book_file_{{ $folder->id }}">File</label>
                                <x-file-picker id="book_file_{{ $folder->id }}" name="book" :required="true" />
                            </div>
                            <div class="library-form-actions" style="margin:0; justify-content:flex-start;">
                                <button type="submit" class="library-create-submit">Upload Book</button>
                            </div>
                        </div>
                        <p class="library-chunk-status library-empty-inline" style="margin-top:0.75rem; display:none;">
                        </p>
                    </form>

                    <hr class="library-divider">

                    <h3 class="library-section-title">Books in this Folder</h3>
                    @if ($errors->libraryBookUpdate->any())
                        <div
                            style="margin-bottom:0.85rem; padding:0.85rem 1rem; border-radius:0.75rem; border:1px solid #FECACA; background:#FEF2F2; color:#B91C1C; font-size:0.9rem;">
                            {{ $errors->libraryBookUpdate->first() }}
                        </div>
                    @endif
                    @include('components.admin.library.books-table')
                </section>
            </div>
        </div>

        <div id="bookViewerModal" class="library-viewer-modal" role="dialog" aria-modal="true"
            aria-labelledby="bookViewerTitle" aria-hidden="true">
            <div class="library-viewer-dialog">
                <div class="library-viewer-header">
                    <h3 class="library-viewer-title" id="bookViewerTitle">Book Viewer</h3>
                    <button type="button" class="library-viewer-close" id="bookViewerClose"
                        aria-label="Close book viewer">
                        <i class="ti ti-x" aria-hidden="true"></i>
                    </button>
                </div>
                <iframe id="bookViewerFrame" class="library-viewer-frame" src="" title="Book Viewer"></iframe>
            </div>
        </div>

        <div class="loading-modal" id="bookDeleteConfirmModal" aria-hidden="true">
            <div class="library-create-dialog" style="max-width:32rem;">
                <div class="library-modal-header">
                    <h3 class="library-modal-title" id="bookDeleteConfirmTitle" style="color:#B91C1C;">Delete File</h3>
                    <button type="button" class="library-modal-close" id="bookDeleteCancelBtn" aria-label="Close">
                        <i class="ti ti-x" aria-hidden="true"></i>
                    </button>
                </div>
                <p id="bookDeleteConfirmText" style="margin:0.5rem; color:var(--gsis-text-muted); font-size:0.92rem;">
                    Delete this file? This cannot be undone.</p>
                <div class="library-form-actions" style="margin:1rem;">
                    <button type="button" class="library-create-cancel" id="bookDeleteCancelBtn2"
                        data-book-delete-close="1">Cancel</button>
                    <button type="button" class="library-create-submit" id="bookDeleteConfirmBtn"
                        style="background:#DC2626; border-color:#DC2626;">Delete</button>
                </div>
            </div>
        </div>

        <x-loading-modal id="libraryUploadLoadingModal" title="Uploading File"
            text="Please wait while your file is being uploaded. Large files may take a few minutes." />
    </main>
@endsection

@section('scripts')
    <script src="{{ asset('js/admin/library-table.js') }}" defer></script>
    <script src="{{ asset('js/admin/library-folder-form.js') }}" defer></script>
    <script src="{{ asset('js/admin/library-book.js') }}" defer></script>
    <script src="{{ asset('js/admin/library-upload.js') }}" defer></script>
@endsection
