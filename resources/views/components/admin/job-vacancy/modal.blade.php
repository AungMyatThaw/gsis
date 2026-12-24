<x-admin.form-modal id="job-vacancy-add-modal" title="Add New Job Post" :action="route('admin.job-vacancies.store')" :open="$errors->hasBag('add')">
    <div class="app-field">
        <label for="add-title">
            Job Title <span class="app-required" aria-hidden="true">*</span>
        </label>
        <input type="text" id="add-title" name="title" value="{{ $errors->hasBag('add') ? old('title') : '' }}"
            maxlength="255" required>
        @error('title', 'add')
            <p class="app-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="app-field">
        <label for="add-published-at">
            Published Date <span class="app-required" aria-hidden="true">*</span>
        </label>
        <input type="date" id="add-published-at" name="published_at"
            value="{{ $errors->hasBag('add') ? old('published_at', now()->toDateString()) : now()->toDateString() }}"
            max="{{ now()->toDateString() }}" required>
        @error('published_at', 'add')
            <p class="app-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="app-field">
        <label for="add-description">
            Description <span class="app-required" aria-hidden="true">*</span>
        </label>
        <div class="job-description-editor" data-description-editor>
            <div class="job-description-toolbar" data-description-toolbar role="toolbar"
                aria-label="Description formatting">
                <button type="button" data-format="bold" title="Bold (Ctrl+B)" aria-label="Bold">
                    <i class="fa-solid fa-bold" aria-hidden="true"></i>
                </button>
                <button type="button" data-format="italic" title="Italic (Ctrl+I)" aria-label="Italic">
                    <i class="fa-solid fa-italic" aria-hidden="true"></i>
                </button>
                <span class="job-description-toolbar-divider" aria-hidden="true"></span>
                <button type="button" data-format="bullet-list" title="Bullet list" aria-label="Bullet list">
                    <i class="fa-solid fa-list-ul" aria-hidden="true"></i>
                </button>
                <button type="button" data-format="ordered-list" title="Numbered list" aria-label="Numbered list">
                    <i class="fa-solid fa-list-ol" aria-hidden="true"></i>
                </button>
                <span class="job-description-toolbar-divider" aria-hidden="true"></span>
                <button type="button" data-format="link" title="Insert link" aria-label="Insert link">
                    <i class="fa-solid fa-link" aria-hidden="true"></i>
                </button>
            </div>

            <textarea id="add-description" name="description" rows="8"
                placeholder="Write the job description here..."
                required>{{ $errors->hasBag('add') ? old('description') : '' }}</textarea>
        </div>

        <p class="app-field-hint">
            Select text, then click a formatting button. Bold and italic also work with Ctrl+B / Ctrl+I.
        </p>
        @error('description', 'add')
            <p class="app-error">{{ $message }}</p>
        @enderror
    </div>
</x-admin.form-modal>

<x-admin.form-modal id="job-vacancy-edit-modal" title="Edit Job Post" method="PUT" submit="Save Changes"
    :action="old('job_vacancy_id') ? route('admin.job-vacancies.update', old('job_vacancy_id')) : ''" :open="$errors->hasBag('edit')">
    <input type="hidden" name="job_vacancy_id" value="{{ old('job_vacancy_id') }}">

    <div class="app-field">
        <label for="edit-title">
            Job Title <span class="app-required" aria-hidden="true">*</span>
        </label>
        <input type="text" id="edit-title" name="title" value="{{ $errors->hasBag('edit') ? old('title') : '' }}"
            maxlength="255" required>
        @error('title', 'edit')
            <p class="app-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="app-field">
        <label for="edit-published-at">
            Published Date <span class="app-required" aria-hidden="true">*</span>
        </label>
        <input type="date" id="edit-published-at" name="published_at"
            value="{{ $errors->hasBag('edit') ? old('published_at') : '' }}" max="{{ now()->toDateString() }}"
            required>
        @error('published_at', 'edit')
            <p class="app-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="app-field">
        <label for="edit-description">
            Description <span class="app-required" aria-hidden="true">*</span>
        </label>
        <div class="job-description-editor" data-description-editor>
            <div class="job-description-toolbar" data-description-toolbar role="toolbar"
                aria-label="Description formatting">
                <button type="button" data-format="bold" title="Bold (Ctrl+B)" aria-label="Bold">
                    <i class="fa-solid fa-bold" aria-hidden="true"></i>
                </button>
                <button type="button" data-format="italic" title="Italic (Ctrl+I)" aria-label="Italic">
                    <i class="fa-solid fa-italic" aria-hidden="true"></i>
                </button>
                <span class="job-description-toolbar-divider" aria-hidden="true"></span>
                <button type="button" data-format="bullet-list" title="Bullet list" aria-label="Bullet list">
                    <i class="fa-solid fa-list-ul" aria-hidden="true"></i>
                </button>
                <button type="button" data-format="ordered-list" title="Numbered list" aria-label="Numbered list">
                    <i class="fa-solid fa-list-ol" aria-hidden="true"></i>
                </button>
                <span class="job-description-toolbar-divider" aria-hidden="true"></span>
                <button type="button" data-format="link" title="Insert link" aria-label="Insert link">
                    <i class="fa-solid fa-link" aria-hidden="true"></i>
                </button>
            </div>

            <textarea id="edit-description" name="description" rows="8"
                placeholder="Write the job description here..."
                required>{{ $errors->hasBag('edit') ? old('description') : '' }}</textarea>
        </div>

        <p class="app-field-hint">
            Select text, then click a formatting button. Bold and italic also work with Ctrl+B / Ctrl+I.
        </p>
        @error('description', 'edit')
            <p class="app-error">{{ $message }}</p>
        @enderror
    </div>
</x-admin.form-modal>
