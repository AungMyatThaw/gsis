<button
    type="button"
    id="gsisScrollTopBtn"
    class="gsis-scroll-top"
    aria-label="Scroll to top"
    title="Back to top"
>
    <i class="ti ti-arrow-up" aria-hidden="true"></i>
</button>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const scrollTopBtn = document.getElementById('gsisScrollTopBtn');
        if (!scrollTopBtn) return;

        function toggleScrollTopBtn() {
            if (window.scrollY > 250) {
                scrollTopBtn.classList.add('is-visible');
            } else {
                scrollTopBtn.classList.remove('is-visible');
            }
        }

        window.addEventListener('scroll', toggleScrollTopBtn, { passive: true });
        toggleScrollTopBtn();

        scrollTopBtn.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    });
</script>
