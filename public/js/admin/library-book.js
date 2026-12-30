document.addEventListener('DOMContentLoaded', function () {
    function setBookNameError(form, message) {
        const errorEl = form ? form.querySelector('.js-book-name-error') : null;
        if (!errorEl) return;
        errorEl.textContent = message || '';
        errorEl.style.display = message ? 'block' : 'none';
    }

    function setBookRowEditMode(row, editing) {
        const display = row.querySelector('.js-book-name-display');
        const form = row.querySelector('.js-book-name-edit');
        const toggle = row.querySelector('.js-book-edit-toggle');
        const deleteBtn = row.querySelector('.js-book-delete-btn');
        setBookNameError(form, '');
        if (display) display.style.display = editing ? 'none' : 'inline-flex';
        if (form) form.style.display = editing ? 'inline-flex' : 'none';
        if (toggle) toggle.innerHTML = editing ? '<i class="fa-solid fa-check" aria-hidden="true"></i>' : '<i class="fa-solid fa-pencil" aria-hidden="true"></i>';
        if (deleteBtn) {
            deleteBtn.innerHTML = editing ? '<i class="fa-solid fa-xmark" aria-hidden="true"></i>' : '<i class="fa-solid fa-trash-can" aria-hidden="true"></i>';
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
                setBookNameError(form, '');
                if (typeof window.showLoadingModal === 'function') {
                    window.showLoadingModal('Please wait while the file name is being updated.');
                }
                try {
                    const fd = new FormData(form);
                    const res = await fetch(form.action, {
                        method: 'POST',
                        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json', 'X-CSRF-TOKEN': fd.get('_token') },
                        body: fd,
                        credentials: 'same-origin'
                    });
                    const data = await res.json().catch(() => ({}));
                    if (!res.ok || !data.ok) {
                        const msg = (data.errors && data.errors.book_name && data.errors.book_name[0]) || data.message || 'Rename failed.';
                        setBookNameError(form, msg);
                        return;
                    }
                    const nameEl = row.querySelector('.library-file-name');
                    if (nameEl) nameEl.textContent = data.book_name || input.value.trim();
                    const display = row.querySelector('.js-book-name-display');
                    const tip = display ? display.querySelector('[data-tooltip]') : null;
                    if (tip) tip.setAttribute('data-tooltip', data.book_name || input.value.trim());
                    setBookRowEditMode(row, false);
                } catch (err) {
                    setBookNameError(form, err.message || 'Rename failed.');
                } finally {
                    if (typeof window.hideLoadingModal === 'function') {
                        window.hideLoadingModal();
                    }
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

    document.addEventListener('input', function (e) {
        const input = e.target.closest('.js-book-name-edit input[name="book_name"]');
        if (!input) return;
        setBookNameError(input.closest('.js-book-name-edit'), '');
    });

    const bookViewerModal = document.getElementById('bookViewerModal');
    const bookViewerFrame = document.getElementById('bookViewerFrame');
    const bookViewerTitle = document.getElementById('bookViewerTitle');
    const bookViewerClose = document.getElementById('bookViewerClose');

    function openBookViewer(url, title) {
        if (!bookViewerModal || !bookViewerFrame) return;
        if (bookViewerTitle) bookViewerTitle.textContent = title || 'Book Viewer';
        bookViewerFrame.src = url;
        bookViewerModal.classList.add('is-open');
        bookViewerModal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }

    function closeBookViewer() {
        if (!bookViewerModal || !bookViewerFrame) return;
        bookViewerModal.classList.remove('is-open');
        bookViewerModal.setAttribute('aria-hidden', 'true');
        bookViewerFrame.src = '';
        document.body.style.overflow = '';
    }

    if (bookViewerClose) {
        bookViewerClose.addEventListener('click', closeBookViewer);
    }
    if (bookViewerModal) {
        bookViewerModal.addEventListener('click', function (e) {
            if (e.target === bookViewerModal) closeBookViewer();
        });
    }
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeBookViewer();
    });

    document.addEventListener('click', function (e) {
        const row = e.target.closest('.js-book-row');
        if (!row || !row.dataset.viewUrl) return;
        if (e.target.closest('button, a, input, select, textarea, form, label, [role="button"]')) return;
        const editForm = row.querySelector('.js-book-name-edit');
        if (editForm && editForm.style.display !== 'none') return;
        const selection = window.getSelection ? String(window.getSelection()) : '';
        if (selection) return;
        const nameEl = row.querySelector('.library-file-name');
        openBookViewer(row.dataset.viewUrl, nameEl ? nameEl.textContent.trim() : 'Book Viewer');
    });

    function showDeleteModal(text) {
        if (typeof window.showLoadingModal === 'function') {
            window.showLoadingModal(text || 'Please wait while the file is being deleted.');
        }
    }
    function hideDeleteModal() {
        if (typeof window.hideLoadingModal === 'function') {
            window.hideLoadingModal();
        }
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
