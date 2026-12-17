@props([
    'id' => 'libraryLoadingModal',
    'title' => 'Please wait',
    'text' => 'Please wait while your request is being processed.',
])

<div id="{{ $id }}" class="library-create-modal" aria-hidden="true">
    <div class="library-create-dialog" style="max-width:420px; text-align:center; padding:2rem 1.5rem;">
        <img src="{{ asset('assets/gif/library/loading.svg') }}" alt="Loading" style="width:140px; max-width:100%; margin:0 auto 1rem; display:block;">
        <h3 class="library-modal-title" style="margin-bottom:0.5rem;">{{ $title }}</h3>
        <p id="{{ $id }}Text" style="margin:0; color:var(--gsis-text-muted); font-size:0.92rem;">{{ $text }}</p>
    </div>
</div>

@once
    <style>
        .library-create-modal { display:none; position:fixed; inset:0; z-index:1000; background:rgba(17,24,39,.45); align-items:center; justify-content:center; padding:1rem; }
        .library-create-modal.is-open { display:flex; }
        .library-create-dialog { width:min(100%, 560px); background:#fff; border-radius:1rem; border:1px solid var(--gsis-border, #e5e7eb); box-shadow:0 20px 40px rgba(17,24,39,.18); }
        .library-modal-title { font-family: var(--font-serif, Georgia, serif); font-size:1.2rem; font-weight:700; color:var(--gsis-primary, #243B82); margin:0; }
    </style>
@endonce
