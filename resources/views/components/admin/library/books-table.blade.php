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
<div id="library-table" @if ($books->isNotEmpty()) class="gsis-table-card library-list" style="max-width:none;" @endif>
    @if ($books->isNotEmpty())
        <div class="gsis-table-wrap">
            <table class="gsis-table library-table">
                <thead>
                    <tr>
                        <th class="gsis-table-col-no">No.</th>
                        <th>
                            <x-sort-link label="Book Name" sort-key="book_name" :sort="$sort" :direction="$direction" :href-base="route('admin.library.folders.show', $folder)" />
                        </th>
                        <th>File Type</th>
                        <th>File Size</th>
                        <th>
                            <x-sort-link label="Created At" sort-key="created_at" :sort="$sort" :direction="$direction" :href-base="route('admin.library.folders.show', $folder)" />
                        </th>
                        <th class="gsis-table-col-actions">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($books as $book)
                        @php
                            $ext = strtolower((string) ($book->file_type ?: pathinfo((string) $book->book_path, PATHINFO_EXTENSION)));
                            $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true);
                            $iconPath = $isImage ? 'images/library/imageIcon.svg' : 'images/library/fileIcon.svg';

                            $fileTypeLabel = match ($ext) {
                                'pdf' => 'PDF Document',
                                'doc', 'docx' => 'Word Document',
                                'xls', 'xlsx' => 'Excel Spreadsheet',
                                'ppt', 'pptx' => 'Powerpoint Presentation',
                                'jpg', 'jpeg', 'png', 'gif', 'webp' => 'Image',
                                'txt' => 'Text File',
                                'csv' => 'CSV File',
                                default => strtoupper($ext ?: '-'),
                            };
                        @endphp
                        <tr class="library-row js-book-row library-table-row--clickable" data-view-url="{{ route('library.reader', [$folder, $book]) }}?preview=1">
                            <td class="gsis-table-col-no">{{ ($books->firstItem() ?? 0) + $loop->index }}</td>
                            <td>
                                <div class="library-col-name">
                                    <img src="{{ asset($iconPath) }}" alt="" class="library-file-icon" aria-hidden="true">
                                    <span class="js-book-name-display" style="display:inline-flex; min-width:0; max-width:100%;">
                                        <span class="gsis-tooltip gsis-tooltip--left gsis-tooltip--wrap" data-tooltip="{{ $book->book_name }}" style="display:inline-block; min-width:0; max-width:100%;">
                                            <span class="library-file-name">{{ $book->book_name }}</span>
                                        </span>
                                    </span>
                                    <form class="js-book-name-edit" action="{{ route('admin.library.folders.books.update', [$folder, $book]) }}" method="POST" style="display:none; flex-direction:column; align-items:stretch; gap:0.25rem; flex:1; min-width:0; margin:0;">
                                        @csrf
                                        @method('PUT')
                                        <input type="text" name="book_name" value="{{ $book->book_name }}" maxlength="250" required style="width:100%; flex:1; min-width:0; padding:0.15rem 0.35rem; border:1px solid var(--gsis-border); border-radius:0.5rem; font:inherit; color:var(--gsis-text);">
                                        <p class="library-form-error js-book-name-error" style="display:none; margin:0;"></p>
                                    </form>
                                </div>
                            </td>
                            <td class="library-col-type">{{ $fileTypeLabel }}</td>
                            <td class="library-col-size">{{ $formatSize($book->file_size ?? null) }}</td>
                            <td class="library-col-date">{{ optional($book->created_at)->format('M d, Y') ?? '-' }}</td>
                            <td class="gsis-table-col-actions">
                                <div class="gsis-table-actions">
                                    <button
                                        type="button"
                                        class="gsis-icon-btn gsis-icon-btn--edit gsis-tooltip js-book-edit-toggle"
                                        data-tooltip="Rename"
                                        aria-label="Rename {{ $book->book_name }}"
                                    >
                                        <i class="fa-solid fa-pencil" aria-hidden="true"></i>
                                    </button>
                                    <form action="{{ route('admin.library.folders.books.destroy', [$folder, $book]) }}" method="POST" class="js-book-delete-form" style="margin:0;" data-no-page-loader>
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="gsis-icon-btn gsis-icon-btn--delete gsis-tooltip js-book-delete-btn"
                                            data-tooltip="Delete"
                                            aria-label="Delete {{ $book->book_name }}"
                                        >
                                            <i class="fa-solid fa-trash-can" aria-hidden="true"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <x-library.table-footer :paginator="$books" />
    @else
        <p class="library-empty-inline">No books uploaded yet.</p>
    @endif
</div>
