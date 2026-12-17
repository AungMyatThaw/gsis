// Clickable column sorting for admin tables with .dash-sort buttons.
document.querySelectorAll("table.dash-table").forEach(function (table) {
    const tbody = table.querySelector("tbody");
    const buttons = Array.from(table.querySelectorAll("th .dash-sort"));

    if (!tbody || buttons.length === 0) {
        return;
    }

    let activeIndex = null;
    let ascending = true;

    function getRows() {
        return Array.from(tbody.querySelectorAll("tr[data-row]"));
    }

    function cellText(row, index) {
        const cell = row.children[index];
        return cell ? cell.textContent.replace(/\s+/g, " ").trim() : "";
    }

    function compareText(a, b) {
        return a.localeCompare(b, "en", { sensitivity: "base" });
    }

    // Fixed grades are inserted in ascending order, so class id order is the
    // grade order. Sort the Class column by the row's data-class id.
    function classRank(row) {
        const value = parseInt(row.dataset.class, 10);
        return Number.isNaN(value) ? Number.MAX_SAFE_INTEGER : value;
    }

    function compareRows(a, b, index, type) {
        const left = cellText(a, index);
        const right = cellText(b, index);

        if (type === "class") {
            const leftRank = classRank(a);
            const rightRank = classRank(b);

            if (leftRank !== rightRank) {
                return leftRank - rightRank;
            }
        }

        return compareText(left, right);
    }

    function updateHeaders() {
        buttons.forEach(function (button) {
            const th = button.closest("th");
            const index = th.cellIndex;
            const icon = button.querySelector(".dash-sort-icon");

            button.classList.remove("is-asc", "is-desc");
            th.removeAttribute("aria-sort");

            if (index === activeIndex) {
                button.classList.add(ascending ? "is-asc" : "is-desc");
                th.setAttribute("aria-sort", ascending ? "ascending" : "descending");
                if (icon) {
                    icon.textContent = ascending ? "↑" : "↓";
                }
            } else if (icon) {
                icon.textContent = "↑↓";
            }
        });
    }

    function sortBy(button) {
        const th = button.closest("th");
        const index = th.cellIndex;
        const type = button.dataset.sort || "text";

        if (activeIndex === index) {
            ascending = !ascending;
        } else {
            activeIndex = index;
            ascending = true;
        }

        const rows = getRows();
        const otherRows = Array.from(tbody.children).filter(function (row) {
            return row.tagName === "TR" && !row.hasAttribute("data-row");
        });

        rows.sort(function (a, b) {
            const result = compareRows(a, b, index, type);
            return ascending ? result : -result;
        });

        rows.forEach(function (row) {
            tbody.appendChild(row);
        });
        otherRows.forEach(function (row) {
            tbody.appendChild(row);
        });

        updateHeaders();
        document.dispatchEvent(new CustomEvent("tablesorted"));
    }

    buttons.forEach(function (button) {
        button.addEventListener("click", function () {
            sortBy(button);
        });
    });
});
