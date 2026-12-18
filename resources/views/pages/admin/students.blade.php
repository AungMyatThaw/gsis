@extends('layouts.app')

@section('title', 'Manage Students')

@section('styles')
    <link href="{{ asset('css/admin/admin-dashboard.css') }}" rel="stylesheet">
    <link href="{{ asset('css/admin/modal.css') }}" rel="stylesheet">
    <style>
        .ts-wrapper.township-searchable {
            width: 100%;
        }

        .ts-wrapper.township-searchable .ts-control {
            width: 100%;
            border-radius: 0.5rem;
            padding: 0.55rem 0.75rem;
            font-size: 0.95rem;
            border: 1px solid #d1d5db;
            background-color: #fff;
            box-shadow: none;
        }

        .ts-wrapper.township-searchable.focus .ts-control {
            border-color: #3b82f6;
            outline: none;
        }

        .ts-dropdown {
            position: fixed !important;
            z-index: 99999 !important;
            border-radius: 0.5rem;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            font-size: 0.95rem;
        }

        .ts-dropdown .ts-dropdown-content {
            max-height: 220px;
        }

        .ts-wrapper.township-searchable .ts-control {
            min-height: 2.75rem;
            /* give caret room vertically */
            line-height: 1.5;
            overflow: visible;
            /* don't clip the caret */
        }

        .ts-wrapper.township-searchable .ts-control .ts-input {
            line-height: inherit;
            height: auto;
            min-height: 1em;
            caret-color: auto;
            /* make sure cursor is visible */
        }

        .ts-wrapper.township-searchable .ts-control .ts-item {
            line-height: 1.5;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Keep the whole control on one line; don't let selected tag + input wrap */
        .ts-wrapper.township-searchable .ts-control {
            display: flex;
            flex-wrap: nowrap;
            align-items: center;
        }
    </style>
@endsection

@section('content')
    <section class="dash-page gsis-bg-gradient">
        <div class="dash-container">

            <x-admin.page-header title="Students"
                subtitle="Manage student records and their class / academic-year enrollment." />
            <x-admin.nav-tabs />

            <x-admin.table-card title="Students" subtitle="All students with current academic year and class"
                :wide="true">
                {{-- <x-slot:actions>
                    <button type="button" class="btn-dash-add" data-modal-open="student-add-modal">
                        <i class="fa-solid fa-plus" aria-hidden="true"></i>
                        <span>Add Student</span>
                    </button>
                </x-slot:actions> --}}
                <x-slot:actions>
                    <a href="{{ route('admin.students.bulk-assign') }}" class="btn-dash-outline">
                        <i class="fa-solid fa-users" aria-hidden="true"></i>
                        <span>Assign Classes</span>
                    </a>

                    <button type="button" class="btn-dash-add" data-modal-open="student-add-modal">
                        <i class="fa-solid fa-plus" aria-hidden="true"></i>
                        <span>Add Student</span>
                    </button>
                </x-slot:actions>

                <x-slot:toolbar>
                    <form method="GET" action="{{ route('admin.students.index') }}" class="dash-filter-form">

                        {{-- Left: filters --}}
                        <div class="dash-filters">
                            <select name="academic_year_id" class="dash-select" data-live-filter="year"
                                aria-label="Filter by academic year">
                                <option value="">All Academic Years</option>
                                @foreach ($academicYears as $year)
                                    <option value="{{ $year->id }}" @selected(request('academic_year_id') == $year->id)>
                                        {{ $year->year_name }}
                                    </option>
                                @endforeach
                            </select>

                            <select name="class_id" class="dash-select" data-live-filter="class"
                                aria-label="Filter by class">
                                <option value="">All Classes</option>
                                @foreach ($classes as $class)
                                    <option value="{{ $class->id }}" @selected(request('class_id') == $class->id)>
                                        {{ $class->grade }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Middle: search --}}
                        <div class="dash-search">
                            <button type="submit" class="dash-search-btn" aria-label="Search">
                                <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                            </button>
                            <input type="search" name="q" value="{{ request('q') }}" enterkeyhint="search"
                                data-live-filter="q" placeholder="Search name, phone or township" maxlength="100">
                        </div>

                        {{-- Right: clear --}}
                        <div class="dash-toolbar-end">
                            <button type="button" class="dash-clear" data-filter-clear hidden>
                                <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                                <span>Clear</span>
                            </button>
                        </div>
                    </form>
                </x-slot:toolbar>

                <colgroup>
                    <col class="tc-no">
                    <col>
                    <col class="tc-phone">
                    <col class="tc-dob">
                    <col class="tc-address">
                    <col class="tc-year">
                    <col class="tc-class">
                    <col class="tc-password">
                    <col class="tc-actions">
                </colgroup>
                <thead>
                    <tr>
                        <th class="dash-col-no">No.</th>
                        <th>
                            <button type="button" class="dash-sort" data-sort="text">
                                Student Name
                                <span class="dash-sort-icon" aria-hidden="true">↑↓</span>
                            </button>
                        </th>
                        <th>Phone</th>
                        <th>DOB</th>
                        <th>
                            <button type="button" class="dash-sort" data-sort="text">
                                Address
                                <span class="dash-sort-icon" aria-hidden="true">↑↓</span>
                            </button>
                        </th>
                        <th>Academic Year</th>
                        <th>
                            <button type="button" class="dash-sort" data-sort="class">
                                Class
                                <span class="dash-sort-icon" aria-hidden="true">↑↓</span>
                            </button>
                        </th>
                        <th>Password</th>
                        <th class="dash-col-actions">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($students as $student)
                        @php
                            $current = $student->enrollments->sortByDesc('id')->first();
                            $yearName = $current?->academicYear?->year_name;
                            $classGrade = $current?->schoolClass?->grade;
                            $yearId = $current?->academic_year_id ?? '';
                            $classId = $current?->class_id ?? '';
                        @endphp

                        <tr data-row data-year="{{ $yearId }}" data-class="{{ $classId }}"
                            data-search="{{ $student->name }} {{ $student->phone }} {{ $student->address }}">
                            <td class="dash-col-no" data-row-no>{{ $loop->iteration }}</td>

                            <td class="dash-strong">
                                <span class="dash-truncate" data-expand
                                    title="{{ $student->name }}">{{ $student->name }}</span>
                            </td>

                            {{-- Phone: plain text, one line, no clamp --}}
                            <td class="dash-nowrap" title="{{ $student->phone }}">{{ $student->phone }}</td>

                            {{-- DOB --}}
                            <td class="dash-nowrap">{{ $student->dob?->format('Y-m-d') ?? '-' }}</td>

                            {{-- Township: short, one line, "..." only if it is very long --}}
                            <td>
                                <span class="dash-truncate" title="{{ $student->address }}">{{ $student->address }}</span>
                            </td>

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

                            <td class="dash-col-password">
                                <span class="pw-text" data-expand>••••••••</span>
                                <button type="button" class="btn-toggle-pw" data-password="{{ $student->password }}"
                                    title="Show/Hide password" aria-label="Toggle password visibility">
                                    <i class="fa-solid fa-eye" aria-hidden="true"></i>
                                </button>
                            </td>

                            <td class="dash-col-actions">
                                <div class="dash-actions">
                                    <x-admin.icon-btn variant="edit" modal="student-edit-modal" :action="route('admin.students.update', $student)"
                                        :fill="[
                                            'student_id' => $student->id,
                                            'name' => $student->name,
                                            'phone' => $student->phone,
                                            'password' => $student->password,
                                            'dob' => $student->dob?->format('Y-m-d'),
                                            'address' => $student->address,
                                        ]" />

                                    <x-admin.icon-btn variant="assign" modal="student-year-grade-modal" :action="route('admin.students.enrollment', $student)"
                                        :fill="[
                                            'student_id' => $student->id,
                                            'student_name' => $student->name,
                                            'current_year_name' => $yearName ?? '-',
                                            'current_year_id' => $yearId,
                                            'current_class_name' => $classGrade ?? '-',
                                            'current_class_id' => $classId,
                                        ]" />

                                    <x-admin.icon-btn variant="delete" modal="student-delete-modal" :action="route('admin.students.destroy', $student)"
                                        :text="$student->name" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="dash-empty">
                                @if (request()->anyFilled(['academic_year_id', 'class_id', 'q']))
                                    No students match your filters.
                                @else
                                    No students yet. Click "Add Student" to create one.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                    <tr data-filter-empty hidden>
                        <td colspan="9" class="dash-empty">No students match your filters.</td>
                    </tr>
                </tbody>
                <x-slot:footer>
                    <div class="dash-pagination" data-pagination></div>
                </x-slot:footer>
            </x-admin.table-card>
        </div>
    </section>

    <x-admin.student.modal :academicYears="$academicYears" :classes="$classes" :townships="$townships" />
    <x-admin.confirm-delete-modal id="student-delete-modal" title="Delete Student" />
