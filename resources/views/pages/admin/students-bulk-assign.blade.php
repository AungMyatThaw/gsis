@extends('layouts.app')

@section('title', 'Assign Classes')

@section('styles')
    <link href="{{ asset('css/admin/admin-dashboard.css') }}" rel="stylesheet">
    <link href="{{ asset('css/admin/modal.css') }}" rel="stylesheet">
@endsection

@section('content')
    <section class="dash-page gsis-bg-gradient">
        <div class="dash-container">

            <a href="{{ route('admin.students.index') }}" class="assign-back">
                <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
                <span>Back to Students</span>
            </a>

            <x-admin.page-header title="Students" second_title="Assign Classes"
                subtitle="Filter the students you want to move, choose their new academic year and class, then confirm." />

            {{-- The table and the confirm button --}}
            <form id="assign-form" method="POST" action="{{ route('admin.students.bulk-assign.update') }}">
                @csrf
                @method('PATCH')

                @if ($errors->hasBag('bulk_assign'))
                    <div class="assign-errors" role="alert">
                        @foreach ($errors->getBag('bulk_assign')->all() as $message)
                            <p>{{ $message }}</p>
                        @endforeach
                    </div>
                @endif

                <x-admin.table-card title="Students" :subtitle="$students->count() . ' student(s) shown'" table-class="bulk-assign-table">
                    <x-slot:info>
                        <h2 style="color:red;">သတိပြုရန်**</h2>
                        <p>၁။ Multiple assign ပြုလုပ်ရန် ရွေးချယ်ထားသော ကျောင်းသားများသည် တူညီသော class မှ ဖြစ်ရမည်။</p>
                    </x-slot:info>
                    <x-slot:actions>
                        <span class="assign-count" id="selected-count">0 selected</span>
                        <button type="button" id="assign-submit" class="btn-dash-add" disabled
                            data-modal-open="bulk-assign-modal">
                            <i class="fa-solid fa-check" aria-hidden="true"></i>
                            <span>Assign Classes</span>
                        </button>
                    </x-slot:actions>

                    <x-slot:toolbar>
                        <div class="dash-filter-form">
                            <div class="dash-filters">
                                <select name="current_year_id" class="dash-select" data-live-filter="year"
                                    aria-label="Filter by academic year">
                                    <option value="">All Academic Years</option>
                                    @foreach ($academicYears as $year)
                                        <option value="{{ $year->id }}" @selected(request('current_year_id') == $year->id)>
                                            {{ $year->year_name }}
                                        </option>
                                    @endforeach
                                </select>

                                <select name="current_class_id" class="dash-select" data-live-filter="class"
                                    aria-label="Filter by class">
                                    <option value="">All Classes</option>
                                    @foreach ($classes as $class)
                                        <option value="{{ $class->id }}" @selected(request('current_class_id') == $class->id)>
                                            {{ $class->grade }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="dash-toolbar-end">
                                <button type="button" class="dash-clear" data-filter-clear hidden>
                                    <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                                    <span>Clear</span>
                                </button>
                            </div>
                        </div>

                    </x-slot:toolbar>

                    <colgroup>
                        <col class="bulk-col-check">
                        <col class="bulk-col-name">
                        <col class="bulk-col-phone">
                        <col class="bulk-col-year">
                        <col class="bulk-col-class">
                    </colgroup>

                    <thead>
                        <tr>
                            <th class="dash-col-check">
                                <label class="assign-check">
                                    <input type="checkbox" id="select-all" aria-label="Select all students">
                                    <span>No.</span>
                                </label>
                            </th>
                            <th>
                                <button type="button" class="dash-sort" data-sort="text">
                                    Name
                                    <span class="dash-sort-icon" aria-hidden="true">↑↓</span>
                                </button>
                            </th>
                            <th>Phone</th>
                            <th>Academic Year</th>
                            <th>
                                <button type="button" class="dash-sort" data-sort="class">
                                    Class
                                    <span class="dash-sort-icon" aria-hidden="true">↑↓</span>
                                </button>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($students as $student)
                            @php
                                $current = $student->enrollments->sortByDesc('id')->first();
                                $yearName = $current?->academicYear?->year_name;
                                $classGrade = $current?->schoolClass?->grade;
                            @endphp

                            <tr data-row data-year="{{ $current?->academic_year_id }}"
                                data-class="{{ $current?->class_id }}">
                                <td class="dash-col-check">
                                    <label class="assign-check">
                                        <input type="checkbox" class="row-check" name="student_ids[]"
                                            value="{{ $student->id }}" @checked(in_array($student->id, old('student_ids', [])))>
                                        <span data-row-no>{{ $loop->iteration }}</span>
                                    </label>
                                </td>
                                <td class="dash-strong">
                                    <span class="dash-truncate assign-name" data-expand
                                        title="{{ $student->name }}">{{ $student->name }}</span>
                                </td>
                                <td class="dash-nowrap">{{ $student->phone }}</td>

                                <td>
                                    @if ($yearName)
                                        <span class="dash-badge">{{ $yearName }}</span>
                                    @else
                                        <span class="dash-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($classGrade)
                                        <span class="dash-badge">{{ $classGrade }}</span>
                                    @else
                                        <span class="dash-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="dash-empty">No students match the current filters.</td>
                            </tr>
                        @endforelse
                        <tr data-filter-empty hidden>
                            <td colspan="5" class="dash-empty">No students match the current filters.</td>
                        </tr>
                    </tbody>
                    <x-slot:footer>
                        <div class="dash-pagination" data-pagination></div>
                    </x-slot:footer>
                </x-admin.table-card>
            </form>

            <dialog id="bulk-assign-modal" class="app-modal">
                <div class="app-modal-box">
                    <h2 class="app-modal-title">Assign Year & Class</h2>

                    {{-- Selected count summary (replaces the single "Student" name row) --}}
                    <div class="app-field yg-name">
                        <label>Selected Students</label>
                        <span class="yg-display" id="bulk-selected-count-display">0</span>
                    </div>

                    <div class="yg-compare">
                        <div class="yg-col yg-col--current">
                            <span class="yg-col-label">Current</span>

                            <div class="app-field yg-field--current">
                                <label>Academic Year</label>
                                <span class="yg-display" id="bulk-current-year-display">-</span>
                            </div>

                            <div class="app-field yg-field--current">
                                <label>Class / Grade</label>
                                <span class="yg-display" id="bulk-current-class-display">-</span>
                            </div>
                        </div>

                        <div class="yg-arrow" aria-hidden="true">&rarr;</div>

                        <div class="yg-col yg-col--new">
                            <span class="yg-col-label">New</span>

                            <div class="app-field yg-field--new">
                                <label>Academic Year</label>
                                <select name="academic_year_id" form="assign-form" id="bulk-new-year">
                                    <option value="">— Keep current —</option>
                                    @foreach ($academicYears as $year)
                                        <option value="{{ $year->id }}">{{ $year->year_name }}</option>
                                    @endforeach
                                </select>
                                @error('academic_year_id', 'bulk_assign')
                                    <p class="app-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="app-field yg-field--new">
                                <label>Class / Grade</label>
                                <select name="class_id" form="assign-form" id="bulk-new-class">
                                    <option value="">— Keep current —</option>
                                    @foreach ($classes as $class)
                                        <option value="{{ $class->id }}">{{ $class->grade }}</option>
                                    @endforeach
                                </select>
                                <p class="yg-warning" id="bulk-grade-warning" role="alert" hidden>
                                    The selected students are in different classes, so the
                                    class/grade can't be changed. You can still change the
                                    academic year.
                                </p>
                                @error('class_id', 'bulk_assign')
                                    <p class="app-error">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="app-modal-actions">
                        <button type="button" class="btn-modal-cancel" data-modal-close>Cancel</button>
                        <button type="submit" form="assign-form" class="btn-modal-save">Assign Students</button>
                    </div>
                </div>
            </dialog>

        </div>
    </section>

    {{-- <x-admin.confirm-modal id="assign-confirm-modal" title="Confirm Assignment" form="assign-form" submit="Yes, Assign">
        <p class="app-modal-text">
            Assign <strong data-confirm-count></strong> student(s) to
            <strong data-confirm-target></strong>?
            Their current academic year and class will be replaced.
        </p>
    </x-admin.confirm-modal> --}}
@endsection

@section('scripts')
    <script src="{{ asset('js/admin/modal.js') }}" defer></script>
    <script src="{{ asset('js/admin/live-filter.js') }}" defer></script>
    <script src="{{ asset('js/admin/expand.js') }}" defer></script>
    <script src="{{ asset('js/admin/auto-submit.js') }}" defer></script>
    <script src="{{ asset('js/admin/bulk-assign.js') }}" defer></script>
    <script src="{{ asset('js/admin/table-sort.js') }}" defer></script>
    <script src="{{ asset('js/admin/table-pagination.js') }}" defer></script>
@endsection
