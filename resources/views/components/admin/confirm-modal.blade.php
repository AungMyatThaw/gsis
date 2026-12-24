@props(['id', 'title', 'form', 'submit' => 'Confirm', 'danger' => false])

<dialog id="{{ $id }}" class="app-modal">
    <div class="app-modal-box">
        <h2 class="app-modal-title">{{ $title }}</h2>

        {{ $slot }}

        <div class="app-modal-actions">
            <button type="button" class="btn-modal-cancel" data-modal-close>Cancel</button>
            <button type="submit" form="{{ $form }}"
                class="{{ $danger ? 'btn-modal-danger' : 'btn-modal-save' }}">
                {{ $submit }}
            </button>
        </div>
    </div>
</dialog>
