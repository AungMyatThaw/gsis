document.addEventListener('DOMContentLoaded', () => {
    const previewBtn = document.getElementById('registerPreviewBtn');
    const modal = document.getElementById('registerPreviewModal');
    const frame = document.getElementById('registerPreviewFrame');
    const closeBtn = document.getElementById('registerModalCloseBtn');
    const downloadBtn = document.getElementById('registerDownloadBtn');

    function openPreviewModal() {
        if (!modal || !frame || !previewBtn) {
            return;
        }
        frame.src = previewBtn.dataset.pdfUrl || '';
        modal.classList.add('is-open');
        document.body.style.overflow = 'hidden';
    }

    function closePreviewModal() {
        if (!modal || !frame) {
            return;
        }
        modal.classList.remove('is-open');
        frame.src = '';
        document.body.style.overflow = '';
    }

    if (previewBtn) {
        previewBtn.addEventListener('click', openPreviewModal);
    }

    if (closeBtn) {
        closeBtn.addEventListener('click', closePreviewModal);
    }

    if (modal) {
        let mouseDownTarget = null;
        modal.addEventListener('mousedown', (event) => {
            mouseDownTarget = event.target;
        });
        modal.addEventListener('click', (event) => {
            if (event.target === modal && mouseDownTarget === modal) {
                closePreviewModal();
            }
            mouseDownTarget = null;
        });
    }

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && modal && modal.classList.contains('is-open')) {
            closePreviewModal();
        }
    });

    if (downloadBtn) {
        downloadBtn.addEventListener('click', () => {
            if (typeof window.showGsisAlert === 'function') {
                window.showGsisAlert('success', 'Download started successfully.');
            }
        });
    }
});
