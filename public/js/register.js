document.addEventListener('DOMContentLoaded', () => {
    const downloadBtn = document.getElementById('registerDownloadBtn');

    if (downloadBtn) {
        downloadBtn.addEventListener('click', () => {
            if (typeof window.showGsisAlert === 'function') {
                window.showGsisAlert('success', 'Download started successfully.');
            }
        });
    }
});
