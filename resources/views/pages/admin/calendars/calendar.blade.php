@extends('layouts.app')

@section('title', 'Academic Calendars')

@section('styles')
    <link href="{{ asset('css/calendar.css') }}" rel="stylesheet">
    <style>
        .calendar-confirm-modal { display:none; position:fixed; inset:0; z-index:1200; }
        .calendar-confirm-modal.is-open { display:flex; align-items:center; justify-content:center; padding:1rem; }
        .calendar-confirm-overlay { position:absolute; inset:0; background:rgba(17,24,39,.45); }
        .calendar-confirm-dialog { position:relative; width:min(100%, 32rem); background:#fff; border:1px solid var(--gsis-border); border-radius:1rem; padding:1.25rem; }
        .calendar-confirm-title { margin:0; font-family:var(--font-serif); color:#B91C1C; font-size:1.3rem; font-weight:700; }
        .calendar-confirm-text { margin:0.5rem 0 0; color:var(--gsis-text-muted); font-size:0.92rem; }
        .calendar-confirm-actions { display:flex; justify-content:flex-end; gap:0.75rem; margin-top:1rem; }
        .calendar-btn { display:inline-flex; align-items:center; justify-content:center; gap:0.5rem; border-radius:0.75rem; padding:0.72rem 1rem; font-weight:700; border:1px solid transparent; cursor:pointer; }
        .calendar-btn-cancel { background:#fff; color:var(--gsis-text); border-color:var(--gsis-border); }
        .calendar-btn-danger { background:#DC2626; color:#fff; }
    </style>
@endsection

@section('content')
<main class="gsis-calendar-page gsis-bg-gradient">
    <div class="calendar-container">

        <header class="calendar-header">
            <nav class="calendar-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span aria-hidden="true">&gt;</span>
                <span>Academic Calendars</span>
            </nav>

            <h1 class="calendar-title">Academic Calendars</h1>
            <p class="calendar-subtitle">
                Explore term dates, school holidays, and key academic events at Global Stars International School.
            </p>
        </header>

        <div class="calendar-toolbar">
            <div class="calendar-filter" data-calendar-filter>
                <span class="calendar-filter-label">Academic Year</span>
                <div class="calendar-filter-dropdown">
                    <button
                        type="button"
                        class="calendar-filter-trigger"
                        data-calendar-filter-trigger
                        aria-haspopup="listbox"
                        aria-expanded="false"
                    >
                        <span class="calendar-filter-value">{{ $year ?? 'All Years' }}</span>
                        <i class="ti ti-chevron-down calendar-filter-caret" aria-hidden="true"></i>
                    </button>

                    <div class="calendar-filter-menu" data-calendar-filter-menu role="listbox" aria-label="Filter by academic year">
                        <a
                            href="{{ route('admin.calendar', ['type' => $type ?? 'all']) }}"
                            class="calendar-filter-option {{ empty($year) ? 'is-selected' : '' }}"
                            role="option"
                            aria-selected="{{ empty($year) ? 'true' : 'false' }}"
                        >
                            <span>All Years</span>
                            @if (empty($year))
                                <i class="ti ti-check" aria-hidden="true"></i>
                            @endif
                        </a>

                        @foreach ($academicYears as $academicYear)
                            <a
                                href="{{ route('admin.calendar', ['type' => $type ?? 'all', 'year' => $academicYear->year_name]) }}"
                                class="calendar-filter-option {{ ($year ?? null) === $academicYear->year_name ? 'is-selected' : '' }}"
                                role="option"
                                aria-selected="{{ ($year ?? null) === $academicYear->year_name ? 'true' : 'false' }}"
                            >
                                <span>{{ $academicYear->year_name }}</span>
                                @if (($year ?? null) === $academicYear->year_name)
                                    <i class="ti ti-check" aria-hidden="true"></i>
                                @endif
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            <div style="display:flex; gap:0.75rem; align-items:center; flex-wrap:wrap;">
                <button type="submit" form="calendarDeleteForm" class="btn-calendar-view" id="calendarDeleteBtn" style="background:#fff; color:#DC2626; border-color:#FCA5A5;" disabled>
                    <i class="ti ti-trash" aria-hidden="true"></i>
                    <span>Delete Selected</span>
                </button>
                <button type="button" class="btn-calendar-view" onclick="popModal()">
                    <i class="ti ti-cloud-upload" aria-hidden="true"></i>
                    <span>Upload Calendar</span>
                </button>
            </div>
        </div>

        @if (collect($calendars)->flatten(1)->isEmpty())

            <div class="calendar-empty gsis-card-shadow">
                <img
                    src="{{ asset('assets/gif/news/Isometric Laptop.svg') }}"
                    alt="Coming soon"
                >
                <h2>Coming Soon!</h2>
                <p>We're preparing our academic calendars.</p>
            </div>

        @else

            <form id="calendarDeleteForm" action="{{ route('admin.calendar.destroy') }}" method="POST">
                @csrf
                @method('DELETE')
                <div class="calendar-grid">
                @foreach ($calendars as $category => $items)
                    @foreach ($items as $calendar)
                        <article class="calendar-card gsis-card-shadow" style="position:relative;">
                            <label style="position:absolute; top:0.75rem; right:0.75rem; z-index:5; display:inline-flex; align-items:center; justify-content:center; width:2rem; height:2rem; background:rgba(255,255,255,0.92); border:1px solid var(--gsis-border); border-radius:0.5rem; cursor:pointer; box-shadow:0 4px 10px rgba(17,24,39,0.08);">
                                <input type="checkbox" name="calendar_ids[]" value="{{ $calendar['id'] }}" class="js-calendar-select" style="width:1rem; height:1rem; accent-color:#DC2626; cursor:pointer;">
                                <span class="sr-only">Select calendar</span>
                            </label>
                            <button
                                type="button"
                                onclick="openCalendar('{{ asset($calendar['fileURL']) }}', @js($calendar['title'] . ' · ' . $calendar['category'] . ' · ' . $calendar['year']))"
                                class="calendar-preview-btn"
                                aria-label="Preview {{ $calendar['title'] }} Calendar"
                            >
                                @if (!empty($calendar['image']))
                                    <img
                                        src="{{ asset($calendar['image']) }}"
                                        alt="{{ $calendar['year'] }} Calendar"
                                    >
                                @else
                                    <div class="calendar-pdf-placeholder">
                                        <i class="ti ti-file-type-pdf" aria-hidden="true"></i>
                                        <span>PDF Calendar</span>
                                    </div>
                                @endif
                            </button>

                            <span class="calendar-category-badge">{{ $calendar['year'] }}</span>

                            <p class="calendar-card-title">{{ $calendar['title'] }}</p>
                            <!-- <p class="calendar-card-meta">{{ $calendar['category'] }}</p> -->
                        </article>
                    @endforeach
                @endforeach
                </div>
            </form>

            {{-- PDF Modal --}}
            <div
                id="calendarModal"
                class="calendar-modal"
                role="dialog"
                aria-modal="true"
                aria-labelledby="calendarModalTitle"
                onclick="if (event.target === this) closeCalendar()"
            >
                <div class="calendar-modal-dialog">
                    <div class="calendar-modal-header">
                        <h3 class="calendar-modal-title" id="calendarModalTitle">Academic Calendar</h3>
                        <button
                            type="button"
                            class="calendar-modal-close"
                            onclick="closeCalendar()"
                            aria-label="Close calendar modal"
                        >
                            <i class="ti ti-x" aria-hidden="true"></i>
                        </button>
                    </div>

                    <iframe
                        id="calendarFrame"
                        class="calendar-modal-frame"
                        src=""
                        title="Academic Calendar PDF"
                    ></iframe>
                </div>
            </div>

        @endif

        {{-- Create Calendar Modal --}}
        <div
            id="create_calendar_modal"
            class="calendar-create-modal @if ($errors->calendar->any()) is-open @endif"
            role="dialog"
            aria-modal="true"
            aria-labelledby="createCalendarTitle"
            onclick="if (event.target === this) closeCreateModal()"
        >
            <div class="calendar-create-dialog">
                <div class="calendar-modal-header">
                    <h3 class="calendar-modal-title" id="createCalendarTitle">Upload Calendar</h3>
                    <button
                        type="button"
                        class="calendar-modal-close"
                        onclick="closeCreateModal()"
                        aria-label="Close upload calendar modal"
                    >
                        <i class="ti ti-x" aria-hidden="true"></i>
                    </button>
                </div>

                <form
                    id="calendarUploadForm"
                    action="{{ route('admin.calendar.store') }}"
                    method="POST"
                    enctype="multipart/form-data"
                    class="calendar-create-form"
                >
                    @csrf

                    <div class="calendar-form-field">
                        <label id="calendar-category-label">Category</label>
                        <div class="calendar-select" data-select-dropdown>
                            <input
                                type="hidden"
                                name="category_id"
                                id="calendar-category"
                                value="{{ old('category_id') }}"
                                data-select-input
                            >
                            <button
                                type="button"
                                class="calendar-select-trigger {{ $errors->calendar->has('category_id') ? 'has-error' : '' }}"
                                data-select-trigger
                                aria-haspopup="listbox"
                                aria-expanded="false"
                                aria-labelledby="calendar-category-label"
                            >
                                <span class="calendar-select-value {{ old('category_id') ? '' : 'is-placeholder' }}" data-select-value data-placeholder="Select a category">
                                    {{ optional($categories->firstWhere('id', old('category_id')))->name ?? 'Select a category' }}
                                </span>
                                <i class="ti ti-chevron-down calendar-select-caret" aria-hidden="true"></i>
                            </button>
                            <div class="calendar-select-menu" data-select-menu role="listbox" aria-labelledby="calendar-category-label">
                                @foreach ($categories as $category)
                                    <button
                                        type="button"
                                        class="calendar-select-option {{ (string) old('category_id') === (string) $category->id ? 'is-selected' : '' }}"
                                        data-select-option
                                        data-value="{{ $category->id }}"
                                        data-label="{{ $category->name }}"
                                        role="option"
                                        aria-selected="{{ (string) old('category_id') === (string) $category->id ? 'true' : 'false' }}"
                                    >
                                        <span>{{ $category->name }}</span>
                                        <i class="ti ti-check calendar-select-check" aria-hidden="true"></i>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                        @error('category_id', 'calendar')
                            <p class="calendar-form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="calendar-form-field">
                        <label id="calendar-year-label">Academic Year</label>
                        @php
                            $selectedAcademicYearId = old('academic_year_id', optional($academicYears->last())->id);
                            $selectedAcademicYear = $academicYears->firstWhere('id', $selectedAcademicYearId);
                        @endphp
                        <div class="calendar-select" data-select-dropdown>
                            <input
                                type="hidden"
                                name="academic_year_id"
                                id="calendar-year"
                                value="{{ $selectedAcademicYearId }}"
                                data-select-input
                            >
                            <button
                                type="button"
                                class="calendar-select-trigger {{ $errors->calendar->has('academic_year_id') ? 'has-error' : '' }}"
                                data-select-trigger
                                aria-haspopup="listbox"
                                aria-expanded="false"
                                aria-labelledby="calendar-year-label"
                            >
                                <span class="calendar-select-value {{ $selectedAcademicYear ? '' : 'is-placeholder' }}" data-select-value data-placeholder="Select an academic year">
                                    {{ $selectedAcademicYear->year_name ?? 'Select an academic year' }}
                                </span>
                                <i class="ti ti-chevron-down calendar-select-caret" aria-hidden="true"></i>
                            </button>
                            <div class="calendar-select-menu" data-select-menu role="listbox" aria-labelledby="calendar-year-label">
                                @foreach ($academicYears as $academicYear)
                                    <button
                                        type="button"
                                        class="calendar-select-option {{ (string) $selectedAcademicYearId === (string) $academicYear->id ? 'is-selected' : '' }}"
                                        data-select-option
                                        data-value="{{ $academicYear->id }}"
                                        data-label="{{ $academicYear->year_name }}"
                                        role="option"
                                        aria-selected="{{ (string) $selectedAcademicYearId === (string) $academicYear->id ? 'true' : 'false' }}"
                                    >
                                        <span>{{ $academicYear->year_name }}</span>
                                        <i class="ti ti-check calendar-select-check" aria-hidden="true"></i>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                        @error('academic_year_id', 'calendar')
                            <p class="calendar-form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="calendar-form-field">
                        <label for="calendar-title">Calendar Title</label>
                        <input
                            type="text"
                            id="calendar-title"
                            name="title"
                            value="{{ old('title') }}"
                            maxlength="250"
                            placeholder="e.g. Reception academic calendar"
                            required
                        >
                        <!-- Title will be file name in public/assets/calendars/. -->
                        <small>The title becomes the folder name in files folder.</small>
                        @error('title', 'calendar')
                            <p class="calendar-form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="calendar-form-field">
                        <label for="calendar-file">Calendar File (PDF or Image)</label>
                        <x-file-picker
                            id="calendar-file"
                            name="file"
                            accept=".pdf,.jpg,.jpeg,.png,.gif,.webp,.bmp,.tif,.tiff,.avif,.heic,.heif,application/pdf,image/*"
                            :required="true"
                        />
                        <small>Upload a PDF or any photo image. It will be saved and converted into both PDF and JPEG in the calendar folder.</small>
                        @error('file', 'calendar')
                            <p class="calendar-form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="calendar-form-actions">
                        <button type="button" class="calendar-create-cancel" onclick="closeCreateModal()">Cancel</button>
                        <button type="submit" class="calendar-create-submit" id="calendarUploadSubmitBtn">Upload</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="calendar-confirm-modal" id="calendarDeleteConfirmModal" aria-hidden="true">
            <div class="calendar-confirm-overlay" data-calendar-confirm-close="1"></div>
            <div class="calendar-confirm-dialog gsis-card-shadow" role="dialog" aria-modal="true" aria-labelledby="calendarDeleteConfirmTitle">
                <div>
                    <h2 id="calendarDeleteConfirmTitle" class="calendar-confirm-title">Delete Selected Calendars</h2>
                    <p id="calendarDeleteConfirmText" class="calendar-confirm-text">This cannot be undone.</p>
                </div>
                <div class="calendar-confirm-actions">
                    <button type="button" class="calendar-btn calendar-btn-cancel" id="calendarDeleteCancelBtn">Cancel</button>
                    <button type="button" class="calendar-btn calendar-btn-danger" id="calendarDeleteConfirmBtn">Delete</button>
                </div>
            </div>
        </div>

        <x-loading-modal
            id="calendarUploadLoadingModal"
            title="Uploading Calendar"
            text="Please wait while the calendar is being uploaded and processed."
        />
    </div>
</main>
@endsection

@section('scripts')
    <script src="{{ asset('js/calendar.js') }}" defer></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('calendarUploadForm');
            const modal = document.getElementById('calendarUploadLoadingModal');
            const submitBtn = document.getElementById('calendarUploadSubmitBtn');
            if (form && modal && submitBtn) {
                form.addEventListener('submit', function () {
                    if (!form.checkValidity()) return;
                    modal.classList.add('is-open');
                    modal.setAttribute('aria-hidden', 'false');
                    document.body.style.overflow = 'hidden';
                    submitBtn.disabled = true;
                    submitBtn.textContent = 'Uploading...';
                });
            }

            const deleteForm = document.getElementById('calendarDeleteForm');
            const deleteBtn = document.getElementById('calendarDeleteBtn');
            const checkboxes = Array.from(document.querySelectorAll('.js-calendar-select'));

            function syncDeleteBtn() {
                if (!deleteBtn) return;
                const count = checkboxes.filter(function (cb) { return cb.checked; }).length;
                deleteBtn.disabled = count === 0;
                deleteBtn.querySelector('span').textContent = count > 0 ? ('Delete Selected (' + count + ')') : 'Delete Selected';
            }

            checkboxes.forEach(function (cb) { cb.addEventListener('change', syncDeleteBtn); });
            syncDeleteBtn();

            const confirmModal = document.getElementById('calendarDeleteConfirmModal');
            const confirmText = document.getElementById('calendarDeleteConfirmText');
            const confirmBtn = document.getElementById('calendarDeleteConfirmBtn');
            const cancelConfirmBtn = document.getElementById('calendarDeleteCancelBtn');
            let deleteConfirmed = false;

            function openDeleteConfirm(message) {
                if (!confirmModal) return;
                if (confirmText) confirmText.textContent = message;
                confirmModal.classList.add('is-open');
                confirmModal.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';
            }
            function closeDeleteConfirm() {
                if (!confirmModal) return;
                confirmModal.classList.remove('is-open');
                confirmModal.setAttribute('aria-hidden', 'true');
                document.body.style.overflow = '';
            }

            if (cancelConfirmBtn) cancelConfirmBtn.addEventListener('click', closeDeleteConfirm);
            if (confirmModal) {
                confirmModal.querySelectorAll('[data-calendar-confirm-close="1"]').forEach(function (el) {
                    el.addEventListener('click', closeDeleteConfirm);
                });
            }
            async function submitCalendarDelete() {
                const selected = checkboxes.filter(function (cb) { return cb.checked; });
                if (selected.length === 0) return;
                if (modal) {
                    const title = modal.querySelector('.library-modal-title');
                    const text = modal.querySelector('p');
                    if (title) title.textContent = 'Deleting Calendars';
                    if (text) text.textContent = 'Please wait while selected calendars are being deleted.';
                    modal.classList.add('is-open');
                    modal.setAttribute('aria-hidden', 'false');
                    document.body.style.overflow = 'hidden';
                }
                if (deleteBtn) deleteBtn.disabled = true;
                try {
                    const fd = new FormData(deleteForm);
                    const res = await fetch(deleteForm.action, {
                        method: 'POST',
                        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json', 'X-CSRF-TOKEN': fd.get('_token') },
                        body: fd,
                        credentials: 'same-origin'
                    });
                    const data = await res.json().catch(() => ({}));
                    if (!res.ok || !data.ok) throw new Error(data.message || 'Delete failed.');
                    selected.forEach(function (cb) {
                        const card = cb.closest('.calendar-card');
                        if (card) card.remove();
                    });
                    syncDeleteBtn();
                } catch (err) {
                    window.alert(err.message || 'Delete failed.');
                } finally {
                    if (modal) {
                        modal.classList.remove('is-open');
                        modal.setAttribute('aria-hidden', 'true');
                    }
                    document.body.style.overflow = '';
                    if (deleteBtn) deleteBtn.disabled = false;
                    deleteConfirmed = false;
                }
            }

            if (confirmBtn && deleteForm) {
                confirmBtn.addEventListener('click', function () {
                    deleteConfirmed = true;
                    closeDeleteConfirm();
                    submitCalendarDelete();
                });
            }

            if (deleteForm) {
                deleteForm.addEventListener('submit', function (e) {
                    e.preventDefault();
                    const count = checkboxes.filter(function (cb) { return cb.checked; }).length;
                    if (count === 0) return;
                    if (!deleteConfirmed) {
                        openDeleteConfirm('Delete ' + count + ' selected calendar(s)? This cannot be undone.');
                        return;
                    }
                    submitCalendarDelete();
                });
            }
        });
    </script>
@endsection
