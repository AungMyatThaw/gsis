// const form = document.getElementById("assign-form");
// const selectAll = document.getElementById("select-all");
// const rowChecks = Array.from(document.querySelectorAll(".row-check"));
// const counter = document.getElementById("selected-count");
// const submitBtn = document.getElementById("assign-submit");
// const newYear = document.getElementById("new-year");
// const newClass = document.getElementById("new-class");
// const confirmDialog = document.getElementById("assign-confirm-modal");

// // Only rows the filter is not hiding
// function visibleChecks() {
//     return rowChecks.filter(function (box) {
//         return !box.closest("tr").hidden;
//     });
// }

// function checkedCount() {
//     return visibleChecks().filter(function (box) {
//         return box.checked;
//     }).length;
// }

// function refresh() {
//     const visible = visibleChecks().length;
//     const count = checkedCount();

//     counter.textContent = count + " of " + visible + " selected";

//     selectAll.checked = visible > 0 && count === visible;
//     selectAll.indeterminate = count > 0 && count < visible;
//     selectAll.disabled = visible === 0;

//     submitBtn.disabled = !(count > 0 && newYear.value && newClass.value);
// }

// // Header checkbox: tick or untick the rows that are shown
// selectAll.addEventListener("change", function () {
//     visibleChecks().forEach(function (box) {
//         box.checked = selectAll.checked;
//     });
//     refresh();
// });

// rowChecks.forEach(function (box) {
//     box.addEventListener("change", refresh);
// });

// newYear.addEventListener("change", refresh);
// newClass.addEventListener("change", refresh);

// // When the filter changes, untick the rows that just disappeared
// document.addEventListener("livefilter", function () {
//     rowChecks.forEach(function (box) {
//         if (box.closest("tr").hidden) {
//             box.checked = false;
//         }
//     });
//     refresh();
// });

// // "Confirm Assign" no longer submits: it fills in and opens the confirm box
// submitBtn.addEventListener("click", function () {
//     const year = newYear.options[newYear.selectedIndex].text.trim();
//     const grade = newClass.options[newClass.selectedIndex].text.trim();

//     confirmDialog.querySelector("[data-confirm-count]").textContent =
//         checkedCount();
//     confirmDialog.querySelector("[data-confirm-target]").textContent =
//         year + " / " + grade;

//     confirmDialog.showModal();
// });

// // Safety: the form may only be sent while the confirm box is open
// form.addEventListener("submit", function (event) {
//     if (!confirmDialog.open) {
//         event.preventDefault();
//     }
// });

// refresh();

const form = document.getElementById("assign-form");
const selectAll = document.getElementById("select-all");
const rowChecks = Array.from(document.querySelectorAll(".row-check"));
const counter = document.getElementById("selected-count");
const submitBtn = document.getElementById("assign-submit");
const countDisplay = document.getElementById("bulk-selected-count-display");
const curYearDisplay = document.getElementById("bulk-current-year-display");
const curClassDisplay = document.getElementById("bulk-current-class-display");

function visibleChecks() {
    return rowChecks.filter((box) => !box.closest("tr").hidden);
}
function selectedRows() {
    return visibleChecks()
        .filter((box) => box.checked)
        .map((box) => box.closest("tr"));
}
function checkedCount() {
    return selectedRows().length;
}

function refresh() {
    const visible = visibleChecks().length;
    const count = checkedCount();
    counter.textContent = count + " of " + visible + " selected";
    selectAll.checked = visible > 0 && count === visible;
    selectAll.indeterminate = count > 0 && count < visible;
    selectAll.disabled = visible === 0;
    submitBtn.disabled = count === 0;
}

selectAll.addEventListener("change", () => {
    visibleChecks().forEach((box) => (box.checked = selectAll.checked));
    refresh();
});
rowChecks.forEach((box) => box.addEventListener("change", refresh));

document.addEventListener("livefilter", () => {
    rowChecks.forEach((box) => {
        if (box.closest("tr").hidden) box.checked = false;
    });
    refresh();
});

// Read a column's badge text for the selected rows; "Multiple" if they differ
function commonValue(rows, cellIndex) {
    const values = new Set(
        rows.map((row) => {
            const cell = row.querySelector(`td:nth-child(${cellIndex})`);
            const badge = cell ? cell.querySelector(".dash-badge") : null;
            return badge ? badge.textContent.trim() : "-";
        }),
    );
    if (values.size === 0) return "-";
    if (values.size === 1) return [...values][0];
    return "Multiple";
}

// Before the modal opens, fill current values from selection
submitBtn.addEventListener("click", () => {
    const rows = selectedRows();
    countDisplay.textContent = rows.length;
    curYearDisplay.textContent = commonValue(rows, 4);
    curClassDisplay.textContent = commonValue(rows, 5);
});

refresh();
