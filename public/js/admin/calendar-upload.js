document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('calendarUploadForm');
    const modal = document.getElementById('calendarUploadLoadingModal');
    const submitBtn = document.getElementById('calendarUploadSubmitBtn');
    if (!form || !modal || !submitBtn) return;
    form.addEventListener('submit', function () {
        if (!form.checkValidity()) return;
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
        submitBtn.disabled = true;
        submitBtn.textContent = 'Uploading...';
    });
});
