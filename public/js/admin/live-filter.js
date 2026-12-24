const controls = Array.from(document.querySelectorAll("[data-live-filter]"));
const emptyRow = document.querySelector("[data-filter-empty]");
const clearBtn = document.querySelector("[data-filter-clear]");

function applyFilter() {
    // Re-read rows each time so the order follows the current DOM order
    // (sorting moves rows around).
    const rows = Array.from(document.querySelectorAll("tbody [data-row]"));

    // Read what each filter box says right now
    const values = {};
    controls.forEach(function (control) {
        values[control.dataset.liveFilter] = control.value.trim().toLowerCase();
    });

    let visible = 0;

    rows.forEach(function (row) {
        const matches =
            (!values.year || row.dataset.year === values.year) &&
            (!values.class || row.dataset.class === values.class) &&
            (!values.q || row.dataset.search.toLowerCase().includes(values.q));

        row.hidden = !matches;

        // Renumber the rows that are still shown: 1, 2, 3...
        if (matches) {
            visible++;
            const number = row.querySelector("[data-row-no]");
            if (number) {
                number.textContent = visible;
            }
        }
    });

    // "No students match" message
    if (emptyRow) {
        emptyRow.hidden = rows.length === 0 || visible > 0;
    }

    // Show "Clear" only when some filter is in use
    if (clearBtn) {
        clearBtn.hidden = !controls.some(function (control) {
            return control.value.trim() !== "";
        });
    }

    // Tell other scripts (the bulk assign page) that the rows changed
    document.dispatchEvent(
        new CustomEvent("livefilter", { detail: { visible: visible } }),
    );
}

controls.forEach(function (control) {
    // Dropdowns react on "change", the search box on every keystroke ("input")
    const eventName = control.tagName === "SELECT" ? "change" : "input";
    control.addEventListener(eventName, applyFilter);

    // Pressing Enter in the search box must not reload the page.
    // Only do this for the dedicated filter form — never block other forms
    // (e.g. #assign-form) that happen to contain filter controls.
    if (control.form && control.form.classList.contains("dash-filter-form")) {
        control.form.addEventListener("submit", function (event) {
            event.preventDefault();
        });
    }
});

if (clearBtn) {
    clearBtn.addEventListener("click", function () {
        controls.forEach(function (control) {
            control.value = "";
            // Let custom dropdown components refresh their visible label
            control.dispatchEvent(new Event("change", { bubbles: true }));
        });
        applyFilter();
    });
}

document.addEventListener("tablesorted", applyFilter);

applyFilter();
