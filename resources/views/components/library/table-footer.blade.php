@props(['paginator'])

@if ($paginator instanceof \Illuminate\Pagination\LengthAwarePaginator && $paginator->total() > 0)
    @php
        $currentPage = $paginator->currentPage();
        $lastPage = $paginator->lastPage();
        $windowStart = max(1, $currentPage - 1);
        $windowEnd = min($lastPage, $currentPage + 1);
    @endphp
    <div class="gsis-table-footer library-pagination" data-no-page-loader>
        <div class="gsis-table-pagination">
            <span class="gsis-table-pagination-info">
                Showing {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} of {{ $paginator->total() }}
            </span>

            <nav class="gsis-table-pagination-controls" aria-label="Pagination">
                @if ($paginator->onFirstPage())
                    <span class="gsis-page-btn is-disabled" aria-disabled="true" aria-label="Previous page">
                        <i class="ti ti-chevron-left" aria-hidden="true"></i>
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" class="gsis-page-btn" aria-label="Previous page">
                        <i class="ti ti-chevron-left" aria-hidden="true"></i>
                    </a>
                @endif

                @if ($windowStart > 1)
                    <a href="{{ $paginator->url(1) }}" class="gsis-page-btn">1</a>
                    @if ($windowStart > 2)
                        <span class="gsis-page-ellipsis" aria-hidden="true">&hellip;</span>
                    @endif
                @endif

                @for ($page = $windowStart; $page <= $windowEnd; $page++)
                    @if ($page === $currentPage)
                        <span class="gsis-page-btn is-active" aria-current="page">{{ $page }}</span>
                    @else
                        <a href="{{ $paginator->url($page) }}" class="gsis-page-btn">{{ $page }}</a>
                    @endif
                @endfor

                @if ($windowEnd < $lastPage)
                    @if ($windowEnd < $lastPage - 1)
                        <span class="gsis-page-ellipsis" aria-hidden="true">&hellip;</span>
                    @endif
                    <a href="{{ $paginator->url($lastPage) }}" class="gsis-page-btn">{{ $lastPage }}</a>
                @endif

                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" class="gsis-page-btn" aria-label="Next page">
                        <i class="ti ti-chevron-right" aria-hidden="true"></i>
                    </a>
                @else
                    <span class="gsis-page-btn is-disabled" aria-disabled="true" aria-label="Next page">
                        <i class="ti ti-chevron-right" aria-hidden="true"></i>
                    </span>
                @endif
            </nav>
        </div>
    </div>
@endif
