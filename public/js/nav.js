document.addEventListener("DOMContentLoaded", function () {
    // Target every <details> inside both desktop and mobile menus
    const dropdowns = document.querySelectorAll(
        "#desktop-menu details, #mobile-menu details",
    );

    function closeAllExcept(active) {
        dropdowns.forEach(function (details) {
            if (details !== active && details.open) {
                details.open = false;
            }
        });
    }

    // 1. When a dropdown opens, close every other open dropdown (no overlap)
    dropdowns.forEach(function (details) {
        const summary = details.querySelector("summary");
        if (!summary) return;

        summary.addEventListener("click", function () {
            // Timeout lets the native toggle finish before we close others
            setTimeout(function () {
                if (details.open) {
                    closeAllExcept(details);
                }
            }, 0);
        });
    });

    // 2. Clicking outside the header closes all open dropdowns
    document.addEventListener("click", function (event) {
        const isInsideHeader = event.target.closest("header");
        if (!isInsideHeader) {
            dropdowns.forEach(function (details) {
                if (details.open) {
                    details.open = false;
                }
            });
        }
    });

    // 3. Clicking a nav link inside a dropdown closes that dropdown
    dropdowns.forEach(function (details) {
        details.querySelectorAll("a").forEach(function (link) {
            link.addEventListener("click", function () {
                details.open = false;
            });
        });
    });
});
