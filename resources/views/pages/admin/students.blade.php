@extends('layouts.app')

@section('title', 'Manage Students')

@section('styles')
    <link href="{{ asset('css/admin/admin-dashboard.css') }}" rel="stylesheet">
    <link href="{{ asset('css/admin/modal.css') }}" rel="stylesheet">
    <link href="{{ asset('css/select.css') }}" rel="stylesheet">

@endsection

@section('content')
    <section class="dash-page gsis-bg-gradient">
        <div class="dash-container">

            <x-admin.page-header title="Students"
                subtitle="Manage student records and their class / academic-year enrollment.">
                <x-slot:info>
                    {{-- Replace this with your Burmese information text. --}}
                    {{-- <p>Write the information for this page here.</p> --}}
                    <h2 style="color:green;">Good Practices</h2>
                    <p>၁။ စာသင်နှစ် (Academic Year) တစ်ခုပြီးတိုင်း ဆက်လက်တက်ရောက်မည့် ကျောင်းသားများ၏ Academic Year နှင့်
                        Class ကို update လုပ်ရန်။</p>
                    <p>၂။ တစ်ယောက်ထက်ပိုသော ကျောင်းသားများ၏ အတန်းကို update လုပ်လိုလျှင် “Assign Classes” မှ
                        ပြုလုပ်နိုင်သည်။ </p>
                    <p style="color: red;">၃။ ဆက်လက်တက်ရောက်ခြင်း မရှိတော့သော ကျောင်းသားများကို delete လုပ်ရန်***</p>
                </x-slot:info>
            </x-admin.page-header>
            <x-admin.nav-tabs />

            @php
                $hasStudentFilters = request()->anyFilled(['academic_year_id', 'class_id', 'q']);
                $studentsEmptyTitle = $hasStudentFilters ? 'No students found' : 'No students yet';
                $studentsEmptyText = $hasStudentFilters
                    ? 'No students match your filters.'
                    : 'Click "Add Student" to create one.';
            @endphp
            <x-admin.table-card :wide="true" :isEmpty="$students->isEmpty()" :empty-title="$studentsEmptyTitle" :empty-text="$studentsEmptyText">
                {{-- <x-slot:actions>
                    <button type="button" class="btn-dash-add" data-modal-open="student-add-modal">
                        <i class="fa-solid fa-plus" aria-hidden="true"></i>
                        <span>Add Student</span>
                    </button>
                </x-slot:actions> --}}
                <x-slot:actions>
                    <a href="{{ route('admin.students.bulk-assign') }}" class="btn-dash-add">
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
                            {{-- <select name="academic_year_id" class="dash-select" data-live-filter="year"
                                aria-label="Filter by academic year">
                                <option value="">All Academic Years</option>
                                @foreach ($academicYears as $year)
                                    <option value="{{ $year->id }}" @selected(request('academic_year_id') == $year->id)>
                        {{ $year->year_name }}
                        </option>
                        @endforeach
                        </select> --}}

                            {{-- <select name="class_id" class="dash-select" data-live-filter="class"
                                aria-label="Filter by class">
                                <option value="">All Classes</option>
                                @foreach ($classes as $class)
                                    <option value="{{ $class->id }}" @selected(request('class_id') == $class->id)>
                        {{ $class->grade }}
                        </option>
                        @endforeach
                        </select> --}}

                            <x-select name="academic_year_id" variant="filter" :options="$academicYears->pluck('year_name', 'id')" :selected="request('academic_year_id')"
                                placeholder="All Academic Years" aria-label="Filter by academic year"
                                data-live-filter="year" />

                            <x-select name="class_id" variant="filter" :options="$classes->pluck('grade', 'id')" :selected="request('class_id')"
                                placeholder="All Classes" aria-label="Filter by class" data-live-filter="class" />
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
                    <col class="tc-name">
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
                                Township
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
                    @foreach ($students as $student)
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
                                <span class="dash-truncate" data-expand>{{ $student->name }}</span>
                            </td>

                            {{-- Phone: plain text, one line, no clamp --}}
                            <td class="dash-nowrap dash-no-clip">{{ $student->phone }}</td>

                            {{-- DOB --}}
                            <td class="dash-nowrap dash-no-clip">{{ $student->dob?->format('Y-m-d') ?? '-' }}</td>

                            {{-- Township: short, one line, "..." only if it is very long --}}
                            <td>
                                <span class="dash-truncate" data-expand>{{ $student->address }}</span>
                            </td>

                            <td class="dash-no-clip">
                                @if ($yearName)
                                    <span class="dash-badge">{{ $yearName }}</span>
                                @else
                                    <span class="dash-muted">-</span>
                                @endif
                            </td>

                            <td class="dash-no-clip">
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
                                    <i class="ti ti-eye-closed" aria-hidden="true"></i>
                                </button>
                            </td>

                            <td class="dash-col-actions">
                                <div class="dash-actions">
                                    <button type="button" class="btn-settings" aria-label="Student actions"
                                        aria-haspopup="true" aria-expanded="false"
                                        aria-controls="student-actions-{{ $student->id }}">
                                        <i class="fa-solid fa-gear" aria-hidden="true"></i>
                                    </button>

                                    <div class="dash-actions-menu" id="student-actions-{{ $student->id }}" hidden>
                                        <button type="button" class="dash-menu-item"
                                            data-modal-open="student-edit-modal"
                                            data-action="{{ route('admin.students.update', $student) }}"
                                            data-fill="{{ json_encode([
                                                'student_id' => $student->id,
                                                'name' => $student->name,
                                                'phone' => $student->phone,
                                                'password' => $student->password,
                                                'dob' => $student->dob?->format('Y-m-d'),
                                                'address' => $student->address,
                                            ]) }}">
                                            <i class="fa-solid fa-pencil" aria-hidden="true"></i>
                                            <span>Edit</span>
                                        </button>

                                        <button type="button" class="dash-menu-item"
                                            data-modal-open="student-year-grade-modal"
                                            data-action="{{ route('admin.students.enrollment', $student) }}"
                                            data-fill="{{ json_encode([
                                                'student_id' => $student->id,
                                                'student_name' => $student->name,
                                                'current_year_name' => $yearName ?? '-',
                                                'current_year_id' => $yearId,
                                                'current_class_name' => $classGrade ?? '-',
                                                'current_class_id' => $classId,
                                            ]) }}">
                                            <i class="fa-solid fa-user-pen" aria-hidden="true"></i>
                                            <span>Assign</span>
                                        </button>

                                        <button type="button" class="dash-menu-item"
                                            data-modal-open="student-delete-modal"
                                            data-action="{{ route('admin.students.destroy', $student) }}"
                                            data-text="{{ $student->name }}">
                                            <i class="fa-solid fa-trash-can" aria-hidden="true"></i>
                                            <span>Delete</span>
                                        </button>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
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
    <script src="{{ asset('js/admin/custom-select.js') }}" defer></script>
@endsection
