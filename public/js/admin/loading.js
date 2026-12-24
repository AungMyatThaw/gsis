(function () {
    const DEFAULT_MESSAGE = 'Please wait while your request is being processed.';

    function dialogForSubmit(form, submitter) {
        const formDialog = form.closest('dialog');
        if (formDialog) return formDialog;

        if (submitter instanceof Element) {
            const submitterDialog = submitter.closest('dialog');
            if (submitterDialog) return submitterDialog;
        }

        return null;
    }

    function closeDialog(dialog) {
        if (!dialog) return;

        if (typeof dialog.close === 'function' && dialog.open) {
            dialog.close();
        } else {
            dialog.removeAttribute('open');
            dialog.classList.remove('is-open');
        }
    }

    document.addEventListener('submit', function (event) {
        const form = event.target;
        if (!(form instanceof HTMLFormElement)) return;
        if (event.defaultPrevented) return;
        if (form.target && form.target !== '_self') return;
        if (form.hasAttribute('data-skip-loading-modal')) return;

        const dialog = dialogForSubmit(form, event.submitter);
        if (!dialog) return;

        // Let loader.js know this is a dialog request, not a plain page load.
        form.setAttribute('data-no-page-loader', '');
        closeDialog(dialog);

        if (typeof window.showLoadingModal === 'function') {
            window.showLoadingModal(DEFAULT_MESSAGE);
        }
    });
})();
