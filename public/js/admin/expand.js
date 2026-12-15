// 1. Click a cut-off cell to show its full text (click again to cut it again)
document.querySelectorAll("[data-expand]").forEach(function (cell) {
    cell.addEventListener("click", function () {
        cell.classList.toggle("is-expanded");
    });
});

// 2. Inputs marked data-digits-only accept numbers only (typing and pasting)
document.querySelectorAll("[data-digits-only]").forEach(function (input) {
    input.addEventListener("input", function () {
        input.value = input.value.replace(/\D/g, "");
    });
});
