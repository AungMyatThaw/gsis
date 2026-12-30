<dialog id="gallery-create-modal" class="gallery-modal" @if ($errors->hasBag('createGallery')) data-open="true" @endif>
    <form method="POST" action="{{ route('admin.gallery.store') }}" enctype="multipart/form-data" class="gallery-modal-box" novalidate>
        @csrf

        <div class="gallery-modal-header">
            <h2 class="gallery-modal-title">Add Gallery Album</h2>
            <button type="button" class="gallery-modal-close" data-gallery-modal-close aria-label="Close modal">
                <i class="ti ti-x" aria-hidden="true"></i>
            </button>
        </div>

        <div class="gallery-tabs" role="tablist" aria-label="Add gallery steps">
            <button type="button" class="gallery-tab is-active" role="tab" aria-selected="true" data-gallery-tab="0">
                1. Gallery Title
            </button>
            <button type="button" class="gallery-tab" role="tab" aria-selected="false" data-gallery-tab="1">
                2. Add Photos
            </button>
        </div>

        <div class="gallery-modal-body">
            {{-- Tab 1: Gallery Title --}}
            <div class="gallery-tab-panel is-active" data-gallery-panel="0">
                <div class="gallery-field">
                    <label for="create-gallery-title">Title</label>
                    <input
                        type="text"
                        id="create-gallery-title"
                        name="title"
                        value="{{ old('title') }}"
                        maxlength="255"
                        placeholder="e.g. Planting Day"
                        required
                    >
                    @error('title', 'createGallery')
                        <p class="gallery-error">{{ $message }}</p>
                    @enderror
                </div>

                @php
                    $months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                    $currentYear = now()->year;
                    $currentMonthIndex = now()->month;
                    $createYear = (int) old('year', $currentYear);
                    $createMonth = old('month', now()->format('M'));
                    $years = range($currentYear, 1990);
                @endphp
                <div class="gallery-date-row">
                    <div class="gallery-field">
                        <label for="create-gallery-month-btn">Month</label>
                        <div class="gallery-select gallery-select--calendar" data-gallery-select>
                            <input type="hidden" id="create-gallery-month" name="month" value="{{ $createMonth }}">
                            <button
                                type="button"
                                id="create-gallery-month-btn"
                                class="gallery-select-trigger"
                                data-gallery-select-trigger
                                aria-expanded="false"
                            >
                                <span data-gallery-select-label>{{ $createMonth }}</span>
                                <i class="ti ti-calendar" aria-hidden="true"></i>
                            </button>
                            <div class="gallery-select-menu gallery-select-menu--calendar" data-gallery-select-menu role="listbox">
                                @foreach ($months as $index => $monthOption)
                                    @php
                                        $isFutureMonth = ($createYear > $currentYear) || ($createYear === $currentYear && ($index + 1) > $currentMonthIndex);
                                    @endphp
                                    <button
                                        type="button"
                                        class="gallery-select-option {{ $createMonth === $monthOption ? 'is-selected' : '' }} {{ $isFutureMonth ? 'is-disabled' : '' }}"
                                        data-gallery-select-option
                                        data-value="{{ $monthOption }}"
                                        role="option"
                                        aria-selected="{{ $createMonth === $monthOption ? 'true' : 'false' }}"
                                        aria-disabled="{{ $isFutureMonth ? 'true' : 'false' }}"
                                        @disabled($isFutureMonth)
                                    >
                                        {{ $monthOption }}
                                    </button>
                                @endforeach
                            </div>
                        </div>
                        @error('month', 'createGallery')
                            <p class="gallery-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="gallery-field">
                        <label for="create-gallery-year-btn">Year</label>
                        <div class="gallery-select gallery-select--calendar" data-gallery-select>
                            <input type="hidden" id="create-gallery-year" name="year" value="{{ $createYear }}">
                            <button
                                type="button"
                                id="create-gallery-year-btn"
                                class="gallery-select-trigger"
                                data-gallery-select-trigger
                                aria-expanded="false"
                            >
                                <span data-gallery-select-label>{{ $createYear }}</span>
                                <i class="ti ti-calendar" aria-hidden="true"></i>
                            </button>
                            <div class="gallery-select-menu gallery-select-menu--calendar" data-gallery-select-menu role="listbox">
                                @foreach ($years as $yearOption)
                                    <button
                                        type="button"
                                        class="gallery-select-option {{ $createYear === $yearOption ? 'is-selected' : '' }}"
                                        data-gallery-select-option
                                        data-value="{{ $yearOption }}"
                                        role="option"
                                        aria-selected="{{ $createYear === $yearOption ? 'true' : 'false' }}"
                                    >
                                        {{ $yearOption }}
                                    </button>
                                @endforeach
                            </div>
                        </div>
                        @error('year', 'createGallery')
                            <p class="gallery-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Tab 2: Upload Mode & Add Photos --}}
            <div class="gallery-tab-panel" data-gallery-panel="1" hidden>
                <div class="gallery-field">
                    <label>Upload Mode</label>
                    <div class="gallery-mode-group" data-upload-mode-group>
                        <label class="gallery-mode-option">
                            <input type="radio" name="upload_mode" value="single" @checked(old('upload_mode') === 'single')>
                            <span>Single Image</span>
                        </label>
                        <label class="gallery-mode-option">
                            <input type="radio" name="upload_mode" value="multiple" @checked(old('upload_mode', 'multiple') === 'multiple')>
                            <span>Multiple Images</span>
                        </label>
                    </div>
                </div>

                <div class="gallery-field" data-gallery-upload-field>
                    <label for="create-gallery-images">Photos</label>
                    <div class="gallery-dropzone" data-gallery-dropzone data-max-files="15">
                        <input
                            type="file"
                            id="create-gallery-images"
                            name="images[]"
                            class="gallery-dropzone-input"
                            accept="image/jpeg,image/png,image/jpg,image/webp"
                            multiple
                            required
                        >
                        <i class="ti ti-cloud-upload gallery-dropzone-icon" aria-hidden="true"></i>
                        <p class="gallery-dropzone-text">Drag &amp; drop photos here, or <span>click to browse</span></p>
                        <p class="gallery-dropzone-sub" data-dropzone-status>You can upload up to 15 images (JPG, PNG, WEBP).</p>
                    </div>
                    <p class="gallery-field-hint">The first photo will be used as the album cover.</p>

                    <div class="gallery-file-list" data-dropzone-list></div>
                    <p class="gallery-error" data-dropzone-error hidden></p>
                    @error('images', 'createGallery')
                        <p class="gallery-error">{{ $message }}</p>
                    @enderror
                    @error('images.*', 'createGallery')
                        <p class="gallery-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <div class="gallery-modal-actions">
            <button type="button" class="btn-gallery-cancel" data-gallery-modal-close>Cancel</button>
            <button type="button" class="btn-gallery-save" data-gallery-next>Next</button>
            <button type="submit" class="btn-gallery-save" data-gallery-submit hidden>Confirm</button>
        </div>
    </form>
</dialog>
