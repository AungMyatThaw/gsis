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
