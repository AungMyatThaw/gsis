const form = document.getElementById("assign-form");
const selectAll = document.getElementById("select-all");
const rowChecks = Array.from(document.querySelectorAll(".row-check"));
const counter = document.getElementById("selected-count");
const submitBtn = document.getElementById("assign-submit");
const newYear = document.getElementById("new-year");
const newClass = document.getElementById("new-class");

// Only rows the filter is not hiding
function visibleChecks() {
    return rowChecks.filter(function (box) {
        return !box.closest("tr").hidden;
    });
}

function checkedCount() {
    return visibleChecks().filter(function (box) {
        return box.checked;
    }).length;
}

function refresh() {
    const visible = visibleChecks().length;
    const count = checkedCount();

    counter.textContent = count + " of " + visible + " selected";

    selectAll.checked = visible > 0 && count === visible;
    selectAll.indeterminate = count > 0 && count < visible;
    selectAll.disabled = visible === 0;

    submitBtn.disabled = !(count > 0 && newYear.value && newClass.value);
}

// Header checkbox: tick or untick the rows that are shown
selectAll.addEventListener("change", function () {
    visibleChecks().forEach(function (box) {
        box.checked = selectAll.checked;
    });
    refresh();
});

rowChecks.forEach(function (box) {
    box.addEventListener("change", refresh);
});

newYear.addEventListener("change", refresh);
newClass.addEventListener("change", refresh);

// When the filter changes, untick the rows that just disappeared
document.addEventListener("livefilter", function () {
    rowChecks.forEach(function (box) {
        if (box.closest("tr").hidden) {
            box.checked = false;
        }
    });
    refresh();
});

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
