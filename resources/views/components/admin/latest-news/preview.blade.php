{{-- News Preview Modal --}}
<div
    id="newsPreviewModal"
    class="news-modal-backdrop news-preview-modal-backdrop"
    aria-hidden="true"
    role="dialog"
    aria-modal="true"
    aria-labelledby="newsPreviewModalTitle"
>
    <div class="news-modal-card news-preview-modal-card">
        <div class="news-modal-header">
            <h2 id="newsPreviewModalTitle" class="news-modal-title">News Preview</h2>
            <button type="button" class="news-modal-close" data-news-preview-close aria-label="Close preview">
                <i class="ti ti-x" aria-hidden="true"></i>
            </button>
        </div>

        <div class="news-modal-body news-preview-modal-body">
            <figure class="news-details-cover gsis-card-shadow" data-preview-cover-wrap hidden>
                <img src="" alt="Cover preview" data-preview-cover-img>
            </figure>

            <article class="news-details-article">
                <h1 class="news-details-title" data-preview-title></h1>
                <p class="news-details-date" data-preview-date></p>
                <div class="news-details-body" data-preview-body></div>
            </article>

            <section class="news-details-gallery" data-preview-gallery hidden aria-label="News gallery preview"></section>
        </div>

        <div class="news-modal-footer">
            <button type="button" class="news-modal-btn-cancel" data-news-preview-close>Close Preview</button>
        </div>
    </div>
</div>
