        <div id="library-table" class="library-list gsis-card-shadow" style="margin-top:1.25rem;">
            @if ($folders->isNotEmpty())
                <div class="library-row library-row-head library-row--5cols" aria-hidden="true">
                    <span class="library-col-no">No.</span>
                    <span class="library-col-name">
                        <x-sort-link label="Folder" sort-key="folder_name" :sort="$sort" :direction="$direction" :href-base="route('admin.library.index', ['type' => $activeType ?? 'advanced'])" />
                    </span>
                    <span class="library-col-size">Books</span>
                    <span class="library-col-size">Classes</span>
                    <span class="library-col-date">
                        <x-sort-link label="Created" sort-key="created_at" :sort="$sort" :direction="$direction" :href-base="route('admin.library.index', ['type' => $activeType ?? 'advanced'])" />
                    </span>
                    <span class="library-col-action"></span>
                </div>
            @endif

            @forelse ($folders as $folder)
                <div class="library-row library-row--5cols">
                    <span class="library-col-no">{{ ($folders->firstItem() ?? 0) + $loop->index }}</span>
                    <span class="library-col-name">
                        <i class="ti ti-folder" aria-hidden="true"></i>
                        <x-tooltip :text="$folder->folder_name" position="top" style="display:inline-block; min-width:0; max-width:100%;">
                            <span class="library-file-name">{{ $folder->folder_name }}</span>
                        </x-tooltip>
                    </span>
                    <span class="library-col-size">{{ $folder->books_count }} {{ \Illuminate\Support\Str::plural('book', $folder->books_count) }}</span>
                    <span class="library-col-size">{{ $folder->classes_count }} {{ \Illuminate\Support\Str::plural('class', $folder->classes_count) }}</span>
                    <span class="library-col-date">{{ optional($folder->created_at)->format('M d, Y') ?? '-' }}</span>
                    <span class="library-col-action">
                        <div style="display:flex; gap:0.5rem; justify-content:center; align-items:center; flex-wrap:wrap;">
                            <a class="library-action-btn" href="{{ route('admin.library.folders.show', $folder) }}" style="text-decoration:none;" title="Manage"><i class="ti ti-settings"></i></a>
                            <button
                                type="button"
                                class="library-action-btn library-action-btn--danger js-folder-delete-btn"
                                data-folder-name="{{ $folder->folder_name }}"
                                data-delete-url="{{ route('admin.library.folders.destroy', $folder) }}"
                                title="Delete folder"
                            ><i class="ti ti-trash"></i></button>
                        </div>
                    </span>
                </div>
            @empty
                <div class="library-empty">
                    <h2>No folders yet</h2>
                    <p>Create your first library folder to get started.</p>
                </div>
            @endforelse

            @if ($folders->hasPages())
                <div class="library-pagination" data-no-page-loader>
                    {{ $folders->links() }}
                </div>
            @endif
        </div>
