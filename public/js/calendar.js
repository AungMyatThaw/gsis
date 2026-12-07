
function openCalendar(pdfURL, year) {
    const modal = document.getElementById('calendarModal');
    const frame = document.getElementById('calendarFrame');
  
    frame.src = pdfURL;

    modal.classList.remove('hidden');
    modal.classList.add('flex');

    document.body.style.overflow = 'hidden';
}

function closeCalendar() {
    const modal = document.getElementById('calendarModal');
    const frame = document.getElementById('calendarFrame');

    modal.classList.add('hidden');
    modal.classList.remove('flex');

    frame.src = '';

    document.body.style.overflow = '';
}
