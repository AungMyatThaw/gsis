{{-- Bottom Floating Delete Bar --}}
<form id="newsBulkDeleteForm" method="POST" action="{{ route('admin.news.bulk-destroy') }}" hidden>
    @csrf
    @method('DELETE')
</form>

<div id="newsDeleteFloatBar" class="news-float-bar" hidden>
    <button type="button" class="news-float-cancel" data-news-delete-cancel aria-label="Cancel" title="Cancel">
        <i class="ti ti-x" aria-hidden="true"></i>
    </button>

    <div class="news-float-dropdown" data-news-float-dropdown>
        <button
            type="button"
            class="news-float-select-btn"
            data-news-float-dropdown-toggle
            aria-expanded="false"
        >
            <span data-news-selected-count>0 selected</span>
            <i class="ti ti-chevron-up" aria-hidden="true"></i>
        </button>

        <div class="news-float-menu" data-news-float-dropdown-menu>
            <button type="button" class="news-float-menu-item" data-news-select-all>
                <i class="ti ti-checks" aria-hidden="true"></i>
                <span data-news-select-all-label>Select All</span>
            </button>
        </div>
    </div>

    <button type="button" class="news-float-confirm" data-news-delete-confirm>
        <i class="ti ti-check" aria-hidden="true"></i>
        <span>Confirm</span>
    </button>
</div>
