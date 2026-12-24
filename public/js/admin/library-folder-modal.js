document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('folderDeleteModal');
    const form = document.getElementById('folderDeleteForm');
    if (!modal || !form) return;

    const nameEl = document.getElementById('folderDeleteName');
    const input = document.getElementById('confirm_folder_name');
    const errorEl = document.getElementById('folderDeleteMatchError');
    const submitBtn = document.getElementById('folderDeleteSubmit');
    const closeBtn = document.getElementById('folderDeleteModalClose');
    const cancelBtn = document.getElementById('folderDeleteCancel');
    let expectedName = '';

    function openModal(name, url) {
        expectedName = name || '';
        form.action = url;
        nameEl.textContent = expectedName;
        input.value = '';
        errorEl.style.display = 'none';
        submitBtn.disabled = true;
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
        input.focus();
    }

    function closeModal() {
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.js-folder-delete-btn');
        if (!btn) return;
        openModal(btn.dataset.folderName, btn.dataset.deleteUrl);
    });

    input.addEventListener('input', function () {
        const matches = input.value === expectedName;
        submitBtn.disabled = !matches;
        errorEl.style.display = input.value.length > 0 && !matches ? 'block' : 'none';
    });

    form.addEventListener('submit', async function (e) {
        e.preventDefault();
        if (input.value !== expectedName) {
            errorEl.style.display = 'block';
            submitBtn.disabled = true;
            return;
        }

        closeModal();
        const loadingModal = document.getElementById('folderDeleteLoadingModal');
        if (loadingModal) {
            loadingModal.classList.add('is-open');
            loadingModal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
        }
        submitBtn.disabled = true;
        submitBtn.textContent = 'Deleting...';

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
            if (loadingModal) {
                loadingModal.classList.remove('is-open');
                loadingModal.setAttribute('aria-hidden', 'true');
                document.body.style.overflow = '';
            }
            if (typeof window.refreshLibraryTable === 'function') await window.refreshLibraryTable();
            else window.location.reload();
        } catch (err) {
            if (loadingModal) {
                loadingModal.classList.remove('is-open');
                loadingModal.setAttribute('aria-hidden', 'true');
                document.body.style.overflow = '';
            }
            window.alert(err.message || 'Delete failed.');
        } finally {
            submitBtn.disabled = false;
            submitBtn.textContent = 'Delete Folder';
        }
    });

    closeBtn.addEventListener('click', closeModal);
    cancelBtn.addEventListener('click', closeModal);
    modal.addEventListener('click', function (e) { if (e.target === modal) closeModal(); });
});
