@props(['paginator', 'simple' => false])

@if ($paginator instanceof \Illuminate\Pagination\AbstractPaginator && $paginator->hasPages())
    @php
        $currentPage = $paginator->currentPage();
        $lastPage = $paginator->lastPage();
        $windowStart = max(1, $currentPage - 1);
        $windowEnd = min($lastPage, $currentPage + 1);
    @endphp

    @if ($simple)
        <nav class="gsis-pagination gsis-pagination--simple" aria-label="Pagination">
            <div class="gsis-pagination-list">
                @if ($paginator->onFirstPage())
                    <span class="gsis-page-arrow is-disabled" aria-disabled="true" aria-label="Previous page">
                        <i class="ti ti-chevron-left" aria-hidden="true"></i>
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" class="gsis-page-arrow" aria-label="Previous page">
                        <i class="ti ti-chevron-left" aria-hidden="true"></i>
                    </a>
                @endif

                <div class="gsis-pagination-pages">
                    @for ($page = 1; $page <= $lastPage; $page++)
                        @if ($page === $currentPage)
                            <span class="gsis-page-num is-active" aria-current="page">{{ $page }}</span>
                        @else
                            <a href="{{ $paginator->url($page) }}" class="gsis-page-num">{{ $page }}</a>
                        @endif
                    @endfor
                </div>

                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" class="gsis-page-arrow" aria-label="Next page">
                        <i class="ti ti-chevron-right" aria-hidden="true"></i>
                    </a>
                @else
                    <span class="gsis-page-arrow is-disabled" aria-disabled="true" aria-label="Next page">
                        <i class="ti ti-chevron-right" aria-hidden="true"></i>
                    </span>
                @endif
            </div>

            <p class="gsis-pagination-summary">
                Page <strong>{{ $currentPage }}</strong> of <strong>{{ $lastPage }}</strong>
            </p>
        </nav>
    @else
        <nav class="gsis-pagination" aria-label="Pagination">
            <div class="gsis-pagination-list">
                @if ($paginator->onFirstPage())
                    <span class="gsis-page-arrow is-disabled" aria-disabled="true" aria-label="Previous page">
                        <i class="ti ti-chevron-left" aria-hidden="true"></i>
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" class="gsis-page-arrow" aria-label="Previous page">
                        <i class="ti ti-chevron-left" aria-hidden="true"></i>
                    </a>
                @endif

                @if ($windowStart > 1)
                    <a href="{{ $paginator->url(1) }}" class="gsis-page-num">1</a>
                    @if ($windowStart > 2)
                        <span class="gsis-page-ellipsis" aria-hidden="true">&hellip;</span>
                    @endif
                @endif

                @for ($page = $windowStart; $page <= $windowEnd; $page++)
                    @if ($page === $currentPage)
                        <span class="gsis-page-num is-active" aria-current="page">{{ $page }}</span>
                    @else
                        <a href="{{ $paginator->url($page) }}" class="gsis-page-num">{{ $page }}</a>
                    @endif
                @endfor

                @if ($windowEnd < $lastPage)
                    @if ($windowEnd < $lastPage - 1)
                        <span class="gsis-page-ellipsis" aria-hidden="true">&hellip;</span>
                    @endif
                    <a href="{{ $paginator->url($lastPage) }}" class="gsis-page-num">{{ $lastPage }}</a>
                @endif

                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" class="gsis-page-arrow" aria-label="Next page">
                        <i class="ti ti-chevron-right" aria-hidden="true"></i>
                    </a>
                @else
                    <span class="gsis-page-arrow is-disabled" aria-disabled="true" aria-label="Next page">
                        <i class="ti ti-chevron-right" aria-hidden="true"></i>
                    </span>
                @endif
            </div>

            <div class="gsis-page-dropdown" data-pagination-dropdown>
                <span class="gsis-page-dropdown-label">Page</span>
                <button type="button" class="gsis-page-dropdown-btn" data-pagination-dropdown-toggle
                    aria-expanded="false" aria-label="Open page selector">
                    <span>{{ $currentPage }}</span>
                </button>
                <span class="gsis-page-dropdown-label">of {{ $lastPage }}</span>

                <div class="gsis-page-dropdown-menu" data-pagination-dropdown-menu>
                    <form class="gsis-page-goto" data-pagination-goto data-page-name="{{ $paginator->getPageName() }}"
                        data-last-page="{{ $lastPage }}">
                        <input type="number" class="gsis-page-goto-input" min="1" max="{{ $lastPage }}"
                            placeholder="Search..." aria-label="Search or go to page number">
                    </form>

                    <div class="gsis-page-dropdown-list">
                        @for ($p = 1; $p <= $lastPage; $p++)
                            <a href="{{ $paginator->url($p) }}"
                                class="gsis-page-dropdown-item {{ $p === $currentPage ? 'is-active' : '' }}"
                                data-page-option="{{ $p }}">
                                {{ $p }}
                            </a>
                        @endfor
                    </div>
                </div>
            </div>
        </nav>

        <script>
            if (!window.__gsisPaginationBound) {
                window.__gsisPaginationBound = true;

                document.addEventListener('click', function(event) {
                    const toggleBtn = event.target.closest('[data-pagination-dropdown-toggle]');
                    if (toggleBtn) {
                        event.preventDefault();
                        const dropdown = toggleBtn.closest('[data-pagination-dropdown]');
                        if (!dropdown) return;

                        const wasOpen = dropdown.classList.contains('is-open');
                        document.querySelectorAll('[data-pagination-dropdown].is-open').forEach((openEl) => {
                            openEl.classList.remove('is-open');
                            openEl.querySelector('[data-pagination-dropdown-toggle]')?.setAttribute(
                                'aria-expanded', 'false');
                        });

                        if (!wasOpen) {
                            dropdown.classList.add('is-open');
                            toggleBtn.setAttribute('aria-expanded', 'true');
                            dropdown.querySelector('.gsis-page-goto-input')?.focus();
                        }
                        return;
                    }

                    if (!event.target.closest('[data-pagination-dropdown]')) {
                        document.querySelectorAll('[data-pagination-dropdown].is-open').forEach((openEl) => {
                            openEl.classList.remove('is-open');
                            openEl.querySelector('[data-pagination-dropdown-toggle]')?.setAttribute(
                                'aria-expanded', 'false');
                        });
                    }
                });

                document.addEventListener('input', function(event) {
                    const input = event.target.closest('.gsis-page-goto-input');
                    if (!input) return;

                    const dropdown = input.closest('[data-pagination-dropdown]');
                    if (!dropdown) return;

                    const query = input.value.trim();
                    dropdown.querySelectorAll('[data-page-option]').forEach((item) => {
                        const pageNum = item.dataset.pageOption || '';
                        item.hidden = query !== '' && !pageNum.includes(query);
                    });
                });

                document.addEventListener('submit', function(event) {
                    const form = event.target.closest('[data-pagination-goto]');
                    if (!form) return;

                    event.preventDefault();
                    const input = form.querySelector('input[type="number"]');
                    const lastPage = parseInt(form.dataset.lastPage || '1', 10);
                    const pageName = form.dataset.pageName || 'page';
                    const rawValue = parseInt(input ? input.value : '', 10);

                    if (Number.isNaN(rawValue)) return;

                    const targetPage = Math.max(1, Math.min(lastPage, rawValue));
                    const url = new URL(window.location.href);
                    url.searchParams.set(pageName, String(targetPage));
                    if (typeof window.showPageLoader === 'function') {
                        window.showPageLoader();
                    }
                    window.location.href = url.toString();
                });
            }
        </script>
    @endif
@endif
