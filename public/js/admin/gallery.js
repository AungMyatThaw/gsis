/* ================================
   Admin Gallery Modals
   ================================ */
document.addEventListener("DOMContentLoaded", () => {
    const MAX_ALBUM_IMAGES = 15;
    const MONTHS = [
        "Jan",
        "Feb",
        "Mar",
        "Apr",
        "May",
        "Jun",
        "Jul",
        "Aug",
        "Sep",
        "Oct",
        "Nov",
        "Dec",
    ];
    const createModal = document.getElementById("gallery-create-modal");
    const editModal = document.getElementById("gallery-edit-modal");
    const deleteModal = document.getElementById("gallery-delete-modal");
    const albumAddModal = document.getElementById("album-add-photos-modal");
    const albumDeleteModal = document.getElementById(
        "album-delete-photos-modal",
    );
    const modeConfirmModal = document.getElementById(
        "gallery-mode-confirm-modal",
    );
    let pendingModeSwitchModal = null;

    const editCoverIdInput = document.getElementById("edit-cover-gallery-id");
    const editCoverNewIndexInput = document.getElementById(
        "edit-cover-new-index",
    );

    function setGallerySelectValue(selectWrap, value) {
        if (!selectWrap) return;
        const hiddenInput = selectWrap.querySelector('input[type="hidden"]');
        const labelEl = selectWrap.querySelector("[data-gallery-select-label]");
        if (hiddenInput) hiddenInput.value = value;
        if (labelEl) labelEl.textContent = value;

        selectWrap
            .querySelectorAll("[data-gallery-select-option]")
            .forEach((opt) => {
                const selected = opt.dataset.value === value;
                opt.classList.toggle("is-selected", selected);
                opt.setAttribute("aria-selected", selected ? "true" : "false");
            });
    }

    function syncGalleryMonthOptions(modal) {
        if (!modal) return;
        const yearInput = modal.querySelector('input[name="year"]');
        const monthInput = modal.querySelector('input[name="month"]');
        const monthSelectWrap = monthInput?.closest("[data-gallery-select]");
        if (!yearInput || !monthInput || !monthSelectWrap) return;

        const now = new Date();
        const currentYear = now.getFullYear();
        const currentMonthIdx = now.getMonth();
        const yearVal = parseInt(yearInput.value, 10);

        monthSelectWrap
            .querySelectorAll("[data-gallery-select-option]")
            .forEach((opt) => {
                const monthIdx = MONTHS.indexOf(opt.dataset.value || "");
                const isFuture =
                    !Number.isNaN(yearVal) &&
                    (yearVal > currentYear ||
                        (yearVal === currentYear &&
                            monthIdx > currentMonthIdx));

                opt.disabled = isFuture;
                opt.classList.toggle("is-disabled", isFuture);
                opt.setAttribute("aria-disabled", isFuture ? "true" : "false");
            });

        if (!Number.isNaN(yearVal) && yearVal === currentYear) {
            const selectedIdx = MONTHS.indexOf(monthInput.value);
            if (selectedIdx > currentMonthIdx) {
                setGallerySelectValue(monthSelectWrap, MONTHS[currentMonthIdx]);
            }
        }
    }

    function closeAllGallerySelects() {
        document
            .querySelectorAll("[data-gallery-select].is-open")
            .forEach((wrap) => {
                wrap.classList.remove("is-open");
                const trigger = wrap.querySelector(
                    "[data-gallery-select-trigger]",
                );
                if (trigger) trigger.setAttribute("aria-expanded", "false");
            });
    }

    document.querySelectorAll("[data-gallery-select]").forEach((selectWrap) => {
        const trigger = selectWrap.querySelector(
            "[data-gallery-select-trigger]",
        );
        const menu = selectWrap.querySelector("[data-gallery-select-menu]");

        if (trigger && menu) {
            trigger.addEventListener("click", (event) => {
                event.preventDefault();
                event.stopPropagation();
                const wasOpen = selectWrap.classList.contains("is-open");
                closeAllGallerySelects();

                if (!wasOpen) {
                    const rect = trigger.getBoundingClientRect();
                    menu.style.top = `${rect.bottom + 4}px`;
                    menu.style.left = `${rect.left}px`;
                    menu.style.width = `${Math.max(rect.width, 210)}px`;
                    selectWrap.classList.add("is-open");
                    trigger.setAttribute("aria-expanded", "true");
                }
            });
        }

        selectWrap
            .querySelectorAll("[data-gallery-select-option]")
            .forEach((opt) => {
                opt.addEventListener("click", (event) => {
                    event.preventDefault();
                    event.stopPropagation();
                    if (opt.disabled || opt.classList.contains("is-disabled")) {
                        return;
                    }
                    setGallerySelectValue(selectWrap, opt.dataset.value || "");
                    closeAllGallerySelects();
                    if (trigger) {
                        clearGalleryFieldError(trigger);
                    }
                    const hiddenInput = selectWrap.querySelector(
                        'input[type="hidden"]',
                    );
                    if (hiddenInput?.name === "year") {
                        syncGalleryMonthOptions(
                            selectWrap.closest(".gallery-modal"),
                        );
                    }
                });
            });
    });

    document.addEventListener("click", (event) => {
        if (!event.target.closest("[data-gallery-select]")) {
            closeAllGallerySelects();
        }
    });

    function closeAllDotsMenus() {
        document
            .querySelectorAll(".gallery-dots-wrap.is-open")
            .forEach((wrap) => {
                wrap.classList.remove("is-open");
            });
    }

    document.addEventListener("click", (event) => {
        const toggleBtn = event.target.closest("[data-gallery-dots-toggle]");
        if (toggleBtn) {
            event.preventDefault();
            event.stopPropagation();
            const wrap = toggleBtn.closest(".gallery-dots-wrap");
            if (!wrap) return;
            const wasOpen = wrap.classList.contains("is-open");
            closeAllDotsMenus();
            if (!wasOpen) {
                wrap.classList.add("is-open");
            }
            return;
        }

        if (!event.target.closest(".gallery-dots-wrap")) {
            closeAllDotsMenus();
        }
    });

    function createDotsMenu(onSetCover, extraClass = "") {
        const wrap = document.createElement("div");
        wrap.className = `gallery-dots-wrap ${extraClass}`.trim();

        const dotsBtn = document.createElement("button");
        dotsBtn.type = "button";
        dotsBtn.className = "gallery-dots-btn";
        dotsBtn.setAttribute("aria-label", "Photo options");
        dotsBtn.innerHTML =
            '<i class="ti ti-dots-vertical" aria-hidden="true"></i>';
        dotsBtn.addEventListener("click", (event) => {
            event.preventDefault();
            event.stopPropagation();
            const wasOpen = wrap.classList.contains("is-open");
            closeAllDotsMenus();
            if (!wasOpen) {
                wrap.classList.add("is-open");
            }
        });

        const menu = document.createElement("div");
        menu.className = "gallery-dots-menu";

        const setCoverBtn = document.createElement("button");
        setCoverBtn.type = "button";
        setCoverBtn.className = "gallery-dots-item";
        setCoverBtn.innerHTML =
            '<i class="ti ti-photo-star" aria-hidden="true"></i><span>Set cover photo</span>';
        setCoverBtn.addEventListener("click", (event) => {
            event.preventDefault();
            event.stopPropagation();
            closeAllDotsMenus();
            onSetCover();
        });

        menu.appendChild(setCoverBtn);
        wrap.appendChild(dotsBtn);
        wrap.appendChild(menu);

        return wrap;
    }

    function openModal(dialog) {
        if (!dialog) return;
        dialog.setAttribute("open", "");
        dialog.classList.add("is-open");
        syncGalleryMonthOptions(dialog);
    }

    function closeModal(dialog) {
        if (!dialog) return;
        dialog.removeAttribute("open");
        dialog.classList.remove("is-open");

        dialog
            .querySelectorAll(".is-invalid")
            .forEach((el) => el.classList.remove("is-invalid"));
        dialog
            .querySelectorAll(".gallery-error-client")
            .forEach((el) => el.remove());

        if (
            dialog.id === "gallery-create-modal" ||
            dialog.id === "album-add-modal"
        ) {
            const form = dialog.querySelector("form");
            form?.reset();
            resetDropzone(dialog);
            setActiveTab(dialog, 0);

            dialog
                .querySelectorAll("[data-gallery-select]")
                .forEach((selectWrap) => {
                    const hiddenInput = selectWrap.querySelector(
                        'input[type="hidden"]',
                    );
                    const labelEl = selectWrap.querySelector(
                        "[data-gallery-select-label]",
                    );
                    if (hiddenInput) {
                        setGallerySelectValue(
                            selectWrap,
                            hiddenInput.value || "",
                        );
                    }
                });
            syncGalleryMonthOptions(dialog);
        } else if (dialog.id === "gallery-edit-modal") {
            dialog.querySelector("form")?.reset();
        }
    }

    function showErrorAlert(message) {
        if (typeof window.showGsisAlert === "function") {
            window.showGsisAlert("error", message);
        }
    }

    function formatFileSize(bytes) {
        if (bytes < 1024) return `${bytes} B`;
        if (bytes < 1024 * 1024) return `${Math.round(bytes / 1024)} KB`;
        return `${(bytes / (1024 * 1024)).toFixed(1)} MB`;
    }

    function getActiveTabIndex(modal) {
        const activeTab = modal?.querySelector(".gallery-tab.is-active");
        return activeTab ? Number(activeTab.dataset.galleryTab || 0) : 0;
    }

    function setActiveTab(modal, index) {
        if (!modal) return;

        const tabs = Array.from(modal.querySelectorAll("[data-gallery-tab]"));
        const panels = Array.from(
            modal.querySelectorAll("[data-gallery-panel]"),
        );
        const nextBtn = modal.querySelector("[data-gallery-next]");
        const submitBtn = modal.querySelector("[data-gallery-submit]");

        if (tabs.length === 0 || panels.length === 0) return;

        const targetIndex = Math.max(0, Math.min(tabs.length - 1, index));

        tabs.forEach((tab) => {
            const isActive = Number(tab.dataset.galleryTab) === targetIndex;
            tab.classList.toggle("is-active", isActive);
            tab.setAttribute("aria-selected", isActive ? "true" : "false");
            if (isActive && typeof tab.scrollIntoView === "function") {
                tab.scrollIntoView({
                    behavior: "smooth",
                    inline: "nearest",
                    block: "nearest",
                });
            }
        });

        panels.forEach((panel) => {
            const isActive = Number(panel.dataset.galleryPanel) === targetIndex;
            panel.classList.toggle("is-active", isActive);
            panel.hidden = !isActive;
        });

        syncTabButtons(modal);
    }

    function syncTabButtons(modal) {
        if (!modal) return;
        const tabs = Array.from(modal.querySelectorAll("[data-gallery-tab]"));
        const nextBtn = modal.querySelector("[data-gallery-next]");
        const submitBtn = modal.querySelector("[data-gallery-submit]");
        const activeIndex = getActiveTabIndex(modal);
        const isLastTab = activeIndex === tabs.length - 1;
        const fileInput = modal.querySelector('[data-gallery-upload-field] input[type="file"]');
        const hasPhotos = Boolean(fileInput && fileInput.files && fileInput.files.length > 0);
        const showSave = isLastTab || hasPhotos;

        if (nextBtn) nextBtn.hidden = showSave;
        if (submitBtn) submitBtn.hidden = !showSave;
    }

    function getTitleInput(modal) {
        return modal?.querySelector('input[name="title"]');
    }

    function setGalleryFieldError(controlEl, message) {
        if (!controlEl) return;
        controlEl.classList.add("is-invalid");
        const field = controlEl.closest(".gallery-field");
        if (!field) return;
        let errEl = field.querySelector(".gallery-error-client");
        if (!errEl) {
            errEl = document.createElement("p");
            errEl.className = "gallery-error-client";
            field.appendChild(errEl);
        }
        errEl.textContent = message;
    }

    function clearGalleryFieldError(controlEl) {
        if (!controlEl) return;
        controlEl.classList.remove("is-invalid");
        const field = controlEl.closest(".gallery-field");
        field?.querySelector(".gallery-error-client")?.remove();
    }

    function validateTitleOrAlert(modal) {
        const titleInput = getTitleInput(modal);
        const monthInput = modal?.querySelector('input[name="month"]');
        const monthTrigger = monthInput
            ?.closest("[data-gallery-select]")
            ?.querySelector("[data-gallery-select-trigger]");
        const yearInput = modal?.querySelector('input[name="year"]');
        const yearTrigger = yearInput
            ?.closest("[data-gallery-select]")
            ?.querySelector("[data-gallery-select-trigger]");

        let hasError = false;
        let firstInvalid = null;

        if (titleInput) {
            clearGalleryFieldError(titleInput);
            if (!titleInput.value.trim()) {
                setGalleryFieldError(titleInput, "Title is required.");
                hasError = true;
                firstInvalid = firstInvalid || titleInput;
            }
        }

        if (monthInput && monthTrigger) {
            clearGalleryFieldError(monthTrigger);
            if (!monthInput.value.trim()) {
                setGalleryFieldError(monthTrigger, "Month is required.");
                hasError = true;
                firstInvalid = firstInvalid || monthTrigger;
            }
        }

        if (yearInput) {
            const yearErrorTarget = yearTrigger || yearInput;
            clearGalleryFieldError(yearErrorTarget);
            const now = new Date();
            const currentYear = now.getFullYear();
            const currentMonthIdx = now.getMonth();
            const yearVal = parseInt(yearInput.value, 10);
            if (
                !yearInput.value.trim() ||
                Number.isNaN(yearVal) ||
                yearVal < 1990 ||
                yearVal > currentYear
            ) {
                setGalleryFieldError(
                    yearErrorTarget,
                    `Please enter a valid year (1990-${currentYear}).`,
                );
                hasError = true;
                firstInvalid = firstInvalid || yearErrorTarget;
            } else if (
                yearVal === currentYear &&
                monthInput &&
                monthTrigger &&
                MONTHS.indexOf(monthInput.value) > currentMonthIdx
            ) {
                setGalleryFieldError(
                    monthTrigger,
                    "Month cannot be in the future.",
                );
                hasError = true;
                firstInvalid = firstInvalid || monthTrigger;
            }
        }

        if (hasError) {
            setActiveTab(modal, 0);
            firstInvalid?.focus();
            showErrorAlert("Please fill in all required inputs.");
            return false;
        }

        return true;
    }

    document
        .querySelectorAll(
            '.gallery-modal input[name="title"], .gallery-modal input[name="year"]',
        )
        .forEach((input) => {
            input.addEventListener("input", () => {
                clearGalleryFieldError(input);
                if (input.name === "year") {
                    syncGalleryMonthOptions(input.closest(".gallery-modal"));
                }
            });
        });

    function getUploadMode(modal) {
        const checked = modal?.querySelector(
            'input[name="upload_mode"]:checked',
        );
        return checked ? checked.value : "multiple";
    }

    function getMaxAllowedForInput(modal) {
        if (getUploadMode(modal) === "single") return 1;
        return MAX_ALBUM_IMAGES;
    }

    function setDropzoneError(fieldWrap, message) {
        const errorEl = fieldWrap?.querySelector("[data-dropzone-error]");
        if (!errorEl) return;

        if (message) {
            errorEl.textContent = message;
            errorEl.hidden = false;
        } else {
            errorEl.textContent = "";
            errorEl.hidden = true;
        }
    }

    function updateDropzoneStatus(modal, fieldWrap, count) {
        const statusEl = fieldWrap?.querySelector("[data-dropzone-status]");
        const dropzoneEl = fieldWrap?.querySelector(".gallery-dropzone");
        if (count > 0 && dropzoneEl) {
            clearGalleryFieldError(dropzoneEl);
        }
        const mode = getUploadMode(modal);
        const maxAllowed = mode === "single" ? 1 : getMaxAllowedForInput(modal);
        const isMaxReached = count >= maxAllowed;

        if (dropzoneEl) {
            dropzoneEl.classList.toggle("is-disabled", isMaxReached);
            dropzoneEl.setAttribute(
                "aria-disabled",
                isMaxReached ? "true" : "false",
            );
        }

        if (!statusEl) return;

        if (count > 0) {
            const limitText = mode === "single" ? "1" : String(maxAllowed);
            statusEl.textContent = `${count} / ${limitText} image${count > 1 ? "s" : ""} selected`;
            return;
        }

        if (mode === "single") {
            statusEl.textContent = "You can upload 1 image (JPG, PNG, WEBP).";
        } else {
            statusEl.textContent = `You can upload up to ${maxAllowed} images (JPG, PNG, WEBP).`;
        }
    }

    function renderFileList(modal, fieldWrap, input) {
        const listEl = fieldWrap?.querySelector("[data-dropzone-list]");
        const files = Array.from(input?.files || []);

        syncTabButtons(modal);

        updateDropzoneStatus(modal, fieldWrap, files.length);

        if (!listEl) return;
        listEl.innerHTML = "";

        files.forEach((file, index) => {
            const row = document.createElement("div");
            row.className = "gallery-file-row";

            const thumb = document.createElement("img");
            thumb.className = "gallery-file-thumb";
            thumb.alt = file.name;
            if (file.type && file.type.startsWith("image/")) {
                thumb.src = URL.createObjectURL(file);
                thumb.onload = () => URL.revokeObjectURL(thumb.src);
            }

            const meta = document.createElement("div");
            meta.className = "gallery-file-meta";

            const head = document.createElement("div");
            head.className = "gallery-file-head";

            const nameEl = document.createElement("span");
            nameEl.className = "gallery-file-name";
            nameEl.textContent = file.name;

            const sizeEl = document.createElement("span");
            sizeEl.className = "gallery-file-size";
            sizeEl.textContent = formatFileSize(file.size);

            head.appendChild(nameEl);
            head.appendChild(sizeEl);

            const isNewCover =
                modal.id === "gallery-create-modal"
                    ? index === 0
                    : editCoverNewIndexInput?.value === "0" && index === 0;

            if (isNewCover) {
                const badge = document.createElement("span");
                badge.className = "gallery-cover-badge";
                badge.textContent = "Cover";
                head.appendChild(badge);
            }

            const bar = document.createElement("div");
            bar.className = "gallery-file-bar";
            const fill = document.createElement("div");
            fill.className = "gallery-file-bar-fill";
            fill.style.width = "0%";
            bar.appendChild(fill);

            meta.appendChild(head);
            meta.appendChild(bar);

            const side = document.createElement("div");
            side.className = "gallery-file-side";

            const actionsWrap = document.createElement("div");
            actionsWrap.className = "gallery-file-actions";

            const removeBtn = document.createElement("button");
            removeBtn.type = "button";
            removeBtn.className = "gallery-file-remove";
            removeBtn.setAttribute("aria-label", `Remove ${file.name}`);
            removeBtn.innerHTML =
                '<i class="ti ti-trash" aria-hidden="true"></i>';
            removeBtn.addEventListener("click", () => {
                const dt = new DataTransfer();
                Array.from(input.files || []).forEach((f, i) => {
                    if (i !== index) dt.items.add(f);
                });
                input.files = dt.files;
                setDropzoneError(fieldWrap, "");
                renderFileList(modal, fieldWrap, input);
            });

            const dotsMenu = createDotsMenu(() => {
                const currentFiles = Array.from(input.files || []);
                if (index < 0 || index >= currentFiles.length) return;

                const selectedFile = currentFiles[index];
                const dt = new DataTransfer();
                dt.items.add(selectedFile);
                currentFiles.forEach((f, i) => {
                    if (i !== index) dt.items.add(f);
                });
                input.files = dt.files;

                if (modal.id === "gallery-edit-modal") {
                    if (editCoverIdInput) editCoverIdInput.value = "";
                    if (editCoverNewIndexInput)
                        editCoverNewIndexInput.value = "0";
                    editModal
                        ?.querySelectorAll(".gallery-existing-cover-badge")
                        .forEach((b) => b.remove());
                }

                renderFileList(modal, fieldWrap, input);
            });

            actionsWrap.appendChild(removeBtn);
            actionsWrap.appendChild(dotsMenu);

            const percent = document.createElement("span");
            percent.className = "gallery-file-percent";
            percent.textContent = "0%";

            side.appendChild(actionsWrap);
            side.appendChild(percent);

            row.appendChild(thumb);
            row.appendChild(meta);
            row.appendChild(side);
            listEl.appendChild(row);
        });
    }

    function applySelectedFiles(
        modal,
        fieldWrap,
        input,
        incomingFiles,
        append,
    ) {
        const mode = getUploadMode(modal);
        const maxAllowed = getMaxAllowedForInput(modal);
        const validIncoming = Array.from(incomingFiles || []).filter(
            (file) => file.type && file.type.startsWith("image/"),
        );

        if (validIncoming.length === 0) return;

        if (mode === "single") {
            if (validIncoming.length > 1) {
                setDropzoneError(
                    fieldWrap,
                    "Single image mode allows only 1 image.",
                );
            } else {
                setDropzoneError(fieldWrap, "");
            }

            const dt = new DataTransfer();
            dt.items.add(validIncoming[0]);
            input.files = dt.files;
            renderFileList(modal, fieldWrap, input);
            return;
        }

        const baseFiles = append ? Array.from(input.files || []) : [];
        const combined = [...baseFiles, ...validIncoming];

        if (combined.length > maxAllowed) {
            const msg = `You can upload a maximum of ${MAX_ALBUM_IMAGES} images at one time.`;
            setDropzoneError(fieldWrap, msg);

            const dt = new DataTransfer();
            combined.slice(0, maxAllowed).forEach((file) => dt.items.add(file));
            input.files = dt.files;
            renderFileList(modal, fieldWrap, input);
            return;
        }

        setDropzoneError(fieldWrap, "");
        const dt = new DataTransfer();
        combined.forEach((file) => dt.items.add(file));
        input.files = dt.files;
        renderFileList(modal, fieldWrap, input);
    }

    function syncUploadMode(modal) {
        if (!modal) return;
        const fieldWrap = modal.querySelector("[data-gallery-upload-field]");
        const input = fieldWrap?.querySelector('input[type="file"]');
        if (!fieldWrap || !input) return;

        const mode = getUploadMode(modal);
        input.multiple = mode === "multiple";

        const currentFiles = Array.from(input.files || []);
        if (mode === "single" && currentFiles.length > 1) {
            const dt = new DataTransfer();
            dt.items.add(currentFiles[0]);
            input.files = dt.files;
        }

        setDropzoneError(fieldWrap, "");
        renderFileList(modal, fieldWrap, input);
    }

    function resetDropzone(modal) {
        if (!modal) return;
        const fieldWrap = modal.querySelector("[data-gallery-upload-field]");
        const input = fieldWrap?.querySelector('input[type="file"]');
        const listEl = fieldWrap?.querySelector("[data-dropzone-list]");
        const multipleRadio = modal.querySelector(
            'input[name="upload_mode"][value="multiple"]',
        );
        if (multipleRadio) multipleRadio.checked = true;
        if (listEl) listEl.classList.remove("is-uploading");
        if (input) {
            input.value = "";
            input.multiple = true;
        }
        setDropzoneError(fieldWrap, "");
        renderFileList(modal, fieldWrap, input);
    }

    function updateUploadProgress(modal, percent) {
        const clamped = Math.max(0, Math.min(100, Math.round(percent)));
        modal.querySelectorAll(".gallery-file-bar-fill").forEach((fill) => {
            fill.style.width = `${clamped}%`;
        });
        modal.querySelectorAll(".gallery-file-percent").forEach((label) => {
            label.textContent = `${clamped}%`;
        });
    }

    function showPageLoader() {
        const loader = document.getElementById("gsisPageLoader");
        if (loader) {
            loader.classList.remove("is-hidden");
        }
    }

    [createModal, albumAddModal].forEach((modal) => {
        if (!modal) return;

        const fieldWrap = modal.querySelector("[data-gallery-upload-field]");
        const dropzone = fieldWrap?.querySelector("[data-gallery-dropzone]");
        const input = fieldWrap?.querySelector('input[type="file"]');
        const nextBtn = modal.querySelector("[data-gallery-next]");

        modal.querySelectorAll("[data-gallery-tab]").forEach((tab) => {
            tab.addEventListener("click", () => {
                setActiveTab(modal, Number(tab.dataset.galleryTab || 0));
            });
        });

        if (nextBtn) {
            nextBtn.addEventListener("click", () => {
                const currentIndex = getActiveTabIndex(modal);
                if (currentIndex === 0 && !validateTitleOrAlert(modal)) {
                    return;
                }
                setActiveTab(modal, currentIndex + 1);
            });
        }

        modal.querySelectorAll('input[name="upload_mode"]').forEach((radio) => {
            radio.addEventListener("change", () => {
                if (
                    radio.value === "single" &&
                    input &&
                    input.files.length > 1
                ) {
                    const multipleRadio = modal.querySelector(
                        'input[name="upload_mode"][value="multiple"]',
                    );
                    if (multipleRadio) multipleRadio.checked = true;
                    pendingModeSwitchModal = modal;
                    openModal(modeConfirmModal);
                    return;
                }

                syncUploadMode(modal);
            });
        });

        if (dropzone && input) {
            ["dragenter", "dragover"].forEach((eventName) => {
                dropzone.addEventListener(eventName, (event) => {
                    event.preventDefault();
                    event.stopPropagation();
                    dropzone.classList.add("is-dragover");
                });
            });

            ["dragleave", "dragend"].forEach((eventName) => {
                dropzone.addEventListener(eventName, (event) => {
                    event.preventDefault();
                    event.stopPropagation();
                    dropzone.classList.remove("is-dragover");
                });
            });

            dropzone.addEventListener("drop", (event) => {
                event.preventDefault();
                event.stopPropagation();
                dropzone.classList.remove("is-dragover");

                applySelectedFiles(
                    modal,
                    fieldWrap,
                    input,
                    event.dataTransfer?.files,
                    true,
                );
            });

            input.addEventListener("change", () => {
                applySelectedFiles(modal, fieldWrap, input, input.files, false);
            });
        }
    });

    document.querySelectorAll("[data-gallery-create-open]").forEach((btn) => {
        btn.addEventListener("click", () => {
            if (!createModal) return;
            const titleInput = getTitleInput(createModal);
            if (titleInput) titleInput.value = "";
            resetDropzone(createModal);
            setActiveTab(createModal, 0);
            openModal(createModal);
        });
    });

    document.querySelectorAll("[data-gallery-edit-open]").forEach((btn) => {
        btn.addEventListener("click", (event) => {
            event.preventDefault();
            event.stopPropagation();

            if (!editModal) return;

            const form = document.getElementById("gallery-edit-form");
            const actionCache = document.getElementById(
                "edit-gallery-action-cache",
            );
            const titleInput = document.getElementById("edit-gallery-title");
            const monthInput = document.getElementById("edit-gallery-month");
            const yearInput = document.getElementById("edit-gallery-year");
            const updateUrl = btn.dataset.updateUrl || "#";
            const albumTitle = btn.dataset.albumTitle || "";
            const albumMonth = btn.dataset.albumMonth || "";
            const albumYear = btn.dataset.albumYear || "";

            if (form) form.action = updateUrl;
            if (actionCache) actionCache.value = updateUrl;
            if (titleInput) titleInput.value = albumTitle;
            if (monthInput && albumMonth) {
                setGallerySelectValue(
                    monthInput.closest("[data-gallery-select]"),
                    albumMonth,
                );
            }
            if (yearInput && albumYear) {
                setGallerySelectValue(
                    yearInput.closest("[data-gallery-select]"),
                    albumYear,
                );
            }

            openModal(editModal);
        });
    });

    document.querySelectorAll("[data-gallery-delete-open]").forEach((btn) => {
        btn.addEventListener("click", (event) => {
            event.preventDefault();
            event.stopPropagation();

            if (!deleteModal) return;

            const form = document.getElementById("gallery-delete-form");
            const titleEl = document.getElementById("delete-gallery-title");

            if (form) form.action = btn.dataset.deleteUrl || "#";
            if (titleEl)
                titleEl.textContent = btn.dataset.albumTitle || "this album";

            openModal(deleteModal);
        });
    });

    document.querySelectorAll("[data-gallery-modal-close]").forEach((btn) => {
        btn.addEventListener("click", () => {
            const dialog = btn.closest("dialog");
            closeModal(dialog);
        });
    });

    if (editModal) {
        const editForm = editModal.querySelector("form");
        if (editForm) {
            editForm.addEventListener("submit", (event) => {
                if (!validateTitleOrAlert(editModal)) {
                    event.preventDefault();
                    return;
                }

                editModal.removeAttribute("open");
                editModal.classList.remove("is-open");
            });
        }

        let editMouseDownTarget = null;
        editModal.addEventListener("mousedown", (event) => {
            editMouseDownTarget = event.target;
        });
        editModal.addEventListener("click", (event) => {
            if (
                event.target === editModal &&
                editMouseDownTarget === editModal
            ) {
                closeModal(editModal);
            }
            editMouseDownTarget = null;
        });

        if (editModal.dataset.open === "true") {
            openModal(editModal);
        }
    }

    [createModal, albumAddModal].forEach((dialog) => {
        if (!dialog) return;

        const form = dialog.querySelector("form");
        if (form) {
            form.addEventListener("submit", (event) => {
                event.preventDefault();

                const fieldWrap = dialog.querySelector(
                    "[data-gallery-upload-field]",
                );
                const input = fieldWrap?.querySelector('input[type="file"]');
                const dropzoneEl =
                    fieldWrap?.querySelector(".gallery-dropzone");
                const uploadTabIndex = Math.max(
                    0,
                    dialog.querySelectorAll("[data-gallery-tab]").length - 1,
                );

                let tab0Valid = true;
                if (dialog.id === "gallery-create-modal") {
                    tab0Valid = validateTitleOrAlert(dialog);
                }

                clearGalleryFieldError(dropzoneEl);

                if (!input || input.files.length === 0) {
                    setGalleryFieldError(
                        dropzoneEl,
                        "Please upload at least one photo.",
                    );
                    if (tab0Valid) {
                        setActiveTab(dialog, uploadTabIndex);
                        showErrorAlert("Please fill in all required inputs.");
                    }
                    return;
                }

                if (!tab0Valid) {
                    return;
                }

                if (input && fieldWrap) {
                    const maxAllowed = getMaxAllowedForInput(dialog);
                    if (input.files.length > maxAllowed) {
                        setActiveTab(dialog, uploadTabIndex);
                        setDropzoneError(
                            fieldWrap,
                            `You can upload a maximum of ${MAX_ALBUM_IMAGES} images at one time.`,
                        );
                        showErrorAlert(
                            `You can upload a maximum of ${MAX_ALBUM_IMAGES} images at one time.`,
                        );
                        return;
                    }
                }

                setDropzoneError(fieldWrap, "");

                const submitBtn = form.querySelector("[data-gallery-submit]");
                const cancelBtn = form.querySelector(".btn-gallery-cancel");
                const fileListEl = fieldWrap?.querySelector(
                    "[data-dropzone-list]",
                );
                const originalSubmitText = submitBtn
                    ? submitBtn.textContent
                    : "";

                if (fileListEl) {
                    fileListEl.classList.add("is-uploading");
                    updateUploadProgress(dialog, 0);
                }

                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.textContent = "Uploading...";
                }
                if (cancelBtn) {
                    cancelBtn.disabled = true;
                }

                const xhr = new XMLHttpRequest();
                xhr.open("POST", form.action, true);
                xhr.setRequestHeader("Accept", "application/json");
                xhr.setRequestHeader("X-Requested-With", "XMLHttpRequest");

                xhr.upload.addEventListener("progress", (progressEvent) => {
                    if (!progressEvent.lengthComputable) return;
                    const percent =
                        (progressEvent.loaded / progressEvent.total) * 100;
                    updateUploadProgress(dialog, percent);
                    if (submitBtn) {
                        submitBtn.textContent = `Uploading ${Math.round(percent)}%`;
                    }
                });

                xhr.addEventListener("load", () => {
                    if (xhr.status >= 200 && xhr.status < 300) {
                        updateUploadProgress(dialog, 100);
                        let redirectUrl = window.location.href;
                        try {
                            const data = JSON.parse(xhr.responseText || "{}");
                            if (data.redirect) {
                                redirectUrl = data.redirect;
                            }
                        } catch (e) {
                            // Keep current URL fallback
                        }

                        closeModal(dialog);
                        showPageLoader();
                        window.location.href = redirectUrl;
                        return;
                    }

                    let errorMessage =
                        "Upload failed. Please check your files and try again.";
                    try {
                        const data = JSON.parse(xhr.responseText || "{}");
                        if (data.errors) {
                            const firstError = Object.values(
                                data.errors,
                            ).flat()[0];
                            if (firstError) errorMessage = firstError;
                        } else if (data.message) {
                            errorMessage = data.message;
                        }
                    } catch (e) {
                        // Keep default error message
                    }

                    showErrorAlert(errorMessage);
                    setDropzoneError(fieldWrap, errorMessage);
                    if (fileListEl) {
                        fileListEl.classList.remove("is-uploading");
                    }
                    if (submitBtn) {
                        submitBtn.disabled = false;
                        submitBtn.textContent = originalSubmitText;
                    }
                    if (cancelBtn) {
                        cancelBtn.disabled = false;
                    }
                });

                xhr.addEventListener("error", () => {
                    const msg = "Upload failed due to a connection error.";
                    showErrorAlert(msg);
                    setDropzoneError(fieldWrap, msg);
                    if (fileListEl) {
                        fileListEl.classList.remove("is-uploading");
                    }
                    if (submitBtn) {
                        submitBtn.disabled = false;
                        submitBtn.textContent = originalSubmitText;
                    }
                    if (cancelBtn) {
                        cancelBtn.disabled = false;
                    }
                });

                xhr.send(new FormData(form));
            });
        }

        let dialogMouseDownTarget = null;
        dialog.addEventListener("mousedown", (event) => {
            dialogMouseDownTarget = event.target;
        });
        dialog.addEventListener("click", (event) => {
            if (event.target === dialog && dialogMouseDownTarget === dialog) {
                closeModal(dialog);
            }
            dialogMouseDownTarget = null;
        });

        if (dialog.dataset.open === "true") {
            setActiveTab(dialog, 0);
            openModal(dialog);
        }
    });

    function submitDeleteWithProgress(dialog, form, onBeforeRedirect) {
        const progressWrap = dialog.querySelector("[data-delete-progress]");
        const percentEl = dialog.querySelector("[data-delete-percent]");
        const barEl = dialog.querySelector("[data-delete-bar]");
        const submitBtn = form.querySelector('button[type="submit"]');
        const cancelBtn = form.querySelector(".btn-gallery-cancel");
        const originalSubmitText = submitBtn ? submitBtn.textContent : "Delete";

        if (progressWrap) progressWrap.hidden = false;
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.textContent = "Deleting...";
        }
        if (cancelBtn) cancelBtn.disabled = true;

        let currentPercent = 10;
        const setProgress = (value) => {
            currentPercent = Math.max(0, Math.min(100, Math.round(value)));
            if (barEl) barEl.style.width = `${currentPercent}%`;
            if (percentEl) percentEl.textContent = `${currentPercent}%`;
        };
        setProgress(10);

        const ticker = setInterval(() => {
            if (currentPercent < 85) {
                setProgress(currentPercent + 15);
            }
        }, 120);

        const xhr = new XMLHttpRequest();
        xhr.open("POST", form.action, true);
        xhr.setRequestHeader("Accept", "application/json");
        xhr.setRequestHeader("X-Requested-With", "XMLHttpRequest");

        xhr.addEventListener("load", () => {
            clearInterval(ticker);

            if (xhr.status >= 200 && xhr.status < 300) {
                setProgress(100);
                let redirectUrl = window.location.href;
                try {
                    const data = JSON.parse(xhr.responseText || "{}");
                    if (data.redirect) redirectUrl = data.redirect;
                } catch (e) {
                    // Keep fallback URL
                }

                if (typeof onBeforeRedirect === "function") {
                    onBeforeRedirect();
                }

                setTimeout(() => {
                    closeModal(dialog);
                    showPageLoader();
                    window.location.href = redirectUrl;
                }, 180);
                return;
            }

            showErrorAlert("Delete failed. Please try again.");
            if (progressWrap) progressWrap.hidden = true;
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.textContent = originalSubmitText;
            }
            if (cancelBtn) cancelBtn.disabled = false;
        });

        xhr.addEventListener("error", () => {
            clearInterval(ticker);
            showErrorAlert("Delete failed due to a connection error.");
            if (progressWrap) progressWrap.hidden = true;
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.textContent = originalSubmitText;
            }
            if (cancelBtn) cancelBtn.disabled = false;
        });

        xhr.send(new FormData(form));
    }

    if (deleteModal) {
        const deleteForm = deleteModal.querySelector("form");
        if (deleteForm) {
            deleteForm.addEventListener("submit", (event) => {
                event.preventDefault();
                submitDeleteWithProgress(deleteModal, deleteForm);
            });
        }

        let deleteMouseDownTarget = null;
        deleteModal.addEventListener("mousedown", (event) => {
            deleteMouseDownTarget = event.target;
        });
        deleteModal.addEventListener("click", (event) => {
            if (
                event.target === deleteModal &&
                deleteMouseDownTarget === deleteModal
            ) {
                closeModal(deleteModal);
            }
            deleteMouseDownTarget = null;
        });
    }

    /* ================================
       Multiple Gallery Admin Actions
       ================================ */
    const photoCheckboxes = Array.from(
        document.querySelectorAll("[data-photo-checkbox]"),
    );
    const editCancelBtn = document.querySelector("[data-album-edit-cancel]");
    const selectAllCheckbox = document.querySelector("[data-album-select-all]");
    const selectedCountEl = document.querySelector("[data-selected-count]");
    const addAlbumPhotosBtn = document.querySelector("[data-album-add-open]");
    const deletePhotosBtn = document.querySelector(
        "[data-album-delete-photos]",
    );
    const multipleAdminNav = document.querySelector(
        ".multiple-gallery-admin-nav",
    );
    const galleryGrid = document.querySelector(".gallery-grid");
    const albumId = multipleAdminNav?.dataset.albumId || "default";
    const selectionStorageKey = `gsis_gallery_selected_${albumId}`;
    let allAlbumPhotoIds = [];
    try {
        const parsedAll = JSON.parse(
            multipleAdminNav?.dataset.allPhotoIds || "[]",
        );
        allAlbumPhotoIds = Array.isArray(parsedAll)
            ? parsedAll.map(String)
            : [];
    } catch (e) {
        allAlbumPhotoIds = [];
    }

    function loadSelectedIds() {
        try {
            const raw = sessionStorage.getItem(selectionStorageKey);
            const parsed = raw ? JSON.parse(raw) : [];
            return new Set(Array.isArray(parsed) ? parsed.map(String) : []);
        } catch (e) {
            return new Set();
        }
    }

    const selectedPhotoIds = loadSelectedIds();

    function saveSelectedIds() {
        try {
            if (selectedPhotoIds.size === 0) {
                sessionStorage.removeItem(selectionStorageKey);
            } else {
                sessionStorage.setItem(
                    selectionStorageKey,
                    JSON.stringify(Array.from(selectedPhotoIds)),
                );
            }
        } catch (e) {
            // Ignore storage errors
        }
    }

    function clearSelectedIds() {
        selectedPhotoIds.clear();
        try {
            sessionStorage.removeItem(selectionStorageKey);
        } catch (e) {
            // Ignore storage errors
        }
    }

    document.querySelectorAll("[data-photo-cover-form]").forEach((coverForm) => {
        coverForm.addEventListener("submit", () => {
            clearSelectedIds();
        });
    });

    document.addEventListener("click", (event) => {
        const link = event.target.closest("a[href]");
        if (!link) return;
        try {
            const targetUrl = new URL(link.href, window.location.origin);
            if (
                targetUrl.origin !== window.location.origin ||
                targetUrl.pathname !== window.location.pathname
            ) {
                clearSelectedIds();
            }
        } catch (e) {
            // Ignore invalid URLs
        }
    });

    function getSelectedPhotoIds() {
        return Array.from(selectedPhotoIds);
    }

    function syncCardVisualState(cb) {
        const item = cb.closest(".multiple-gallery-item");
        if (item) {
            item.classList.toggle("is-selected", cb.checked);
        }
    }

    function isAllAlbumSelected() {
        if (allAlbumPhotoIds.length === 0) {
            return (
                photoCheckboxes.length > 0 &&
                photoCheckboxes.every((cb) => cb.checked)
            );
        }
        return (
            allAlbumPhotoIds.length > 0 &&
            allAlbumPhotoIds.every((id) => selectedPhotoIds.has(id))
        );
    }

    function syncSelectionUI() {
        if (galleryGrid && multipleAdminNav) {
            galleryGrid.classList.add("is-select-mode");
        }

        if (selectedCountEl) {
            selectedCountEl.textContent = `${selectedPhotoIds.size} selected`;
        }

        if (selectAllCheckbox) {
            const allSelected = isAllAlbumSelected();
            selectAllCheckbox.checked = allSelected;
            selectAllCheckbox.indeterminate =
                selectedPhotoIds.size > 0 && !allSelected;
        }

        if (deletePhotosBtn) {
            deletePhotosBtn.disabled = selectedPhotoIds.size === 0;
        }

        if (editCancelBtn) {
            editCancelBtn.hidden = selectedPhotoIds.size === 0;
        }

        photoCheckboxes.forEach(syncCardVisualState);
    }

    photoCheckboxes.forEach((cb) => {
        if (selectedPhotoIds.has(String(cb.value))) {
            cb.checked = true;
        }

        cb.addEventListener("change", () => {
            const id = String(cb.value);
            if (cb.checked) {
                selectedPhotoIds.add(id);
            } else {
                selectedPhotoIds.delete(id);
            }
            saveSelectedIds();
            syncSelectionUI();
        });
    });

    document
        .querySelectorAll(".multiple-gallery-card-footer")
        .forEach((footer) => {
            footer.addEventListener("click", (event) => {
                event.stopPropagation();
            });
        });

    document.querySelectorAll(".multiple-gallery-item").forEach((item) => {
        item.addEventListener("click", (event) => {
            if (!multipleAdminNav) return;
            if (
                event.target.closest(".multiple-gallery-select") ||
                event.target.closest(".multiple-gallery-card-footer")
            ) {
                return;
            }

            const cb = item.querySelector("[data-photo-checkbox]");
            if (!cb) return;

            cb.checked = !cb.checked;
            cb.dispatchEvent(new Event("change"));
        });
    });

    syncSelectionUI();

    document.querySelectorAll(".multiple-gallery-select").forEach((label) => {
        label.addEventListener("click", (event) => {
            event.stopPropagation();
        });
    });

    if (editCancelBtn) {
        editCancelBtn.addEventListener("click", () => {
            clearSelectedIds();
            photoCheckboxes.forEach((cb) => {
                cb.checked = false;
            });
            syncSelectionUI();
        });
    }

    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener("change", () => {
            const targetIds =
                allAlbumPhotoIds.length > 0
                    ? allAlbumPhotoIds
                    : photoCheckboxes.map((cb) => String(cb.value));

            if (selectAllCheckbox.checked) {
                targetIds.forEach((id) => selectedPhotoIds.add(id));
                photoCheckboxes.forEach((cb) => {
                    cb.checked = true;
                });
            } else {
                targetIds.forEach((id) => selectedPhotoIds.delete(id));
                photoCheckboxes.forEach((cb) => {
                    cb.checked = false;
                });
            }

            saveSelectedIds();
            syncSelectionUI();
        });
    }

    if (addAlbumPhotosBtn && albumAddModal) {
        addAlbumPhotosBtn.addEventListener("click", () => {
            resetDropzone(albumAddModal);
            setActiveTab(albumAddModal, 0);
            openModal(albumAddModal);
        });
    }

    if (deletePhotosBtn && albumDeleteModal) {
        deletePhotosBtn.addEventListener("click", () => {
            const selected = getSelectedPhotoIds();
            if (selected.length === 0) {
                showErrorAlert("Please select at least one photo to delete.");
                return;
            }

            const idsContainer = document.getElementById(
                "album-delete-photo-ids",
            );
            const countEl = document.getElementById("album-delete-count");

            if (idsContainer) {
                idsContainer.innerHTML = "";
                selected.forEach((id) => {
                    const hidden = document.createElement("input");
                    hidden.type = "hidden";
                    hidden.name = "photo_ids[]";
                    hidden.value = id;
                    idsContainer.appendChild(hidden);
                });
            }

            if (countEl) {
                countEl.textContent = String(selected.length);
            }

            openModal(albumDeleteModal);
        });

        const deletePhotosForm = albumDeleteModal.querySelector("form");
        if (deletePhotosForm) {
            deletePhotosForm.addEventListener("submit", (event) => {
                event.preventDefault();
                submitDeleteWithProgress(
                    albumDeleteModal,
                    deletePhotosForm,
                    () => {
                        clearSelectedIds();
                    },
                );
            });
        }

        let albumDeleteMouseDownTarget = null;
        albumDeleteModal.addEventListener("mousedown", (event) => {
            albumDeleteMouseDownTarget = event.target;
        });
        albumDeleteModal.addEventListener("click", (event) => {
            if (
                event.target === albumDeleteModal &&
                albumDeleteMouseDownTarget === albumDeleteModal
            ) {
                closeModal(albumDeleteModal);
            }
            albumDeleteMouseDownTarget = null;
        });
    }

    if (modeConfirmModal) {
        modeConfirmModal
            .querySelectorAll("[data-mode-confirm-cancel]")
            .forEach((btn) => {
                btn.addEventListener("click", () => {
                    pendingModeSwitchModal = null;
                    closeModal(modeConfirmModal);
                });
            });

        const acceptBtn = modeConfirmModal.querySelector(
            "[data-mode-confirm-accept]",
        );
        if (acceptBtn) {
            acceptBtn.addEventListener("click", () => {
                if (pendingModeSwitchModal) {
                    const singleRadio = pendingModeSwitchModal.querySelector(
                        'input[name="upload_mode"][value="single"]',
                    );
                    if (singleRadio) singleRadio.checked = true;
                    syncUploadMode(pendingModeSwitchModal);
                    pendingModeSwitchModal = null;
                }
                closeModal(modeConfirmModal);
            });
        }

        let modeConfirmMouseDownTarget = null;
        modeConfirmModal.addEventListener("mousedown", (event) => {
            modeConfirmMouseDownTarget = event.target;
        });
        modeConfirmModal.addEventListener("click", (event) => {
            if (
                event.target === modeConfirmModal &&
                modeConfirmMouseDownTarget === modeConfirmModal
            ) {
                pendingModeSwitchModal = null;
                closeModal(modeConfirmModal);
            }
            modeConfirmMouseDownTarget = null;
        });
    }
});
