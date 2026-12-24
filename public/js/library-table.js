document.addEventListener('DOMContentLoaded', function () {
    async function swapLibraryTable(url, push) {
        const table = document.getElementById('library-table');
        if (!table) return;
        table.style.opacity = '0.6';
        try {
            const res = await fetch(url, {
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' },
                credentials: 'same-origin'
            });
            if (!res.ok) throw new Error('Request failed');
            const html = await res.text();
            const wrap = document.createElement('div');
            wrap.innerHTML = html.trim();
            const next = wrap.querySelector('#library-table') || wrap.firstElementChild;
            if (!next) throw new Error('Invalid response');
            table.replaceWith(next);
            markAjaxLinks(next);
            if (push) window.history.pushState({ libraryTable: true }, '', url);
        } catch (e) {
            if (typeof window.showPageLoader === 'function') window.showPageLoader();
            window.location.href = url;
        } finally {
            const t = document.getElementById('library-table');
            if (t) t.style.opacity = '';
        }
    }

    function markAjaxLinks(root) {
        if (!root) return;
        root.querySelectorAll('#library-table .library-pagination a, #library-table .library-sort-link').forEach(function (link) {
            link.setAttribute('data-no-page-loader', '');
        });
    }
    markAjaxLinks(document);

    window.refreshLibraryTable = async function () {
        const url = new URL(window.location.href);
        url.hash = '';
        await swapLibraryTable(url.toString(), false);
    };

    document.addEventListener('click', function (e) {
        const link = e.target.closest('#library-table .library-sort-link, #library-table .library-pagination a');
        if (!link) return;
        if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
        e.preventDefault();
        swapLibraryTable(link.href, true);
    });

    window.addEventListener('popstate', function () {
        if (document.getElementById('library-table')) swapLibraryTable(window.location.href, false);
    });
});
