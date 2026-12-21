@extends('layouts.app')

@section('title', 'Admin Library')

@section('styles')
    <link href="{{ asset('css/library.css') }}" rel="stylesheet">
    <style>
        .library-tabs { display:flex; gap:0.75rem;  flex-wrap:wrap; margin: 0 auto 1.5rem; }
        .library-tab { display:inline-flex; align-items:center; gap:0.5rem; padding:0.5rem 0.75rem; border-radius:9999px; border:1px solid var(--gsis-border); background:#fff; color:var(--gsis-text); text-decoration:none; font-weight:600; font-size:0.92rem; }
        .library-tab.is-active { background:var(--gsis-primary); color:#fff; border-color:var(--gsis-primary); }
        .library-admin-grid { display: grid; gap: 1.5rem; }
        .library-panel { background: var(--gsis-surface); border: 1px solid var(--gsis-border); border-radius: 1rem; padding: 1.5rem; box-shadow: 0 10px 24px rgba(17,24,39,0.06); }
        .library-panel-header { display:flex; align-items:flex-start; justify-content:space-between; gap:1rem; margin-bottom:1rem; flex-wrap:wrap; }
        .library-panel-title { font-family: var(--font-serif); font-size:1.35rem; font-weight:700; color:var(--gsis-primary); margin:0; }
        .library-panel-sub { margin:0.3rem 0 0; color:var(--gsis-text-muted); font-size:0.9rem; }
        .library-folder-meta { display:flex; gap:0.5rem; flex-wrap:wrap; margin-top:0.75rem; }
        .library-pill { display:inline-flex; align-items:center; gap:0.35rem; padding:0.3rem 0.8rem; border-radius:9999px; background:#EEF2FA; color:var(--gsis-primary); font-size:0.78rem; font-weight:600; }
        .library-pill.accent { background: rgba(232,93,69,0.12); color: var(--gsis-accent); }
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
            <p class="library-subtitle">Manage Free Resources and Advanced library folders separately.</p>
        </header>

        <div class="library-admin-toolbar" style="display:flex; align-items:center; justify-content:space-between; gap:1rem; flex-wrap:wrap; margin-bottom:1.5rem;">
            <div style="display:flex; gap:0.75rem; flex-wrap:wrap;">
                <a href="{{ route('admin.library.index', ['type' => 'free']) }}" class="library-tab {{ ($activeType ?? 'advanced') === 'free' ? 'is-active' : '' }}" style="text-decoration:none;">
                    <i class="ti ti-book" aria-hidden="true"></i><span>Free Resources</span>
                </a>
                <a href="{{ route('admin.library.index', ['type' => 'advanced']) }}" class="library-tab {{ ($activeType ?? 'advanced') === 'advanced' ? 'is-active' : '' }}" style="text-decoration:none;">
                    <i class="ti ti-lock" aria-hidden="true"></i><span>Advanced</span>
                </a>
            </div>
            <div>
                <a href="{{ route('admin.library.folders.create', ['type' => $activeType ?? 'advanced']) }}" class="library-tab" style="text-decoration:none;">
                    <i class="ti ti-folder-plus" aria-hidden="true"></i>
                    <span>Create Folder</span>
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="library-alert">{{ session('success') }}</div>
        @endif
        @if ($errors->libraryFolderDelete->any())
            <div class="library-alert" style="border-color:#FECACA; background:#FEF2F2; color:#B91C1C;">
                {{ $errors->libraryFolderDelete->first() }}
            </div>
        @endif

        <div id="library-table" class="library-list gsis-card-shadow" style="margin-top:1.25rem;">
            @if ($folders->isNotEmpty())
                <div class="library-row library-row-head library-row--5cols" aria-hidden="true">
                    <span class="library-col-no">No.</span>
                    <span class="library-col-name">
                        <x-sort-link label="Folder" sort-key="folder_name" :sort="$sort" :direction="$direction" :href-base="route('admin.library.index', ['type' => $activeType ?? 'advanced'])" />
                    </span>
                    <span class="library-col-size">Books</span>
                    <span class="library-col-size">Classes</span>
                    <span class="library-col-date">
                        <x-sort-link label="Created" sort-key="created_at" :sort="$sort" :direction="$direction" :href-base="route('admin.library.index', ['type' => $activeType ?? 'advanced'])" />
                    </span>
                    <span class="library-col-action"></span>
                </div>
            @endif

            @forelse ($folders as $folder)
                <div class="library-row library-row--5cols">
                    <span class="library-col-no">{{ ($folders->firstItem() ?? 0) + $loop->index }}</span>
                    <span class="library-col-name">
                        <i class="ti ti-folder" aria-hidden="true"></i>
                        <x-tooltip :text="$folder->folder_name" position="top" style="display:inline-block; min-width:0; max-width:100%;">
                            <span class="library-file-name">{{ $folder->folder_name }}</span>
                        </x-tooltip>
                    </span>
                    <span class="library-col-size">{{ $folder->books_count }} {{ \Illuminate\Support\Str::plural('book', $folder->books_count) }}</span>
                    <span class="library-col-size">{{ $folder->classes_count }} {{ \Illuminate\Support\Str::plural('class', $folder->classes_count) }}</span>
                    <span class="library-col-date">{{ optional($folder->created_at)->format('M d, Y') ?? '-' }}</span>
                    <span class="library-col-action">
                        <div style="display:flex; gap:0.5rem; justify-content:center; align-items:center; flex-wrap:wrap;">
                            <a class="library-action-btn" href="{{ route('admin.library.folders.show', $folder) }}" style="text-decoration:none;" title="Manage"><i class="ti ti-settings"></i></a>
                            <button
                                type="button"
                                class="library-action-btn library-action-btn--danger js-folder-delete-btn"
                                data-folder-name="{{ $folder->folder_name }}"
                                data-delete-url="{{ route('admin.library.folders.destroy', $folder) }}"
                                title="Delete folder"
                            ><i class="ti ti-trash"></i></button>
                        </div>
                    </span>
                </div>
            @empty
                <div class="library-empty">
                    <h2>No folders yet</h2>
                    <p>Create your first library folder to get started.</p>
                </div>
            @endforelse

            @if ($folders->hasPages())
                <div class="library-pagination">
                    {{ $folders->links() }}
                </div>
            @endif
        </div>
    </div>

    <x-loading-modal id="folderDeleteLoadingModal" title="Deleting Folder" text="Please wait while the folder and its books are being deleted." />

    <div id="folderDeleteModal" class="loading-modal" aria-hidden="true">
        <div class="library-create-dialog" style="max-width:520px;">
            <div class="library-modal-header">
                <h3 class="library-modal-title">Delete Folder</h3>
                <button type="button" class="library-modal-close" id="folderDeleteModalClose" aria-label="Close">
                    <i class="ti ti-x" aria-hidden="true"></i>
                </button>
            </div>
            <form id="folderDeleteForm" method="POST" class="library-create-form">
                @csrf
                @method('DELETE')
                <p style="margin:0; color:var(--gsis-text-muted); font-size:0.92rem;">
                    This will permanently delete the folder and all books inside it. Type the exact folder name to confirm:
                </p>
                <p style="margin:0; font-weight:700; color:var(--gsis-text);" id="folderDeleteName"></p>
                <div class="library-form-field">
                    <label for="confirm_folder_name">Folder Name</label>
                    <input type="text" id="confirm_folder_name" name="confirm_folder_name" autocomplete="off" required>
                    <p class="library-form-error" id="folderDeleteMatchError" style="display:none;">Folder name does not match.</p>
                    @error('confirm_folder_name', 'libraryFolderDelete')
                        <p class="library-form-error">{{ $message }}</p>
                    @enderror
                </div>
                <div class="library-form-actions">
                    <button type="button" class="library-create-cancel" id="folderDeleteCancel">Cancel</button>
                    <button type="submit" class="library-create-submit" id="folderDeleteSubmit" disabled style="background:#DC2626; border-color:#DC2626;">Delete Folder</button>
                </div>
            </form>
        </div>
    </div>
</main>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('folderDeleteModal');
    const form = document.getElementById('folderDeleteForm');
    const nameEl = document.getElementById('folderDeleteName');
    const input = document.getElementById('confirm_folder_name');
    const errorEl = document.getElementById('folderDeleteMatchError');
    const submitBtn = document.getElementById('folderDeleteSubmit');
    const closeBtn = document.getElementById('folderDeleteModalClose');
    const cancelBtn = document.getElementById('folderDeleteCancel');
    let expectedName = '';

    function openModal(name, url) {
        expectedName = name || '';
        form.action = url;
        nameEl.textContent = expectedName;
        input.value = '';
        errorEl.style.display = 'none';
        submitBtn.disabled = true;
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
        input.focus();
    }

    function closeModal() {
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    document.querySelectorAll('.js-folder-delete-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            openModal(btn.dataset.folderName, btn.dataset.deleteUrl);
        });
    });

    input.addEventListener('input', function () {
        const matches = input.value === expectedName;
        submitBtn.disabled = !matches;
        errorEl.style.display = input.value.length > 0 && !matches ? 'block' : 'none';
    });

    form.addEventListener('submit', function (e) {
        if (input.value !== expectedName) {
            e.preventDefault();
            errorEl.style.display = 'block';
            submitBtn.disabled = true;
            return;
        }

        closeModal();
        const loadingModal = document.getElementById('folderDeleteLoadingModal');
        if (loadingModal) {
            loadingModal.classList.add('is-open');
            loadingModal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
        }
        submitBtn.disabled = true;
        submitBtn.textContent = 'Deleting...';
    });

    closeBtn.addEventListener('click', closeModal);
    cancelBtn.addEventListener('click', closeModal);
    modal.addEventListener('click', function (e) { if (e.target === modal) closeModal(); });
});
</script>
@endsection
