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

// 3. Clicking the dark background closes the dialog (only when mousedown also started on backdrop)
//    and closing resets form inputs and client/inline validation errors
document.querySelectorAll("dialog.app-modal").forEach(function (dialog) {
    let mouseDownTarget = null;
    dialog.addEventListener("mousedown", function (event) {
        mouseDownTarget = event.target;
    });
    dialog.addEventListener("click", function (event) {
        if (event.target === dialog && mouseDownTarget === dialog) {
            dialog.close();
        }
        mouseDownTarget = null;
    });
    dialog.addEventListener("close", function () {
        dialog.querySelectorAll(".is-invalid, .gsis-select--error").forEach(function (el) {
            el.classList.remove("is-invalid", "gsis-select--error");
        });
        dialog.querySelectorAll("[aria-invalid]").forEach(function (el) {
            el.removeAttribute("aria-invalid");
        });
        dialog
            .querySelectorAll(
                ".app-error, .gsis-field-error, .invalid-feedback, .field-error",
            )
            .forEach(function (el) {
                el.remove();
            });
        const form = dialog.querySelector("form");
        if (form) {
            form.reset();
            form.querySelectorAll("select").forEach(function (select) {
                select.dispatchEvent(new Event("change", { bubbles: true }));
            });
        }
        dialog.querySelectorAll("[data-carousel-upload-field]").forEach(function (field) {
            if (typeof field.__resetCarouselDropzone === "function") {
                field.__resetCarouselDropzone();
            }
        });
    });
});

// 4. After a failed save, the server marks a dialog with data-open="true"
document
    .querySelectorAll('dialog[data-open="true"]')
    .forEach(function (dialog) {
        dialog.showModal();
    });

