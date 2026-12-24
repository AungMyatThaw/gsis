document.addEventListener('DOMContentLoaded', function () {
    const uploadModal = document.getElementById('libraryUploadLoadingModal');
    const modalText = document.getElementById('libraryUploadLoadingModalText');
    function showUploadModal(text) {
        if (!uploadModal) return;
        if (modalText) modalText.textContent = text || 'Please wait while your file is being uploaded.';
        uploadModal.classList.add('is-open');
        uploadModal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }
    function hideUploadModal() {
        if (!uploadModal) return;
        uploadModal.classList.remove('is-open');
        uploadModal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    async function refreshBooksTable() {
        if (typeof window.refreshLibraryTable === 'function') return window.refreshLibraryTable();
        window.location.reload();
    }

    document.querySelectorAll('.library-chunk-upload-form').forEach(function (form) {
        form.addEventListener('submit', async function (e) {
            e.preventDefault();
            if (!form.checkValidity()) return;

            const fileInput = form.querySelector('input[type="file"]');
            const nameInput = form.querySelector('input[name="book_name"]');
            const statusEl = form.querySelector('.library-chunk-status');
            const submitBtn = form.querySelector('button[type="submit"]');
            const file = fileInput.files[0];
            const bookName = nameInput.value.trim();
            const chunkUrl = form.dataset.chunkUrl;
            const csrf = form.querySelector('input[name="_token"]').value;

            if (!file || !bookName) return;

            const extension = (file.name.split('.').pop() || '').toLowerCase();
            const blockedExtensions = ['php', 'phtml', 'phar', 'php3', 'php4', 'php5', 'phps', 'cgi', 'pl', 'asp', 'aspx', 'jsp', 'exe', 'sh', 'bat', 'cmd', 'com', 'xls', 'xlsx', 'xlsm', 'xlsb', 'csv'];

            if (!extension || blockedExtensions.includes(extension)) {
                statusEl.style.display = 'block';
                statusEl.style.color = '#DC2626';
                statusEl.textContent = 'This file type is not allowed.';
                return;
            }

            const chunkSize = 10 * 1024 * 1024;
            const totalChunks = Math.ceil(file.size / chunkSize);
            const uploadId = 'up_' + Date.now() + '_' + Math.random().toString(36).slice(2, 10);

            submitBtn.disabled = true;
            statusEl.style.display = 'block';
            statusEl.style.color = 'var(--gsis-text-muted)';
            statusEl.textContent = 'Starting upload...';
            showUploadModal('Uploading large file: 0% (0/' + totalChunks + ' chunks)');

            try {
                for (let chunkIndex = 0; chunkIndex < totalChunks; chunkIndex++) {
                    const start = chunkIndex * chunkSize;
                    const end = Math.min(start + chunkSize, file.size);
                    const chunk = file.slice(start, end);

                    const fd = new FormData();
                    fd.append('_token', csrf);
                    fd.append('book_name', bookName);
                    fd.append('upload_id', uploadId);
                    fd.append('chunk_index', String(chunkIndex));
                    fd.append('total_chunks', String(totalChunks));
                    fd.append('original_name', file.name);
                    fd.append('chunk', chunk, file.name + '.part');

                    const res = await fetch(chunkUrl, {
                        method: 'POST',
                        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                        body: fd,
                        credentials: 'same-origin'
                    });

                    let data = {};
                    try { data = await res.json(); } catch (_) {}

                    if (!res.ok || !data.ok) {
                        throw new Error(data.message || 'Upload failed at chunk ' + (chunkIndex + 1) + '.');
                    }

                    const percent = Math.round(((chunkIndex + 1) / totalChunks) * 100);
                    const msg = 'Uploading large file: ' + percent + '% (' + (chunkIndex + 1) + '/' + totalChunks + ' chunks)';
                    if (modalText) modalText.textContent = msg;
                    statusEl.textContent = msg;

                    if (data.completed) {
                        if (modalText) modalText.textContent = 'Upload complete. Updating list...';
                        statusEl.style.color = '#166534';
                        statusEl.textContent = 'Upload complete.';
                        hideUploadModal();
                        form.reset();
                        await refreshBooksTable();
                        submitBtn.disabled = false;
                        return;
                    }
                }

                throw new Error('Upload did not complete. Please try again.');
            } catch (err) {
                hideUploadModal();
                submitBtn.disabled = false;
                statusEl.style.display = 'block';
                statusEl.style.color = '#DC2626';
                statusEl.textContent = err.message || 'Large upload failed. Please try again.';
            }
        });
    });
});
