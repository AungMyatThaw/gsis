@extends('layouts.app')

@section('title', 'Manage Classes')

@section('styles')
    <link href="{{ asset('css/admin/admin-dashboard.css') }}" rel="stylesheet">
    <link href="{{ asset('css/admin/modal.css') }}" rel="stylesheet">
@endsection

@section('content')
    <section class="dash-page gsis-bg-gradient">
        <div class="dash-container">

            <x-admin.page-header title="Academic Years" subtitle="Manage the academic years." />

            <x-admin.nav-tabs />

            <div class="dash-grid dash-grid--single">

                {{-- Academic years --}}
                <x-admin.table-card title="Academic Years" subtitle="Newest year first">
                    <x-slot:info>
                        {{-- Replace this with your Burmese information text. --}}
                        {{-- <p>Write the information for this page here.</p> --}}
                        <h2 style="color:red;">သတိပြုရန်**</h2>

                        <p>၁။ Academic Year ကိုဖျက်ရန် enrollments နှင့် calendars တို့သည် “0” ဖြစ်ရမည်။</p>

                    </x-slot:info>
                    <x-slot:actions>
                        <button type="button" class="btn-dash-add" data-modal-open="year-add-modal">
                            <i class="fa-solid fa-plus" aria-hidden="true"></i>
                            <span>Add Year</span>
                        </button>
                    </x-slot:actions>

                    <thead>
                        <tr>
                            <th class="dash-col-no">No.</th>
                            <th>Academic Year</th>
                            <th>Enrollments</th>
                            <th>Calendars</th>
                            <th class="dash-col-actions">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($academicYears as $year)
                            <tr>
                                <td class="dash-col-no">{{ $loop->iteration }}</td>
                                <td class="dash-strong">{{ $year->year_name }}</td>
                                <td><span class="dash-badge">{{ $year->enrollments_count }}</span></td>
                                <td><span class="dash-badge">{{ $year->academic_calendars_count }}</span></td>
                                <td class="dash-col-actions">
                                    <div class="dash-actions">
                                        {{-- <x-admin.icon-btn variant="edit" modal="year-edit-modal" :action="route('admin.academic-years.update', $year)"
                                            :fill="['year_id' => $year->id, 'year_name' => $year->year_name]" /> --}}

                                        <x-admin.icon-btn variant="delete" modal="year-delete-modal" :action="route('admin.academic-years.destroy', $year)"
                                            :text="$year->year_name" blocked-modal="year-delete-blocked-modal" :blocked-message="$year->deletionBlockedMessage(
                                                $year->enrollments_count,
                                                $year->academic_calendars_count,
                                            )" />
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="dash-empty">No academic years yet. Click "Add Year" to create one.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </x-admin.table-card>

                {{-- Classes --}}
                {{-- <x-admin.table-card title="Classes" subtitle="In the order they were created">
                    <x-slot:actions>
                        <button type="button" class="btn-dash-add" data-modal-open="class-add-modal">
                            <i class="fa-solid fa-plus" aria-hidden="true"></i>
                            <span>Add Class</span>
                        </button>
                    </x-slot:actions>

                    <thead>
                        <tr>
                            <th class="dash-col-no">No.</th>
                            <th>Class</th>
                            <th>Enrollments</th>
                            <th class="dash-col-actions">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($classes as $class)
                            <tr>
                                <td class="dash-col-no">{{ $loop->iteration }}</td>
                                <td class="dash-strong">{{ $class->grade }}</td>
                                <td><span class="dash-badge">{{ $class->enrollments_count }}</span></td>
                                <td class="dash-col-actions">
                                    <div class="dash-actions">
                                        <x-admin.icon-btn variant="edit" modal="class-edit-modal" :action="route('admin.classes.update', $class)"
                                            :fill="['class_id' => $class->id, 'grade' => $class->grade]" />

                                        <x-admin.icon-btn variant="delete" modal="class-delete-modal" :action="route('admin.classes.destroy', $class)"
                                            :text="$class->grade" />
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="dash-empty">No classes yet. Click "Add Class" to create one.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </x-admin.table-card> --}}

            </div>
        </div>
    </section>

    <x-admin.academic-year.modal />
    <x-admin.school-class.modal />
    <x-admin.confirm-delete-modal id="year-delete-modal" title="Delete Academic Year" />
    <x-admin.notice-modal id="year-delete-blocked-modal" title="Cannot Delete Academic Year" />
    {{-- <x-admin.confirm-delete-modal id="class-delete-modal" title="Delete Class" /> --}}
@endsection

@section('scripts')
    <script src="{{ asset('js/admin/modal.js') }}" defer></script>
@endsection
