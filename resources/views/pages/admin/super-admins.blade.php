@extends('layouts.app')

@section('title', 'Manage Super Admins')

@section('styles')
    <link href="{{ asset('css/admin/admin-dashboard.css') }}" rel="stylesheet">
    <link href="{{ asset('css/admin/modal.css') }}" rel="stylesheet">
@endsection

@section('content')
    <section class="dash-page gsis-bg-gradient">
        <div class="dash-container">

            <x-admin.page-header title="Super Admin" subtitle="Create and edit super administrator accounts." />

            <x-admin.nav-tabs />

            <x-admin.table-card title="Super Admins" :subtitle="$superAdmins->count() . ' account(s)'"
                table-class="accounts-table accounts-table--super">
                <x-slot:actions>
                    <button type="button" class="btn-dash-add" data-modal-open="super-admin-add-modal">
                        <i class="fa-solid fa-plus" aria-hidden="true"></i>
                        <span>Add Super Admin</span>
                    </button>
                </x-slot:actions>

                <colgroup>
                    <col class="ac-no">
                    <col class="ac-name">
                    <col class="ac-email">
                    <col class="ac-phone">
                    <col class="ac-actions">
                </colgroup>

                <thead>
                    <tr>
                        <th class="dash-col-no">No.</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th class="dash-col-actions">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($superAdmins as $superAdmin)
                        <tr data-row>
                            <td class="dash-col-no" data-row-no>{{ $loop->iteration }}</td>

                            <td class="dash-strong">
                                <span class="dash-truncate" data-expand
                                    title="{{ $superAdmin->name }}">{{ $superAdmin->name }}</span>
                            </td>

                            <td>
                                @if ($superAdmin->email)
                                    <span class="dash-truncate" data-expand
                                        title="{{ $superAdmin->email }}">{{ $superAdmin->email }}</span>
                                @else
                                    <span class="dash-muted">-</span>
                                @endif
                            </td>

                            <td class="dash-nowrap">{{ $superAdmin->phone }}</td>

                            <td class="dash-col-actions">
                                <div class="dash-actions">
                                    <x-admin.icon-btn variant="edit" modal="super-admin-edit-modal" :action="route('admin.super-admins.update', $superAdmin)"
                                        :fill="[
                                            'user_id' => $superAdmin->id,
                                            'name' => $superAdmin->name,
                                            'email' => $superAdmin->email,
                                            'phone' => $superAdmin->phone,
                                        ]" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="dash-empty">
                                No super admins yet. Click "Add Super Admin" to create one.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

                <x-slot:footer>
                    <div class="dash-pagination" data-pagination></div>
                </x-slot:footer>
            </x-admin.table-card>

        </div>
    </section>

    <x-admin.super-admin.modal />
@endsection

@section('scripts')
    <script src="{{ asset('js/admin/modal.js') }}" defer></script>
    <script src="{{ asset('js/admin/student-enrollment.js') }}" defer></script>
    <script src="{{ asset('js/admin/expand.js') }}" defer></script>
    <script src="{{ asset('js/admin/table-pagination.js') }}" defer></script>
@endsection
