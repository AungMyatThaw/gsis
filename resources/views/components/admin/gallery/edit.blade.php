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
            @endphp
            <div class="gallery-date-row">
                <div class="gallery-field">
                    <label for="edit-gallery-month-btn">Month</label>
                    @php $editMonth = old('month', date('M')); @endphp
                    <div class="gallery-select" data-gallery-select>
                        <input type="hidden" id="edit-gallery-month" name="month" value="{{ $editMonth }}">
                        <button
                            type="button"
                            id="edit-gallery-month-btn"
                            class="gallery-select-trigger"
                            data-gallery-select-trigger
                            aria-expanded="false"
                        >
                            <span data-gallery-select-label>{{ $editMonth }}</span>
                            <i class="ti ti-chevron-down" aria-hidden="true"></i>
                        </button>
                        <div class="gallery-select-menu" data-gallery-select-menu role="listbox">
                            @foreach ($months as $monthOption)
                                <button
                                    type="button"
                                    class="gallery-select-option {{ $editMonth === $monthOption ? 'is-selected' : '' }}"
                                    data-gallery-select-option
                                    data-value="{{ $monthOption }}"
                                    role="option"
                                    aria-selected="{{ $editMonth === $monthOption ? 'true' : 'false' }}"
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
                    <label for="edit-gallery-year">Year</label>
                    <input
                        type="number"
                        id="edit-gallery-year"
                        name="year"
                        value="{{ old('year', date('Y')) }}"
                        min="1990"
                        max="2100"
                        required
                    >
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