// 5. Carousel drag-and-drop image uploader (max 4) + existing & queued draggable preview + validation
document.querySelectorAll("[data-carousel-upload-field]").forEach(function (field) {
    const dropzone = field.querySelector("[data-carousel-dropzone]");
    const input = field.querySelector("[data-carousel-file-input]");
    const listEl = field.querySelector("[data-carousel-preview-list]");
    const counterEl = field.querySelector("[data-carousel-counter]");
    const removeIdsContainer = field.querySelector("[data-carousel-remove-ids]");
    const orderInputsContainer = field.querySelector("[data-carousel-order-inputs]");
    const form = field.closest("form");
    const dialog = field.closest("dialog");
    const maxFiles = parseInt(dropzone?.dataset.maxFiles || "4", 10);

    const initialListHtml = listEl ? listEl.innerHTML : "";
    let queuedFiles = [];
    let draggedRow = null;

    function formatSize(bytes) {
        if (!bytes || bytes < 1024) return `${bytes || 0} B`;
        if (bytes < 1024 * 1024) return `${Math.round(bytes / 1024)} KB`;
        return `${(bytes / (1024 * 1024)).toFixed(1)} MB`;
    }

    function clearError() {
        dropzone?.classList.remove("is-invalid");
        field.querySelector(".app-error")?.remove();
    }

    function setError(message) {
        dropzone?.classList.add("is-invalid");
        let errEl = field.querySelector(".app-error");
        if (!errEl) {
            errEl = document.createElement("p");
            errEl.className = "app-error";
            field.appendChild(errEl);
        }
        errEl.textContent = message;
    }

    function getExistingCount() {
        return listEl ? listEl.querySelectorAll("[data-existing-photo-id]").length : 0;
    }

    function updateCounterAndDropzone() {
        const count = getExistingCount() + queuedFiles.length;
        if (counterEl) {
            counterEl.textContent = `${count} / ${maxFiles} photos`;
        }
        if (listEl) {
            listEl.hidden = count === 0;
        }
        if (dropzone) {
            const disabled = count >= maxFiles;
            dropzone.classList.toggle("is-disabled", disabled);
            dropzone.setAttribute("aria-disabled", disabled ? "true" : "false");
        }
    }

    function syncInputFiles() {
        if (!input) return;
        const dt = new DataTransfer();
        queuedFiles.forEach((f) => dt.items.add(f));
        input.files = dt.files;
    }

    function syncOrderFromDom() {
        if (!listEl) return;
        const reordered = [];
        const orderTokens = [];
        let newIdx = 0;

        Array.from(listEl.children).forEach((row) => {
            if (row.dataset.existingPhotoId) {
                orderTokens.push(`existing:${row.dataset.existingPhotoId}`);
            } else if (row.dataset.queuedIndex !== undefined) {
                const oldIdx = parseInt(row.dataset.queuedIndex, 10);
                const file = queuedFiles[oldIdx];
                if (file) {
                    reordered.push(file);
                    row.dataset.queuedIndex = String(newIdx);
                    orderTokens.push(`new:${newIdx}`);
                    newIdx += 1;
                }
            }
        });

        queuedFiles = reordered;
        syncInputFiles();

        if (orderInputsContainer) {
            orderInputsContainer.innerHTML = "";
            orderTokens.forEach((token) => {
                const hiddenInput = document.createElement("input");
                hiddenInput.type = "hidden";
                hiddenInput.name = "image_order[]";
                hiddenInput.value = token;
                orderInputsContainer.appendChild(hiddenInput);
            });
        }
    }

    function attachDragHandlers(row) {
        row.draggable = true;

        row.addEventListener("dragstart", (event) => {
            draggedRow = row;
            row.classList.add("is-dragging");
            if (event.dataTransfer) {
                event.dataTransfer.effectAllowed = "move";
            }
        });

        row.addEventListener("dragover", (event) => {
            event.preventDefault();
            if (!draggedRow || draggedRow === row) return;
            listEl?.querySelectorAll(".is-drag-over").forEach((el) => {
                if (el !== row) el.classList.remove("is-drag-over");
            });
            row.classList.add("is-drag-over");
        });

        row.addEventListener("dragleave", (event) => {
            if (event.relatedTarget && row.contains(event.relatedTarget)) return;
            row.classList.remove("is-drag-over");
        });

        row.addEventListener("drop", (event) => {
            event.preventDefault();
            row.classList.remove("is-drag-over");
            if (!draggedRow || draggedRow === row || !listEl) return;

            const children = Array.from(listEl.children);
            const draggedIndex = children.indexOf(draggedRow);
            const targetIndex = children.indexOf(row);

            if (draggedIndex < targetIndex) {
                listEl.insertBefore(draggedRow, row.nextSibling);
            } else {
                listEl.insertBefore(draggedRow, row);
            }

            syncOrderFromDom();
        });

        row.addEventListener("dragend", () => {
            row.classList.remove("is-dragging");
            listEl?.querySelectorAll(".is-drag-over").forEach((el) => {
                el.classList.remove("is-drag-over");
            });
            draggedRow = null;
        });
    }

    function bindExistingRows() {
        if (!listEl) return;
        listEl.querySelectorAll("[data-existing-photo-id]").forEach((row) => {
            attachDragHandlers(row);
            row.querySelector("[data-remove-existing-carousel]")?.addEventListener("click", () => {
                const id = row.dataset.existingPhotoId;
                if (removeIdsContainer && id) {
                    const hiddenInput = document.createElement("input");
                    hiddenInput.type = "hidden";
                    hiddenInput.name = "remove_photo_ids[]";
                    hiddenInput.value = id;
                    removeIdsContainer.appendChild(hiddenInput);
                }
                row.remove();
                syncOrderFromDom();
                updateCounterAndDropzone();
            });
        });
    }

    function renderQueuedRow(file, index) {
        if (!listEl) return;
        const reader = new FileReader();
        reader.onload = function (e) {
            const row = document.createElement("div");
            row.className = "app-file-row";
            row.dataset.queuedIndex = String(index);

            const dragHandle = document.createElement("span");
            dragHandle.className = "app-file-drag";
            dragHandle.setAttribute("aria-hidden", "true");
            dragHandle.innerHTML = '<i class="ti ti-grip-vertical"></i>';

            const thumb = document.createElement("div");
            thumb.className = "app-file-thumb";
            const img = document.createElement("img");
            img.src = e.target.result;
            img.alt = file.name;
            thumb.appendChild(img);

            const meta = document.createElement("div");
            meta.className = "app-file-meta";
            const nameEl = document.createElement("span");
            nameEl.className = "app-file-name";
            nameEl.textContent = file.name;
            const sizeEl = document.createElement("span");
            sizeEl.className = "app-file-size";
            sizeEl.textContent = formatSize(file.size);
            meta.appendChild(nameEl);
            meta.appendChild(sizeEl);

            const removeBtn = document.createElement("button");
            removeBtn.type = "button";
            removeBtn.className = "app-file-remove";
            removeBtn.setAttribute("aria-label", "Remove image");
            removeBtn.innerHTML = '<i class="ti ti-trash" aria-hidden="true"></i>';
            removeBtn.addEventListener("click", function () {
                const currentIdx = parseInt(row.dataset.queuedIndex || "-1", 10);
                if (currentIdx >= 0) {
                    queuedFiles.splice(currentIdx, 1);
                }
                rebuildQueuedRows();
            });

            row.appendChild(dragHandle);
            row.appendChild(thumb);
            row.appendChild(meta);
            row.appendChild(removeBtn);
            attachDragHandlers(row);
            listEl.appendChild(row);
        };
        reader.readAsDataURL(file);
    }

    function rebuildQueuedRows() {
        if (!listEl) return;
        listEl.querySelectorAll("[data-queued-index]").forEach((el) => el.remove());
        queuedFiles.forEach((file, idx) => renderQueuedRow(file, idx));
        syncInputFiles();
        updateCounterAndDropzone();
    }

    function addFiles(incoming) {
        const validImages = incoming.filter((f) => f.type.startsWith("image/"));
        if (validImages.length === 0) return;

        clearError();

        const currentTotal = getExistingCount() + queuedFiles.length;
        const remaining = Math.max(0, maxFiles - currentTotal);
        if (remaining === 0) {
            window.showGsisAlert?.("error", `You can upload a maximum of ${maxFiles} photos.`);
            syncInputFiles();
            return;
        }
        if (validImages.length > remaining) {
            queuedFiles = queuedFiles.concat(validImages.slice(0, remaining));
            rebuildQueuedRows();
            window.showGsisAlert?.("error", `You can upload a maximum of ${maxFiles} photos. Only ${maxFiles} photos were kept.`);
            return;
        }

        queuedFiles = queuedFiles.concat(validImages);
        rebuildQueuedRows();
    }

    if (dropzone) {
        dropzone.addEventListener("click", () => {
            if (dropzone.classList.contains("is-disabled")) return;
            input?.click();
        });
        dropzone.addEventListener("keydown", function (event) {
            if (dropzone.classList.contains("is-disabled")) return;
            if (event.key === "Enter" || event.key === " ") {
                event.preventDefault();
                input?.click();
            }
        });
        dropzone.addEventListener("dragover", function (event) {
            event.preventDefault();
            if (dropzone.classList.contains("is-disabled")) return;
            dropzone.classList.add("is-dragover");
        });
        dropzone.addEventListener("dragleave", function () {
            dropzone.classList.remove("is-dragover");
        });
        dropzone.addEventListener("drop", function (event) {
            event.preventDefault();
            dropzone.classList.remove("is-dragover");
            if (dropzone.classList.contains("is-disabled")) return;
            addFiles(Array.from(event.dataTransfer?.files || []));
        });
    }

    input?.addEventListener("change", function () {
        addFiles(Array.from(input.files || []));
    });

    if (form && dialog?.id === "carousel-add-modal") {
        form.addEventListener("submit", function (event) {
            const total = getExistingCount() + queuedFiles.length;
            if (total === 0) {
                event.preventDefault();
                setError("Please upload at least one photo.");
                window.showGsisAlert?.("error", "Please fill in all required inputs.");
                dropzone?.focus();
                return;
            }
            syncOrderFromDom();
        });
    }

    field.__resetCarouselDropzone = function () {
        queuedFiles = [];
        if (input) input.value = "";
        if (removeIdsContainer) removeIdsContainer.innerHTML = "";
        if (orderInputsContainer) orderInputsContainer.innerHTML = "";
        if (listEl) {
            listEl.innerHTML = initialListHtml;
        }
        bindExistingRows();
        clearError();
        updateCounterAndDropzone();
    };

    bindExistingRows();
    updateCounterAndDropzone();
});

