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

<dialog id="{{ $id }}" class="app-modal gsis-modal" @if ($open) data-open="true" @endif>
    <form method="POST" action="{{ $action }}" class="app-modal-box gsis-modal-box"
        @if ($files) enctype="multipart/form-data" @endif novalidate>
        @csrf
        @if (strtoupper($method) !== 'POST')
            @method($method)
        @endif

        <div class="gsis-modal-header">
            <h2 class="app-modal-title gsis-modal-title">{{ $title }}</h2>
            <button type="button" class="gsis-modal-close" data-modal-close aria-label="Close">
                <i class="ti ti-x" aria-hidden="true"></i>
            </button>
        </div>

        <div class="gsis-modal-body">
            {{ $slot }}
        </div>

        <div class="app-modal-actions gsis-modal-actions">
            <button type="button" class="btn-modal-cancel btn-gsis-modal-cancel" data-modal-close>Cancel</button>
            <button type="submit" class="{{ $danger ? 'btn-modal-danger btn-gsis-modal-danger' : 'btn-modal-save btn-gsis-modal-save' }}">
                {{ $submit }}
            </button>
        </div>
    </form>
</dialog>
