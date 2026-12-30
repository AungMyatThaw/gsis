<div id="library-table" class="gsis-table-card library-list" style="margin-top:1.25rem;">
    @if ($folders->isNotEmpty())
        <div class="gsis-table-wrap">
            <table class="gsis-table library-table">
                <thead>
                    <tr>
                        <th class="gsis-table-col-no">No.</th>
                        <th>
                            <x-sort-link label="Folder" sort-key="folder_name" :sort="$sort" :direction="$direction" :href-base="route('admin.library.index', ['type' => $activeType ?? 'advanced'])" />
                        </th>
                        <th>Books</th>
                        <th>Classes</th>
                        <th>
                            <x-sort-link label="Created" sort-key="created_at" :sort="$sort" :direction="$direction" :href-base="route('admin.library.index', ['type' => $activeType ?? 'advanced'])" />
                        </th>
                        <th class="gsis-table-col-actions">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($folders as $folder)
                        <tr>
                            <td class="gsis-table-col-no">{{ ($folders->firstItem() ?? 0) + $loop->index }}</td>
                            <td>
                                <div class="library-col-name">
                                    <img src="{{ asset('images/library/folderIcon.svg') }}" alt="" class="library-folder-icon" aria-hidden="true">
                                    <span class="gsis-tooltip gsis-tooltip--left gsis-tooltip--wrap" data-tooltip="{{ $folder->folder_name }}" style="display:inline-block; min-width:0; max-width:100%;">
                                        <span class="library-file-name">{{ $folder->folder_name }}</span>
                                    </span>
                                </div>
                            </td>
                            <td class="library-col-size">{{ $folder->books_count }} {{ \Illuminate\Support\Str::plural('book', $folder->books_count) }}</td>
                            <td class="library-col-size">{{ $folder->classes_count }} {{ \Illuminate\Support\Str::plural('class', $folder->classes_count) }}</td>
                            <td class="library-col-date">{{ optional($folder->created_at)->format('M d, Y') ?? '-' }}</td>
                            <td class="gsis-table-col-actions">
                                <div class="gsis-table-actions">
                                    <a
                                        class="gsis-icon-btn gsis-icon-btn--edit gsis-tooltip"
                                        href="{{ route('admin.library.folders.show', $folder) }}"
                                        data-tooltip="Manage"
                                        aria-label="Manage {{ $folder->folder_name }}"
                                    >
                                        <i class="fa-solid fa-gear" aria-hidden="true"></i>
                                    </a>
                                    <button
                                        type="button"
                                        class="gsis-icon-btn gsis-icon-btn--delete gsis-tooltip js-folder-delete-btn"
                                        data-folder-name="{{ $folder->folder_name }}"
                                        data-delete-url="{{ route('admin.library.folders.destroy', $folder) }}"
                                        data-tooltip="Delete folder"
                                        aria-label="Delete {{ $folder->folder_name }}"
                                    >
                                        <i class="fa-solid fa-trash-can" aria-hidden="true"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <x-library.table-footer :paginator="$folders" />
    @else
        <div class="library-empty">
            <h2>No folders yet</h2>
            <p>Create your first library folder to get started.</p>
        </div>
    @endif
</div>
