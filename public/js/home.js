document.addEventListener('DOMContentLoaded', () => {
    const slider = document.getElementById('gsisHeroSlider');
    const slides = Array.from(document.querySelectorAll('.hero-slide'));
    const dots = document.querySelectorAll('.hero-dot');
    const prevBtn = document.getElementById('heroPrevBtn');
    const nextBtn = document.getElementById('heroNextBtn');
    const totalSlides = slides.length;
    let currentIndex = 0;

    function goToSlide(targetIndex, direction = 'next') {
        const nextIdx = (targetIndex + totalSlides) % totalSlides;
        if (nextIdx === currentIndex) {
            return;
        }

        const outgoing = slides[currentIndex];
        const incoming = slides[nextIdx];

        slides.forEach((slide) => {
            slide.classList.remove('is-exit-left', 'is-exit-right', 'is-enter-left', 'is-enter-right');
        });

        // Position incoming slide off-side without transition
        incoming.classList.remove('is-active');
        incoming.classList.add(direction === 'next' ? 'is-enter-right' : 'is-enter-left');
        void incoming.offsetWidth;

        // Animate outgoing out and incoming in
        outgoing.classList.remove('is-active');
        outgoing.classList.add(direction === 'next' ? 'is-exit-left' : 'is-exit-right');

        incoming.classList.remove('is-enter-right', 'is-enter-left');
        incoming.classList.add('is-active');

        currentIndex = nextIdx;

        dots.forEach((dot, i) => {
            dot.classList.toggle('is-active', i === currentIndex);
        });
    }

    if (slider && totalSlides > 0) {
        const autoPlayDelay = 4500;
        let autoPlayTimer = null;

        function startAutoPlay() {
            stopAutoPlay();
            autoPlayTimer = setInterval(() => {
                goToSlide(currentIndex + 1, 'next');
            }, autoPlayDelay);
        }

        function stopAutoPlay() {
            if (autoPlayTimer !== null) {
                clearInterval(autoPlayTimer);
                autoPlayTimer = null;
            }
        }

        if (prevBtn) {
            prevBtn.addEventListener('click', () => {
                goToSlide(currentIndex - 1, 'prev');
                startAutoPlay();
            });
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', () => {
                goToSlide(currentIndex + 1, 'next');
                startAutoPlay();
            });
        }

        dots.forEach((dot) => {
            dot.addEventListener('click', () => {
                const target = Number(dot.dataset.slide);
                if (target === currentIndex) {
                    return;
                }
                const direction = target > currentIndex ? 'next' : 'prev';
                goToSlide(target, direction);
                startAutoPlay();
            });
        });

        slider.addEventListener('mouseenter', stopAutoPlay);
        slider.addEventListener('mouseleave', startAutoPlay);

        startAutoPlay();
    }
});
