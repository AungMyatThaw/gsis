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

            {{-- Current -> New --}}
            <div class="assign-panel">

                {{-- CURRENT: a GET form, so changing it reloads the table --}}
                <form method="GET" action="{{ route('admin.students.bulk-assign') }}" class="assign-group">
                    <h3 class="assign-group-title">Current <span>filter the students</span></h3>

                    <div class="assign-fields">
                        <div class="assign-field">
                            <label for="current-year">Academic Year</label>
                            <select id="current-year" name="current_year_id" class="assign-select" data-live-filter="year">
                                <option value="">All years</option>
                                @foreach ($academicYears as $year)
                                    <option value="{{ $year->id }}" @selected(request('current_year_id') == $year->id)>
                                        {{ $year->year_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="assign-field">
                            <label for="current-class">Class</label>
                            <select id="current-class" name="current_class_id" class="assign-select"
                                data-live-filter="class">
                                <option value="">All classes</option>
                                @foreach ($classes as $class)
                                    <option value="{{ $class->id }}" @selected(request('current_class_id') == $class->id)>
                                        {{ $class->grade }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </form>

                <div class="assign-arrow" aria-hidden="true">
                    <i class="fa-solid fa-arrow-right"></i>
                </div>

                {{-- NEW: these two selects belong to the form with id="assign-form" below --}}
                <div class="assign-group assign-group--new">
                    <h3 class="assign-group-title">New <span>assign to</span></h3>

                    <div class="assign-fields">
                        <div class="assign-field">
                            <label for="new-year">Academic Year</label>
                            <select id="new-year" name="academic_year_id" form="assign-form" class="assign-select">
                                <option value="">Select year</option>
                                @foreach ($academicYears as $year)
                                    <option value="{{ $year->id }}" @selected(old('academic_year_id') == $year->id)>
                                        {{ $year->year_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="assign-field">
                            <label for="new-class">Class</label>
                            <select id="new-class" name="class_id" form="assign-form" class="assign-select">
                                <option value="">Select class</option>
                                @foreach ($classes as $class)
                                    <option value="{{ $class->id }}" @selected(old('class_id') == $class->id)>
                                        {{ $class->grade }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>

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

                <x-admin.table-card title="Students" :subtitle="$students->count() . ' student(s) shown'">
                    <x-slot:actions>
                        <span class="assign-count" id="selected-count">0 selected</span>
                        <button type="button" id="assign-submit" class="btn-dash-add" disabled>
                            <i class="fa-solid fa-check" aria-hidden="true"></i>
                            <span>Confirm Assign</span>
                        </button>
                    </x-slot:actions>

                    <thead>
                        <tr>
                            <th class="dash-col-check">
                                <label class="assign-check">
                                    <input type="checkbox" id="select-all" aria-label="Select all students">
                                    <span>No.</span>
                                </label>
                            </th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Academic Year</th>
                            <th>Class</th>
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
                                    <span class="dash-truncate assign-name"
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
                </x-admin.table-card>
            </form>

        </div>
    </section>

    <x-admin.confirm-modal id="assign-confirm-modal" title="Confirm Assignment" form="assign-form" submit="Yes, Assign">
        <p class="app-modal-text">
            Assign <strong data-confirm-count></strong> student(s) to
            <strong data-confirm-target></strong>?
            Their current academic year and class will be replaced.
        </p>
    </x-admin.confirm-modal>
@endsection

@section('scripts')
    <script src="{{ asset('js/admin/modal.js') }}" defer></script>
    <script src="{{ asset('js/admin/live-filter.js') }}" defer></script>
    <script src="{{ asset('js/admin/auto-submit.js') }}" defer></script>
    <script src="{{ asset('js/admin/bulk-assign.js') }}" defer></script>
@endsection
