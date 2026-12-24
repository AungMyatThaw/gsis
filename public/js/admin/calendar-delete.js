document.addEventListener('DOMContentLoaded', function () {
    const deleteForm = document.getElementById('calendarDeleteForm');
    const deleteBtn = document.getElementById('calendarDeleteBtn');
    const checkboxes = Array.from(document.querySelectorAll('.js-calendar-select'));
    const modal = document.getElementById('calendarUploadLoadingModal');

    if (!deleteForm) return;

    function syncDeleteBtn() {
        if (!deleteBtn) return;
        const count = checkboxes.filter(function (cb) { return cb.checked; }).length;
        deleteBtn.disabled = count === 0;
        const label = deleteBtn.querySelector('span');
        if (label) label.textContent = count > 0 ? ('Delete Selected (' + count + ')') : 'Delete Selected';
    }

    checkboxes.forEach(function (cb) { cb.addEventListener('change', syncDeleteBtn); });
    syncDeleteBtn();

    const confirmModal = document.getElementById('calendarDeleteConfirmModal');
    const confirmText = document.getElementById('calendarDeleteConfirmText');
    const confirmBtn = document.getElementById('calendarDeleteConfirmBtn');
    const cancelConfirmBtn = document.getElementById('calendarDeleteCancelBtn');
    let deleteConfirmed = false;

    function openDeleteConfirm(message) {
        if (!confirmModal) return;
        if (confirmText) confirmText.textContent = message;
        confirmModal.classList.add('is-open');
        confirmModal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }
    function closeDeleteConfirm() {
        if (!confirmModal) return;
        confirmModal.classList.remove('is-open');
        confirmModal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    if (cancelConfirmBtn) cancelConfirmBtn.addEventListener('click', closeDeleteConfirm);
    if (confirmModal) {
        confirmModal.querySelectorAll('[data-calendar-confirm-close="1"]').forEach(function (el) {
            el.addEventListener('click', closeDeleteConfirm);
        });
    }

    async function submitCalendarDelete() {
        const selected = checkboxes.filter(function (cb) { return cb.checked; });
        if (selected.length === 0) return;
        if (modal) {
            const title = modal.querySelector('.library-modal-title');
            const text = modal.querySelector('p');
            if (title) title.textContent = 'Deleting Calendars';
            if (text) text.textContent = 'Please wait while selected calendars are being deleted.';
            modal.classList.add('is-open');
            modal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
        }
        if (deleteBtn) deleteBtn.disabled = true;
        try {
            const fd = new FormData(deleteForm);
            const res = await fetch(deleteForm.action, {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json', 'X-CSRF-TOKEN': fd.get('_token') },
                body: fd,
                credentials: 'same-origin'
            });
            const data = await res.json().catch(() => ({}));
            if (!res.ok || !data.ok) throw new Error(data.message || 'Delete failed.');
            selected.forEach(function (cb) {
                const card = cb.closest('.calendar-card');
                if (card) card.remove();
            });
            // keep checkbox list in sync for subsequent deletes
            for (let i = checkboxes.length - 1; i >= 0; i--) {
                if (checkboxes[i].checked || !checkboxes[i].isConnected) checkboxes.splice(i, 1);
            }
            syncDeleteBtn();
        } catch (err) {
            window.alert(err.message || 'Delete failed.');
        } finally {
            if (modal) {
                modal.classList.remove('is-open');
                modal.setAttribute('aria-hidden', 'true');
            }
            document.body.style.overflow = '';
            if (deleteBtn) deleteBtn.disabled = false;
            deleteConfirmed = false;
        }
    }

    if (confirmBtn) {
        confirmBtn.addEventListener('click', function () {
            deleteConfirmed = true;
            closeDeleteConfirm();
            submitCalendarDelete();
        });
    }

    deleteForm.addEventListener('submit', function (e) {
        e.preventDefault();
        const count = checkboxes.filter(function (cb) { return cb.checked; }).length;
        if (count === 0) return;
        if (!deleteConfirmed) {
            openDeleteConfirm('Delete ' + count + ' selected calendar(s)? This cannot be undone.');
            return;
        }
        submitCalendarDelete();
    });
});
