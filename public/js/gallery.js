/* ================================
   1. DOM Elements
   ================================ */
const images = document.querySelectorAll('.image-container[data-lightbox="true"] img');

const lightbox = document.getElementById('lightbox');
const lightImg = document.getElementById('lightbox-img');
const counter = document.getElementById('lightbox-counter');

const closeBtn = document.getElementById('lightbox-close');
const prevBtn = document.getElementById('lightbox-prev');
const nextBtn = document.getElementById('lightbox-next');

/* ================================
   2. Lightbox State & Functions
   ================================ */
let current = 0;

function show(index) {
    if (images.length === 0 || !lightImg || !counter) return;

    // Wrap around at both ends
    current = (index + images.length) % images.length;

    // Update image and counter
    lightImg.src = images[current].src;
    lightImg.alt = images[current].alt;
    counter.textContent = `${current + 1} / ${images.length}`;
}

function openLightbox(index) {
    if (!lightbox) return;

    show(index);

    lightbox.classList.remove('hidden');
    lightbox.classList.add('flex');

    // Prevent background scrolling
    document.body.style.overflow = 'hidden';
}

function closeLightbox() {
    if (!lightbox) return;

    lightbox.classList.add('hidden');
    lightbox.classList.remove('flex');

    // Restore scrolling
    document.body.style.overflow = '';
}

/* ================================
   3. Gallery Image Click Handlers
   ================================ */
images.forEach((img, index) => {
    img.addEventListener('click', () => {
        if (img.closest('.is-select-mode')) {
            return;
        }
        openLightbox(index);
    });
});

document.querySelectorAll('[data-photo-fullview]').forEach((btn) => {
    btn.addEventListener('click', (event) => {
        event.preventDefault();
        event.stopPropagation();
        const index = Number(btn.dataset.photoFullview || 0);
        openLightbox(index);
    });
});

/* ================================
   4. Lightbox Controls & Keyboard Navigation
   ================================ */
if (prevBtn) {
    prevBtn.addEventListener('click', () => {
        show(current - 1);
    });
}

if (nextBtn) {
    nextBtn.addEventListener('click', () => {
        show(current + 1);
    });
}

if (closeBtn) {
    closeBtn.addEventListener('click', closeLightbox);
}

if (lightbox) {
    lightbox.addEventListener('click', (event) => {
        if (event.target === lightbox) {
            closeLightbox();
        }
    });
}

document.addEventListener('keydown', (event) => {
    if (!lightbox || lightbox.classList.contains('hidden')) return;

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

/* ================================
   5. Truncated Title Tooltips
   ================================ */
function syncGalleryTitleTooltips() {
    document.querySelectorAll('.gallery-card-info').forEach((info) => {
        const title = info.querySelector('.gallery-card-title');
        if (!title) return;

        if (!info.dataset.fullTooltip) {
            info.dataset.fullTooltip = info.getAttribute('data-tooltip') || title.textContent.trim();
        }

        if (title.scrollWidth > title.clientWidth) {
            info.setAttribute('data-tooltip', info.dataset.fullTooltip);
        } else {
            info.removeAttribute('data-tooltip');
        }
    });
}

syncGalleryTitleTooltips();
window.addEventListener('load', syncGalleryTitleTooltips);
window.addEventListener('resize', syncGalleryTitleTooltips);
