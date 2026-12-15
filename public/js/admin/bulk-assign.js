const form = document.getElementById("assign-form");
const selectAll = document.getElementById("select-all");
const rowChecks = Array.from(document.querySelectorAll(".row-check"));
const counter = document.getElementById("selected-count");
const submitBtn = document.getElementById("assign-submit");
const newYear = document.getElementById("new-year");
const newClass = document.getElementById("new-class");

function checkedCount() {
    return rowChecks.filter(function (box) {
        return box.checked;
    }).length;
}

// Update everything that depends on what is ticked
function refresh() {
    const count = checkedCount();

    counter.textContent = count + " selected";

    // Header box: ticked = all, dash = some, empty = none
    selectAll.checked = rowChecks.length > 0 && count === rowChecks.length;
    selectAll.indeterminate = count > 0 && count < rowChecks.length;

    // The button works only when students AND both new values are chosen
    submitBtn.disabled = !(count > 0 && newYear.value && newClass.value);
}

// Header checkbox: tick or untick every row that is shown
selectAll.addEventListener("change", function () {
    rowChecks.forEach(function (box) {
        box.checked = selectAll.checked;
    });
    refresh();
});

rowChecks.forEach(function (box) {
    box.addEventListener("change", refresh);
});

newYear.addEventListener("change", refresh);
newClass.addEventListener("change", refresh);

// Ask once before changing many students
form.addEventListener("submit", function (event) {
    const year = newYear.options[newYear.selectedIndex].text.trim();
    const grade = newClass.options[newClass.selectedIndex].text.trim();

    if (
        !confirm(
            "Assign " +
                checkedCount() +
                " student(s) to " +
                year +
                " / " +
                grade +
                "?",
        )
    ) {
        event.preventDefault();
    }
});

refresh();
