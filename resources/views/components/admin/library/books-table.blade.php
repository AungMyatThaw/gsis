@php
    if (!isset($formatSize)) {
        $formatSize = function ($bytes) {
            if (!is_numeric($bytes) || $bytes <= 0) {
                return '-';
            }
            $mb = $bytes / 1048576;
            return $mb < 0.01 ? '0.01 MB' : number_format($mb, 2) . ' MB';
        };
    }
@endphp
                <div id="library-table">
                @if ($books->isNotEmpty())
                    <div class="library-list gsis-card-shadow" style="max-width:none;">
                        <div class="library-row library-row-head library-row--5cols" aria-hidden="true">
                            <span class="library-col-no">No.</span>
                            <span class="library-col-name">
                                <x-sort-link label="Book Name" sort-key="book_name" :sort="$sort" :direction="$direction" :href-base="route('admin.library.folders.show', $folder)" />
                            </span>
                            <span class="library-col-type">File Type</span>
                            <span class="library-col-size">File Size</span>
                            <span class="library-col-date">
                                <x-sort-link label="Created At" sort-key="created_at" :sort="$sort" :direction="$direction" :href-base="route('admin.library.folders.show', $folder)" />
                            </span>
                            <span class="library-col-action">Action</span>
                        </div>

                        @foreach ($books as $book)
                            @php
                                $ext = strtolower((string) ($book->file_type ?: pathinfo((string) $book->book_path, PATHINFO_EXTENSION)));
                                $icon = match ($ext) {
                                    'pdf' => 'ti-file-type-pdf',
                                    'doc', 'docx' => 'ti-file-type-docx',
                                    'ppt', 'pptx' => 'ti-file-type-ppt',
                                    'xls', 'xlsx', 'csv' => 'ti-file-type-xls',
                                    'jpg', 'jpeg', 'png', 'gif', 'webp' => 'ti-photo',
                                    'txt' => 'ti-file-text',
                                    default => 'ti-file',
                                };

                                $fileTypeLabel = match ($ext) {
                                    'pdf' => 'PDF Document',
                                    'doc' => 'Word Document',
                                    'docx' => 'Word Document',
                                    'xls' => 'Excel Spreadsheet',
                                    'xlsx' => 'Excel Spreadsheet',
                                    'ppt' => 'Powerpoint Presentation',
                                    'pptx' => 'Powerpoint Presentation',
                                    'jpg', 'jpeg', 'png', 'gif', 'webp' => 'Image',
                                    'txt' => 'Text File',
                                    'csv' => 'CSV File',
                                    default => strtoupper($ext ?: '-'),
                                };
                            @endphp
                            <div class="library-row library-row--5cols js-book-row" data-view-url="{{ route('library.reader', [$folder, $book]) }}?preview=1">
                                <span class="library-col-no">{{ ($books->firstItem() ?? 0) + $loop->index }}</span>
                                <span class="library-col-name">
                                    <i class="ti {{ $icon }}" aria-hidden="true"></i>
                                    <span class="js-book-name-display" style="display:inline-flex; min-width:0; max-width:100%;">
                                        <x-tooltip :text="$book->book_name" position="top" style="display:inline-block; min-width:0; max-width:100%;"><span class="library-file-name font-medium">{{ $book->book_name }}</span></x-tooltip>
                                    </span>
                                    <form class="js-book-name-edit" action="{{ route('admin.library.folders.books.update', [$folder, $book]) }}" method="POST" style="display:none; flex-direction:column; align-items:stretch; gap:0.25rem; flex:1; min-width:0; margin:0;">
                                        @csrf
                                        @method('PUT')
                                        <input type="text" name="book_name" value="{{ $book->book_name }}" maxlength="250" required style="width:100%; flex:1; min-width:0; padding:0.15rem 0.35rem; border:1px solid var(--gsis-border); border-radius:0.5rem; font:inherit; color:var(--gsis-text);">
                                        <p class="library-form-error js-book-name-error" style="display:none; margin:0;"></p>
                                    </form>
                                </span>
                                <span class="library-col-size whitespace-nowrap">
                                    {{ $fileTypeLabel }}
                                </span>
                                <span class="library-col-size">{{ $formatSize($book->file_size ?? null) }}</span>
                                <span class="library-col-date">{{ optional($book->created_at)->format('M d, Y') ?? '-' }}</span>
                                <span class="library-col-action">
                                    <div style="display:flex; gap:0.5rem; align-items:center; justify-content:center; flex-wrap:wrap;">
                                        <button type="button" class="library-action-btn js-book-edit-toggle" style="padding:0.45rem 0.85rem; font-size:0.82rem;"><i class="ti ti-pencil"></i></button>
                                        <form action="{{ route('admin.library.folders.books.destroy', [$folder, $book]) }}" method="POST" class="js-book-delete-form" style="margin:0;" data-no-page-loader>
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="library-action-btn library-delete-btn js-book-delete-btn" style="padding:0.45rem 0.85rem; font-size:0.82rem; border-color:#FCA5A5; color:#DC2626;"><i class="ti ti-trash"></i></button>
                                        </form>
                                    </div>
                                </span>
                            </div>
                        @endforeach

                        @if ($books->hasPages())
                            <div class="library-pagination" data-no-page-loader>
                                {{ $books->links() }}
                            </div>
                        @endif
                    </div>
                @else
                    <p class="library-empty-inline">No books uploaded yet.</p>
                @endif
                </div>
