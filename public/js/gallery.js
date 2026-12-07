
// Get all gallery images
const images = document.querySelectorAll('.image-container img');

// Get lightbox elements
const lightbox = document.getElementById('lightbox');
const lightImg = document.getElementById('lightbox-img');
const counter = document.getElementById('lightbox-counter');

const closeBtn = document.getElementById('lightbox-close');
const prevBtn = document.getElementById('lightbox-prev');
const nextBtn = document.getElementById('lightbox-next');

// Current image index
let current = 0;


// Show selected image
function show(index) {

    if (images.length === 0) return;

    // Wrap around at both ends
    current = (index + images.length) % images.length;

    // Update image
    lightImg.src = images[current].src;
    lightImg.alt = images[current].alt;

    // Update image counter
    counter.textContent = `${current + 1} / ${images.length}`;
}


// Open lightbox
function openLightbox(index) {

    show(index);

    lightbox.classList.remove('hidden');
    lightbox.classList.add('flex');

    // Prevent background scrolling
    document.body.style.overflow = 'hidden';
}


// Close lightbox
function closeLightbox() {

    lightbox.classList.add('hidden');
    lightbox.classList.remove('flex');

    // Restore scrolling
    document.body.style.overflow = '';
}


// Click gallery images
images.forEach((img, index) => {

    img.addEventListener('click', () => {
        openLightbox(index);
    });

});


// Previous image
prevBtn.addEventListener('click', () => {
    show(current - 1);
});


// Next image
nextBtn.addEventListener('click', () => {
    show(current + 1);
});


// Close button
closeBtn.addEventListener('click', closeLightbox);


// Click outside image to close
lightbox.addEventListener('click', (event) => {

    if (event.target === lightbox) {
        closeLightbox();
    }

});


// Keyboard navigation
document.addEventListener('keydown', (event) => {

    if (lightbox.classList.contains('hidden')) return;

    if (event.key === 'ArrowLeft') {
        show(current - 1);
    }

    if (event.key === 'ArrowRight') {
        show(current + 1);
    }

    if (event.key === 'Escape') {
        closeLightbox();
    }

});
