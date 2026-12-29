<x-admin.form-modal id="job-vacancy-add-modal" title="Add New Job Post" :action="route('admin.job-vacancies.store')" :open="$errors->hasBag('add')">
    <div class="app-modal-body">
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
        <label for="add-description-editor">
            Description <span class="app-required" aria-hidden="true">*</span>
        </label>

        <div class="job-description-editor" data-description-editor>
            <div id="add-description-editor" data-quill-editor></div>
            <input type="hidden" name="description" data-description-input
                value="{{ $errors->hasBag('add') ? old('description') : '' }}">
        </div>

        <p class="app-field-hint">
            Use the toolbar to make text bold, italic, add lists, headings, sizes, or links.
        </p>

        @error('description', 'add')
            <p class="app-error">{{ $message }}</p>
        @enderror
    </div>
    </div>

</x-admin.form-modal>

<x-admin.form-modal id="job-vacancy-edit-modal" title="Edit Job Post" method="PUT" submit="Save Changes"
    :action="old('job_vacancy_id') ? route('admin.job-vacancies.update', old('job_vacancy_id')) : ''" :open="$errors->hasBag('edit')">
    <div class="app-modal-body">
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
        <label for="edit-description-editor">
            Description <span class="app-required" aria-hidden="true">*</span>
        </label>

        <div class="job-description-editor" data-description-editor>
            <div id="edit-description-editor" data-quill-editor></div>
            <input type="hidden" name="description" data-description-input
                value="{{ $errors->hasBag('edit') ? old('description') : '' }}">
        </div>

        <p class="app-field-hint">
            Use the toolbar to make text bold, italic, add lists, headings, sizes, or links.
        </p>

        @error('description', 'edit')
            <p class="app-error">{{ $message }}</p>
        @enderror
    </div>
    </div>

</x-admin.form-modal>
