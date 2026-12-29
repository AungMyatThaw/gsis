// 1. Buttons with data-modal-open="dialog-id" open that dialog
document.querySelectorAll("[data-modal-open]").forEach(function (button) {
    button.addEventListener("click", function () {
        // Blocked deletion: show a notice with only an OK button instead of
        // the delete confirmation. The server decides whether it is blocked.
        if (button.dataset.blockedMessage) {
            const blockedDialog = document.getElementById(
                button.dataset.modalBlocked,
            );

            if (blockedDialog) {
                blockedDialog.querySelector("[data-modal-text]").textContent =
                    button.dataset.blockedMessage;
                blockedDialog.showModal();
                return;
            }
        }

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
                if (!field) {
                    return;
                }

                const value = values[name];

                // If a select is handed a value that has no matching option
                // (e.g. a legacy address not in the township list), add it so
                // the field can still display the saved value.
                if (
                    field.tagName === "SELECT" &&
                    value !== null &&
                    value !== undefined &&
                    value !== ""
                ) {
                    const stringValue = String(value);
                    const hasOption = Array.from(field.options).some(
                        function (option) {
                            return option.value === stringValue;
                        },
                    );

                    if (!hasOption) {
                        const option = document.createElement("option");
                        option.value = stringValue;
                        option.textContent = stringValue;
                        field.appendChild(option);

                        if (field.tomselect) {
                            field.tomselect.addOption({
                                value: stringValue,
                                text: stringValue,
                            });
                        }
                    }
                }

                field.value =
                    value === null || value === undefined ? "" : value;

                if (field.matches("[data-description-input]")) {
                    field.dispatchEvent(
                        new Event("description:fill", { bubbles: true }),
                    );
                }

                // Custom dropdown component reads from the native select
                if (field.tagName === "SELECT") {
                    field.dispatchEvent(new Event("change", { bubbles: true }));
                }

                // TomSelect-enhanced selects (e.g. township) keep their own
                // state, so sync them too or they show the previous value.
                if (field.tomselect) {
                    field.tomselect.setValue(field.value, true);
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
