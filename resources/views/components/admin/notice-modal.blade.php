@props(['id', 'title' => 'Notice'])

<dialog id="{{ $id }}" class="app-modal">
    <div class="app-modal-box app-modal-box--with-close">
        <button type="button" class="app-modal-close" data-modal-close aria-label="Close">
            <i class="fa-solid fa-xmark" aria-hidden="true"></i>
        </button>

        <h2 class="app-modal-title">{{ $title }}</h2>
        <p class="app-modal-text" data-modal-text></p>
        <div class="app-modal-actions">
            <button type="button" class="btn-modal-save" data-modal-close>OK</button>
        </div>
    </div>
</dialog>
