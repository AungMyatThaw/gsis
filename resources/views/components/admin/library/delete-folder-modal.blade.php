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