// 6. Client-side validation for FAQ, Job Vacancy, and admin dashboard add/edit modals
function createValidationRule(name, label, options) {
    return Object.assign(
        {
            name: name,
            label: label,
            type: "text",
            required: true,
        },
        options || {},
    );
}

function adminUserValidationRules(includeEmail, includePassword, passwordOptions) {
    const rules = [
        createValidationRule("name", "Name", { max: 250 }),
    ];

    if (includeEmail) {
        rules.push(
            createValidationRule("email", "Email", {
                type: "email",
                max: 255,
            }),
        );
    }

    rules.push(createValidationRule("phone", "Phone", { type: "phone" }));

    if (includePassword) {
        rules.push(
            createValidationRule(
                "password",
                "Password",
                Object.assign(
                    {
                        type: "password",
                        min: 6,
                        max: 100,
                    },
                    passwordOptions || {},
                ),
            ),
        );
    }

    return rules;
}

function studentValidationRules(includeEnrollment) {
    const rules = [
        createValidationRule("name", "Name", { max: 250 }),
        createValidationRule("phone", "Phone", { type: "phone" }),
        createValidationRule("password", "Password", {
            type: "password",
            min: 5,
            max: 10,
        }),
        createValidationRule("dob", "Date of Birth", {
            type: "date",
            maxDateMessage: "Date of birth must be in the past.",
        }),
        createValidationRule("address", "Township / Address", {
            type: "select",
        }),
    ];

    if (includeEnrollment) {
        rules.push(
            createValidationRule("academic_year_id", "Academic Year", {
                type: "select",
            }),
            createValidationRule("class_id", "Class / Grade", {
                type: "select",
            }),
        );
    }

    return rules;
}

