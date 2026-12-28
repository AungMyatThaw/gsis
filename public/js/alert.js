document.addEventListener('DOMContentLoaded', () => {
    const alertEl = document.getElementById('gsisToastAlert');
    const iconEl = document.getElementById('gsisAlertIcon');
    const textEl = document.getElementById('gsisAlertText');
    const closeBtn = document.getElementById('gsisAlertCloseBtn');
    const progressBar = document.getElementById('gsisAlertProgress');

    if (!alertEl || !iconEl || !textEl) {
        return;
    }

    const iconClasses = {
        success: 'ti-circle-check',
        warning: 'ti-alert-triangle',
        error: 'ti-circle-x',
    };

    const alertClasses = {
        success: 'alert-success',
        warning: 'alert-warning',
        error: 'alert-error',
    };

    let hideTimer = null;

    function hideGsisAlert() {
        alertEl.classList.remove('is-visible');
        if (typeof alertEl.hidePopover === 'function') {
            try {
                if (alertEl.matches(':popover-open')) {
                    alertEl.hidePopover();
                }
            } catch (e) {
                // Ignore popover errors on unsupported browsers
            }
        }
        if (hideTimer !== null) {
            clearTimeout(hideTimer);
            hideTimer = null;
        }
    }

    function showGsisAlert(type = 'success', message = '', durationMs = 4000) {
        const safeType = alertClasses[type] ? type : 'success';

        alertEl.classList.remove('alert-success', 'alert-warning', 'alert-error', 'is-visible');
        alertEl.classList.add(alertClasses[safeType]);

        iconEl.className = `ti ${iconClasses[safeType]} gsis-alert-icon`;
        textEl.textContent = message;

        if (progressBar) {
            progressBar.style.animation = 'none';
            void progressBar.offsetWidth;
            progressBar.style.animation = `gsisAlertProgress ${durationMs}ms linear forwards`;
        }

        alertEl.classList.add('is-visible');
        if (typeof alertEl.showPopover === 'function') {
            try {
                if (alertEl.matches(':popover-open')) {
                    alertEl.hidePopover();
                }
                alertEl.showPopover();
            } catch (e) {
                // Ignore popover errors on unsupported browsers
            }
        }

        if (hideTimer !== null) {
            clearTimeout(hideTimer);
        }
        hideTimer = setTimeout(hideGsisAlert, durationMs);
    }

    window.showGsisAlert = showGsisAlert;
    window.hideGsisAlert = hideGsisAlert;

    if (closeBtn) {
        closeBtn.addEventListener('click', hideGsisAlert);
    }

    // Auto-start timer if rendered visible from server session flash
    if (alertEl.classList.contains('is-visible')) {
        const initialType = alertEl.dataset.type || 'success';
        const initialMsg = textEl.textContent.trim();
        showGsisAlert(initialType, initialMsg, 4000);
    }
});
