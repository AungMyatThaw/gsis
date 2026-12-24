(function () {
    function getLoader() {
        return document.getElementById('gsisPageLoader');
    }

    function showLoader() {
        const loader = getLoader();
        if (loader) {
            loader.classList.remove('is-hidden');
        }
    }

    function hideLoader() {
        const loader = getLoader();
        if (loader) {
            loader.classList.add('is-hidden');
        }
    }

    function getLoadingModal() {
        return document.getElementById('globalLoadingModal');
    }

    function showLoadingModal(text) {
        const modal = getLoadingModal();
        if (!modal) return;

        if (typeof text === 'string' && text !== '') {
            const textEl = document.getElementById('globalLoadingModalText');
            if (textEl) textEl.textContent = text;
        }

        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }

    function hideLoadingModal() {
        const modal = getLoadingModal();
        if (!modal) return;

        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    window.showPageLoader = showLoader;
    window.hidePageLoader = hideLoader;
    window.showLoadingModal = showLoadingModal;
    window.hideLoadingModal = hideLoadingModal;

    function ignoresPageLoader(target) {
        return target instanceof Element && Boolean(target.closest('[data-no-page-loader]'));
    }

    if (document.readyState === 'complete') {
        hideLoader();
    } else {
        window.addEventListener('load', hideLoader);
    }

    window.addEventListener('pageshow', function (event) {
        if (event.persisted) {
            hideLoader();
            hideLoadingModal();
        }
    });

    window.addEventListener('pagehide', function () {
        hideLoader();
        hideLoadingModal();
    });

    document.addEventListener('click', function (event) {
        if (
            event.defaultPrevented ||
            event.button !== 0 ||
            event.metaKey ||
            event.ctrlKey ||
            event.shiftKey ||
            event.altKey
        ) {
            return;
        }

        const link = event.target instanceof Element ? event.target.closest('a[href]') : null;
        if (!link) return;

        if (ignoresPageLoader(link)) return;

        const href = link.getAttribute('href');
        if (
            !href ||
            href.startsWith('#') ||
            href.startsWith('mailto:') ||
            href.startsWith('tel:') ||
            href.startsWith('javascript:') ||
            link.hasAttribute('download') ||
            (link.target && link.target !== '_self')
        ) {
            return;
        }

        try {
            const targetUrl = new URL(link.href, window.location.origin);
            if (targetUrl.origin !== window.location.origin) {
                return;
            }
            if (
                targetUrl.pathname === window.location.pathname &&
                targetUrl.search === window.location.search &&
                targetUrl.hash
            ) {
                return;
            }
        } catch (e) {
            return;
        }

        // Wait until all click handlers finish so AJAX-intercepted links are skipped.
        window.setTimeout(function () {
            if (!event.defaultPrevented) {
                showLoader();
            }
        }, 0);
    });

    document.addEventListener('submit', function (event) {
        const form = event.target;
        if (!(form instanceof HTMLFormElement)) return;
        if (ignoresPageLoader(form)) return;
        if (form.target && form.target !== '_self') return;

        // Wait until all submit handlers finish so AJAX-handled forms are skipped.
        window.setTimeout(function () {
            if (!event.defaultPrevented && !ignoresPageLoader(form)) {
                showLoader();
            }
        }, 0);
    });
})();
