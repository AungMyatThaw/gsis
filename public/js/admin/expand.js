// 1. Click a cut-off cell to show its full text (click again to cut it again)
document.querySelectorAll("[data-expand]").forEach(function (cell) {
    cell.addEventListener("click", function () {
        cell.classList.toggle("is-expanded");
        updateTruncateTooltip(cell);
    });
});

// 2. Show main.css tooltip only when truncated with "..."
function updateTruncateTooltip(el) {
    const target = el.closest("td") || el.parentElement;
    if (!target) return;

    if (!el.dataset.fullTooltip) {
        el.dataset.fullTooltip = el.textContent.trim();
    }

    if (el.scrollWidth > el.clientWidth + 1) {
        const row = el.closest("tr");
        const tbody = row?.parentElement;
        const visibleRows = tbody
            ? Array.from(tbody.querySelectorAll("tr")).filter(
                  (r) => !r.hidden && !r.classList.contains("is-page-hidden"),
              )
            : [];
        const isFirstRow = visibleRows.length > 0 && visibleRows[0] === row;

        target.classList.add(
            "gsis-tooltip",
            "gsis-tooltip--left",
            "gsis-tooltip--wrap",
        );
        target.classList.toggle("gsis-tooltip--bottom", isFirstRow);
        target.setAttribute("data-tooltip", el.dataset.fullTooltip);
    } else {
        target.removeAttribute("data-tooltip");
    }
}

function syncAllTruncateTooltips() {
    document.querySelectorAll(".dash-truncate").forEach(updateTruncateTooltip);
}

document.querySelectorAll(".dash-truncate").forEach(function (el) {
    const cell = el.closest("td") || el;
    cell.addEventListener("mouseenter", function () {
        updateTruncateTooltip(el);
    });
});

syncAllTruncateTooltips();
window.addEventListener("load", syncAllTruncateTooltips);
window.addEventListener("resize", syncAllTruncateTooltips);
document.addEventListener("livefilter", syncAllTruncateTooltips);
document.addEventListener("tablesorted", syncAllTruncateTooltips);

// 3. Inputs marked data-digits-only accept numbers only (typing and pasting)
document.querySelectorAll("[data-digits-only]").forEach(function (input) {
    input.addEventListener("input", function () {
        input.value = input.value.replace(/\D/g, "");
        if (input.maxLength > 0) {
            input.value = input.value.slice(0, input.maxLength);
        }
    });
});

// 4. Settings action menu (single gear opens Edit / Assign / Delete)
(function () {
    // Move the menus to <body> so the sticky Actions cell's stacking context
    // and the table's overflow can never clip or cover them.
    document.querySelectorAll(".dash-actions-menu").forEach(function (menu) {
        document.body.appendChild(menu);
    });

    function closeAllMenus() {
        document.querySelectorAll(".btn-settings").forEach(function (b) {
            b.setAttribute("aria-expanded", "false");
            const m = document.getElementById(b.getAttribute("aria-controls"));
            if (m) m.hidden = true;
        });
    }

    function positionMenu(btn, menu) {
        // Fixed coordinates escape the table's scroll/overflow containers,
        // so the menu is never clipped by the table or card.
        const rect = btn.getBoundingClientRect();
        const menuRect = menu.getBoundingClientRect();
        const gap = 6;

        let left = rect.right - menuRect.width;
        left = Math.max(8, Math.min(left, window.innerWidth - menuRect.width - 8));

        let top = rect.bottom + gap;
        if (top + menuRect.height > window.innerHeight - 8) {
            top = rect.top - menuRect.height - gap;
        }
        top = Math.max(8, top);

        menu.style.left = left + "px";
        menu.style.top = top + "px";
    }

    document.querySelectorAll(".btn-settings").forEach(function (btn) {
        const menu = document.getElementById(btn.getAttribute("aria-controls"));
        if (!menu) return;

        btn.addEventListener("click", function (event) {
            event.stopPropagation();
            const isOpen = btn.getAttribute("aria-expanded") === "true";

            closeAllMenus();

            if (!isOpen) {
                btn.setAttribute("aria-expanded", "true");
                menu.hidden = false;
                positionMenu(btn, menu);
            }
        });

        menu.querySelectorAll(".dash-menu-item").forEach(function (item) {
            item.addEventListener("click", function () {
                closeAllMenus();
            });
        });
    });

    document.addEventListener("click", function (event) {
        if (!event.target.closest(".dash-actions")) {
            closeAllMenus();
        }
    });

    // Close when the page or the table scrolls or resizes so the menu
    // doesn't stay floating over other content.
    window.addEventListener("scroll", closeAllMenus, true);
    window.addEventListener("resize", closeAllMenus);

    document.addEventListener("keydown", function (event) {
        if (event.key === "Escape") {
            closeAllMenus();
        }
    });
})();
