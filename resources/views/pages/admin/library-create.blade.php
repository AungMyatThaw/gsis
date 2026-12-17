@extends('layouts.app')

@section('title', 'Create Library Folder')

@section('styles')
    <link href="{{ asset('css/library.css') }}" rel="stylesheet">
    <style>
        .library-panel { background: var(--gsis-surface); border: 1px solid var(--gsis-border); border-radius: 1rem; padding: 1.5rem; box-shadow: 0 10px 24px rgba(17,24,39,0.06); max-width: 720px; }
        .library-panel-title { font-family: var(--font-serif); font-size:1.35rem; font-weight:700; color:var(--gsis-primary); margin:0; }
        .library-panel-sub { margin:0.3rem 0 0; color:var(--gsis-text-muted); font-size:0.9rem; }
    </style>
@endsection

@section('content')
<main class="gsis-library-page gsis-bg-gradient flex items-center justify-center">
    <div class="library-container">
        <header class="library-header">
            <nav class="library-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span aria-hidden="true">&gt;</span>
                <a href="{{ route('admin.library.index') }}">Admin Library</a>
                <span aria-hidden="true">&gt;</span>
                <span>Create Folder</span>
            </nav>
            <h1 class="library-title">Create Library Folder</h1>
            <p class="library-subtitle">Add a new folder. After creating it, you can assign classes and upload books.</p>
        </header>

        <section class="library-panel">
            <div style="margin-bottom:1.25rem;">
                <h2 class="library-panel-title">Folder Details</h2>
                <p class="library-panel-sub">Choose a clear folder name for students and admins.</p>
            </div>

            <form id="createLibraryFolderForm" action="{{ route('admin.library.folders.store') }}" method="POST">
                @csrf
                <div class="library-form-field">
                    <label for="folder_name">Folder Name</label>
                    <input type="text" id="folder_name" name="folder_name" value="{{ old('folder_name') }}" maxlength="250" placeholder="e.g. Grade 5 Reading" required>
                    @error('folder_name', 'libraryFolder')
                        <p class="library-form-error">{{ $message }}</p>
                    @enderror
                </div>
                <div class="library-form-actions" style="justify-content:flex-start;">
                    <a href="{{ route('admin.library.index') }}" class="library-create-cancel" style="text-decoration:none;">Cancel</a>
                    <button type="submit" class="library-create-submit" id="createLibraryFolderSubmit">Create Folder</button>
                </div>
            </form>
        </section>
    </div>

    <x-library-loading-modal
        id="libraryCreateFolderLoadingModal"
        title="Creating Folder"
        text="Please wait while the folder is being created."
    />
</main>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('createLibraryFolderForm');
    const modal = document.getElementById('libraryCreateFolderLoadingModal');
    const submitBtn = document.getElementById('createLibraryFolderSubmit');
    if (!form || !modal || !submitBtn) return;

    form.addEventListener('submit', function () {
        if (!form.checkValidity()) return;
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
        submitBtn.disabled = true;
        submitBtn.textContent = 'Creating...';
    });
});
</script>
@endsection
