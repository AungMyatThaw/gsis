document.addEventListener('DOMContentLoaded', function () {
    function setBookRowEditMode(row, editing) {
        const display = row.querySelector('.js-book-name-display');
        const form = row.querySelector('.js-book-name-edit');
        const toggle = row.querySelector('.js-book-edit-toggle');
        const deleteBtn = row.querySelector('.js-book-delete-btn');
        if (display) display.style.display = editing ? 'none' : 'inline-flex';
        if (form) form.style.display = editing ? 'inline-flex' : 'none';
        if (toggle) toggle.innerHTML = editing ? '<i class="ti ti-check"></i>' : '<i class="ti ti-pencil"></i>';
        if (deleteBtn) {
            deleteBtn.innerHTML = editing ? '<i class="ti ti-x"></i>' : '<i class="ti ti-trash"></i>';
            deleteBtn.classList.toggle('is-cancel-edit', editing);
        }
        if (editing && form) {
            const input = form.querySelector('input[name="book_name"]');
            if (input) { input.focus(); input.select(); }
        }
    }

    async function refreshBooksTable() {
        if (typeof window.refreshLibraryTable === 'function') return window.refreshLibraryTable();
        window.location.reload();
    }

    document.addEventListener('click', async function (e) {
        const toggle = e.target.closest('.js-book-edit-toggle');
        if (toggle) {
            const row = toggle.closest('.js-book-row');
            if (!row) return;
            const form = row.querySelector('.js-book-name-edit');
            if (!form) return;
            const isEditing = form.style.display !== 'none';
            if (isEditing) {
                const input = form.querySelector('input[name="book_name"]');
                if (!input || !form.reportValidity()) return;
                toggle.disabled = true;
                try {
                    const fd = new FormData(form);
                    const res = await fetch(form.action, {
                        method: 'POST',
                        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json', 'X-CSRF-TOKEN': fd.get('_token') },
                        body: fd,
                        credentials: 'same-origin'
                    });
                    const data = await res.json().catch(() => ({}));
                    if (!res.ok || !data.ok) throw new Error(data.message || 'Rename failed.');
                    const nameEl = row.querySelector('.library-file-name');
                    if (nameEl) nameEl.textContent = data.book_name || input.value.trim();
                    const display = row.querySelector('.js-book-name-display');
                    const tip = display ? display.querySelector('[data-tip]') : null;
                    if (tip) tip.setAttribute('data-tip', data.book_name || input.value.trim());
                    setBookRowEditMode(row, false);
                } catch (err) {
                    window.alert(err.message || 'Rename failed.');
                } finally {
                    toggle.disabled = false;
                }
                return;
            }
            setBookRowEditMode(row, true);
            return;
        }

        const deleteBtn = e.target.closest('.js-book-delete-btn');
        if (deleteBtn) {
            const row = deleteBtn.closest('.js-book-row');
            if (!row) return;
            const form = row.querySelector('.js-book-name-edit');
            const isEditing = form && form.style.display !== 'none';
            if (isEditing) {
                e.preventDefault();
                setBookRowEditMode(row, false);
            }
        }
    });

    const deleteModal = document.getElementById('folderDeleteLoadingModal');
    const deleteModalText = document.getElementById('folderDeleteLoadingModalText');
    function showDeleteModal(text) {
        if (!deleteModal) return;
        if (deleteModalText) deleteModalText.textContent = text || 'Please wait while the file is being deleted.';
        deleteModal.classList.add('is-open');
        deleteModal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }
    function hideDeleteModal() {
        if (!deleteModal) return;
        deleteModal.classList.remove('is-open');
        deleteModal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    const bookDeleteConfirmModal = document.getElementById('bookDeleteConfirmModal');
    const bookDeleteConfirmText = document.getElementById('bookDeleteConfirmText');
    const bookDeleteConfirmBtn = document.getElementById('bookDeleteConfirmBtn');
    const bookDeleteCancelBtn = document.getElementById('bookDeleteCancelBtn');
    let pendingDeleteBookForm = null;

    function openBookDeleteConfirm(form, name) {
        pendingDeleteBookForm = form;
        if (bookDeleteConfirmText) {
            bookDeleteConfirmText.textContent = name
                ? 'Delete "' + name + '"? This cannot be undone.'
                : 'Delete this file? This cannot be undone.';
        }
        if (!bookDeleteConfirmModal) return;
        bookDeleteConfirmModal.classList.add('is-open');
        bookDeleteConfirmModal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }
    function closeBookDeleteConfirm() {
        pendingDeleteBookForm = null;
        if (!bookDeleteConfirmModal) return;
        bookDeleteConfirmModal.classList.remove('is-open');
        bookDeleteConfirmModal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    if (bookDeleteCancelBtn) bookDeleteCancelBtn.addEventListener('click', closeBookDeleteConfirm);
    if (bookDeleteConfirmModal) {
        bookDeleteConfirmModal.querySelectorAll('[data-book-delete-close="1"]').forEach(function (el) {
            el.addEventListener('click', closeBookDeleteConfirm);
        });
    }
    if (bookDeleteConfirmBtn) {
        bookDeleteConfirmBtn.addEventListener('click', async function () {
            if (!pendingDeleteBookForm) return;
            const form = pendingDeleteBookForm;
            pendingDeleteBookForm = null;
            closeBookDeleteConfirm();
            showDeleteModal('Please wait while the file is being deleted.');
            try {
                const fd = new FormData(form);
                const res = await fetch(form.action, {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json', 'X-CSRF-TOKEN': fd.get('_token') },
                    body: fd,
                    credentials: 'same-origin'
                });
                const data = await res.json().catch(() => ({}));
                if (!res.ok || !data.ok) throw new Error(data.message || 'Delete failed.');
                hideDeleteModal();
                await refreshBooksTable();
            } catch (err) {
                hideDeleteModal();
                window.alert(err.message || 'Delete failed.');
            }
        });
    }

    document.addEventListener('submit', function (e) {
        const form = e.target.closest('.js-book-delete-form');
        if (!form) return;
        e.preventDefault();
        const row = form.closest('.library-row');
        const nameEl = row ? row.querySelector('.library-file-name') : null;
        openBookDeleteConfirm(form, nameEl ? nameEl.textContent.trim() : '');
    });
});