function academicYearValidationRules() {
    return [
        createValidationRule("year_name", "Academic Year", {
            type: "year",
            requiredMessage: "Please enter an academic year.",
            patternMessage: "Use the format 2026-2027.",
        }),
    ];
}

const MODAL_VALIDATION_RULES = {
    "faq-add-modal": [
        createValidationRule("question", "Question", { max: 255 }),
        createValidationRule("answer", "Answer"),
    ],
    "faq-edit-modal": [
        createValidationRule("question", "Question", { max: 255 }),
        createValidationRule("answer", "Answer"),
    ],
    "job-vacancy-add-modal": [
        createValidationRule("title", "Job Title", { max: 255 }),
        createValidationRule("published_at", "Published Date", {
            type: "date",
            maxDateMessage: "Published Date cannot be in the future.",
        }),
        createValidationRule("description", "Description", { type: "rich" }),
    ],
    "job-vacancy-edit-modal": [
        createValidationRule("title", "Job Title", { max: 255 }),
        createValidationRule("published_at", "Published Date", {
            type: "date",
            maxDateMessage: "Published Date cannot be in the future.",
        }),
        createValidationRule("description", "Description", { type: "rich" }),
    ],
    "page-admin-add-modal": adminUserValidationRules(false, true),
    "page-admin-edit-modal": adminUserValidationRules(false, false),
    "page-admin-reset-password-modal": [
        createValidationRule("password", "Password", {
            type: "password",
            min: 6,
            max: 100,
        }),
    ],
    "super-admin-add-modal": adminUserValidationRules(true, true, {
        max: 250,
    }),
    "super-admin-edit-modal": adminUserValidationRules(true, false),
    "student-add-modal": studentValidationRules(true),
    "student-edit-modal": studentValidationRules(false),
    "year-add-modal": academicYearValidationRules(),
    "year-edit-modal": academicYearValidationRules(),
};

function isBlankDescriptionValue(value) {
    return (
        String(value ?? "")
            .replace(/<[^>]*>/g, " ")
            .replace(/&nbsp;|&#160;/gi, " ")
            .replace(/\s+/g, " ")
            .trim() === ""
    );
}

function isValidDateValue(value) {
    if (!/^\d{4}-\d{2}-\d{2}$/.test(value)) {
        return false;
    }

    const parts = value.split("-").map(Number);
    const date = new Date(parts[0], parts[1] - 1, parts[2]);

    return (
        date.getFullYear() === parts[0] &&
        date.getMonth() === parts[1] - 1 &&
        date.getDate() === parts[2]
    );
}

function getValidationMessage(control, rule) {
    const value = String(control.value ?? "");
    const trimmed = value.trim();
    const type = rule.type || "text";

    if (rule.required) {
        const isBlank =
            type === "rich" ? isBlankDescriptionValue(value) : trimmed === "";

        if (isBlank) {
            return rule.requiredMessage || `${rule.label} is required.`;
        }
    }

    if (type === "rich" || type === "select") {
        return null;
    }

    if (type === "year") {
        if (!/^\d{4}-\d{4}$/.test(value)) {
            return (
                rule.patternMessage || "Use the format 2026-2027."
            );
        }
        return null;
    }

    if (type === "phone") {
        if (!/^\d{7,12}$/.test(trimmed)) {
            return (
                rule.patternMessage ||
                "Phone must contain numbers only (7 to 12 digits)."
            );
        }
        return null;
    }

    if (type === "password") {
        if (rule.min && value.length < rule.min) {
            return (
                rule.minMessage ||
                `Password must be at least ${rule.min} characters.`
            );
        }
        if (rule.max && value.length > rule.max) {
            return (
                rule.maxMessage ||
                `Password must not be more than ${rule.max} characters.`
            );
        }
        return null;
    }

    if (rule.max && value.length > rule.max) {
        return (
            rule.maxMessage ||
            `${rule.label} must not be more than ${rule.max} characters.`
        );
    }

    if (type === "email") {
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(trimmed)) {
            return (
                rule.patternMessage ||
                "Please enter a valid email address."
            );
        }
        return null;
    }

    if (type === "date") {
        if (!isValidDateValue(trimmed)) {
            return rule.patternMessage || "Please enter a valid date.";
        }

        const maxDate = control.getAttribute("max");
        if (maxDate && trimmed > maxDate) {
            return (
                rule.maxDateMessage ||
                `${rule.label} cannot be in the future.`
            );
        }
        return null;
    }

    return null;
}

