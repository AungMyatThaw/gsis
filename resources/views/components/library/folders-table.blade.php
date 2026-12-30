<div id="library-table" class="gsis-table-card library-list">
    @if ($folders->isNotEmpty())
        <div class="gsis-table-wrap">
            <table class="gsis-table library-table">
                <thead>
                    <tr>
                        <th class="gsis-table-col-no">No.</th>
                        <th>
                            <x-sort-link label="Folder" sort-key="folder_name" :sort="$sort" :direction="$direction" :href-base="$activeType === 'advanced' ? route('library.advanced') : route('library.index')" />
                        </th>
                        <th>Books</th>
                        <th>
                            <x-sort-link label="Created" sort-key="created_at" :sort="$sort" :direction="$direction" :href-base="$activeType === 'advanced' ? route('library.advanced') : route('library.index')" />
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($folders as $folder)
                        <tr class="library-table-row--clickable" onclick="if (!event.target.closest('a, button')) { window.location.href = '{{ route('library.books', $folder) }}'; }">
                            <td class="gsis-table-col-no">{{ ($folders->firstItem() ?? 0) + $loop->index }}</td>
                            <td>
                                <div class="library-col-name">
                                    <img src="{{ asset('images/library/folderIcon.svg') }}" alt="" class="library-folder-icon" aria-hidden="true">
                                    <a href="{{ route('library.books', $folder) }}" class="gsis-tooltip gsis-tooltip--left gsis-tooltip--wrap no-underline" data-tooltip="{{ $folder->folder_name }}" style="display:inline-block; min-width:0; max-width:100%;">
                                        <span class="library-file-name">{{ $folder->folder_name }}</span>
                                    </a>
                                </div>
                            </td>
                            <td class="library-col-size">{{ $folder->books_count }} {{ \Illuminate\Support\Str::plural('book', $folder->books_count) }}</td>
                            <td class="library-col-date">{{ optional($folder->created_at)->format('M d, Y') ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <x-library.table-footer :paginator="$folders" />
    @else
        <div class="library-empty">
            <h2>{{ $activeType === 'advanced' ? 'No advanced folders assigned' : 'No free resource folders' }}</h2>
            <p>{{ $activeType === 'advanced' ? 'There are no advanced folders assigned to this account yet.' : 'Free resources will appear here.' }}</p>
        </div>
    @endif
</div>
