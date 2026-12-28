@props([
    'id',
    'title',
    'action' => '',
    'method' => 'POST',
    'submit' => 'Confirm',
    'danger' => false,
    'files' => false,
    'open' => false,
])

<dialog id="{{ $id }}" class="app-modal" @if ($open) data-open="true" @endif>
    <form method="POST" action="{{ $action }}" class="app-modal-box"
        @if ($files) enctype="multipart/form-data" @endif novalidate>
        @csrf
        @if (strtoupper($method) !== 'POST')
            @method($method)
        @endif

        <h2 class="app-modal-title">{{ $title }}</h2>

        {{ $slot }}

        <div class="app-modal-actions">
            <button type="button" class="btn-modal-cancel" data-modal-close>Cancel</button>
            <button type="submit" class="{{ $danger ? 'btn-modal-danger' : 'btn-modal-save' }}">
                {{ $submit }}
            </button>
        </div>
    </form>
</dialog>
