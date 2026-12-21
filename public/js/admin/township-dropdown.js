document.addEventListener("DOMContentLoaded", function () {
    // Init TomSelect inside a specific dialog so the dropdown stays in the
    // dialog's top layer and is not hidden behind the modal backdrop.
    function initTownshipSelect(dialog) {
        dialog.querySelectorAll(".township-searchable").forEach(function (el) {
            // Prevent double-initialization if the modal is opened more than once
            if (el.tomselect) return;

            new TomSelect(el, {
                create: false,
                sortField: {
                    field: "text",
                    direction: "asc",
                },
                placeholder: "Type to search township...",
                dropdownParent: dialog, // <-- KEY FIX: inside the modal, not body
                maxOptions: 50,
                onDropdownOpen: function () {
                    const rect = this.control.getBoundingClientRect();
                    const dropdown = this.dropdown;
                    dropdown.style.position = "fixed";
                    dropdown.style.top = rect.bottom + "px";
                    dropdown.style.left = rect.left + "px";
                    dropdown.style.width = rect.width + "px";
                    dropdown.style.zIndex = "999999";
                },
            });
        });
    }

    // Initialize when Add or Edit modal is opened by clicking its button
    document
        .querySelectorAll(
            '[data-modal-open="student-add-modal"], [data-modal-open="student-edit-modal"]',
        )
        .forEach(function (btn) {
            btn.addEventListener("click", function () {
                const dialog = document.getElementById(btn.dataset.modalOpen);
                if (dialog) {
                    initTownshipSelect(dialog);
                }
            });
        });

    // Also initialize if a modal re-opens automatically after failed validation
    // (modal.js shows dialogs that have data-open="true")
    document
        .querySelectorAll(
            'dialog[data-open="true"]#student-add-modal, dialog[data-open="true"]#student-edit-modal',
        )
        .forEach(function (dialog) {
            initTownshipSelect(dialog);
        });
});
