@extends(($isPreview ?? false) ? 'layouts.reader-frame' : 'layouts.app')

@section('title', $book->book_name . ' - Reader')

@section('styles')
    <link href="{{ asset('css/library.css') }}" rel="stylesheet">
    <style>
        .library-reader-wrap { max-width: 980px; margin: 0 auto; }
        .library-reader-toolbar { display:flex; justify-content:space-between; align-items:center; gap:1rem; margin-bottom:1rem; flex-wrap:wrap; }
        .library-reader-pages { display:flex; flex-direction:column; gap:1rem; }
        .library-reader-page { background:#fff; border:1px solid var(--gsis-border); border-radius:0.75rem; padding:0.5rem; box-shadow:0 10px 24px rgba(17,24,39,0.08); }
        .library-reader-page canvas { width:100%; height:auto; display:block; border-radius:0.5rem; background:#f3f4f6; }
        .library-reader-note { font-size:0.85rem; color:var(--gsis-text-muted); margin:0; }
        .library-reader-page { user-select:none; -webkit-user-select:none; }
        .gsis-library-page.library-reader-preview { padding-top: 0 !important; }
        .library-reader-preview .library-header { margin-top: 0; }

        /* Floating page navigation */
    .reader-floating-controls {
        width: 245px;
        box-sizing: border-box;
        position: fixed;
        right: 1rem;
        bottom: 5.5rem;
        z-index: 50;
        display: flex;
        flex-direction: column;
        gap: 0.4rem;
        padding: 0.35rem;
        background: #fff;
        border: 1px solid var(--gsis-border);
        border-radius: 0.35rem;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.28);
    }

    .reader-floating-controls label {
        font-size: 0.8rem;
        font-weight: 600;
        color: var(--gsis-text);
    }

    .reader-page-jump {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .reader-page-jump input {
        width: 90px;
        min-width: 0;
        padding: 0.45rem;
        border: 1px solid var(--gsis-border);
        border-radius: 0.5rem;
        font-family: var(--font-sans);
        font-size: 0.7rem;
    }

    .reader-page-jump button {
        padding: 0.45rem 1rem;
        font-size: 0.8rem;
        border: none;
        border-radius: 0.5rem;
        background: var(--gsis-primary);
        color: white;
        font-weight: 600;
        cursor: pointer;
    }

    .reader-page-jump button:hover {
        opacity: 0.9;
    }
    </style>
@endsection

@section('content')
<main class="gsis-library-page gsis-bg-gradient @if ($isPreview ?? false) library-reader-preview @endif">
    <div class="library-container library-reader-wrap">
        <header class="library-header" style="max-width:none;">

            @unless ($isPreview ?? false)
            <nav class="library-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span aria-hidden="true">&gt;</span>
                <a href="{{ ($folder->access_type ?? 'free') === 'advanced' ? route('library.advanced') : route('library.index') }}">Library</a>
                <span aria-hidden="true">&gt;</span>

                <a href="{{ route('library.books', $folder) }}">{{ $folder->folder_name }}</a>
                <span aria-hidden="true">&gt;</span>

                <span>{{ $book->book_name }}</span>
            </nav>
            @endunless

            <!-- <h1 class="library-title">{{ $book->book_name }}</h1> -->
            <h3 class="text-red-500">*Reminder</h3>
            <p class="library-subtitle">
                @if (($fileType ?? 'pdf') === 'image')
                    Protected image viewer for {{ $studentName }}.
                @else
                    Protected reader for {{ $studentName }}. Pages are rendered as protected images on canvas.
                @endif
            </p>
        </header>

        @if (($fileType ?? 'pdf') === 'image')
            <div class="library-reader-pages">
                <div class="library-reader-page">
                    <img src="{{ $fileUrl }}" alt="{{ $book->book_name }}" style="width:100%; height:auto; display:block; border-radius:0.5rem;" draggable="false">
                </div>
            </div>
        @else
            <div class="library-reader-toolbar">
                <p class="library-reader-note" id="readerStatus">Loading pages...</p>
                <div style="display:flex; align-items:center; gap:0.6rem; flex-wrap:wrap;">
                    <!-- <label for="readerPageInput" class="library-reader-note" style="font-weight:600; color:var(--gsis-text);">Go to page</label>
                    <input id="readerPageInput" type="number" min="1" max="{{ $pageCount }}" placeholder="Page #" style="width:110px; border:1px solid var(--gsis-border); border-radius:0.5rem; padding:0.55rem 0.75rem; font-family:var(--font-sans); font-size:0.9rem;">
                    <button type="button" id="readerGoBtn" class="library-create-submit" style="padding:0.55rem 1rem;">Go</button> -->

                    <div class="reader-floating-controls">
                        

                        <div class="reader-page-jump">
                            <label for="readerPageInput">Go to page</label>
                            <input
                                id="readerPageInput"
                                type="number"
                                min="1"
                                max="{{ $pageCount }}"
                                placeholder="Page #"
                            >
                            <button type="button" id="readerGoBtn">
                                Go
                            </button>
                        </div>
                    </div>
                    <p class="library-reader-note">Total: {{ $pageCount }} pages</p>
                </div>
            </div>

            <div id="readerPages" class="library-reader-pages"></div>
        @endif
    </div>
</main>
@endsection

@section('scripts')
<script>
(function () {
    document.addEventListener('contextmenu', function (e) {
        if (e.target.closest('.library-reader-page')) e.preventDefault();
    });

    const pagesContainer = document.getElementById('readerPages');
    const statusEl = document.getElementById('readerStatus');
    const pageInput = document.getElementById('readerPageInput');
    const goBtn = document.getElementById('readerGoBtn');

    // Image view (no canvas reader)
    if (!pagesContainer || !statusEl || !pageInput || !goBtn) {
        return;
    }
    const totalPages = @json($pageCount);
    const token = @json($token);
    @php
        $pageUrlTemplate = route('library.page', ['folder' => $folder->id, 'book' => $book->id, 'page' => 'PAGE_NUM']);
    @endphp
    const baseUrl = @json($pageUrlTemplate);
    const loaded = new Set();
    const loading = new Set();
    const pageWrappers = new Map();
    let nextSequential = 1;

    function ensurePagePlaceholder(page) {
        if (pageWrappers.has(page)) return pageWrappers.get(page);

        const wrapper = document.createElement('div');
        wrapper.className = 'library-reader-page';
        wrapper.id = 'reader-page-' + page;
        wrapper.dataset.page = String(page);

        const label = document.createElement('div');
        label.className = 'library-reader-note';
        label.style.padding = '0.25rem 0.25rem 0.5rem';
        label.textContent = 'Page ' + page;

        const canvas = document.createElement('canvas');
        canvas.setAttribute('draggable', 'false');
        canvas.width = 1200;
        canvas.height = 1600;
        canvas.style.width = '100%';
        canvas.style.height = 'auto';

        wrapper.appendChild(label);
        wrapper.appendChild(canvas);
        pageWrappers.set(page, { wrapper, canvas });
        return pageWrappers.get(page);
    }

    // Create placeholders in order so jump targets exist.
    for (let page = 1; page <= totalPages; page++) {
        const item = ensurePagePlaceholder(page);
        pagesContainer.appendChild(item.wrapper);
    }

    async function loadPage(page) {
        if (page < 1 || page > totalPages || loaded.has(page) || loading.has(page)) return;
        loading.add(page);
        const item = ensurePagePlaceholder(page);
        const canvas = item.canvas;

        try {
            const url = baseUrl.replace('PAGE_NUM', String(page)) + '?token=' + encodeURIComponent(token);
            const res = await fetch(url, { credentials: 'same-origin', cache: 'no-store' });
            if (!res.ok) throw new Error('Failed to load page ' + page);

            const blob = await res.blob();
            const bitmap = await createImageBitmap(blob);
            canvas.width = bitmap.width;
            canvas.height = bitmap.height;
            const ctx = canvas.getContext('2d');
            ctx.drawImage(bitmap, 0, 0);
            if (bitmap.close) bitmap.close();
            loaded.add(page);
        } finally {
            loading.delete(page);
        }
    }

    async function loadSequential() {
        while (nextSequential <= totalPages) {
            const page = nextSequential++;
            statusEl.textContent = 'Loading page ' + page + ' of ' + totalPages + '...';
            try {
                await loadPage(page);
            } catch (err) {
                statusEl.textContent = 'Error loading page ' + page + '.';
                return;
            }
        }
        statusEl.textContent = 'All pages loaded.';
    }

    async function goToPage() {
        const page = parseInt(pageInput.value, 10);
        if (!Number.isInteger(page) || page < 1 || page > totalPages) {
            statusEl.textContent = 'Enter a page number between 1 and ' + totalPages + '.';
            pageInput.focus();
            return;
        }

        const item = ensurePagePlaceholder(page);
        item.wrapper.scrollIntoView({ behavior: 'smooth', block: 'start' });

        if (!loaded.has(page)) {
            statusEl.textContent = 'Loading page ' + page + '...';
            try {
                await loadPage(page);
                statusEl.textContent = 'Showing page ' + page + '.';
            } catch (err) {
                statusEl.textContent = 'Error loading page ' + page + '.';
            }
        } else {
            statusEl.textContent = 'Showing page ' + page + '.';
        }
    }

    goBtn.addEventListener('click', goToPage);
    pageInput.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            goToPage();
        }
    });

    loadSequential();
})();
</script>
@endsection
