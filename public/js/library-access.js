document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('libraryAdvancedAccessForm');
    if (!form) return;
    form.addEventListener('submit', async function (e) {
        e.preventDefault();
        const errorEl = document.getElementById('libraryAccessError');
        if (errorEl) errorEl.style.display = 'none';
        const formData = new FormData(form);
        try {
            const res = await fetch(form.dataset.accessUrl, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': formData.get('_token'), 'Accept': 'application/json' },
                body: formData
            });
            const data = await res.json();
            if (!res.ok || !data.ok) {
                if (errorEl) { errorEl.textContent = data.message || 'Access denied.'; errorEl.style.display = 'block'; }
                return;
            }
            window.location.href = data.redirect;
        } catch (err) {
            if (errorEl) { errorEl.textContent = 'Unable to verify access. Please try again.'; errorEl.style.display = 'block'; }
        }
    });
});
