@extends('layouts.app')

@section('title', $folder->folder_name . ' - Library Management')

@section('styles')
    <link href="{{ asset('css/library.css') }}" rel="stylesheet">
    <style>

        /* Center the header (higher specificity so load order can't override it) */

        .library-admin-grid { display: grid; gap: 1.5rem; min-width: 0; }
        .library-panel { background: var(--gsis-surface); border: 1px solid var(--gsis-border); border-radius: 1rem; padding: 1.5rem; box-shadow: 0 10px 24px rgba(17,24,39,0.06); min-width: 0; }
        .library-panel-header { display:flex; align-items:flex-start; justify-content:space-between; gap:1rem; margin-bottom:1rem; flex-wrap:wrap; }
        .library-panel-title { font-family: var(--font-serif); font-size:1.35rem; font-weight:700; color:var(--gsis-primary); margin:0; }
        .library-panel-sub { margin:0.3rem 0 0; color:var(--gsis-text-muted); font-size:0.9rem; }
        .library-folder-meta { display:flex; gap:0.5rem; flex-wrap:wrap; margin-top:0.75rem; align-items: center; justify-content: center; }
        .library-pill { display:inline-flex; align-items:center; gap:0.35rem; padding:0.3rem 0.8rem; border-radius:9999px; background:#EEF2FA; color:var(--gsis-primary); font-size:0.78rem; font-weight:600; }
        .library-pill.accent { background: rgba(232,93,69,0.12); color: var(--gsis-accent); }
        .library-divider { border:0; border-top:1px solid var(--gsis-border); margin:1.25rem 0; }
        .library-section-title { font-size:0.95rem; font-weight:700; color:var(--gsis-primary); margin:0 0 0.85rem; }
        .library-form-grid { display:grid; grid-template-columns: 1fr auto; gap:0.85rem; align-items:end; }
        .library-upload-grid { display:grid; grid-template-columns: 1fr 1fr auto; gap:0.85rem; align-items:end; }
        .library-form-grid > *, .library-upload-grid > * { min-width: 0; }
        @media (max-width: 768px) { .library-form-grid, .library-upload-grid { grid-template-columns: 1fr; } }
        .library-classes { display:flex; flex-wrap:wrap; gap:0.65rem 1rem; }
        .library-class-option { display:inline-flex; align-items:center; gap:0.55rem; padding:0.55rem 0.85rem; border:1px solid var(--gsis-border); border-radius:0.75rem; background:#fff; color:var(--gsis-text); font-size:0.88rem; font-weight:500; cursor:pointer; }
        .library-class-option input { width:1rem; height:1rem; accent-color: var(--gsis-primary); }
        .library-books { list-style:none; margin:0; padding:0; display:grid; gap:0.6rem; }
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

        .library-book-item > i {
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
        .library-empty-inline { margin:0; color:var(--gsis-text-muted); font-size:0.9rem; }
        .library-alert { margin-bottom:1.5rem; padding:1rem 1.25rem; border-radius:0.85rem; border:1px solid #BBF7D0; background:#F0FDF4; color:#166534; font-weight:600; }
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
        @keyframes gradience-slide { 0% { background-position: 0% 50%; } 50% { background-position: 100% 50%; } 100% { background-position: 0% 50%; } }
        .gradience { background: linear-gradient(90deg, #243B82, #5B8DEF, #243B82) !important; background-size: 200% 100% !important; animation: gradience-slide 1.5s ease infinite; color: #fff !important; border-color: transparent !important; }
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
<main class="gsis-library-page gsis-bg-gradient">
    <div class="library-container">
        <header class="library-header">
            <nav class="library-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span aria-hidden="true">&gt;</span>
                <a href="{{ route('admin.library.index', ['type' => $folder->access_type]) }}">Admin Library</a>
                <span aria-hidden="true">&gt;</span>
                <span>{{ $folder->folder_name }}</span>
            </nav>
            <h1 class="library-title">{{ $folder->folder_name }}</h1>
            <p class="library-subtitle">Manage this folder's name, class assignments, and uploaded books.</p>
            <div class="library-folder-meta">
                <span class="library-pill"><i class="ti {{ $folder->isFree() ? 'ti-book' : 'ti-lock' }}" aria-hidden="true"></i>{{ $folder->isFree() ? 'Free Resources' : 'Advanced' }}</span>
                <span class="library-pill"><i class="ti ti-book-2" aria-hidden="true"></i>{{ $folder->books->count() }} {{ \Illuminate\Support\Str::plural('book', $folder->books->count()) }}</span>
                @if($folder->isAdvanced())
                    <span class="library-pill accent"><i class="ti ti-users" aria-hidden="true"></i>{{ $folder->classes->count() }} {{ \Illuminate\Support\Str::plural('class', $folder->classes->count()) }} assigned</span>
                @endif
            </div>
        </header>

        <div class="library-admin-grid">
            <section class="library-panel">
                <div class="library-panel-header">
                    <div>
                        <div style="display:flex; align-items:center; gap:0.5rem;">
                            <h2 class="library-panel-title">Folder Settings</h2>
                            <x-tooltip :text="$folder->isAdvanced() ? 'Rename this folder and control which classes can access it.' : 'Rename this free resource folder.'" position="top" style="display:inline-flex;">
                                <i class="ti ti-info-circle" style="color:var(--gsis-text-muted); font-size:1rem; cursor:help;"></i>
                            </x-tooltip>
                        </div>
                        <!-- <p class="library-panel-sub">{{ $folder->isAdvanced() ? 'Rename this folder and control which classes can access it.' : 'Rename this free resource folder.' }}</p> -->
                    </div>
                </div>

                <h3 class="library-section-title">Folder Name</h3>
                @php $folderRenameHasError = $errors->libraryFolderUpdate->has('folder_name'); @endphp
                <div id="folder-rename-wrap" style="margin-bottom:1.25rem;">
                    <div id="folder-rename-display" style="display:{{ $folderRenameHasError ? 'none' : 'flex' }}; align-items:center; gap:0.75rem; flex-wrap:wrap;">
                        <span style="font-weight:600; color:var(--gsis-text);">{{ $folder->folder_name }}</span>
                        <button type="button" class="library-action-btn" id="folder-rename-toggle" style="padding:0.45rem 0.85rem; font-size:0.82rem; gap: 0.5rem;">
                            <i class="ti ti-pencil"></i> 
                            <span>Rename</span>
                        </button>
                    </div>
                    <form id="folder-rename-form" action="{{ route('admin.library.folders.update', $folder) }}" method="POST" style="display:{{ $folderRenameHasError ? 'block' : 'none' }}; margin:0;">
                        @csrf
                        @method('PUT')
                        <div class="library-form-grid">
                            <div class="library-form-field" style="margin:0;">
                                <label for="folder_name_{{ $folder->id }}">Rename Folder</label>
                                <input type="text" id="folder_name_{{ $folder->id }}" name="folder_name" value="{{ old('folder_name', $folder->folder_name) }}" maxlength="250" required>
                                @error('folder_name', 'libraryFolderUpdate')
                                    <p class="library-form-error">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="library-form-actions" style="margin:0; justify-content:flex-start;">
                                <button type="submit" class="library-action-btn" id="save-btn">Save Name</button>
                                <button type="button" class="library-action-btn" id="folder-rename-cancel">Cancel</button>
                            </div>
                        </div>
                    </form>
                </div>


                @if($folder->isAdvanced())
                <hr class="library-divider">

                <h3 class="library-section-title">Class Assignment</h3>
                <form action="{{ route('admin.library.folders.assign', $folder) }}" method="POST">
                    @csrf
                    <div class="library-form-field">
                        
                        <div class="library-form-actions" style="justify-content:space-between; align-items:center; width: 100%; margin:0 0 0.85rem;">
                            <label>Assign to Classes</label>
                            <button type="submit" class="library-action-btn" id="update-assign">Update Assignment</button>
                        </div>
                        <div class="library-classes">

                            {{-- Row 1: Preschool to Primary-6 --}}
                            <div class="library-class-group">
                                @foreach ($classes->whereIn('grade', [
                                    'Preschool',
                                    'Primary-1',
                                    'Primary-2',
                                    'Primary-3',
                                    'Primary-4',
                                    'Primary-5',
                                    'Primary-6'
                                ]) as $class)
                                    <label class="library-class-option">
                                        <input
                                            type="checkbox"
                                            name="class_ids[]"
                                            value="{{ $class->id }}"
                                            {{ $folder->classes->contains('id', $class->id) ? 'checked' : '' }}
                                        >
                                        <span>{{ $class->grade }}</span>
                                    </label>
                                @endforeach
                            </div>

                            {{-- Row 2: Secondary-1 to Secondary-3 --}}
                            <div class="library-class-group">
                                @foreach ($classes->whereIn('grade', [
                                    'Secondary-1',
                                    'Secondary-2',
                                    'Secondary-3'
                                ]) as $class)
                                    <label class="library-class-option">
                                        <input
                                            type="checkbox"
                                            name="class_ids[]"
                                            value="{{ $class->id }}"
                                            {{ $folder->classes->contains('id', $class->id) ? 'checked' : '' }}
                                        >
                                        <span>{{ $class->grade }}</span>
                                    </label>
                                @endforeach
                            </div>

                            {{-- Row 3: IGCSE --}}
                            <div class="library-class-group">
                                @foreach ($classes->whereIn('grade', [
                                    'Pre-IGCSE',
                                    'IGCSE O Level'
                                ]) as $class)
                                    <label class="library-class-option">
                                        <input
                                            type="checkbox"
                                            name="class_ids[]"
                                            value="{{ $class->id }}"
                                            {{ $folder->classes->contains('id', $class->id) ? 'checked' : '' }}
                                        >
                                        <span>{{ $class->grade }}</span>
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
                            <x-tooltip text="Upload files and manage the books in this folder." position="top" style="display:inline-flex;">
                                <i class="ti ti-info-circle" style="color:var(--gsis-text-muted); font-size:1rem; cursor:help;"></i>
                            </x-tooltip>
                        </div>
                        <!-- <p class="library-panel-sub">Upload files and manage the books in this folder.</p> -->
                    </div>
                </div>

                <div style="display:flex; align-items:center; gap:0.5rem;">
                    <h3 class="library-section-title" style="margin:0;">Upload Book</h3>
                    <x-tooltip text="Upload any supported file (small or large). Files are uploaded in chunks for reliable progress." position="top" style="display:inline-flex;">
                        <i class="ti ti-info-circle" style="color:var(--gsis-text-muted); font-size:1rem; cursor:help;"></i>
                    </x-tooltip>
                </div>
                <!-- <p class="library-panel-sub" style="margin-bottom:0.85rem;">Upload any supported file (small or large). Files are uploaded in chunks for reliable progress.</p> -->
                <form class="library-chunk-upload-form" data-chunk-url="{{ route('admin.library.folders.books.chunk', $folder) }}">
                    @csrf
                    <div class="library-upload-grid">
                        <div class="library-form-field" style="margin:0;">
                            <label for="book_name_{{ $folder->id }}">Book Name</label>
                            <input type="text" id="book_name_{{ $folder->id }}" name="book_name" maxlength="250" placeholder="Enter book name" required>
                        </div>
                        <div class="library-form-field" style="margin:0;">
                            <label for="book_file_{{ $folder->id }}">File</label>
                            <x-file-picker id="book_file_{{ $folder->id }}" name="book" :required="true" />
                        </div>
                        <div class="library-form-actions" style="margin:0; justify-content:flex-start;">
                            <button type="submit" class="library-create-submit">Upload Book</button>
                        </div>
                    </div>
                    <p class="library-chunk-status library-empty-inline" style="margin-top:0.75rem; display:none;"></p>
                </form>

                <hr class="library-divider">

                <h3 class="library-section-title">Books in this Folder</h3>
                @if ($errors->libraryBookUpdate->any())
                    <div style="margin-bottom:0.85rem; padding:0.85rem 1rem; border-radius:0.75rem; border:1px solid #FECACA; background:#FEF2F2; color:#B91C1C; font-size:0.9rem;">
                        {{ $errors->libraryBookUpdate->first() }}
                    </div>
                @endif
                @if ($books->isNotEmpty())
                    <div id="library-table" class="library-list gsis-card-shadow" style="max-width:none;">
                        <div class="library-row library-row-head library-row--5cols" aria-hidden="true">
                            <span class="library-col-no">No.</span>
                            <span class="library-col-name">
                                <x-sort-link label="Book Name" sort-key="book_name" :sort="$sort" :direction="$direction" :href-base="route('admin.library.folders.show', $folder)" />
                            </span>
                            <span class="library-col-type">File Type</span>
                            <span class="library-col-size">File Size</span>
                            <span class="library-col-date">
                                <x-sort-link label="Created At" sort-key="created_at" :sort="$sort" :direction="$direction" :href-base="route('admin.library.folders.show', $folder)" />
                            </span>
                            <span class="library-col-action">Action</span>
                        </div>

                        @foreach ($books as $book)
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
                            <div class="library-row library-row--5cols js-book-row">
                                <span class="library-col-no">{{ ($books->firstItem() ?? 0) + $loop->index }}</span>
                                <span class="library-col-name">
                                    <i class="ti {{ $icon }}" aria-hidden="true"></i>
                                    <span class="js-book-name-display" style="display:inline-flex; min-width:0; max-width:100%;">
                                        <x-tooltip :text="$book->book_name" position="top" style="display:inline-block; min-width:0; max-width:100%;"><span class="library-file-name font-medium">{{ $book->book_name }}</span></x-tooltip>
                                    </span>
                                    <form class="js-book-name-edit" action="{{ route('admin.library.folders.books.update', [$folder, $book]) }}" method="POST" style="display:none; align-items:center; gap:0.5rem; flex:1; min-width:0; margin:0;">
                                        @csrf
                                        @method('PUT')
                                        <input type="text" name="book_name" value="{{ $book->book_name }}" maxlength="250" required style="flex:1; min-width:0; padding:0.15rem 0.35rem; border:1px solid var(--gsis-border); border-radius:0.5rem; font:inherit; color:var(--gsis-text);">
                                        <button type="submit" class="library-action-btn" style="padding:0.45rem 0.85rem; font-size:0.75rem; white-space:nowrap;">Save</button>
                                        <button type="button" class="library-action-btn js-book-edit-cancel" style="padding:0.45rem 0.85rem; font-size:0.75rem; white-space:nowrap;">Cancel</button>
                                    </form>
                                </span>
                                <span class="library-col-size whitespace-nowrap">
                                    {{ $fileTypeLabel }}
                                </span>
                                <span class="library-col-size">{{ $formatSize($book->file_size ?? null) }}</span>
                                <span class="library-col-date">{{ optional($book->created_at)->format('M d, Y') ?? '-' }}</span>
                                <span class="library-col-action">
                                    <div style="display:flex; gap:0.5rem; align-items:center; justify-content:center; flex-wrap:wrap;">
                                        <button type="button" class="library-action-btn js-book-edit-toggle" style="padding:0.45rem 0.85rem; font-size:0.82rem;"><i class="ti ti-pencil"></i></button>
                                        <form action="{{ route('admin.library.folders.books.destroy', [$folder, $book]) }}" method="POST" class="js-book-delete-form" style="margin:0;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="library-action-btn library-delete-btn" style="padding:0.45rem 0.85rem; font-size:0.82rem; border-color:#FCA5A5; color:#DC2626;"><i class="ti ti-trash"></i></button>
                                        </form>
                                    </div>
                                </span>
                            </div>
                        @endforeach

                        @if ($books->hasPages())
                            <div class="library-pagination">
                                {{ $books->links() }}
                            </div>
                        @endif
                    </div>
                @else
                    <p class="library-empty-inline">No books uploaded yet.</p>
                @endif            </section>
        </div>
    </div>

    <div class="library-modal" id="bookDeleteConfirmModal" aria-hidden="true">
        <div class="library-modal-overlay" data-book-delete-close="1"></div>
        <div class="library-modal-dialog gsis-card-shadow" role="dialog" aria-modal="true" aria-labelledby="bookDeleteConfirmTitle" style="max-width:32rem;">
            <div class="library-modal-header" style="align-items:flex-start;">
                <div>
                    <h2 id="bookDeleteConfirmTitle" class="library-modal-title" style="margin:0; font-family:var(--font-serif); color:#B91C1C;">Delete File</h2>
                    <p id="bookDeleteConfirmText" style="margin:0.5rem 0 0; color:var(--gsis-text-muted); font-size:0.92rem;">Delete this file? This cannot be undone.</p>
                </div>
            </div>
            <div style="display:flex; justify-content:flex-end; gap:0.75rem; margin-top:1rem;">
                <button type="button" class="library-cancel-btn" id="bookDeleteCancelBtn">Cancel</button>
                <button type="button" class="library-primary-btn" id="bookDeleteConfirmBtn" style="background:#DC2626;">Delete</button>
            </div>
        </div>
    </div>

    <x-loading-modal
        id="libraryUploadLoadingModal"
        title="Uploading File"
        text="Please wait while your file is being uploaded. Large files may take a few minutes."
    />
    <x-loading-modal
        id="folderDeleteLoadingModal"
        title="Deleting a Folder"
        text="Please wait while your folder is being deleted."
    />
</main>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const updateAssignBtn = document.getElementById('update-assign');
    document.querySelectorAll('.library-class-option input[type="checkbox"]').forEach(function (checkbox) {
        checkbox.addEventListener('change', function () {
            if (updateAssignBtn) updateAssignBtn.classList.add('gradience');
        });
    });

    const renameInput = document.getElementById('folder_name_{{ $folder->id }}');
    const saveBtn = document.getElementById('save-btn');
    if (renameInput && saveBtn) {
        renameInput.addEventListener('input', function () {
            saveBtn.classList.add('gradience');
        });
    }
    const folderRenameToggle = document.getElementById('folder-rename-toggle');
    const folderRenameCancel = document.getElementById('folder-rename-cancel');
    const folderRenameDisplay = document.getElementById('folder-rename-display');
    const folderRenameForm = document.getElementById('folder-rename-form');
    function openFolderRename() {
        if (folderRenameDisplay) folderRenameDisplay.style.display = 'none';
        if (folderRenameForm) folderRenameForm.style.display = 'block';
        if (renameInput) { renameInput.focus(); renameInput.select(); }
    }
    function closeFolderRename() {
        if (folderRenameForm) folderRenameForm.style.display = 'none';
        if (folderRenameDisplay) folderRenameDisplay.style.display = 'flex';
    }
    if (folderRenameToggle) folderRenameToggle.addEventListener('click', openFolderRename);
    if (folderRenameCancel) folderRenameCancel.addEventListener('click', closeFolderRename);
    document.querySelectorAll('.js-book-edit-toggle').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const row = btn.closest('.js-book-row');
            if (!row) return;
            const display = row.querySelector('.js-book-name-display');
            const form = row.querySelector('.js-book-name-edit');
            if (!display || !form) return;
            const isOpen = form.style.display !== 'none';
            form.style.display = isOpen ? 'none' : 'inline-flex';
            display.style.display = isOpen ? 'inline-flex' : 'none';
            btn.innerHTML = isOpen ? '<i class="ti ti-pencil"></i>' : '<i class="ti ti-x"></i>';
            if (!isOpen) {
                const input = form.querySelector('input[name="book_name"]');
                if (input) { input.focus(); input.select(); }
            }
        });
    });

    document.querySelectorAll('.js-book-edit-cancel').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const row = btn.closest('.js-book-row');
            if (!row) return;
            const display = row.querySelector('.js-book-name-display');
            const form = row.querySelector('.js-book-name-edit');
            const toggle = row.querySelector('.js-book-edit-toggle');
            if (form) form.style.display = 'none';
            if (display) display.style.display = 'inline-flex';
            if (toggle) toggle.innerHTML = '<i class="ti ti-pencil"></i>';
        });
    });
    function showDeleteModal(text) {
        if (!deleteModal) return;
        deleteModalText.textContent = text || 'Please wait while the file is being deleted.';
        deleteModal.classList.add('is-open');
        deleteModal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }

    function hideDeleteModal() {
        if (!deleteModal) return;
        deleteModal.classList.remove('is-open');
        deleteModal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    const bookDeleteConfirmModal = document.getElementById('bookDeleteConfirmModal');
    const bookDeleteConfirmText = document.getElementById('bookDeleteConfirmText');
    const bookDeleteConfirmBtn = document.getElementById('bookDeleteConfirmBtn');
    const bookDeleteCancelBtn = document.getElementById('bookDeleteCancelBtn');
    let pendingDeleteBookForm = null;

    function openBookDeleteConfirm(form, name) {
        pendingDeleteBookForm = form;
        if (bookDeleteConfirmText) {
            bookDeleteConfirmText.textContent = name
                ? 'Delete "' + name + '"? This cannot be undone.'
                : 'Delete this file? This cannot be undone.';
        }
        if (!bookDeleteConfirmModal) return;
        bookDeleteConfirmModal.classList.add('is-open');
        bookDeleteConfirmModal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }

    function closeBookDeleteConfirm() {
        pendingDeleteBookForm = null;
        if (!bookDeleteConfirmModal) return;
        bookDeleteConfirmModal.classList.remove('is-open');
        bookDeleteConfirmModal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    if (bookDeleteCancelBtn) bookDeleteCancelBtn.addEventListener('click', closeBookDeleteConfirm);
    if (bookDeleteConfirmModal) {
        bookDeleteConfirmModal.querySelectorAll('[data-book-delete-close="1"]').forEach(function (el) {
            el.addEventListener('click', closeBookDeleteConfirm);
        });
    }
    if (bookDeleteConfirmBtn) {
        bookDeleteConfirmBtn.addEventListener('click', function () {
            if (!pendingDeleteBookForm) return;
            const form = pendingDeleteBookForm;
            pendingDeleteBookForm = null;
            closeBookDeleteConfirm();
            showDeleteModal('Please wait while the file is being deleted.');
            form.submit();
        });
    }

    document.querySelectorAll('.js-book-delete-form').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            const row = form.closest('.library-row');
            const nameEl = row ? row.querySelector('.library-file-name') : null;
            openBookDeleteConfirm(form, nameEl ? nameEl.textContent.trim() : '');
        });
    });

    document.querySelectorAll('.library-chunk-upload-form').forEach(function (form) {
        form.addEventListener('submit', async function (e) {
            e.preventDefault();
            if (!form.checkValidity()) return;

            const fileInput = form.querySelector('input[type="file"]');
            const nameInput = form.querySelector('input[name="book_name"]');
            const statusEl = form.querySelector('.library-chunk-status');
            const submitBtn = form.querySelector('button[type="submit"]');
            const file = fileInput.files[0];
            const bookName = nameInput.value.trim();
            const chunkUrl = form.dataset.chunkUrl;
            const csrf = form.querySelector('input[name="_token"]').value;

            if (!file || !bookName) return;

            const extension = (file.name.split('.').pop() || '').toLowerCase();
            const blockedExtensions = ['php', 'phtml', 'phar', 'php3', 'php4', 'php5', 'phps', 'cgi', 'pl', 'asp', 'aspx', 'jsp', 'exe', 'sh', 'bat', 'cmd', 'com'];

            if (!extension || blockedExtensions.includes(extension)) {
                statusEl.style.display = 'block';
                statusEl.style.color = '#DC2626';
                statusEl.textContent = 'This file type is not allowed.';
                return;
            }

            const chunkSize = 5 * 1024 * 1024;
            const totalChunks = Math.ceil(file.size / chunkSize);
            const uploadId = 'up_' + Date.now() + '_' + Math.random().toString(36).slice(2, 10);

            submitBtn.disabled = true;
            statusEl.style.display = 'block';
            statusEl.style.color = 'var(--gsis-text-muted)';
            statusEl.textContent = 'Starting upload...';
            showUploadModal('Uploading large file: 0% (0/' + totalChunks + ' chunks)');

            try {
                for (let chunkIndex = 0; chunkIndex < totalChunks; chunkIndex++) {
                    const start = chunkIndex * chunkSize;
                    const end = Math.min(start + chunkSize, file.size);
                    const chunk = file.slice(start, end);

                    const fd = new FormData();
                    fd.append('_token', csrf);
                    fd.append('book_name', bookName);
                    fd.append('upload_id', uploadId);
                    fd.append('chunk_index', String(chunkIndex));
                    fd.append('total_chunks', String(totalChunks));
                    fd.append('original_name', file.name);
                    fd.append('chunk', chunk, file.name + '.part');

                    const res = await fetch(chunkUrl, {
                        method: 'POST',
                        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                        body: fd,
                        credentials: 'same-origin'
                    });

                    let data = {};
                    try { data = await res.json(); } catch (_) {}

                    if (!res.ok || !data.ok) {
                        throw new Error(data.message || 'Upload failed at chunk ' + (chunkIndex + 1) + '.');
                    }

                    const percent = Math.round(((chunkIndex + 1) / totalChunks) * 100);
                    const msg = 'Uploading large file: ' + percent + '% (' + (chunkIndex + 1) + '/' + totalChunks + ' chunks)';
                    modalText.textContent = msg;
                    statusEl.textContent = msg;

                    if (data.completed) {
                        modalText.textContent = 'Upload complete. Refreshing...';
                        statusEl.style.color = '#166534';
                        statusEl.textContent = 'Upload complete. Refreshing...';
                        window.location.reload();
                        return;
                    }
                }

                throw new Error('Upload did not complete. Please try again.');
            } catch (err) {
                hideUploadModal();
                submitBtn.disabled = false;
                statusEl.style.display = 'block';
                statusEl.style.color = '#DC2626';
                statusEl.textContent = err.message || 'Large upload failed. Please try again.';
            }
        });
    });
});
</script>
@endsection
