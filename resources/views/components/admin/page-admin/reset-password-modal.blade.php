{{-- Reset Password --}}
<x-admin.form-modal id="page-admin-reset-password-modal" title="Reset Password" method="POST" submit="Reset Password"
    :action="route('admin.page-admins.reset-password')" :open="$errors->reset_page_admin->any()">
    @csrf

    <input type="hidden" name="user_id" id="reset-user-id" value="{{ old('user_id') }}">

    <x-admin.field name="password" label="New Password" id="reset-password" type="password" placeholder="••••••••"
        :maxlength="100" bag="reset_page_admin" />
</x-admin.form-modal>