function clearValidationError(control) {
    const selectField = control.closest(".gsis-field");
    if (selectField) {
        const trigger = selectField.querySelector(
            "[data-dropdown-trigger]",
        );
        trigger?.classList.remove("gsis-select--error");
        trigger?.removeAttribute("aria-invalid");
        selectField
            .querySelectorAll(".gsis-field-error")
            .forEach(function (el) {
                el.remove();
            });
        return;
    }

    control
        .closest(".job-description-editor")
        ?.classList.remove("is-invalid");
    control.classList.remove("is-invalid");
    control.removeAttribute("aria-invalid");

    control
        .closest(".app-field")
        ?.querySelectorAll(".app-error")
        .forEach(function (el) {
            el.remove();
        });
}

function setValidationError(control, message) {
    const selectField = control.closest(".gsis-field");
    if (selectField) {
        const trigger = selectField.querySelector(
            "[data-dropdown-trigger]",
        );
        trigger?.classList.add("gsis-select--error");
        trigger?.setAttribute("aria-invalid", "true");

        let errorEl = selectField.querySelector(".gsis-field-error");
        if (!errorEl) {
            errorEl = document.createElement("p");
            errorEl.className = "gsis-field-error";
            selectField.appendChild(errorEl);
        }
        errorEl.textContent = message;
        return;
    }

    control.classList.add("is-invalid");
    control.setAttribute("aria-invalid", "true");

    const descriptionEditor = control.closest(".job-description-editor");
    if (descriptionEditor) {
        descriptionEditor.classList.add("is-invalid");
    }

    const field = control.closest(".app-field");
    if (!field) {
        return;
    }

    let errorEl = field.querySelector(".app-error");
    if (!errorEl) {
        errorEl = document.createElement("p");
        errorEl.className = "app-error";
        field.appendChild(errorEl);
    }
    errorEl.textContent = message;
}

function focusInvalidControl(control) {
    const selectField = control.closest(".gsis-field");
    if (selectField) {
        const trigger = selectField.querySelector(
            "[data-dropdown-trigger]",
        );
        if (trigger) {
            trigger.focus();
            return;
        }
    }

    const descriptionEditor = control.closest(".job-description-editor");
    if (descriptionEditor) {
        const editable = descriptionEditor.querySelector(".ql-editor");
        if (editable) {
            editable.focus();
            return;
        }
    }

    control.focus();
}

Object.keys(MODAL_VALIDATION_RULES).forEach(function (modalId) {
    const dialog = document.getElementById(modalId);
    const form = dialog?.querySelector("form");
    if (!dialog || !form) {
        return;
    }

    const rules = MODAL_VALIDATION_RULES[modalId];

    rules.forEach(function (rule) {
        const control = form.querySelector(
            '[name="' + rule.name + '"]',
        );
        if (!control) {
            return;
        }

        const clear = function () {
            clearValidationError(control);
        };
        control.addEventListener("input", clear);
        control.addEventListener("change", clear);
    });

    form.addEventListener("submit", function (event) {
        let firstInvalid = null;

        rules.forEach(function (rule) {
            const control = form.querySelector(
                '[name="' + rule.name + '"]',
            );
            if (!control) {
                return;
            }

            clearValidationError(control);
            const message = getValidationMessage(control, rule);

            if (!message) {
                return;
            }

            setValidationError(control, message);
            if (!firstInvalid) {
                firstInvalid = control;
            }
        });

        if (firstInvalid) {
            event.preventDefault();
            window.showGsisAlert?.(
                "error",
                "Please fix the highlighted fields before submitting.",
            );
            focusInvalidControl(firstInvalid);
        }
    });
});
