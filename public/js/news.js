/* ================================
   1. News & News Details JS
   ================================ */
document.addEventListener('DOMContentLoaded', function () {
    /* ================================
       1b. Truncated News Title Tooltips
       ================================ */
    function syncNewsTitleTooltips() {
        document.querySelectorAll('.news-card-title-wrap').forEach(function (wrap) {
            const title = wrap.querySelector('.news-card-title');
            if (!title) return;

            if (!wrap.dataset.fullTooltip) {
                wrap.dataset.fullTooltip = wrap.getAttribute('data-tooltip') || title.textContent.trim();
            }

            if (title.scrollHeight > title.clientHeight + 1) {
                wrap.setAttribute('data-tooltip', wrap.dataset.fullTooltip);
            } else {
                wrap.removeAttribute('data-tooltip');
            }
        });
    }

    syncNewsTitleTooltips();
    window.addEventListener('load', syncNewsTitleTooltips);
    window.addEventListener('resize', syncNewsTitleTooltips);

    /* ================================
       2. News Details Lightbox Elements
       ================================ */
    const images = document.querySelectorAll('[data-news-lightbox="true"] img');
    const lightbox = document.getElementById('newsLightbox');
    const lightImg = document.getElementById('newsLightboxImg');
    const counter = document.getElementById('newsLightboxCounter');

    const closeBtn = document.getElementById('newsLightboxClose');
    const prevBtn = document.getElementById('newsLightboxPrev');
    const nextBtn = document.getElementById('newsLightboxNext');

    if (!lightbox || !lightImg || !counter || images.length === 0) {
        return;
    }

    let current = 0;

    /* ================================
       3. Lightbox State & Functions
       ================================ */
    function show(index) {
        current = (index + images.length) % images.length;
        lightImg.src = images[current].src;
        lightImg.alt = images[current].alt;
        counter.textContent = `${current + 1} / ${images.length}`;
    }

    function openLightbox(index) {
        show(index);
        lightbox.classList.remove('hidden');
        lightbox.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }

    function closeLightbox() {
        lightbox.classList.add('hidden');
        lightbox.classList.remove('flex');
        document.body.style.overflow = '';
    }

    /* ================================
       4. Image Click Handlers
       ================================ */
    images.forEach(function (img, index) {
        img.addEventListener('click', function () {
            openLightbox(index);
        });
    });

    /* ================================
       5. Controls & Keyboard Navigation
       ================================ */
    if (prevBtn) {
        prevBtn.addEventListener('click', function () {
            show(current - 1);
        });
    }

    if (nextBtn) {
        nextBtn.addEventListener('click', function () {
            show(current + 1);
        });
    }

    if (closeBtn) {
        closeBtn.addEventListener('click', closeLightbox);
    }

    lightbox.addEventListener('click', function (event) {
        if (event.target === lightbox) {
            closeLightbox();
        }
    });

    document.addEventListener('keydown', function (event) {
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
});
