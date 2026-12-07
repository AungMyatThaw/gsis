document.addEventListener("DOMContentLoaded", function () {
    // Target every <details> inside the header/navbar
    const dropdowns = document.querySelectorAll(
        "#desktop-menu details",
        "#mobile-menu details",
    );

    function closeAllExcept(active) {
        dropdowns.forEach(function (details) {
            if (details !== active && details.open) {
                details.open = false;
            }
        });
    }

    // 1. When a dropdown opens, close every other open dropdown
    dropdowns.forEach(function (details) {
        const summary = details.querySelector("summary");
        if (!summary) return;

        summary.addEventListener("click", function () {
            // Use a tiny timeout so the native toggle finishes first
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
});
