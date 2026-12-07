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

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        closeCalendar();
    }
});
