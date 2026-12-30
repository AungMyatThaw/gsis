// Client-side pagination for admin tables.
// Works together with live-filter.js and table-sort.js:
// - the filter hides non-matching rows with the [hidden] attribute
// - sorting reorders the rows in the DOM
// - pagination shows PAGE_SIZE matching rows per page and keeps filters intact,
//   because changing the page only swaps rows in place (no reload).
(function () {
    const PAGE_SIZE = 10;

    document.querySelectorAll("[data-pagination]").forEach(function (container) {
        const card = container.closest(".dash-card") || document;
        const table = card.querySelector("table.dash-table");
        const tbody = table ? table.querySelector("tbody") : null;

        if (!tbody) {
            return;
        }

        let currentPage = 1;

        function dataRows() {
            return Array.from(tbody.querySelectorAll("tr[data-row]"));
        }

        function matchingRows() {
            // Filter-hidden rows have the [hidden] attribute. Rows hidden only
            // because they are on another page have .is-page-hidden instead.
            return dataRows().filter(function (row) {
                return !row.hidden;
            });
        }

        function pageNumbers(totalPages, current) {
            if (totalPages <= 7) {
                return Array.from({ length: totalPages }, function (_, index) {
                    return index + 1;
                });
            }

            const pages = [1];
            const start = Math.max(2, current - 1);
            const end = Math.min(totalPages - 1, current + 1);

            if (start > 2) {
                pages.push("...");
            }

            for (let page = start; page <= end; page++) {
                pages.push(page);
            }

            if (end < totalPages - 1) {
                pages.push("...");
            }

            pages.push(totalPages);

            return pages;
        }

        function createButton(label, page, options) {
            const opts = options || {};
            const button = document.createElement("button");

            button.type = "button"; // never submit a surrounding form
            button.className = "dash-page-btn";
            button.textContent = label;

            if (opts.ariaLabel) {
                button.setAttribute("aria-label", opts.ariaLabel);
            }

            if (opts.active) {
                button.classList.add("is-active");
                button.setAttribute("aria-current", "page");
            }

            if (opts.disabled) {
                button.disabled = true;
            } else if (page !== null) {
                button.addEventListener("click", function () {
                    currentPage = page;
                    render();
                });
            }

            return button;
        }

        function render() {
            const rows = matchingRows();
            const total = rows.length;
            const totalPages = Math.max(1, Math.ceil(total / PAGE_SIZE));

            currentPage = Math.min(Math.max(currentPage, 1), totalPages);

            const pageStart = (currentPage - 1) * PAGE_SIZE;
            const pageEnd = pageStart + PAGE_SIZE;

            // Reset page-only hiding first; the [hidden] filter state is
            // untouched so the filter selection is never lost.
            dataRows().forEach(function (row) {
                row.classList.remove("is-page-hidden");
            });

            rows.forEach(function (row, index) {
                if (index < pageStart || index >= pageEnd) {
                    row.classList.add("is-page-hidden");
                }
            });

            container.innerHTML = "";

            if (total === 0) {
                container.hidden = false;
                const emptyInfo = document.createElement("span");
                emptyInfo.className = "dash-pagination-info";
                emptyInfo.textContent = "Total : 0";
                container.appendChild(emptyInfo);
                return;
            }

            container.hidden = false;

            const from = pageStart + 1;
            const to = Math.min(pageEnd, total);

            const info = document.createElement("span");
            info.className = "dash-pagination-info";
            info.textContent = "Total : " + total;

            const controls = document.createElement("div");
            controls.className = "dash-pagination-controls";

            controls.appendChild(
                createButton("‹", currentPage - 1, {
                    ariaLabel: "Previous page",
                    disabled: currentPage === 1,
                }),
            );

            pageNumbers(totalPages, currentPage).forEach(function (entry) {
                if (entry === "...") {
                    const ellipsis = document.createElement("span");
                    ellipsis.className = "dash-page-ellipsis";
                    ellipsis.textContent = "…";
                    controls.appendChild(ellipsis);
                    return;
                }

                controls.appendChild(
                    createButton(String(entry), entry, {
                        active: entry === currentPage,
                    }),
                );
            });

            controls.appendChild(
                createButton("›", currentPage + 1, {
                    ariaLabel: "Next page",
                    disabled: currentPage === totalPages,
                }),
            );

            container.appendChild(info);
            container.appendChild(controls);
        }

        // A new filter always starts from page 1.
        document.addEventListener("livefilter", function () {
            currentPage = 1;
            render();
        });

        // After re-sorting, start again from page 1.
        document.addEventListener("tablesorted", function () {
            currentPage = 1;
            render();
        });

        render();
    });
})();
