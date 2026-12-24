document.addEventListener('DOMContentLoaded', function () {
    // Gradience hints
    const updateAssignBtn = document.getElementById('update-assign');
    document.querySelectorAll('.library-class-option input[type="checkbox"]').forEach(function (checkbox) {
        checkbox.addEventListener('change', function () {
            if (updateAssignBtn) updateAssignBtn.classList.add('gradience');
        });
    });
    const renameInput = document.querySelector('#folder-rename-form input[name="folder_name"]');
    const saveBtn = document.getElementById('save-btn');
    const folderRenameError = document.getElementById('folder-rename-error');
    function setFolderRenameError(message) {
        if (!folderRenameError) return;
        folderRenameError.textContent = message || '';
        folderRenameError.style.display = message ? 'block' : 'none';
    }
    if (renameInput && saveBtn) {
        renameInput.addEventListener('input', function () {
            saveBtn.classList.add('gradience');
            setFolderRenameError('');
        });
    }

    // Folder rename AJAX
    const folderRenameToggle = document.getElementById('folder-rename-toggle');
    const folderRenameCancel = document.getElementById('folder-rename-cancel');
    const folderRenameDisplay = document.getElementById('folder-rename-display');
    const folderRenameForm = document.getElementById('folder-rename-form');

    function openFolderRename() {
        setFolderRenameError('');
        if (folderRenameDisplay) folderRenameDisplay.style.display = 'none';
        if (folderRenameForm) folderRenameForm.style.display = 'block';
        const input = folderRenameForm ? folderRenameForm.querySelector('input[name="folder_name"]') : null;
        if (input) { input.focus(); input.select(); }
    }
    function closeFolderRename() {
        if (folderRenameForm) folderRenameForm.style.display = 'none';
        if (folderRenameDisplay) folderRenameDisplay.style.display = 'flex';
    }
    if (folderRenameToggle) folderRenameToggle.addEventListener('click', openFolderRename);
    if (folderRenameCancel) folderRenameCancel.addEventListener('click', closeFolderRename);

    if (folderRenameForm) {
        folderRenameForm.addEventListener('submit', async function (e) {
            e.preventDefault();
            const saveBtnEl = document.getElementById('save-btn');
            setFolderRenameError('');
            if (saveBtnEl) saveBtnEl.disabled = true;
            if (typeof window.showLoadingModal === 'function') {
                window.showLoadingModal('Please wait while the folder name is being updated.');
            }
            try {
                const fd = new FormData(folderRenameForm);
                const res = await fetch(folderRenameForm.action, {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json', 'X-CSRF-TOKEN': fd.get('_token') },
                    body: fd,
                    credentials: 'same-origin'
                });
                const data = await res.json().catch(() => ({}));
                if (!res.ok || !data.ok) {
                    const msg = (data.errors && data.errors.folder_name && data.errors.folder_name[0]) || data.message || 'Rename failed.';
                    setFolderRenameError(msg);
                    return;
                }
                const name = data.folder_name;
                const displayName = document.querySelector('#folder-rename-display span');
                if (displayName) displayName.textContent = name;
                const title = document.querySelector('.library-title');
                if (title) title.textContent = name;
                const breadcrumbLast = document.querySelector('.library-breadcrumb span:last-child');
                if (breadcrumbLast) breadcrumbLast.textContent = name;
                closeFolderRename();
            } catch (err) {
                setFolderRenameError(err.message || 'Rename failed.');
            } finally {
                if (typeof window.hideLoadingModal === 'function') {
                    window.hideLoadingModal();
                }
                if (saveBtnEl) saveBtnEl.disabled = false;
            }
        });
    }

    // Class assignment AJAX
    const assignForm = document.getElementById('folder-assign-form');
    if (assignForm) {
        assignForm.addEventListener('submit', async function (e) {
            e.preventDefault();
            const btn = assignForm.querySelector('button[type="submit"]');
            if (btn) { btn.disabled = true; btn.dataset.originalText = btn.textContent; btn.textContent = 'Saving...'; }
            if (typeof window.showLoadingModal === 'function') {
                window.showLoadingModal('Please wait while class assignments are being saved.');
            }
            try {
                const fd = new FormData(assignForm);
                const res = await fetch(assignForm.action, {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json', 'X-CSRF-TOKEN': fd.get('_token') },
                    body: fd,
                    credentials: 'same-origin'
                });
                const data = await res.json().catch(() => ({}));
                if (!res.ok || !data.ok) throw new Error(data.message || 'Update failed.');
                if (typeof window.hideLoadingModal === 'function') {
                    window.hideLoadingModal();
                }
                if (btn) { btn.textContent = 'Saved'; setTimeout(() => { btn.textContent = btn.dataset.originalText || 'Update Assignment'; btn.disabled = false; }, 900); }
            } catch (err) {
                if (typeof window.hideLoadingModal === 'function') {
                    window.hideLoadingModal();
                }
                window.alert(err.message || 'Update failed.');
                if (btn) { btn.textContent = btn.dataset.originalText || 'Update Assignment'; btn.disabled = false; }
            }
        });
    }
});
