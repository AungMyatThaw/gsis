            <div id="library-table" class="library-list gsis-card-shadow">
                @if ($folders->isNotEmpty())
                    <div class="library-row library-row-head library-row--clickable-cols" aria-hidden="true">
                        <span class="library-col-no">No.</span>
                        <span class="library-col-name">
                            <x-sort-link label="Folder" sort-key="folder_name" :sort="$sort" :direction="$direction" :href-base="$activeType === 'advanced' ? route('library.advanced') : route('library.index')" />
                        </span>
                        <span class="library-col-size">Books</span>
                        <span class="library-col-date">
                            <x-sort-link label="Created" sort-key="created_at" :sort="$sort" :direction="$direction" :href-base="$activeType === 'advanced' ? route('library.advanced') : route('library.index')" />
                        </span>
                    </div>
                @endif

                @forelse ($folders as $folder)
                    <a class="library-row library-row--clickable-cols library-row-link" href="{{ route('library.books', $folder) }}" aria-label="Open folder {{ $folder->folder_name }}">
                        <span class="library-col-no">{{ ($folders->firstItem() ?? 0) + $loop->index }}</span>
                        <span class="library-col-name">
                            <i class="ti ti-folder" aria-hidden="true"></i>
                            <x-tooltip :text="$folder->folder_name" position="top" style="display:inline-block; min-width:0; max-width:100%;"><span class="library-file-name">{{ $folder->folder_name }}</span></x-tooltip>
                        </span>
                        <span class="library-col-size">{{ $folder->books_count }} {{ \Illuminate\Support\Str::plural('book', $folder->books_count) }}</span>
                        <span class="library-col-date">{{ optional($folder->created_at)->format('M d, Y') ?? '-' }}</span>
                    </a>
                @empty
                    <div class="library-empty">
                        <h2>{{ $activeType === 'advanced' ? 'No advanced folders assigned' : 'No free resource folders' }}</h2>
                        <p>{{ $activeType === 'advanced' ? 'There are no advanced folders assigned to this account yet.' : 'Free resources will appear here.' }}</p>
                    </div>
                @endforelse

                @if ($folders->hasPages())
                    <div class="library-pagination" data-no-page-loader>
                        {{ $folders->links() }}
                    </div>
                @endif
            </div>
