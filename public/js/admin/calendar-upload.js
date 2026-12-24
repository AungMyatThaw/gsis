document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('calendarUploadForm');
    const modal = document.getElementById('calendarUploadLoadingModal');
    const submitBtn = document.getElementById('calendarUploadSubmitBtn');
    if (!form || !modal || !submitBtn) return;
    form.addEventListener('submit', function () {
        if (!form.checkValidity()) return;
        const title = modal.querySelector('.library-modal-title');
        const text = modal.querySelector('p');
        if (title) title.textContent = 'Uploading Calendar';
        if (text) text.textContent = 'Please wait while the calendar is being uploaded and processed.';
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
        submitBtn.disabled = true;
        submitBtn.textContent = 'Uploading...';
    });
});
