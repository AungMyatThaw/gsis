@extends('layouts.app')

@section('title', 'Library')

@section('styles')
    <link href="{{ asset('css/library.css') }}" rel="stylesheet">
    <style>
        .library-tabs { display:flex; gap:0.75rem;  flex-wrap:wrap; margin: 0 auto 1.5rem; }
        .library-tab { display:inline-flex; align-items:center; gap:0.5rem; padding:0.5rem 0.75rem; border-radius:9999px; border:1px solid var(--gsis-border); background:#fff; color:var(--gsis-text); text-decoration:none; font-weight:600; font-size:0.92rem; }
        .library-tab.is-active { background:var(--gsis-primary); color:#fff; border-color:var(--gsis-primary); }
        .library-access-card { max-width:520px; margin:0 auto; background:#fff; border:1px solid var(--gsis-border); border-radius:1rem; padding:1.5rem; box-shadow:0 10px 24px rgba(17,24,39,.06); }
        .library-access-card h2 { margin:0 0 0.35rem; font-family:var(--font-serif); color:var(--gsis-primary); font-size:1.35rem; }
        .library-access-card p { margin:0 0 1rem; color:var(--gsis-text-muted); font-size:0.9rem; }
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
        .library-row--clickable-cols { grid-template-columns: 56px minmax(0, 1fr) 120px 140px; }
        a.library-row-link { text-decoration: none; color: inherit; cursor: pointer; }
        a.library-row-link:hover { background: #f3f4f6; }
        @media (max-width: 768px) {
            .library-row--clickable-cols { grid-template-columns: 44px minmax(0, 1fr) auto; }
            .library-row--clickable-cols .library-col-date { display: none; }
        }
        @media (max-width: 560px) {
            .library-row--clickable-cols { grid-template-columns: 44px minmax(0, 1fr) auto; }
            .library-row--clickable-cols .library-col-size,
            .library-row--clickable-cols .library-col-date { display: none; }
        }
    </style>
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
            <p class="library-subtitle">
                {{ $activeType === 'advanced' ? 'Login once to access your assigned Advanced folders.' : 'Browse free resources. No login required.' }}
            </p>
        </header>

        <div class="library-tabs">
            <a
                class="library-tab {{ $activeType === 'free' ? 'is-active' : '' }}"
                href="{{ route('library.index') }}"
                @if ($activeType === 'free') aria-current="page" @endif
            >
                <i class="ti ti-book" aria-hidden="true"></i> Free Resources
            </a>
            <a
                class="library-tab {{ $activeType === 'advanced' ? 'is-active' : '' }}"
                href="{{ route('library.advanced') }}"
                @if ($activeType === 'advanced') aria-current="page" @endif
            >
                <i class="ti ti-lock" aria-hidden="true"></i> Advanced
            </a>
        </div>


        @if (session('library_error'))
            <div class="library-empty gsis-card-shadow" style="max-width:none; margin-bottom:1.5rem; padding:1rem 1.25rem; text-align:left;">
                <p style="margin:0; color:#B91C1C; font-weight:600;">{{ session('library_error') }}</p>
            </div>
        @endif

        @if ($activeType === 'advanced' && !$advancedStudent)
            <div class="library-access-card">
                <h2>Student Login</h2>
                <p>Login once to view Advanced folders assigned to you.</p>
                <form id="libraryAdvancedAccessForm" class="library-create-form">
                    @csrf
                    <div class="library-form-field">
                        <label for="library_student_name">Student Name</label>
                        <input type="text" id="library_student_name" name="name" required maxlength="250" autocomplete="username">
                    </div>
                    <div class="library-form-field">
                        <label for="library_student_password">Password</label>
                        <input type="password" id="library_student_password" name="password" required maxlength="255">
                    </div>
                    <p id="libraryAccessError" class="library-form-error" style="display:none;"></p>
                    <div class="library-form-actions">
                        <button type="submit" class="library-create-submit">Login</button>
                    </div>
                </form>
            </div>
        @else
            @if ($activeType === 'advanced' && $advancedStudent)
                <div style="display:flex; justify-content:space-between; align-items:center; gap:1rem; margin-bottom:1rem; flex-wrap:wrap;">
                    <p style="margin:0; color:var(--gsis-text-muted);">Logged in as <strong style="color:var(--gsis-text);">{{ $advancedStudent }}</strong></p>
                    <form action="{{ route('library.advanced.logout') }}" method="POST" style="margin:0;">
                        @csrf
                        <button type="submit" class="library-action-btn">Logout</button>
                    </form>
                </div>
            @endif

            <div id="library-table" class="library-list gsis-card-shadow">
                @if ($folders->isNotEmpty())
                    <div class="library-row library-row-head library-row--clickable-cols" aria-hidden="true">
                        <span class="library-col-no">No.</span>
                        <span class="library-col-name">
                            <x-sort-link label="Folder" sort-key="folder_name" :sort="$sort" :direction="$direction" :href-base="$activeType === 'advanced' ? route('library.advanced') : route('library.index')" />
                        </span>
                        <span class="library-col-size">Books</span>
                        <span class="library-col-date">
                            <x-sort-link label="Created" sort-key="created_at" :sort="$sort" :direction="$direction" :href-base="$activeType === 'advanced' ? route('library.advanced') : route('library.index')" />
                        </span>
                    </div>
                @endif

                @forelse ($folders as $folder)
                    <a class="library-row library-row--clickable-cols library-row-link" href="{{ route('library.books', $folder) }}" aria-label="Open folder {{ $folder->folder_name }}">
                        <span class="library-col-no">{{ ($folders->firstItem() ?? 0) + $loop->index }}</span>
                        <span class="library-col-name">
                            <i class="ti ti-folder" aria-hidden="true"></i>
                            <x-tooltip :text="$folder->folder_name" position="top" style="display:inline-block; min-width:0; max-width:100%;"><span class="library-file-name">{{ $folder->folder_name }}</span></x-tooltip>
                        </span>
                        <span class="library-col-size">{{ $folder->books_count }} {{ \Illuminate\Support\Str::plural('book', $folder->books_count) }}</span>
                        <span class="library-col-date">{{ optional($folder->created_at)->format('M d, Y') ?? '-' }}</span>
                    </a>
                @empty
                    <div class="library-empty">
                        <h2>{{ $activeType === 'advanced' ? 'No advanced folders assigned' : 'No free resource folders' }}</h2>
                        <p>{{ $activeType === 'advanced' ? 'There are no advanced folders assigned to this account yet.' : 'Free resources will appear here.' }}</p>
                    </div>
                @endforelse

                @if ($folders->hasPages())
                    <div class="library-pagination">
                        {{ $folders->links() }}
                    </div>
                @endif
            </div>
        @endif
    </div>
</main>
@endsection

@section('scripts')
@if ($activeType === 'advanced' && !$advancedStudent)
<script>
document.getElementById('libraryAdvancedAccessForm').addEventListener('submit', async function (e) {
    e.preventDefault();
    const errorEl = document.getElementById('libraryAccessError');
    errorEl.style.display = 'none';
    const formData = new FormData(this);
    try {
        const res = await fetch(@json(route('library.advanced.access')), {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': formData.get('_token'), 'Accept': 'application/json' },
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
</script>
@endif
@endsection