@endsection

@section('scripts')
    <script src="{{ asset('js/admin/modal.js') }}" defer></script>
    <script src="{{ asset('js/admin/student-enrollment.js') }}" defer></script>
    <script src="{{ asset('js/admin/expand.js') }}" defer></script>
    <script src="{{ asset('js/admin/live-filter.js') }}" defer></script>
    <script src="{{ asset('js/admin/auto-submit.js') }}" defer></script>
    <script src="{{ asset('js/admin/table-sort.js') }}" defer></script>
    <script src="{{ asset('js/admin/table-pagination.js') }}" defer></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Init TomSelect inside a specific dialog so the dropdown stays in the
            // dialog's top layer and is not hidden behind the modal backdrop.
            function initTownshipSelect(dialog) {
                dialog.querySelectorAll('.township-searchable').forEach(function(el) {
                    // Prevent double-initialization if the modal is opened more than once
                    if (el.tomselect) return;

                    new TomSelect(el, {
                        create: false,
                        sortField: {
                            field: "text",
                            direction: "asc"
                        },
                        placeholder: "Type to search township...",
                        dropdownParent: dialog, // <-- KEY FIX: inside the modal, not body
                        maxOptions: 50,
                        onDropdownOpen: function() {
                            const rect = this.control.getBoundingClientRect();
                            const dropdown = this.dropdown;
                            dropdown.style.position = 'fixed';
                            dropdown.style.top = rect.bottom + 'px';
                            dropdown.style.left = rect.left + 'px';
                            dropdown.style.width = rect.width + 'px';
                            dropdown.style.zIndex = '999999';
                        }
                    });
                });
            }

            // Initialize when Add or Edit modal is opened by clicking its button
            document.querySelectorAll(
                '[data-modal-open="student-add-modal"], [data-modal-open="student-edit-modal"]'
            ).forEach(function(btn) {
                btn.addEventListener('click', function() {
                    const dialog = document.getElementById(btn.dataset.modalOpen);
                    if (dialog) {
                        initTownshipSelect(dialog);
                    }
                });
            });

            // Also initialize if a modal re-opens automatically after failed validation
            // (modal.js shows dialogs that have data-open="true")
            document.querySelectorAll(
                'dialog[data-open="true"]#student-add-modal, dialog[data-open="true"]#student-edit-modal'
            ).forEach(function(dialog) {
                initTownshipSelect(dialog);
            });
        });
    </script>
@endsection
