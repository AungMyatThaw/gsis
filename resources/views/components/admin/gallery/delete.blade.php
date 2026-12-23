<dialog id="gallery-delete-modal" class="gallery-modal">
    <form id="gallery-delete-form" method="POST" action="#" class="gallery-modal-box gallery-modal-box--sm">
        @csrf
        @method('DELETE')

        <div class="gallery-modal-header">
            <h2 class="gallery-modal-title">Delete Gallery Album</h2>
            <button type="button" class="gallery-modal-close" data-gallery-modal-close aria-label="Close modal">
                <i class="ti ti-x" aria-hidden="true"></i>
            </button>
        </div>

        <div class="gallery-modal-body">
            <p class="gallery-delete-text">
                Are you sure you want to delete? All photos in this album will be permanently removed.
            </p>

            <div class="gallery-delete-progress" data-delete-progress hidden>
                <div class="gallery-delete-progress-head">
                    <span>Deleting...</span>
                    <span data-delete-percent>0%</span>
                </div>
                <div class="gallery-file-bar">
                    <div class="gallery-file-bar-fill gallery-delete-bar-fill" data-delete-bar style="width: 0%;"></div>
                </div>
            </div>
        </div>

        <div class="gallery-modal-actions">
            <button type="button" class="btn-gallery-cancel" data-gallery-modal-close>Cancel</button>
            <button type="submit" class="btn-gallery-danger">Delete</button>
        </div>
    </form>
</dialog>
