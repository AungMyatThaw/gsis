document.addEventListener("DOMContentLoaded", function () {
    const CHECK_SVG =
        '<svg viewBox="0 0 20 20" fill="none"><path d="m5 10.5 3.2 3.2L15 6.8" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/></svg>';

    const dropdowns = [];

    function initDropdown(root) {
        if (root.dataset.dropdownReady === "true") {
            return;
        }

        const trigger = root.querySelector("[data-dropdown-trigger]");
        const menu = root.querySelector("[data-dropdown-menu]");
        const optionsEl = root.querySelector("[data-dropdown-options]");
        const emptyEl = root.querySelector("[data-dropdown-empty]");
        const searchInput = root.querySelector("[data-dropdown-search]");
        const select = root.querySelector("select");
        const valueEl = root.querySelector("[data-dropdown-value]");

        if (!trigger || !menu || !optionsEl || !select || !valueEl) {
            return;
        }

        root.dataset.dropdownReady = "true";

        const modal = root.closest("dialog, .app-modal, .gsis-modal");
        const inModal = !!modal;

        let options = [];
        let activeIndex = -1;
        let lastSignature = "";
        let lockedScrollArea = null;
        let previousOverflowY = "";
        let previousPaddingRight = "";

        function modalScrollArea() {
            if (!inModal) {
                return null;
            }

            return (
                root.closest(".gsis-modal-body") ||
                root.closest(".app-modal-body") ||
                root.closest(".gsis-modal-box, .app-modal-box") ||
                modal
            );
        }

        function lockModalScroll() {
            const area = modalScrollArea();
            if (!area || lockedScrollArea === area) {
                return;
            }

            unlockModalScroll();
            lockedScrollArea = area;
            previousOverflowY = area.style.overflowY;
            previousPaddingRight = area.style.paddingRight;

            // Keep content from shifting when the scrollbar disappears.
            const scrollbarWidth = area.offsetWidth - area.clientWidth;
            if (scrollbarWidth > 0) {
                const currentPadding =
                    parseFloat(window.getComputedStyle(area).paddingRight) || 0;
                area.style.paddingRight =
                    currentPadding + scrollbarWidth + "px";
            }

            area.classList.add("gsis-dropdown-scroll-locked");
        }

        function unlockModalScroll() {
            if (!lockedScrollArea) {
                return;
            }

            lockedScrollArea.classList.remove("gsis-dropdown-scroll-locked");
            lockedScrollArea.style.overflowY = previousOverflowY;
            lockedScrollArea.style.paddingRight = previousPaddingRight;
            lockedScrollArea = null;
            previousOverflowY = "";
            previousPaddingRight = "";
        }

        function nativeOptions() {
            return Array.from(select.options);
        }

        function optionSignature() {
            return nativeOptions()
                .map(function (option) {
                    return [
                        option.value,
                        option.textContent.trim(),
                        option.disabled ? "1" : "0",
                    ].join("|");
                })
                .join("::");
        }

        function buildOptions() {
            optionsEl.innerHTML = "";
            options = nativeOptions().map(function (nativeOption, index) {
                const item = document.createElement("li");
                item.className = "gsis-dropdown-option";
                item.id = optionsEl.id + "-option-" + index;
                item.setAttribute("role", "option");
                item.dataset.value = nativeOption.value;

                const label = document.createElement("span");
                label.className = "gsis-dropdown-option-label";
                label.textContent = nativeOption.textContent.trim();

                const check = document.createElement("span");
                check.className = "gsis-dropdown-check";
                check.setAttribute("aria-hidden", "true");
                check.innerHTML = CHECK_SVG;

                item.append(label, check);
                optionsEl.appendChild(item);

                return item;
            });

            applySearch();
        }

        function visibleSelectableOptions() {
            return options.filter(function (item) {
                return !item.hidden && !item.classList.contains("is-disabled");
            });
        }

        function setActive(item, shouldScroll) {
            const selectable = visibleSelectableOptions();

            if (!item || !selectable.includes(item)) {
                item = selectable[0];
            }

            if (!item) {
                activeIndex = -1;
                options.forEach(function (option) {
                    option.classList.remove("is-active");
                });
                optionsEl.removeAttribute("aria-activedescendant");
                return;
            }

            options.forEach(function (option) {
                option.classList.toggle("is-active", option === item);
            });

            activeIndex = options.indexOf(item);
            optionsEl.setAttribute("aria-activedescendant", item.id);

            if (shouldScroll !== false) {
                item.scrollIntoView({ block: "nearest" });
            }
        }

        function moveActive(direction) {
            const selectable = visibleSelectableOptions();

            if (!selectable.length) {
                return;
            }

            const current = options[activeIndex];
            const currentPos = selectable.indexOf(current);
            let nextPos;

            if (currentPos === -1) {
                nextPos =
                    direction > 0 ? 0 : selectable.length - 1;
            } else {
                nextPos =
                    (currentPos + direction + selectable.length) %
                    selectable.length;
            }

            setActive(selectable[nextPos]);
        }

        function applySearch() {
            const query = searchInput
                ? searchInput.value.trim().toLowerCase()
                : "";

            options.forEach(function (item) {
                const text = item.textContent.toLowerCase();
                item.hidden = query !== "" && !text.includes(query);
            });

            const hasVisible = options.some(function (item) {
                return !item.hidden;
            });

            if (emptyEl) {
                emptyEl.hidden = hasVisible;
            }

            if (!menu.hidden) {
                const selectable = visibleSelectableOptions();
                const selected = selectable.find(function (item) {
                    return item.dataset.value === select.value;
                });

                setActive(selected || selectable[0]);
            }
        }

        function syncFromSelect() {
            const signature = optionSignature();

            if (signature !== lastSignature) {
                lastSignature = signature;
                buildOptions();
            }

            trigger.disabled = select.disabled;
            trigger.classList.toggle("is-disabled", select.disabled);

            const selectedOption = select.options[select.selectedIndex];
            valueEl.textContent = selectedOption
                ? selectedOption.textContent.trim()
                : "";
            trigger.classList.toggle("has-value", select.value !== "");

            options.forEach(function (item, index) {
                const nativeOption = select.options[index];

                if (!nativeOption) {
                    return;
                }

                const isSelected = nativeOption.selected;
                const isDisabled =
                    nativeOption.disabled || select.disabled;

                item.classList.toggle("is-selected", isSelected);
                item.setAttribute(
                    "aria-selected",
                    isSelected ? "true" : "false",
                );

                item.classList.toggle("is-disabled", isDisabled);
                item.setAttribute(
                    "aria-disabled",
                    isDisabled ? "true" : "false",
                );
            });

            if (select.disabled && !menu.hidden) {
                close(false);
            }
        }

        function position() {
            if (menu.hidden) {
                return;
            }

            const rect = trigger.getBoundingClientRect();
            const gap = 8;

            menu.style.minWidth = Math.max(rect.width, 160) + "px";
            menu.style.maxWidth =
                Math.min(320, window.innerWidth - 16) + "px";

            const menuRect = menu.getBoundingClientRect();
            let left = rect.left;

            if (left + menuRect.width > window.innerWidth - 8) {
                left = Math.max(
                    8,
                    window.innerWidth - menuRect.width - 8,
                );
            }

            // Always open downward, never flip above the trigger.
            const top = rect.bottom + gap;

            menu.style.left = left + "px";
            menu.style.top = top + "px";
            menu.style.maxHeight =
                Math.max(120, window.innerHeight - top - 8) + "px";
        }

        function open() {
            if (trigger.disabled) {
                return;
            }

            dropdowns.forEach(function (dropdown) {
                if (dropdown.root !== root) {
                    dropdown.close();
                }
            });

            if (searchInput) {
                searchInput.value = "";
            }

            syncFromSelect();

            menu.hidden = false;
            root.classList.add("is-open");
            trigger.setAttribute("aria-expanded", "true");

            // Hide the modal form scrollbar while the dropdown is open so only
            // the dropdown list can scroll, then restore it on close.
            lockModalScroll();

            applySearch();
            position();

            if (searchInput) {
                searchInput.focus({ preventScroll: true });
            } else {
                optionsEl.focus({ preventScroll: true });
            }
        }

        function close(returnFocus) {
            if (menu.hidden) {
                return;
            }

            menu.hidden = true;
            root.classList.remove("is-open");
            trigger.setAttribute("aria-expanded", "false");
            optionsEl.removeAttribute("aria-activedescendant");
            unlockModalScroll();

            options.forEach(function (item) {
                item.classList.remove("is-active");
            });

            if (searchInput) {
                searchInput.value = "";
            }

            applySearch();

            if (returnFocus) {
                trigger.focus({ preventScroll: true });
            }
        }

        function choose(item) {
            if (!item || item.classList.contains("is-disabled")) {
                return;
            }

            select.value = item.dataset.value;
            close(true);
            select.dispatchEvent(new Event("change", { bubbles: true }));
        }

        trigger.addEventListener("click", function () {
            if (menu.hidden) {
                open();
            } else {
                close(true);
            }
        });

        trigger.addEventListener("keydown", function (event) {
            if (event.key === "ArrowDown" || event.key === "ArrowUp") {
                event.preventDefault();
                open();

                if (event.key === "ArrowUp" && options.length) {
                    setActive(visibleSelectableOptions().pop());
                }
            }
        });

        menu.addEventListener("keydown", function (event) {
            const isSearchInput = event.target === searchInput;

            switch (event.key) {
                case "ArrowDown":
                    event.preventDefault();
                    moveActive(1);
                    break;
                case "ArrowUp":
                    event.preventDefault();
                    moveActive(-1);
                    break;
                case "Home":
                    if (!isSearchInput) {
                        event.preventDefault();
                        setActive(visibleSelectableOptions()[0]);
                    }
                    break;
                case "End":
                    if (!isSearchInput) {
                        event.preventDefault();
                        setActive(
                            visibleSelectableOptions().pop(),
                        );
                    }
                    break;
                case "Enter":
                    event.preventDefault();
                    if (activeIndex >= 0) {
                        choose(options[activeIndex]);
                    } else {
                        choose(visibleSelectableOptions()[0]);
                    }
                    break;
                case " ":
                    if (!isSearchInput) {
                        event.preventDefault();
                        if (activeIndex >= 0) {
                            choose(options[activeIndex]);
                        } else {
                            choose(visibleSelectableOptions()[0]);
                        }
                    }
                    break;
                case "Escape":
                    event.preventDefault();
                    close(true);
                    break;
                case "Tab":
                    close(false);
                    break;
            }
        });

        optionsEl.addEventListener("click", function (event) {
            const item = event.target.closest(
                "li.gsis-dropdown-option",
            );

            if (!item || !optionsEl.contains(item)) {
                return;
            }

            choose(item);
        });

        optionsEl.addEventListener("mouseover", function (event) {
            const item = event.target.closest(
                "li.gsis-dropdown-option",
            );

            if (
                !item ||
                !optionsEl.contains(item) ||
                item.hidden ||
                item.classList.contains("is-disabled")
            ) {
                return;
            }

            setActive(item, false);
        });

        if (searchInput) {
            searchInput.addEventListener("input", applySearch);
        }

        select.addEventListener("change", syncFromSelect);

        if (modal) {
            modal.addEventListener("close", function () {
                close(false);
            });
        }

        syncFromSelect();
        dropdowns.push({
            root: root,
            close: close,
            position: position,
            inModal: inModal,
        });
    }

    document.querySelectorAll("[data-dropdown]").forEach(initDropdown);

    document.addEventListener("click", function (event) {
        dropdowns.forEach(function (dropdown) {
            if (!dropdown.root.contains(event.target)) {
                dropdown.close();
            }
        });
    });

    // Close page-level dropdowns when the page/table scrolls (so they don't
    // stay stuck over the nav), but keep modal dropdowns aligned to their trigger.
    window.addEventListener(
        "scroll",
        function (event) {
            const target = event.target;

            if (target instanceof Element) {
                if (target.closest(".gsis-dropdown-menu")) {
                    return; // scrolling inside the options list itself
                }

                if (target.closest("dialog, .app-modal, .gsis-modal")) {
                    dropdowns.forEach(function (dropdown) {
                        if (dropdown.inModal) {
                            dropdown.position();
                        }
                    });
                    return;
                }
            }

            dropdowns.forEach(function (dropdown) {
                if (!dropdown.inModal) {
                    dropdown.close();
                }
            });
        },
        true,
    );

    window.addEventListener("resize", function () {
        dropdowns.forEach(function (dropdown) {
            dropdown.position();
        });
    });
});
