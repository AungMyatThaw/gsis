<dialog id="gallery-edit-modal" class="gallery-modal" @if ($errors->hasBag('editGallery')) data-open="true" @endif>
    <form
        id="gallery-edit-form"
        method="POST"
        action="{{ old('_edit_action', '#') }}"
        class="gallery-modal-box gallery-modal-box--sm"
        novalidate
    >
        @csrf
        @method('PUT')
        <input type="hidden" id="edit-gallery-action-cache" name="_edit_action" value="{{ old('_edit_action', '') }}">

        <div class="gallery-modal-header">
            <h2 class="gallery-modal-title">Edit Gallery Album</h2>
            <button type="button" class="gallery-modal-close" data-gallery-modal-close aria-label="Close modal">
                <i class="ti ti-x" aria-hidden="true"></i>
            </button>
        </div>

        <div class="gallery-modal-body">
            <div class="gallery-field">
                <label for="edit-gallery-title">Title</label>
                <input
                    type="text"
                    id="edit-gallery-title"
                    name="title"
                    value="{{ old('title') }}"
                    maxlength="255"
                    required
                >
                @error('title', 'editGallery')
                    <p class="gallery-error">{{ $message }}</p>
                @enderror
            </div>

            @php
                $months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                $currentYear = now()->year;
                $currentMonthIndex = now()->month;
                $editYear = (int) old('year', $currentYear);
                $editMonth = old('month', now()->format('M'));
                $years = range($currentYear, 1990);
            @endphp
            <div class="gallery-date-row">
                <div class="gallery-field">
                    <label for="edit-gallery-month-btn">Month</label>
                    <div class="gallery-select gallery-select--calendar" data-gallery-select>
                        <input type="hidden" id="edit-gallery-month" name="month" value="{{ $editMonth }}">
                        <button
                            type="button"
                            id="edit-gallery-month-btn"
                            class="gallery-select-trigger"
                            data-gallery-select-trigger
                            aria-expanded="false"
                        >
                            <span data-gallery-select-label>{{ $editMonth }}</span>
                            <i class="ti ti-calendar" aria-hidden="true"></i>
                        </button>
                        <div class="gallery-select-menu gallery-select-menu--calendar" data-gallery-select-menu role="listbox">
                            @foreach ($months as $index => $monthOption)
                                @php
                                    $isFutureMonth = ($editYear > $currentYear) || ($editYear === $currentYear && ($index + 1) > $currentMonthIndex);
                                @endphp
                                <button
                                    type="button"
                                    class="gallery-select-option {{ $editMonth === $monthOption ? 'is-selected' : '' }} {{ $isFutureMonth ? 'is-disabled' : '' }}"
                                    data-gallery-select-option
                                    data-value="{{ $monthOption }}"
                                    role="option"
                                    aria-selected="{{ $editMonth === $monthOption ? 'true' : 'false' }}"
                                    aria-disabled="{{ $isFutureMonth ? 'true' : 'false' }}"
                                    @disabled($isFutureMonth)
                                >
                                    {{ $monthOption }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                    @error('month', 'editGallery')
                        <p class="gallery-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="gallery-field">
                    <label for="edit-gallery-year-btn">Year</label>
                    <div class="gallery-select gallery-select--calendar" data-gallery-select>
                        <input type="hidden" id="edit-gallery-year" name="year" value="{{ $editYear }}">
                        <button
                            type="button"
                            id="edit-gallery-year-btn"
                            class="gallery-select-trigger"
                            data-gallery-select-trigger
                            aria-expanded="false"
                        >
                            <span data-gallery-select-label>{{ $editYear }}</span>
                            <i class="ti ti-calendar" aria-hidden="true"></i>
                        </button>
                        <div class="gallery-select-menu gallery-select-menu--calendar" data-gallery-select-menu role="listbox">
                            @foreach ($years as $yearOption)
                                <button
                                    type="button"
                                    class="gallery-select-option {{ $editYear === $yearOption ? 'is-selected' : '' }}"
                                    data-gallery-select-option
                                    data-value="{{ $yearOption }}"
                                    role="option"
                                    aria-selected="{{ $editYear === $yearOption ? 'true' : 'false' }}"
                                >
                                    {{ $yearOption }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                    @error('year', 'editGallery')
                        <p class="gallery-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <div class="gallery-modal-actions">
            <button type="button" class="btn-gallery-cancel" data-gallery-modal-close>Cancel</button>
            <button type="submit" class="btn-gallery-save" data-gallery-submit>Confirm</button>
        </div>
    </form>
</dialog>
