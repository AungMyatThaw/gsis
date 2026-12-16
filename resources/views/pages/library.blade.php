@extends('layouts.app')

@section('title', 'Library')

@section('styles')
    <link href="{{ asset('css/library.css') }}" rel="stylesheet">
@endsection

@section('content')
<main class="gsis-library-page gsis-bg-gradient">
    <div class="library-container">
        <header class="library-header">
            <nav class="library-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span aria-hidden="true">&gt;</span>
                <span>Library</span>
            </nav>
            <h1 class="library-title">Library</h1>
            <p class="library-subtitle">Select a folder and verify student access to read assigned books.</p>
        </header>

        @if (session('library_error'))
            <div class="library-empty gsis-card-shadow" style="max-width:none; margin-bottom:1.5rem; padding:1rem 1.25rem; text-align:left;">
                <p style="margin:0; color:#B91C1C; font-weight:600;">{{ session('library_error') }}</p>
            </div>
        @endif

        <div class="library-grid">
            @forelse ($folders as $folder)
                <article class="library-card gsis-card-shadow">
                    <div class="library-preview-btn" style="cursor:default;">
                        <div class="library-pdf-placeholder">
                            <i class="ti ti-folder" aria-hidden="true" style="font-size:3rem;"></i>
                            <span>{{ $folder->books_count }} book(s)</span>
                        </div>
                    </div>
                    <p class="library-card-title" style="margin-bottom:1rem;">{{ $folder->folder_name }}</p>
                    <button
                        type="button"
                        class="btn-library-view"
                        data-library-folder-id="{{ $folder->id }}"
                        data-library-folder-name="{{ $folder->folder_name }}"
                        data-library-access-url="{{ route('library.access', $folder) }}"
                        onclick="openLibraryAccessModal(this)"
                    >
                        Open Folder
                    </button>
                </article>
            @empty
                <div class="library-empty gsis-card-shadow">
                    <h2>No library folders</h2>
                    <p>Library folders will appear here.</p>
                </div>
            @endforelse
        </div>

        <div id="libraryAccessModal" class="library-create-modal" role="dialog" aria-modal="true" aria-labelledby="libraryAccessTitle" onclick="if (event.target === this) closeLibraryAccessModal()">
            <div class="library-create-dialog">
                <div class="library-modal-header">
                    <h3 class="library-modal-title" id="libraryAccessTitle">Student Access</h3>
                    <button type="button" class="library-modal-close" onclick="closeLibraryAccessModal()" aria-label="Close">
                        <i class="ti ti-x" aria-hidden="true"></i>
                    </button>
                </div>
                <form id="libraryAccessForm" class="library-create-form">
                    @csrf
                    <p id="libraryAccessFolderName" style="margin:0; color:var(--gsis-text-muted); font-size:0.9rem;"></p>
                    <div class="library-form-field">
                        <label for="library_student_name">Student Name</label>
                        <input type="text" id="library_student_name" name="name" required maxlength="250">
                    </div>
                    <div class="library-form-field">
                        <label for="library_student_password">Password</label>
                        <input type="password" id="library_student_password" name="password" required maxlength="255">
                    </div>
                    <p id="libraryAccessError" class="library-form-error" style="display:none;"></p>
                    <div class="library-form-actions">
                        <button type="button" class="library-create-cancel" onclick="closeLibraryAccessModal()">Cancel</button>
                        <button type="submit" class="library-create-submit">Verify & Open</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>
@endsection

@section('scripts')
<script>
let libraryAccessUrl = '';
function openLibraryAccessModal(btn) {
    libraryAccessUrl = btn.dataset.libraryAccessUrl;
    document.getElementById('libraryAccessFolderName').textContent = 'Folder: ' + (btn.dataset.libraryFolderName || '');
    document.getElementById('libraryAccessError').style.display = 'none';
    document.getElementById('libraryAccessForm').reset();
    document.getElementById('libraryAccessModal').classList.add('is-open');
    document.body.style.overflow = 'hidden';
}
function closeLibraryAccessModal() {
    document.getElementById('libraryAccessModal').classList.remove('is-open');
    document.body.style.overflow = '';
}
document.getElementById('libraryAccessForm').addEventListener('submit', async function (e) {
    e.preventDefault();
    const errorEl = document.getElementById('libraryAccessError');
    errorEl.style.display = 'none';
    const formData = new FormData(this);
    try {
        const res = await fetch(libraryAccessUrl, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': formData.get('_token'),
                'Accept': 'application/json'
            },
            body: formData
        });
        const data = await res.json();
        if (!res.ok || !data.ok) {
            errorEl.textContent = data.message || 'Access denied.';
            errorEl.style.display = 'block';
            return;
        }
        window.location.href = data.redirect;
    } catch (err) {
        errorEl.textContent = 'Unable to verify access. Please try again.';
        errorEl.style.display = 'block';
    }
});
document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') closeLibraryAccessModal();
});
</script>
@endsection
