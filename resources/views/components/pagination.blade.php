@props(['paginator'])

@if ($paginator instanceof \Illuminate\Pagination\AbstractPaginator && $paginator->hasPages())
    @php
        $currentPage = $paginator->currentPage();
        $lastPage = $paginator->lastPage();
        $windowStart = max(1, $currentPage - 1);
        $windowEnd = min($lastPage, $currentPage + 1);
    @endphp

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
    </nav>
@endif
