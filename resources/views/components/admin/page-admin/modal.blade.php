{{-- Add Page Admin --}}
<x-admin.form-modal id="page-admin-add-modal" title="Add Page Admin" :action="route('admin.page-admins.store')" :open="$errors->hasBag('add_page_admin')">
    <x-admin.admin-user.fields prefix="page-admin-add" bag="add_page_admin" />
</x-admin.form-modal>

{{-- Edit Page Admin --}}
<x-admin.form-modal id="page-admin-edit-modal" title="Edit Page Admin" method="PUT" submit="Save Changes"
    :action="old('user_id') ? route('admin.page-admins.update', old('user_id')) : ''" :open="$errors->hasBag('edit_page_admin')">
    <input type="hidden" name="user_id" value="{{ Old('user_id') }}">
    <x-admin.admin-user.fields prefix="page-admin-edit" bag="edit_page_admin" :include-password="false" />
</x-admin.form-modal>
