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
const newClassSelect = document.getElementById("bulk-new-class");
const gradeWarning = document.getElementById("bulk-grade-warning");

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

// Class id of a selected row (fixed grades are inserted in ascending order,
// so class id order = grade order).
function currentClassId(row) {
    const value = parseInt(row.dataset.class, 10);
    return Number.isNaN(value) ? null : value;
}

// Fill the modal from the current selection and decide whether the grade can
// be changed:
// - all selected students share a class -> grade can change (same or higher)
// - selected students have different classes -> grade is locked, year only
function updateBulkAssignModal() {
    const rows = selectedRows();
    countDisplay.textContent = rows.length;
    curYearDisplay.textContent = commonValue(rows, 4);
    curClassDisplay.textContent = commonValue(rows, 5);

    if (!newClassSelect) {
        return;
    }

    const classIds = new Set(
        rows.map(currentClassId).filter((id) => id !== null),
    );
    const mixedClasses = classIds.size > 1;
    const currentId = classIds.size === 1 ? [...classIds][0] : 0;

    newClassSelect.value = "";
    newClassSelect.disabled = mixedClasses;

    if (gradeWarning) {
        gradeWarning.hidden = !mixedClasses;
    }

    Array.from(newClassSelect.options).forEach((option) => {
        if (option.value === "") {
            option.disabled = false;
            return;
        }

        const id = parseInt(option.value, 10);
        option.disabled = mixedClasses || (currentId > 0 && id < currentId);
    });

    // Let the custom dropdown refresh its label and disabled options
    newClassSelect.dispatchEvent(new Event("change", { bubbles: true }));
}

// Before the modal opens, fill current values from selection
submitBtn.addEventListener("click", updateBulkAssignModal);

refresh();

// If the modal is already open after a validation error, fill it immediately.
if (document.getElementById("bulk-assign-modal")?.open) {
    updateBulkAssignModal();
}
