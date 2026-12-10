// 1. Buttons with data-modal-open="dialog-id" open that dialog
document.querySelectorAll("[data-modal-open]").forEach(function (button) {
    button.addEventListener("click", function () {
        const dialog = document.getElementById(button.dataset.modalOpen);
        const form = dialog.querySelector("form");

        // Optional: point the form at this row's URL
        if (button.dataset.action) {
            form.action = button.dataset.action;
        }

        // Optional: fill inputs from JSON, e.g. {"question":"Hi","answer":"Yes"}
        if (button.dataset.fill) {
            const values = JSON.parse(button.dataset.fill);
            Object.keys(values).forEach(function (name) {
                const field = form.querySelector('[name="' + name + '"]');
                if (field) {
                    field.value = values[name];
                }
            });
        }

        // Optional: show text inside the dialog (the delete message)
        if (button.dataset.text !== undefined) {
            const target = dialog.querySelector("[data-modal-text]");
            if (target) {
                target.textContent = button.dataset.text;
            }
        }

        dialog.showModal();
    });
});

// 2. Cancel buttons close the dialog they are inside
document.querySelectorAll("[data-modal-close]").forEach(function (button) {
    button.addEventListener("click", function () {
        button.closest("dialog").close();
    });
});

// 3. Clicking the dark background closes the dialog
document.querySelectorAll("dialog.app-modal").forEach(function (dialog) {
    dialog.addEventListener("click", function (event) {
        if (event.target === dialog) {
            dialog.close();
        }
    });
});

// 4. After a failed save, the server marks a dialog with data-open="true"
document
    .querySelectorAll('dialog[data-open="true"]')
    .forEach(function (dialog) {
        dialog.showModal();
    });
