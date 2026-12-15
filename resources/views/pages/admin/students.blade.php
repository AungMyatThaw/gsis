@extends('layouts.app')

@section('title', 'Manage Students')

@section('styles')
    <link href="{{ asset('css/admin/admin-dashboard.css') }}" rel="stylesheet">
    <link href="{{ asset('css/admin/modal.css') }}" rel="stylesheet">
@endsection

@section('content')
    <section class="dash-page gsis-bg-gradient">
        <div class="dash-container">

            <x-admin.page-header title="Students"
                subtitle="Manage student records and their class / academic-year enrollment." />

            <x-admin.table-card title="Students" subtitle="All students with current academic year and class"
                :wide="true">
                <x-slot:actions>
                    <button type="button" class="btn-dash-add" data-modal-open="student-add-modal">
                        <i class="fa-solid fa-plus" aria-hidden="true"></i>
                        <span>Add Student</span>
                    </button>
                </x-slot:actions>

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
                        <th>Student Name</th>
                        <th>Phone</th>
                        <th>DOB</th>
                        <th>Address</th>
                        <th>Academic Year</th>
                        <th>Class</th>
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

                        <tr>
                            <td class="dash-col-no">{{ $loop->iteration }}</td>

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
                                <span class="pw-text">••••••••</span>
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
                            <td colspan="9" class="dash-empty">No students yet. Click "Add Student" to create one.</td>
                        </tr>
                    @endforelse
                </tbody>
            </x-admin.table-card>
        </div>
    </section>

    <x-admin.student.modal :academicYears="$academicYears" :classes="$classes" />
    <x-admin.confirm-delete-modal id="student-delete-modal" title="Delete Student" />
@endsection

@section('scripts')
    <script src="{{ asset('js/admin/modal.js') }}" defer></script>
    <script src="{{ asset('js/admin/student-enrollment.js') }}" defer></script>
    <script src="{{ asset('js/admin/expand.js') }}" defer></script>
@endsection
