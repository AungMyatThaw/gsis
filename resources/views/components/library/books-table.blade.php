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
<div id="library-table" class="gsis-table-card library-list">
    @if ($books->isNotEmpty())
        <div class="gsis-table-wrap">
            <table class="gsis-table library-table">
                <thead>
                    <tr>
                        <th class="gsis-table-col-no">No.</th>
                        <th>
                            <x-sort-link label="File name" sort-key="book_name" :sort="$sort" :direction="$direction" :href-base="route('library.books', $folder)" />
                        </th>
                        <th>File Type</th>
                        <th>Size</th>
                        <th>
                            <x-sort-link label="Created" sort-key="created_at" :sort="$sort" :direction="$direction" :href-base="route('library.books', $folder)" />
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($books as $book)
                        @php
                            $ext = strtolower((string) ($book->file_type ?: pathinfo((string) $book->book_path, PATHINFO_EXTENSION)));
                            $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true);
                            $iconPath = $isImage ? 'images/library/imageIcon.svg' : 'images/library/fileIcon.svg';
                            $actionLabel = $ext === 'pdf' ? 'Read Book' : ($isImage ? 'View Image' : 'Open File');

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
                        <tr class="library-table-row--clickable" onclick="if (!event.target.closest('a, button')) { window.location.href = '{{ route('library.reader', [$folder, $book]) }}'; }">
                            <td class="gsis-table-col-no">{{ ($books->firstItem() ?? 0) + $loop->index }}</td>
                            <td>
                                <div class="library-col-name">
                                    <img src="{{ asset($iconPath) }}" alt="" class="library-file-icon" aria-hidden="true">
                                    <a href="{{ route('library.reader', [$folder, $book]) }}" aria-label="{{ $actionLabel }} {{ $book->book_name }}" class="gsis-tooltip gsis-tooltip--left gsis-tooltip--wrap no-underline" data-tooltip="{{ $book->book_name }}" style="display:inline-block; min-width:0; max-width:100%;">
                                        <span class="library-file-name">{{ $book->book_name }}</span>
                                    </a>
                                </div>
                            </td>
                            <td class="library-col-type">{{ $fileTypeLabel }}</td>
                            <td class="library-col-size">{{ $formatSize($book->file_size ?? null) }}</td>
                            <td class="library-col-date">{{ optional($book->created_at)->format('M d, Y') ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <x-library.table-footer :paginator="$books" />
    @else
        <div class="library-empty">
            <h2>No books in this folder</h2>
            <p>Please check back later.</p>
        </div>
    @endif
</div>
