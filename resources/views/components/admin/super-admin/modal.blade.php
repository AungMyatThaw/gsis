{{-- Add Super Admin --}}
<x-admin.form-modal id="super-admin-add-modal" title="Add Super Admin" :action="route('admin.super-admins.store')" :open="$errors->hasBag('add_super_admin')">
    <x-admin.admin-user.fields prefix="super-admin-add" bag="add_super_admin" :includeEmail="true"
        password-label="(6 to 250 characters)" :password-maxlength="250" />
</x-admin.form-modal>

{{-- Edit Super Admin — no password field --}}
<x-admin.form-modal id="super-admin-edit-modal" title="Edit Super Admin" method="PUT" submit="Confirm"
    :action="old('user_id') ? route('admin.super-admins.update', old('user_id')) : ''" :open="$errors->hasBag('edit_super_admin')">
    <input type="hidden" name="user_id" value="{{ old('user_id') }}">
    <x-admin.admin-user.fields prefix="super-admin-edit" bag="edit_super_admin" :includeEmail="true" :include-password="false" />
</x-admin.form-modal>
