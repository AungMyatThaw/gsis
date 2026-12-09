// 1. Any button with data-modal-open="some-id" opens the dialog with that id
document.querySelectorAll("[data-modal-open]").forEach(function (button) {
    button.addEventListener("click", function () {
        document.getElementById(button.dataset.modalOpen).showModal();
    });
});

// 2. Any button with data-modal-close closes the dialog it is inside
document.querySelectorAll("[data-modal-close]").forEach(function (button) {
    button.addEventListener("click", function () {
        button.closest("dialog").close();
    });
});

// 3. Clicking the dark background closes the dialog
document.querySelectorAll("dialog.faq-modal").forEach(function (dialog) {
    dialog.addEventListener("click", function (event) {
        if (event.target === dialog) {
            dialog.close();
        }
    });
});

// 4. If the server asked for it (after a failed save), open the dialog on page load
document
    .querySelectorAll('dialog[data-open="true"]')
    .forEach(function (dialog) {
        dialog.showModal();
    });
