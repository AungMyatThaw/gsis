document.addEventListener('DOMContentLoaded', function () {
    function showAlert(message) {
        if (typeof window.showGsisAlert === 'function') {
            window.showGsisAlert('error', message);
            return;
        }

        const existing = document.querySelector('.news-alert-toast');
        if (existing) {
            existing.remove();
        }

        const toast = document.createElement('div');
        toast.className = 'news-alert-toast';
        toast.setAttribute('role', 'alert');
        toast.textContent = message;
        document.body.appendChild(toast);

        setTimeout(() => {
            toast.remove();
        }, 3500);
    }

    /* ================================
       1. News Page Selection & Bulk Delete
       ================================ */
    const newsGrid = document.getElementById('newsGrid');
    const selectBar = document.getElementById('newsSelectBar');
    const bulkDeleteForm = document.getElementById('newsBulkDeleteForm');

    if (newsGrid && selectBar && bulkDeleteForm) {
        const cancelBtn = selectBar.querySelector('[data-news-delete-cancel]');
        const confirmBtn = selectBar.querySelector('[data-news-delete-confirm]');
        const selectAllCheckbox = selectBar.querySelector('[data-news-select-all]');
        const selectedCountEl = selectBar.querySelector('[data-news-selected-count]');
        const checkboxes = Array.from(newsGrid.querySelectorAll('[data-news-checkbox]'));
        const cards = Array.from(newsGrid.querySelectorAll('[data-news-card]'));

        let allNewsIds = [];
        try {
            allNewsIds = JSON.parse(newsGrid.dataset.allNewsIds || '[]').map((id) => String(id));
        } catch (e) {
            allNewsIds = [];
        }

        const selectionStorageKey = 'gsis_news_selected_ids';
        const selectedIds = new Set();

        try {
            const savedIds = JSON.parse(sessionStorage.getItem(selectionStorageKey) || '[]');
            if (Array.isArray(savedIds)) {
                savedIds.forEach((id) => selectedIds.add(String(id)));
            }
        } catch (e) {
            // Ignore storage errors
        }

        function saveState() {
            try {
                if (selectedIds.size === 0) {
                    sessionStorage.removeItem(selectionStorageKey);
                } else {
                    sessionStorage.setItem(selectionStorageKey, JSON.stringify(Array.from(selectedIds)));
                }
            } catch (e) {
                // Ignore storage errors
            }
        }

        function clearSavedState() {
            selectedIds.clear();
            try {
                sessionStorage.removeItem(selectionStorageKey);
            } catch (e) {
                // Ignore storage errors
            }
        }

        document.addEventListener('click', (event) => {
            const link = event.target.closest('a[href]');
            if (!link) return;
            try {
                const targetUrl = new URL(link.href, window.location.origin);
                if (targetUrl.origin !== window.location.origin || targetUrl.pathname !== window.location.pathname) {
                    clearSavedState();
                }
            } catch (e) {
                // Ignore invalid URLs
            }
        });

        function syncUi() {
            newsGrid.classList.add('is-delete-mode');

            checkboxes.forEach((cb) => {
                const checked = selectedIds.has(String(cb.value));
                cb.checked = checked;
                cb.closest('[data-news-card]')?.classList.toggle('is-selected', checked);
            });

            if (selectedCountEl) {
                selectedCountEl.textContent = `${selectedIds.size} selected`;
            }

            const totalSelectable = allNewsIds.length || checkboxes.length;
            const allSelected = totalSelectable > 0 && selectedIds.size >= totalSelectable;

            if (selectAllCheckbox) {
                selectAllCheckbox.checked = allSelected;
                selectAllCheckbox.indeterminate = selectedIds.size > 0 && !allSelected;
            }

            if (confirmBtn) {
                confirmBtn.disabled = selectedIds.size === 0;
            }

            if (cancelBtn) {
                cancelBtn.hidden = selectedIds.size === 0;
            }

            saveState();
        }

        cancelBtn?.addEventListener('click', function () {
            selectedIds.clear();
            syncUi();
        });

        checkboxes.forEach((cb) => {
            cb.addEventListener('change', function () {
                const id = String(cb.value);
                if (cb.checked) {
                    selectedIds.add(id);
                } else {
                    selectedIds.delete(id);
                }
                syncUi();
            });
        });

        cards.forEach((card) => {
            card.addEventListener('click', function (event) {
                if (event.target.closest('a, input, label, button')) return;

                const cb = card.querySelector('[data-news-checkbox]');
                if (!cb) return;

                cb.checked = !cb.checked;
                const id = String(cb.value);
                if (cb.checked) {
                    selectedIds.add(id);
                } else {
                    selectedIds.delete(id);
                }
                syncUi();
            });
        });

        selectAllCheckbox?.addEventListener('change', function () {
            const targetIds = allNewsIds.length ? allNewsIds : checkboxes.map((cb) => String(cb.value));

            if (selectAllCheckbox.checked) {
                targetIds.forEach((id) => selectedIds.add(id));
            } else {
                selectedIds.clear();
            }

            syncUi();
        });

        confirmBtn?.addEventListener('click', function () {
            if (selectedIds.size === 0) {
                showAlert('Please select at least one news article to delete.');
                return;
            }

            bulkDeleteForm.querySelectorAll('input[name="news_ids[]"]').forEach((el) => el.remove());

            Array.from(selectedIds).forEach((id) => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'news_ids[]';
                input.value = id;
                bulkDeleteForm.appendChild(input);
            });

            try {
                sessionStorage.removeItem(selectionStorageKey);
            } catch (e) {
                // Ignore storage errors
            }

            bulkDeleteForm.submit();
        });

        syncUi();
    }

    /* ================================
       2. Add / Edit News Modals & Rich Text
       ================================ */
    const createModal = document.getElementById('newsCreateModal');
    const editModal = document.getElementById('newsEditModal');
    const previewModal = document.getElementById('newsPreviewModal');

    document.querySelectorAll('[data-news-create-open]').forEach((btn) => {
        btn.addEventListener('click', () => openModal(createModal));
    });

    document.querySelectorAll('[data-news-edit-open]').forEach((btn) => {
        btn.addEventListener('click', () => openModal(editModal));
    });

    function openModal(modal) {
        if (!modal) return;
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }

    function closeModal(modal) {
        if (!modal) return;
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        if (modal === createModal || modal === editModal) {
            modal.querySelector('[data-news-form]')?.__resetNewsForm?.();
        }
        if (!createModal?.classList.contains('is-open') && !editModal?.classList.contains('is-open')) {
            document.body.style.overflow = '';
        }
    }

    function bindModalBackdropClose(modal) {
        if (!modal) return;
        let mouseDownTarget = null;
        modal.addEventListener('mousedown', (event) => {
            mouseDownTarget = event.target;
        });
        modal.addEventListener('click', (event) => {
            if (event.target === modal && mouseDownTarget === modal) {
                closeModal(modal);
            }
            mouseDownTarget = null;
        });
    }

    [createModal, editModal].forEach((modal) => {
        if (!modal) return;

        modal.querySelectorAll('[data-news-modal-close]').forEach((btn) => {
            btn.addEventListener('click', () => closeModal(modal));
        });

        bindModalBackdropClose(modal);
    });

    if (previewModal) {
        previewModal.querySelectorAll('[data-news-preview-close]').forEach((btn) => {
            btn.addEventListener('click', () => closeModal(previewModal));
        });

        bindModalBackdropClose(previewModal);
    }

    document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') return;
        if (previewModal?.classList.contains('is-open')) {
            closeModal(previewModal);
            return;
        }
        if (createModal?.classList.contains('is-open')) closeModal(createModal);
        if (editModal?.classList.contains('is-open')) closeModal(editModal);
    });

    const MONTHS = [
        'Jan',
        'Feb',
        'Mar',
        'Apr',
        'May',
        'Jun',
        'Jul',
        'Aug',
        'Sep',
        'Oct',
        'Nov',
        'Dec',
    ];

    function closeAllNewsSelects(exceptEl = null) {
        document.querySelectorAll('[data-news-select].is-open').forEach((selectWrap) => {
            if (exceptEl && selectWrap === exceptEl) return;
            selectWrap.classList.remove('is-open');
            selectWrap.querySelector('[data-news-select-trigger]')?.setAttribute('aria-expanded', 'false');
        });
    }

    function setNewsSelectValue(selectWrap, value) {
        if (!selectWrap) return;
        const hiddenInput = selectWrap.querySelector('input[type="hidden"]');
        const labelEl = selectWrap.querySelector('[data-news-select-label]');
        const options = Array.from(selectWrap.querySelectorAll('[data-news-select-option]'));
        const matched = options.find((opt) => opt.dataset.value === value) || options[0];

        if (hiddenInput && matched) {
            hiddenInput.value = matched.dataset.value || '';
        }
        if (labelEl && matched) {
            labelEl.textContent = matched.textContent.trim();
        }
        options.forEach((opt) => {
            const isSelected = opt === matched;
            opt.classList.toggle('is-selected', isSelected);
            opt.setAttribute('aria-selected', isSelected ? 'true' : 'false');
        });
    }

    document.querySelectorAll('[data-news-select]').forEach((selectWrap) => {
        const trigger = selectWrap.querySelector('[data-news-select-trigger]');
        const hiddenInput = selectWrap.querySelector('input[type="hidden"]');

        trigger?.addEventListener('click', (event) => {
            event.stopPropagation();
            const willOpen = !selectWrap.classList.contains('is-open');
            closeAllNewsSelects(selectWrap);
            selectWrap.classList.toggle('is-open', willOpen);
            trigger.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
        });

        selectWrap.querySelectorAll('[data-news-select-option]').forEach((option) => {
            option.addEventListener('mousedown', (event) => {
                event.preventDefault();
            });
            option.addEventListener('click', () => {
                if (option.disabled || option.classList.contains('is-disabled')) {
                    return;
                }
                setNewsSelectValue(selectWrap, option.dataset.value || '');
                closeAllNewsSelects();
                hiddenInput?.dispatchEvent(new Event('change', { bubbles: true }));
            });
        });
    });

    document.addEventListener('click', (event) => {
        if (!event.target.closest('[data-news-select]')) {
            closeAllNewsSelects();
        }
    });

    document.querySelectorAll('[data-news-form]').forEach((form) => {
        const isEdit = form.dataset.isEdit === 'true';
        const titleInput = form.querySelector('input[name="title"]');
        const monthSelect = form.querySelector('input[name="month"]');
        const monthSelectWrap = monthSelect?.closest('[data-news-select]');
        const monthTrigger = monthSelectWrap?.querySelector('[data-news-select-trigger]');
        const yearInput = form.querySelector('input[name="year"]');
        const yearSelectWrap = yearInput?.closest('[data-news-select]');
        const yearTrigger = yearSelectWrap?.querySelector('[data-news-select-trigger]');
        const editorWrapper = form.querySelector('[data-richtext-wrapper]');
        const editorSurface = editorWrapper?.querySelector('[data-editor-surface]');
        const editorTextarea = editorWrapper?.querySelector('[data-editor-textarea]');
        const headingSelect = editorWrapper?.querySelector('[data-editor-heading]');
        const headingSelectWrap = headingSelect?.closest('[data-news-select]');
        const linkBtn = editorWrapper?.querySelector('[data-editor-link]');
        const linkBar = editorWrapper?.querySelector('[data-editor-linkbar]');
        const linkInput = editorWrapper?.querySelector('[data-editor-link-input]');
        const linkApply = editorWrapper?.querySelector('[data-editor-link-apply]');
        const linkCancel = editorWrapper?.querySelector('[data-editor-link-cancel]');

        function syncNewsMonthOptions() {
            if (!yearInput || !monthSelect || !monthSelectWrap) return;

            const now = new Date();
            const currentYear = now.getFullYear();
            const currentMonthIdx = now.getMonth();
            const yearVal = parseInt(yearInput.value, 10);

            monthSelectWrap.querySelectorAll('[data-news-select-option]').forEach((opt) => {
                const monthIdx = MONTHS.indexOf(opt.dataset.value || '');
                const isFuture =
                    !Number.isNaN(yearVal) &&
                    (yearVal > currentYear ||
                        (yearVal === currentYear && monthIdx > currentMonthIdx));

                opt.disabled = isFuture;
                opt.classList.toggle('is-disabled', isFuture);
                opt.setAttribute('aria-disabled', isFuture ? 'true' : 'false');
            });

            if (!Number.isNaN(yearVal) && yearVal === currentYear) {
                const selectedIdx = MONTHS.indexOf(monthSelect.value);
                if (selectedIdx > currentMonthIdx) {
                    setNewsSelectValue(monthSelectWrap, MONTHS[currentMonthIdx]);
                }
            }
        }

        const coverDropzone = form.querySelector('[data-cover-dropzone]');
        const coverInput = form.querySelector('[data-cover-input]');
        const coverPreviewWrap = form.querySelector('[data-cover-preview-wrap]');
        const coverPreview = form.querySelector('[data-cover-preview]');

        const normalDropzone = form.querySelector('[data-normal-dropzone]');
        const normalInput = form.querySelector('[data-normal-input]');
        const normalPreviewWrap = form.querySelector('[data-normal-preview-wrap]');
        const normalPreviewGrid = form.querySelector('[data-normal-preview-grid]');
        const normalCounter = form.querySelector('[data-normal-counter]');
        const removeIdsContainer = form.querySelector('[data-remove-ids-container]');
        const imageOrderContainer = form.querySelector('[data-image-order-container]');

        let savedSelection = null;
        let queuedNormalFiles = [];
        let draggedThumb = null;

        function syncEditorContent() {
            if (editorSurface && editorTextarea) {
                editorSurface.querySelectorAll('h2 span[style], h3 span[style], h4 span[style]').forEach((span) => {
                    span.removeAttribute('style');
                });
                editorTextarea.value = editorSurface.innerHTML.trim();
            }
        }

        function saveSelection() {
            const sel = window.getSelection();
            if (sel && sel.rangeCount > 0 && editorSurface?.contains(sel.anchorNode)) {
                savedSelection = sel.getRangeAt(0).cloneRange();
            }
        }

        function restoreSelection() {
            if (!savedSelection) return;
            const sel = window.getSelection();
            if (sel) {
                sel.removeAllRanges();
                sel.addRange(savedSelection);
            }
        }

        function syncToolbarState() {
            if (!editorSurface || !headingSelect) return;

            let detectedTag = 'P';
            const sel = window.getSelection();

            if (sel && sel.rangeCount > 0 && editorSurface.contains(sel.anchorNode)) {
                let node = sel.anchorNode.nodeType === 3 ? sel.anchorNode.parentElement : sel.anchorNode;
                while (node && node !== editorSurface) {
                    if (['H2', 'H3', 'H4'].includes(node.tagName)) {
                        detectedTag = node.tagName;
                        break;
                    }
                    if (node.tagName === 'LI') {
                        const directHeading = Array.from(node.children).find((c) => ['H2', 'H3', 'H4'].includes(c.tagName));
                        if (directHeading) {
                            detectedTag = directHeading.tagName;
                            break;
                        }
                    }
                    node = node.parentElement;
                }
            }

            if (headingSelect.value !== detectedTag) {
                setNewsSelectValue(headingSelectWrap, detectedTag);
            }
        }

        if (editorSurface) {
            editorSurface.addEventListener('input', () => {
                syncEditorContent();
                syncToolbarState();
            });
            editorSurface.addEventListener('mouseup', () => {
                saveSelection();
                syncToolbarState();
            });
            editorSurface.addEventListener('keyup', () => {
                saveSelection();
                syncToolbarState();
            });
            editorSurface.addEventListener('focus', syncToolbarState);
            syncEditorContent();
        }

        document.addEventListener('selectionchange', () => {
            if (!editorSurface) return;
            const sel = window.getSelection();
            if (sel && sel.rangeCount > 0 && editorSurface.contains(sel.anchorNode)) {
                syncToolbarState();
            }
        });

        editorWrapper?.querySelectorAll('[data-editor-cmd]').forEach((btn) => {
            btn.addEventListener('mousedown', (event) => {
                event.preventDefault();
            });
            btn.addEventListener('click', () => {
                const cmd = btn.dataset.editorCmd;
                editorSurface?.focus();
                document.execCommand(cmd, false, null);
                syncEditorContent();
                syncToolbarState();
            });
        });

        headingSelect?.addEventListener('mousedown', saveSelection);
        headingSelect?.addEventListener('focus', saveSelection);

        function getSelectedListItems() {
            const sel = window.getSelection();
            if (!sel || sel.rangeCount === 0 || !editorSurface) return [];

            const range = sel.getRangeAt(0);
            if (!editorSurface.contains(range.commonAncestorContainer)) return [];

            const items = [];
            editorSurface.querySelectorAll('li').forEach((li) => {
                if (range.intersectsNode(li)) {
                    items.push(li);
                }
            });

            if (items.length === 0) {
                let node = sel.anchorNode?.nodeType === 3 ? sel.anchorNode.parentElement : sel.anchorNode;
                while (node && node !== editorSurface) {
                    if (node.tagName === 'LI') {
                        items.push(node);
                        break;
                    }
                    node = node.parentElement;
                }
            }

            return items;
        }

        function unwrapElement(el) {
            const parent = el.parentNode;
            if (!parent) return;
            while (el.firstChild) {
                parent.insertBefore(el.firstChild, el);
            }
            parent.removeChild(el);
        }

        headingSelect?.addEventListener('change', () => {
            const tag = headingSelect.value;
            editorSurface?.focus();
            restoreSelection();

            const listItems = getSelectedListItems();
            if (listItems.length > 0) {
                let lastTarget = null;
                listItems.forEach((li) => {
                    // Unwrap any heading element wrapping the parent list
                    const listParent = li.closest('ul, ol');
                    if (listParent && listParent.parentElement && ['H2', 'H3', 'H4'].includes(listParent.parentElement.tagName)) {
                        unwrapElement(listParent.parentElement);
                    }

                    // Unwrap any heading elements inside this <li>
                    li.querySelectorAll('h2, h3, h4').forEach((h) => unwrapElement(h));

                    if (tag !== 'P') {
                        const headingEl = document.createElement(tag.toLowerCase());
                        while (li.firstChild) {
                            headingEl.appendChild(li.firstChild);
                        }
                        li.appendChild(headingEl);
                        lastTarget = headingEl;
                    } else {
                        lastTarget = li;
                    }
                });

                if (lastTarget) {
                    const sel = window.getSelection();
                    if (sel) {
                        const newRange = document.createRange();
                        newRange.selectNodeContents(lastTarget);
                        sel.removeAllRanges();
                        sel.addRange(newRange);
                    }
                }
            } else {
                document.execCommand('formatBlock', false, `<${tag}>`);
            }

            saveSelection();
            syncEditorContent();
            syncToolbarState();
        });

        linkBtn?.addEventListener('mousedown', (event) => {
            event.preventDefault();
            saveSelection();
        });

        linkBtn?.addEventListener('click', () => {
            if (!linkBar) return;
            linkBar.hidden = !linkBar.hidden;
            if (!linkBar.hidden) {
                linkInput.value = 'https://';
                linkInput.focus();
            }
        });

        linkApply?.addEventListener('click', () => {
            const rawUrl = (linkInput?.value || '').trim();
            if (!rawUrl || rawUrl === 'https://') {
                linkBar.hidden = true;
                return;
            }
            const url = /^https?:\/\//i.test(rawUrl) ? rawUrl : `https://${rawUrl}`;
            editorSurface?.focus();
            restoreSelection();
            document.execCommand('createLink', false, url);
            syncEditorContent();
            linkBar.hidden = true;
        });

        linkCancel?.addEventListener('click', () => {
            if (linkBar) linkBar.hidden = true;
        });

        function formatFileSize(bytes) {
            if (!bytes || bytes < 1024) return `${bytes || 0} B`;
            if (bytes < 1024 * 1024) return `${Math.round(bytes / 1024)} KB`;
            return `${(bytes / (1024 * 1024)).toFixed(1)} MB`;
        }

        function updateUploadProgress(percent) {
            const clamped = Math.max(0, Math.min(100, Math.round(percent)));
            form.querySelectorAll('.news-file-bar-fill').forEach((fill) => {
                fill.style.width = `${clamped}%`;
            });
            form.querySelectorAll('.news-file-percent').forEach((label) => {
                label.textContent = `${clamped}%`;
            });
        }

        function createFileRow({ src, name, sizeLabel, draggable = false, onRemove }) {
            const row = document.createElement('div');
            row.className = 'news-file-row';

            if (draggable) {
                const dragHandle = document.createElement('span');
                dragHandle.className = 'news-file-drag';
                dragHandle.setAttribute('aria-hidden', 'true');
                dragHandle.innerHTML = '<i class="ti ti-grip-vertical"></i>';
                row.appendChild(dragHandle);
            }

            const thumb = document.createElement('div');
            thumb.className = 'news-file-thumb';
            const img = document.createElement('img');
            img.src = src;
            img.alt = name;
            thumb.appendChild(img);

            const meta = document.createElement('div');
            meta.className = 'news-file-meta';

            const info = document.createElement('div');
            info.className = 'news-file-info';

            const nameEl = document.createElement('span');
            nameEl.className = 'news-file-name';
            nameEl.textContent = name;

            const sizeEl = document.createElement('span');
            sizeEl.className = 'news-file-size';
            sizeEl.textContent = sizeLabel;

            info.appendChild(nameEl);
            info.appendChild(sizeEl);

            const progress = document.createElement('div');
            progress.className = 'news-file-progress';
            progress.innerHTML = `
                <div class="news-file-bar">
                    <div class="news-file-bar-fill"></div>
                </div>
                <span class="news-file-percent">0%</span>
            `;

            meta.appendChild(info);
            meta.appendChild(progress);

            row.appendChild(thumb);
            row.appendChild(meta);

            if (typeof onRemove === 'function') {
                const removeBtn = document.createElement('button');
                removeBtn.type = 'button';
                removeBtn.className = 'news-file-remove';
                removeBtn.setAttribute('aria-label', 'Remove image');
                removeBtn.innerHTML = '<i class="ti ti-trash" aria-hidden="true"></i>';
                removeBtn.addEventListener('click', onRemove);
                row.appendChild(removeBtn);
            }

            return row;
        }

        /* Cover image dropzone */
        let hasExistingCover = !!coverPreview?.querySelector('[data-remove-existing-cover]');

        function setDropzoneDisabled(dropzone, disabled) {
            if (!dropzone) return;
            dropzone.classList.toggle('is-disabled', disabled);
            dropzone.setAttribute('aria-disabled', disabled ? 'true' : 'false');
        }

        function setFieldError(controlEl, message) {
            if (!controlEl) return;
            controlEl.classList.add('is-invalid');
            const group = controlEl.closest('.news-form-group');
            if (!group) return;
            let errEl = group.querySelector('.news-field-error');
            if (!errEl) {
                errEl = document.createElement('p');
                errEl.className = 'news-field-error';
                group.appendChild(errEl);
            }
            errEl.textContent = message;
        }

        function clearFieldError(controlEl) {
            if (!controlEl) return;
            controlEl.classList.remove('is-invalid');
            const group = controlEl.closest('.news-form-group');
            group?.querySelector('.news-field-error')?.remove();
        }

        function bindExistingCoverRemove() {
            coverPreview?.querySelector('[data-remove-existing-cover]')?.addEventListener('click', () => {
                hasExistingCover = false;
                coverPreview.innerHTML = '';
                if (coverPreviewWrap) coverPreviewWrap.hidden = true;
                setDropzoneDisabled(coverDropzone, false);
            });
        }

        if (hasExistingCover) {
            setDropzoneDisabled(coverDropzone, true);
        }

        bindExistingCoverRemove();

        titleInput?.addEventListener('input', () => clearFieldError(titleInput));
        monthSelect?.addEventListener('change', () => clearFieldError(monthTrigger || monthSelect));
        yearInput?.addEventListener('change', () => {
            clearFieldError(yearTrigger || yearInput);
            syncNewsMonthOptions();
        });
        editorSurface?.addEventListener('input', () => clearFieldError(editorWrapper));

        function handleCoverFile(file) {
            if (!file || !file.type.startsWith('image/')) {
                showAlert('Please choose a valid image file.');
                return;
            }
            if (!coverPreview || !coverPreviewWrap) return;

            if (coverInput) {
                const dt = new DataTransfer();
                dt.items.add(file);
                coverInput.files = dt.files;
            }

            hasExistingCover = false;
            clearFieldError(coverDropzone);
            setDropzoneDisabled(coverDropzone, true);

            const reader = new FileReader();
            reader.onload = (e) => {
                coverPreview.innerHTML = '';
                const row = createFileRow({
                    src: e.target.result,
                    name: file.name,
                    sizeLabel: formatFileSize(file.size),
                    onRemove: () => {
                        if (coverInput) coverInput.value = '';
                        coverPreview.innerHTML = '';
                        coverPreviewWrap.hidden = true;
                        setDropzoneDisabled(coverDropzone, false);
                    },
                });
                coverPreview.appendChild(row);
                coverPreviewWrap.hidden = false;
            };
            reader.readAsDataURL(file);
        }

        function bindDropzone(dropzone, input, onFiles) {
            if (!dropzone) return;

            dropzone.addEventListener('click', () => {
                if (dropzone.classList.contains('is-disabled')) return;
                input?.click();
            });
            dropzone.addEventListener('keydown', (event) => {
                if (dropzone.classList.contains('is-disabled')) return;
                if (event.key === 'Enter' || event.key === ' ') {
                    event.preventDefault();
                    input?.click();
                }
            });

            dropzone.addEventListener('dragover', (event) => {
                event.preventDefault();
                if (dropzone.classList.contains('is-disabled')) return;
                dropzone.classList.add('is-dragover');
            });

            dropzone.addEventListener('dragleave', () => {
                dropzone.classList.remove('is-dragover');
            });

            dropzone.addEventListener('drop', (event) => {
                event.preventDefault();
                dropzone.classList.remove('is-dragover');
                if (dropzone.classList.contains('is-disabled')) return;
                const files = Array.from(event.dataTransfer?.files || []).filter((f) => f.type.startsWith('image/'));
                if (files.length > 0) {
                    onFiles(files);
                }
            });
        }

        bindDropzone(coverDropzone, coverInput, (files) => handleCoverFile(files[0]));

        coverInput?.addEventListener('change', () => {
            const file = coverInput.files?.[0];
            if (file) {
                handleCoverFile(file);
            }
        });

        /* Normal images picker (max 5 total) */
        function getExistingCount() {
            return normalPreviewGrid
                ? normalPreviewGrid.querySelectorAll('[data-existing-image-id]').length
                : 0;
        }

        function updateNormalCounter() {
            const total = getExistingCount() + queuedNormalFiles.length;
            if (normalCounter) {
                normalCounter.textContent = `${total} / 5 photos`;
            }
            if (normalPreviewWrap) {
                normalPreviewWrap.hidden = total === 0;
            }
            setDropzoneDisabled(normalDropzone, total >= 5);
        }

        function syncNormalInputFiles() {
            if (!normalInput) return;
            const dt = new DataTransfer();
            queuedNormalFiles.forEach((file) => dt.items.add(file));
            normalInput.files = dt.files;
        }

        function syncNormalOrderAndFiles() {
            if (!normalPreviewGrid) return;

            const reorderedFiles = [];
            const orderTokens = [];
            let newIndex = 0;

            Array.from(normalPreviewGrid.children).forEach((thumb) => {
                if (thumb.dataset.existingImageId) {
                    orderTokens.push(`existing:${thumb.dataset.existingImageId}`);
                } else if (thumb.dataset.queuedIndex !== undefined) {
                    const oldIdx = parseInt(thumb.dataset.queuedIndex, 10);
                    const file = queuedNormalFiles[oldIdx];
                    if (file) {
                        reorderedFiles.push(file);
                        thumb.dataset.queuedIndex = String(newIndex);
                        orderTokens.push(`new:${newIndex}`);
                        newIndex += 1;
                    }
                }
            });

            queuedNormalFiles = reorderedFiles;
            syncNormalInputFiles();

            if (imageOrderContainer) {
                imageOrderContainer.innerHTML = '';
                orderTokens.forEach((token) => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'image_order[]';
                    input.value = token;
                    imageOrderContainer.appendChild(input);
                });
            }
        }

        function attachDragHandlers(thumb) {
            thumb.draggable = true;

            thumb.addEventListener('dragstart', (event) => {
                draggedThumb = thumb;
                thumb.classList.add('is-dragging');
                if (event.dataTransfer) {
                    event.dataTransfer.effectAllowed = 'move';
                }
            });

            thumb.addEventListener('dragover', (event) => {
                event.preventDefault();
                if (!draggedThumb || draggedThumb === thumb) return;
                thumb.classList.add('is-drag-over');
            });

            thumb.addEventListener('dragleave', () => {
                thumb.classList.remove('is-drag-over');
            });

            thumb.addEventListener('drop', (event) => {
                event.preventDefault();
                thumb.classList.remove('is-drag-over');
                if (!draggedThumb || draggedThumb === thumb || !normalPreviewGrid) return;

                const children = Array.from(normalPreviewGrid.children);
                const draggedIndex = children.indexOf(draggedThumb);
                const targetIndex = children.indexOf(thumb);

                if (draggedIndex < targetIndex) {
                    normalPreviewGrid.insertBefore(draggedThumb, thumb.nextSibling);
                } else {
                    normalPreviewGrid.insertBefore(draggedThumb, thumb);
                }

                syncNormalOrderAndFiles();
            });

            thumb.addEventListener('dragend', () => {
                thumb.classList.remove('is-dragging');
                normalPreviewGrid?.querySelectorAll('.is-drag-over').forEach((el) => {
                    el.classList.remove('is-drag-over');
                });
                draggedThumb = null;
            });
        }

        function bindExistingNormalImages() {
            normalPreviewGrid?.querySelectorAll('[data-existing-image-id]').forEach((thumb) => {
                attachDragHandlers(thumb);
                thumb.querySelector('[data-remove-existing-image]')?.addEventListener('click', () => {
                    const id = thumb.dataset.existingImageId;
                    if (removeIdsContainer && id) {
                        const hiddenInput = document.createElement('input');
                        hiddenInput.type = 'hidden';
                        hiddenInput.name = 'remove_image_ids[]';
                        hiddenInput.value = id;
                        removeIdsContainer.appendChild(hiddenInput);
                    }
                    thumb.remove();
                    updateNormalCounter();
                });
            });
        }

        bindExistingNormalImages();

        function renderQueuedNormalThumb(file, index) {
            if (!normalPreviewGrid) return;
            const reader = new FileReader();
            reader.onload = (e) => {
                const row = createFileRow({
                    src: e.target.result,
                    name: file.name,
                    sizeLabel: formatFileSize(file.size),
                    draggable: true,
                    onRemove: () => {
                        const currentIdx = parseInt(row.dataset.queuedIndex || '-1', 10);
                        if (currentIdx >= 0) {
                            queuedNormalFiles.splice(currentIdx, 1);
                        }
                        rebuildQueuedThumbs();
                    },
                });
                row.dataset.queuedIndex = String(index);
                attachDragHandlers(row);
                normalPreviewGrid.appendChild(row);
            };
            reader.readAsDataURL(file);
        }

        function rebuildQueuedThumbs() {
            if (!normalPreviewGrid) return;
            normalPreviewGrid.querySelectorAll('[data-queued-index]').forEach((el) => el.remove());
            queuedNormalFiles.forEach((file, idx) => renderQueuedNormalThumb(file, idx));
            syncNormalInputFiles();
            updateNormalCounter();
        }

        function addNormalFiles(incoming) {
            if (!incoming || incoming.length === 0) return;

            const currentTotal = getExistingCount() + queuedNormalFiles.length;
            const remaining = Math.max(0, 5 - currentTotal);

            if (remaining === 0) {
                showAlert('You can upload a maximum of 5 normal images.');
                syncNormalInputFiles();
                return;
            }

            if (incoming.length > remaining) {
                queuedNormalFiles = queuedNormalFiles.concat(incoming.slice(0, remaining));
                rebuildQueuedThumbs();
                showAlert('You can upload a maximum of 5 normal images. Only 5 images were kept.');
                return;
            }

            queuedNormalFiles = queuedNormalFiles.concat(incoming);
            rebuildQueuedThumbs();
        }

        bindDropzone(normalDropzone, normalInput, addNormalFiles);

        normalInput?.addEventListener('change', () => {
            addNormalFiles(Array.from(normalInput.files || []));
        });

        const previewBtn = form.querySelector('[data-news-preview-open]');

        previewBtn?.addEventListener('click', () => {
            if (!previewModal) return;

            syncEditorContent();

            const previewCoverWrap = previewModal.querySelector('[data-preview-cover-wrap]');
            const previewCoverImg = previewModal.querySelector('[data-preview-cover-img]');
            const previewTitle = previewModal.querySelector('[data-preview-title]');
            const previewDate = previewModal.querySelector('[data-preview-date]');
            const previewBody = previewModal.querySelector('[data-preview-body]');
            const previewGallery = previewModal.querySelector('[data-preview-gallery]');

            const coverSrc = coverPreview?.querySelector('img')?.src || '';
            if (previewCoverWrap && previewCoverImg) {
                if (coverSrc) {
                    previewCoverImg.src = coverSrc;
                    previewCoverWrap.hidden = false;
                } else {
                    previewCoverImg.src = '';
                    previewCoverWrap.hidden = true;
                }
            }

            if (previewTitle) {
                previewTitle.textContent = (titleInput?.value || '').trim() || 'Untitled News';
            }

            if (previewDate) {
                const mVal = monthSelect?.value || '';
                const yVal = (yearInput?.value || '').trim();
                previewDate.textContent = mVal && yVal ? `${mVal} ${yVal}` : '';
            }

            if (previewBody) {
                const html = (editorSurface?.innerHTML || '').trim();
                previewBody.innerHTML = html !== '' ? html : '<p>No content yet.</p>';
            }

            if (previewGallery) {
                const galleryImgs = normalPreviewGrid
                    ? Array.from(normalPreviewGrid.querySelectorAll('img')).map((img) => img.src)
                    : [];

                previewGallery.innerHTML = '';
                previewGallery.className = 'news-details-gallery';

                if (galleryImgs.length > 0) {
                    previewGallery.classList.add(`news-gallery-count-${Math.min(5, galleryImgs.length)}`);
                    galleryImgs.slice(0, 5).forEach((src, index) => {
                        const figure = document.createElement('figure');
                        figure.className = 'news-gallery-item gsis-card-shadow';
                        const img = document.createElement('img');
                        img.src = src;
                        img.alt = `Preview image ${index + 1}`;
                        figure.appendChild(img);
                        previewGallery.appendChild(figure);
                    });
                    previewGallery.hidden = false;
                } else {
                    previewGallery.hidden = true;
                }
            }

            openModal(previewModal);
        });

        form.addEventListener('submit', (event) => {
            syncEditorContent();

            const titleVal = (titleInput?.value || '').trim();
            const monthVal = monthSelect ? monthSelect.value.trim() : '';
            const yearVal = yearInput ? parseInt(yearInput.value, 10) : 0;
            const textVal = (editorSurface?.textContent || '').trim();
            const hasCover = hasExistingCover || (coverInput && coverInput.files && coverInput.files.length > 0);

            clearFieldError(titleInput);
            clearFieldError(monthTrigger || monthSelect);
            clearFieldError(yearTrigger || yearInput);
            clearFieldError(editorWrapper);
            clearFieldError(coverDropzone);

            let firstInvalid = null;

            if (!titleVal) {
                setFieldError(titleInput, 'Header is required.');
                firstInvalid = firstInvalid || titleInput;
            }

            if (monthSelect && !monthVal) {
                setFieldError(monthTrigger || monthSelect, 'Month is required.');
                firstInvalid = firstInvalid || monthTrigger || monthSelect;
            }

            const now = new Date();
            const currentYear = now.getFullYear();
            const currentMonthIdx = now.getMonth();

            if (yearInput && (!yearInput.value.trim() || Number.isNaN(yearVal) || yearVal < 1990 || yearVal > currentYear)) {
                setFieldError(yearTrigger || yearInput, `Please enter a valid year (1990-${currentYear}).`);
                firstInvalid = firstInvalid || yearTrigger || yearInput;
            } else if (
                yearInput &&
                yearVal === currentYear &&
                monthSelect &&
                MONTHS.indexOf(monthVal) > currentMonthIdx
            ) {
                setFieldError(monthTrigger || monthSelect, 'Month cannot be in the future.');
                firstInvalid = firstInvalid || monthTrigger || monthSelect;
            }

            if (!textVal) {
                setFieldError(editorWrapper, 'Body is required.');
                firstInvalid = firstInvalid || editorSurface;
            }

            if (!hasCover) {
                setFieldError(coverDropzone, 'Cover image is required.');
                firstInvalid = firstInvalid || coverDropzone;
            }

            if (firstInvalid) {
                event.preventDefault();
                showAlert('Please fill in all required inputs.');
                firstInvalid.focus();
                return;
            }

            event.preventDefault();
            syncNormalOrderAndFiles();

            const submitBtn = form.querySelector('.news-modal-btn-submit');
            const originalText = submitBtn ? submitBtn.textContent : 'Save';

            if (coverPreview) coverPreview.classList.add('is-uploading');
            if (normalPreviewGrid) normalPreviewGrid.classList.add('is-uploading');
            updateUploadProgress(0);

            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = 'Uploading...';
            }

            const xhr = new XMLHttpRequest();
            xhr.open('POST', form.action, true);
            xhr.setRequestHeader('Accept', 'application/json');
            xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');

            xhr.upload.addEventListener('progress', (progressEvent) => {
                if (!progressEvent.lengthComputable) return;
                const percent = (progressEvent.loaded / progressEvent.total) * 100;
                updateUploadProgress(percent);
                if (submitBtn) {
                    submitBtn.textContent = `Uploading ${Math.round(percent)}%`;
                }
            });

            xhr.addEventListener('load', () => {
                if (xhr.status >= 200 && xhr.status < 300) {
                    updateUploadProgress(100);
                    let redirectUrl = window.location.href;
                    try {
                        const data = JSON.parse(xhr.responseText || '{}');
                        if (data.redirect) {
                            redirectUrl = data.redirect;
                        }
                    } catch (e) {
                        // Fallback to current URL
                    }
                    window.location.href = redirectUrl;
                    return;
                }

                if (coverPreview) coverPreview.classList.remove('is-uploading');
                if (normalPreviewGrid) normalPreviewGrid.classList.remove('is-uploading');
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.textContent = originalText;
                }

                let errorMsg = 'Unable to save news. Please check your inputs.';
                try {
                    const errData = JSON.parse(xhr.responseText || '{}');
                    if (errData.errors) {
                        const firstError = Object.values(errData.errors)[0];
                        if (Array.isArray(firstError) && firstError[0]) {
                            errorMsg = firstError[0];
                        }
                    } else if (errData.message) {
                        errorMsg = errData.message;
                    }
                } catch (e) {
                    // Keep fallback message
                }
                showAlert(errorMsg);
            });

            xhr.addEventListener('error', () => {
                if (coverPreview) coverPreview.classList.remove('is-uploading');
                if (normalPreviewGrid) normalPreviewGrid.classList.remove('is-uploading');
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.textContent = originalText;
                }
                showAlert('Upload failed due to a network error. Please try again.');
            });

            xhr.send(new FormData(form));
        });

        // Snapshot initial edit state so Cancel/close restores original values & clears errors
        const initialTitle = titleInput ? titleInput.value : '';
        const initialMonth = monthSelect ? monthSelect.value : '';
        const initialYear = yearInput ? yearInput.value : '';
        const initialEditorHtml = editorSurface ? editorSurface.innerHTML : '';
        const initialCoverHtml = coverPreview ? coverPreview.innerHTML : '';
        const initialCoverHidden = coverPreviewWrap ? coverPreviewWrap.hidden : true;
        const initialNormalHtml = normalPreviewGrid ? normalPreviewGrid.innerHTML : '';
        const initialHadExistingCover = hasExistingCover;

        form.__resetNewsForm = function () {
            clearFieldError(titleInput);
            clearFieldError(monthTrigger || monthSelect);
            clearFieldError(yearTrigger || yearInput);
            clearFieldError(editorWrapper);
            clearFieldError(coverDropzone);

            if (linkBar) linkBar.hidden = true;
            setNewsSelectValue(headingSelectWrap, 'P');
            if (coverInput) coverInput.value = '';

            queuedNormalFiles = [];
            syncNormalInputFiles();

            if (removeIdsContainer) removeIdsContainer.innerHTML = '';
            if (imageOrderContainer) imageOrderContainer.innerHTML = '';

            if (!isEdit) {
                form.reset();
                setNewsSelectValue(monthSelectWrap, initialMonth);
                setNewsSelectValue(yearSelectWrap, initialYear);
                if (editorSurface) editorSurface.innerHTML = '';
                syncEditorContent();
                if (coverPreview) coverPreview.innerHTML = '';
                if (coverPreviewWrap) coverPreviewWrap.hidden = true;
                hasExistingCover = false;
                setDropzoneDisabled(coverDropzone, false);
                if (normalPreviewGrid) normalPreviewGrid.innerHTML = '';
                updateNormalCounter();
            } else {
                if (titleInput) titleInput.value = initialTitle;
                setNewsSelectValue(monthSelectWrap, initialMonth);
                setNewsSelectValue(yearSelectWrap, initialYear);
                if (editorSurface) editorSurface.innerHTML = initialEditorHtml;
                syncEditorContent();
                if (coverPreview) coverPreview.innerHTML = initialCoverHtml;
                if (coverPreviewWrap) coverPreviewWrap.hidden = initialCoverHidden;
                hasExistingCover = initialHadExistingCover;
                setDropzoneDisabled(coverDropzone, hasExistingCover);
                bindExistingCoverRemove();
                if (normalPreviewGrid) normalPreviewGrid.innerHTML = initialNormalHtml;
                bindExistingNormalImages();
                updateNormalCounter();
            }

            syncNewsMonthOptions();
        };

        syncNewsMonthOptions();
        updateNormalCounter();
    });
});
