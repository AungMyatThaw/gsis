document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('libraryAdvancedAccessForm');
    if (!form) return;
    form.addEventListener('submit', async function (e) {
        e.preventDefault();
        const errorEl = document.getElementById('libraryAccessError');
        const submitBtn = form.querySelector('button[type="submit"]');
        if (errorEl) errorEl.style.display = 'none';
        const formData = new FormData(form);
        let redirectUrl = '';

        if (submitBtn) submitBtn.disabled = true;
        if (typeof window.showLoadingModal === 'function') {
            window.showLoadingModal('Please wait while we verify your student account.');
        }

        try {
            const res = await fetch(form.dataset.accessUrl, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': formData.get('_token'), 'Accept': 'application/json' },
                body: formData
            });
            const data = await res.json().catch(() => ({}));
            if (!res.ok || !data.ok) {
                if (errorEl) {
                    errorEl.textContent = data.message || 'Access denied.';
                    errorEl.style.display = 'block';
                }
                return;
            }
            redirectUrl = data.redirect || '';
        } catch (err) {
            if (errorEl) {
                errorEl.textContent = 'Unable to verify access. Please try again.';
                errorEl.style.display = 'block';
            }
        } finally {
            if (typeof window.hideLoadingModal === 'function') {
                window.hideLoadingModal();
            }
            if (submitBtn) submitBtn.disabled = false;
        }

        if (redirectUrl) {
            if (typeof window.showPageLoader === 'function') {
                window.showPageLoader();
            }
            window.location.href = redirectUrl;
        }
    });
});
