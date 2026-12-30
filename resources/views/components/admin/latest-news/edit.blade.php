@props(['news', 'coverImage' => null, 'normalModels'])

{{-- Edit News Modal --}}
<div
    id="newsEditModal"
    class="news-modal-backdrop"
    aria-hidden="true"
    role="dialog"
    aria-modal="true"
    aria-labelledby="newsEditModalTitle"
>
    <div class="news-modal-card">
        <div class="news-modal-header">
            <h2 id="newsEditModalTitle" class="news-modal-title">Edit News</h2>
            <button type="button" class="news-modal-close" data-news-modal-close aria-label="Close modal">
                <i class="ti ti-x" aria-hidden="true"></i>
            </button>
        </div>

        <form
            id="newsEditForm"
            method="POST"
            action="{{ route('admin.news.update', $news) }}"
            enctype="multipart/form-data"
            class="news-modal-form"
            data-news-form
            data-is-edit="true"
        >
            @csrf
            @method('PUT')

            <div data-remove-ids-container></div>
            <div data-image-order-container></div>

            <div class="news-modal-body">
                <div class="news-form-group">
                    <label for="newsEditTitle" class="news-form-label">Header</label>
                    <input
                        id="newsEditTitle"
                        type="text"
                        name="title"
                        class="news-form-input"
                        value="{{ $news->title }}"
                        placeholder="Enter news heading"
                    >
                </div>

                @php
                    $months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                    $currentYear = now()->year;
                    $currentMonthIndex = now()->month;
                    $newsMonth = $news->published_at?->format('M') ?? now()->format('M');
                    $newsYear = (int) ($news->published_at?->format('Y') ?? $currentYear);
                    $years = range($currentYear, 1990);
                @endphp
                <div class="news-date-row">
                    <div class="news-form-group">
                        <label for="newsEditMonthBtn" class="news-form-label">Month</label>
                        <div class="news-select news-select--calendar" data-news-select>
                            <input id="newsEditMonth" type="hidden" name="month" value="{{ $newsMonth }}">
                            <button
                                type="button"
                                id="newsEditMonthBtn"
                                class="news-select-trigger"
                                data-news-select-trigger
                                aria-expanded="false"
                            >
                                <span data-news-select-label>{{ $newsMonth }}</span>
                                <i class="ti ti-calendar" aria-hidden="true"></i>
                            </button>
                            <div class="news-select-menu news-select-menu--calendar" data-news-select-menu role="listbox">
                                @foreach ($months as $index => $monthOption)
                                    @php
                                        $isFutureMonth = ($newsYear > $currentYear) || ($newsYear === $currentYear && ($index + 1) > $currentMonthIndex);
                                    @endphp
                                    <button
                                        type="button"
                                        class="news-select-option {{ $newsMonth === $monthOption ? 'is-selected' : '' }} {{ $isFutureMonth ? 'is-disabled' : '' }}"
                                        data-news-select-option
                                        data-value="{{ $monthOption }}"
                                        role="option"
                                        aria-selected="{{ $newsMonth === $monthOption ? 'true' : 'false' }}"
                                        aria-disabled="{{ $isFutureMonth ? 'true' : 'false' }}"
                                        @disabled($isFutureMonth)
                                    >
                                        {{ $monthOption }}
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="news-form-group">
                        <label for="newsEditYearBtn" class="news-form-label">Year</label>
                        <div class="news-select news-select--calendar" data-news-select>
                            <input id="newsEditYear" type="hidden" name="year" value="{{ $newsYear }}">
                            <button
                                type="button"
                                id="newsEditYearBtn"
                                class="news-select-trigger"
                                data-news-select-trigger
                                aria-expanded="false"
                            >
                                <span data-news-select-label>{{ $newsYear }}</span>
                                <i class="ti ti-calendar" aria-hidden="true"></i>
                            </button>
                            <div class="news-select-menu news-select-menu--calendar" data-news-select-menu role="listbox">
                                @foreach ($years as $yearOption)
                                    <button
                                        type="button"
                                        class="news-select-option {{ $newsYear === $yearOption ? 'is-selected' : '' }}"
                                        data-news-select-option
                                        data-value="{{ $yearOption }}"
                                        role="option"
                                        aria-selected="{{ $newsYear === $yearOption ? 'true' : 'false' }}"
                                    >
                                        {{ $yearOption }}
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <div class="news-form-group">
                    <label class="news-form-label">Body</label>
                    <div class="news-richtext" data-richtext-wrapper>
                        <div class="news-richtext-toolbar" role="toolbar" aria-label="Text formatting">
                            <div class="news-select news-select--compact" data-news-select>
                                <input type="hidden" data-editor-heading value="P">
                                <button
                                    type="button"
                                    class="news-select-trigger news-select-trigger--compact"
                                    data-news-select-trigger
                                    aria-expanded="false"
                                    aria-label="Heading size"
                                >
                                    <span data-news-select-label>Normal</span>
                                    <i class="ti ti-chevron-down" aria-hidden="true"></i>
                                </button>
                                <div class="news-select-menu" data-news-select-menu role="listbox">
                                    <button type="button" class="news-select-option is-selected" data-news-select-option data-value="P" role="option" aria-selected="true">Normal</button>
                                    <button type="button" class="news-select-option" data-news-select-option data-value="H2" role="option" aria-selected="false">Heading 1</button>
                                    <button type="button" class="news-select-option" data-news-select-option data-value="H3" role="option" aria-selected="false">Heading 2</button>
                                    <button type="button" class="news-select-option" data-news-select-option data-value="H4" role="option" aria-selected="false">Heading 3</button>
                                </div>
                            </div>

                            <button type="button" class="news-richtext-btn" data-editor-cmd="bold" title="Bold" aria-label="Bold">
                                <i class="ti ti-bold" aria-hidden="true"></i>
                            </button>
                            <button type="button" class="news-richtext-btn" data-editor-cmd="italic" title="Italic" aria-label="Italic">
                                <i class="ti ti-italic" aria-hidden="true"></i>
                            </button>
                            <button type="button" class="news-richtext-btn" data-editor-cmd="underline" title="Underline" aria-label="Underline">
                                <i class="ti ti-underline" aria-hidden="true"></i>
                            </button>

                            <span class="news-richtext-sep" aria-hidden="true"></span>

                            <button type="button" class="news-richtext-btn" data-editor-cmd="insertUnorderedList" title="Bullet List" aria-label="Bullet List">
                                <i class="ti ti-list" aria-hidden="true"></i>
                            </button>
                            <button type="button" class="news-richtext-btn" data-editor-cmd="insertOrderedList" title="Numbered List" aria-label="Numbered List">
                                <i class="ti ti-list-numbers" aria-hidden="true"></i>
                            </button>

                            <span class="news-richtext-sep" aria-hidden="true"></span>

                            <button type="button" class="news-richtext-btn" data-editor-link title="Insert Link" aria-label="Insert Link">
                                <i class="ti ti-link" aria-hidden="true"></i>
                            </button>
                        </div>

                        <div class="news-richtext-linkbar" data-editor-linkbar hidden>
                            <input type="url" class="news-richtext-link-input" data-editor-link-input placeholder="https://example.com">
                            <button type="button" class="news-richtext-link-apply" data-editor-link-apply>Apply</button>
                            <button type="button" class="news-richtext-link-cancel" data-editor-link-cancel>Cancel</button>
                        </div>

                        <div
                            class="news-richtext-editor"
                            contenteditable="true"
                            data-editor-surface
                            data-placeholder="Write news body..."
                        >{!! $news->content !!}</div>
                        <textarea name="content" class="sr-only" data-editor-textarea>{{ $news->content }}</textarea>
                    </div>
                </div>

                <div class="news-form-group">
                    <label class="news-form-label">Cover Image</label>
                    <div class="news-dropzone news-dropzone--full" data-cover-dropzone tabindex="0" role="button" aria-label="Upload cover image">
                        <i class="ti ti-photo-star news-dropzone-icon" aria-hidden="true"></i>
                        <span class="news-dropzone-title">Drag &amp; drop cover image here</span>
                        <span class="news-dropzone-hint">or click to replace cover image (JPEG, PNG, WEBP)</span>
                    </div>

                    <input type="file" name="cover_image" accept="image/jpeg,image/png,image/jpg,image/webp" hidden data-cover-input>

                    <div class="news-cover-preview-wrap" data-cover-preview-wrap @if (! $coverImage) hidden @endif>
                        <div class="news-file-list" data-cover-preview>
                            @if ($coverImage)
                                <div class="news-file-row">
                                    <div class="news-file-thumb">
                                        <img src="{{ asset($coverImage) }}" alt="Current cover image">
                                    </div>
                                    <div class="news-file-meta">
                                        <div class="news-file-info">
                                            <span class="news-file-name">{{ basename($coverImage) }}</span>
                                            <span class="news-file-size">Current cover</span>
                                        </div>
                                        <div class="news-file-progress">
                                            <div class="news-file-bar">
                                                <div class="news-file-bar-fill"></div>
                                            </div>
                                            <span class="news-file-percent">0%</span>
                                        </div>
                                    </div>
                                    <button type="button" class="news-file-remove" data-remove-existing-cover aria-label="Remove cover image">
                                        <i class="ti ti-trash" aria-hidden="true"></i>
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="news-form-group">
                    <div class="news-preview-header">
                        <label class="news-form-label">Normal Images</label>
                        <span class="news-preview-counter" data-normal-counter>{{ $normalModels->count() }} / 5 photos</span>
                    </div>
                    <div class="news-dropzone news-dropzone--full" data-normal-dropzone tabindex="0" role="button" aria-label="Upload normal images">
                        <i class="ti ti-photo-plus news-dropzone-icon" aria-hidden="true"></i>
                        <span class="news-dropzone-title">Drag &amp; drop normal images here</span>
                        <span class="news-dropzone-hint">or click to add up to 5 photos (JPEG, PNG, WEBP)</span>
                    </div>

                    <input type="file" name="images[]" accept="image/jpeg,image/png,image/jpg,image/webp" multiple hidden data-normal-input>

                    <div class="news-normal-preview-wrap" data-normal-preview-wrap @if ($normalModels->isEmpty()) hidden @endif>
                        <div class="news-file-list" data-normal-preview-grid>
                            @foreach ($normalModels as $img)
                                <div class="news-file-row" draggable="true" data-existing-image-id="{{ $img->id }}">
                                    <span class="news-file-drag" aria-hidden="true">
                                        <i class="ti ti-grip-vertical"></i>
                                    </span>
                                    <div class="news-file-thumb">
                                        <img src="{{ asset($img->image_path) }}" alt="Existing normal image">
                                    </div>
                                    <div class="news-file-meta">
                                        <div class="news-file-info">
                                            <span class="news-file-name">{{ basename($img->image_path) }}</span>
                                        </div>
                                        <div class="news-file-progress">
                                            <div class="news-file-bar">
                                                <div class="news-file-bar-fill"></div>
                                            </div>
                                            <span class="news-file-percent">0%</span>
                                        </div>
                                    </div>
                                    <button type="button" class="news-file-remove" data-remove-existing-image="{{ $img->id }}" aria-label="Remove image">
                                        <i class="ti ti-trash" aria-hidden="true"></i>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="news-modal-footer">
                <button type="button" class="news-modal-btn-preview" data-news-preview-open>
                    <i class="ti ti-eye" aria-hidden="true"></i>
                    <span>Preview</span>
                </button>
                <div class="news-modal-footer-actions">
                    <button type="button" class="news-modal-btn-cancel" data-news-modal-close>Cancel</button>
                    <button type="submit" class="news-modal-btn-submit">Confirm</button>
                </div>
            </div>
        </form>
    </div>
</div>

<x-admin.latest-news.preview />
