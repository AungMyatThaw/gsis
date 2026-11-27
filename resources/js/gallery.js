
const images   = document.querySelectorAll('.image-container img');
const lightbox = document.getElementById('lightbox');
const lightImg = document.getElementById('lightbox-img');
let current = 0;

function show(index) {
    // wrap around at both ends
    current = (index + images.length) % images.length;
    lightImg.src = images[current].src;
    lightImg.alt = images[current].alt;
}

function openLightbox(index) {
    show(index);
    lightbox.classList.remove('hidden');
    lightbox.classList.add('flex');
}

function closeLightbox() {
    lightbox.classList.add('hidden');
    lightbox.classList.remove('flex');
}

// one click listener per photo
images.forEach((img, i) => {
    img.addEventListener('click', () => openLightbox(i));
});

document.getElementById('lightbox-prev').addEventListener('click', () => show(current - 1));
document.getElementById('lightbox-next').addEventListener('click', () => show(current + 1));
document.getElementById('lightbox-close').addEventListener('click', closeLightbox);

// click on the dark background closes it (not clicks on the image/buttons)
lightbox.addEventListener('click', (e) => {
    if (e.target === lightbox) closeLightbox();
});

// keyboard support
document.addEventListener('keydown', (e) => {
    if (lightbox.classList.contains('hidden')) return;
    if (e.key === 'ArrowLeft')  show(current - 1);
    if (e.key === 'ArrowRight') show(current + 1);
    if (e.key === 'Escape')     closeLightbox();
});