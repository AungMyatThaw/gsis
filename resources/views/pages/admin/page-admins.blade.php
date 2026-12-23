@extends('layouts.app')

@section('title', 'Manage Page Admins')

@section('styles')
    <link href="{{ asset('css/admin/admin-dashboard.css') }}" rel="stylesheet">
    <link href="{{ asset('css/admin/modal.css') }}" rel="stylesheet">
@endsection

@section('content')
    <section class="dash-page gsis-bg-gradient">
        <div class="dash-container">

            <x-admin.page-header title="Page Admin" subtitle="Create, edit or delete page administrator accounts." />

            <x-admin.nav-tabs />

            <x-admin.table-card title="Page Admins" :subtitle="$pageAdmins->count() . ' account(s)'" table-class="accounts-table accounts-table--page">
                <x-slot:actions>
                    <button type="button" class="btn-dash-add" data-modal-open="page-admin-add-modal">
                        <i class="fa-solid fa-plus" aria-hidden="true"></i>
                        <span>Add Page Admin</span>
                    </button>
                </x-slot:actions>

                <colgroup>
                    <col class="ac-no">
                    <col class="ac-name">
                    <col class="ac-phone">
                    {{-- <col class="ac-password"> --}}
                    <col class="ac-actions">
                </colgroup>

                <thead>
                    <tr>
                        <th class="dash-col-no">No.</th>
                        <th>Name</th>
                        <th>Phone</th>
                        {{-- <th>Password</th> --}}
                        <th class="dash-col-actions">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pageAdmins as $pageAdmin)
                        <tr data-row>
                            <td class="dash-col-no" data-row-no>{{ $loop->iteration }}</td>

                            <td class="dash-strong">
                                <span class="dash-truncate" data-expand
                                    title="{{ $pageAdmin->name }}">{{ $pageAdmin->name }}</span>
                            </td>

                            <td class="dash-nowrap">{{ $pageAdmin->phone }}</td>

                            {{-- <td class="dash-col-password">
                                <span class="pw-text" data-expand>••••••••</span>
                                <button type="button" class="btn-toggle-pw" data-password="{{ $pageAdmin->password }}"
                                    title="Show/Hide password" aria-label="Toggle password visibility">
                                    <i class="fa-solid fa-eye" aria-hidden="true"></i>
                                </button>
                            </td> --}}

                            <td class="dash-col-actions">
                                <div class="dash-actions">
                                    <x-admin.icon-btn variant="edit" modal="page-admin-edit-modal" :action="route('admin.page-admins.update', $pageAdmin)"
                                        :fill="[
                                            'user_id' => $pageAdmin->id,
                                            'name' => $pageAdmin->name,
                                            'phone' => $pageAdmin->phone,
                                            // 'password' => $pageAdmin->password,
                                        ]" />

                                    <x-admin.icon-btn variant="reset" modal="page-admin-reset-password-modal"
                                        :action="route('admin.page-admins.reset-password')" :fill="['user_id' => $pageAdmin->id]" />

                                    <x-admin.icon-btn variant="delete" modal="page-admin-delete-modal" :action="route('admin.page-admins.destroy', $pageAdmin)"
                                        :text="$pageAdmin->name" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="dash-empty">
                                No page admins yet. Click "Add Page Admin" to create one.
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

    <x-admin.page-admin.modal />
    <x-admin.confirm-delete-modal id="page-admin-delete-modal" title="Delete Page Admin" />
    <x-admin.page-admin.reset-password-modal />
@endsection

@section('scripts')
    <script src="{{ asset('js/admin/modal.js') }}" defer></script>
    <script src="{{ asset('js/admin/student-enrollment.js') }}" defer></script>
    <script src="{{ asset('js/admin/expand.js') }}" defer></script>
    <script src="{{ asset('js/admin/table-pagination.js') }}" defer></script>
    <script>
        document.querySelectorAll('[data-modal-open="page-admin-reset-password-modal"]').forEach((btn) => {
            btn.addEventListener('click', function() {
                const idInput = document.getElementById('reset-user-id');
                if (idInput) {
                    idInput.value = this.dataset.userId;
                }
            });
        });
    </script>
@endsection
