function openCalendar(pdfURL, title) {
    const modal = document.getElementById('calendarModal');
    const frame = document.getElementById('calendarFrame');
    const modalTitle = document.getElementById('calendarModalTitle');

    if (!modal || !frame) {
        return;
    }

    frame.src = pdfURL;
    if (modalTitle && title) {
        modalTitle.textContent = title;
    }

    modal.classList.add('is-open');
    document.body.style.overflow = 'hidden';
}

function closeCalendar() {
    const modal = document.getElementById('calendarModal');
    const frame = document.getElementById('calendarFrame');

    if (!modal || !frame) {
        return;
    }

    modal.classList.remove('is-open');
    frame.src = '';
    document.body.style.overflow = '';
}

function popModal() {
    const modal = document.getElementById('create_calendar_modal');

    if (!modal) {
        return;
    }

    modal.classList.add('is-open');
    document.body.style.overflow = 'hidden';
}

function closeCreateModal() {
    const modal = document.getElementById('create_calendar_modal');

    if (!modal) {
        return;
    }

    modal.classList.remove('is-open');
    document.body.style.overflow = '';
}

function closeCalendarFilters(exceptDropdown = null) {
    document.querySelectorAll('[data-calendar-filter] .calendar-filter-dropdown.is-open').forEach((dropdown) => {
        if (exceptDropdown && dropdown === exceptDropdown) {
            return;
        }

        dropdown.classList.remove('is-open');
        const trigger = dropdown.querySelector('[data-calendar-filter-trigger]');
        if (trigger) {
            trigger.setAttribute('aria-expanded', 'false');
        }
    });
}

function closeFormSelects(exceptSelect = null) {
    document.querySelectorAll('[data-select-dropdown].is-open').forEach((select) => {
        if (exceptSelect && select === exceptSelect) {
            return;
        }

        select.classList.remove('is-open');
        const trigger = select.querySelector('[data-select-trigger]');
        if (trigger) {
            trigger.setAttribute('aria-expanded', 'false');
        }
    });
}

function selectFormOption(option) {
    const select = option.closest('[data-select-dropdown]');
    if (!select) {
        return;
    }

    const input = select.querySelector('[data-select-input]');
    const valueEl = select.querySelector('[data-select-value]');
    const value = option.getAttribute('data-value') ?? '';
    const label = option.getAttribute('data-label') ?? '';

    if (input) {
        input.value = value;
    }

    if (valueEl) {
        valueEl.textContent = label;
        valueEl.classList.toggle('is-placeholder', value === '');
    }

    select.querySelectorAll('[data-select-option]').forEach((item) => {
        const selected = item === option;
        item.classList.toggle('is-selected', selected);
        item.setAttribute('aria-selected', String(selected));
    });

    closeFormSelects();
}

document.addEventListener('click', (event) => {
    const filterTrigger = event.target.closest('[data-calendar-filter-trigger]');
    if (filterTrigger) {
        event.preventDefault();
        const dropdown = filterTrigger.closest('.calendar-filter-dropdown');
        if (!dropdown) {
            return;
        }

        const isOpen = dropdown.classList.contains('is-open');
        closeCalendarFilters(dropdown);
        closeFormSelects();
        dropdown.classList.toggle('is-open', !isOpen);
        filterTrigger.setAttribute('aria-expanded', String(!isOpen));
        return;
    }

    const selectTrigger = event.target.closest('[data-select-trigger]');
    if (selectTrigger) {
        event.preventDefault();
        const select = selectTrigger.closest('[data-select-dropdown]');
        if (!select) {
            return;
        }

        const isOpen = select.classList.contains('is-open');
        closeFormSelects(select);
        closeCalendarFilters();
        select.classList.toggle('is-open', !isOpen);
        selectTrigger.setAttribute('aria-expanded', String(!isOpen));
        return;
    }

    const selectOption = event.target.closest('[data-select-option]');
    if (selectOption) {
        event.preventDefault();
        selectFormOption(selectOption);
        return;
    }

    if (!event.target.closest('[data-calendar-filter]')) {
        closeCalendarFilters();
    }

    if (!event.target.closest('[data-select-dropdown]')) {
        closeFormSelects();
    }
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        closeCalendar();
        closeCreateModal();
        closeCalendarFilters();
        closeFormSelects();
    }
});
