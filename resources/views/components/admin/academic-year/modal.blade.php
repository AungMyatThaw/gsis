<x-admin.form-modal id="year-add-modal" title="Add Academic Year" :action="route('admin.academic-years.store')" :open="$errors->hasBag('add_year')">
    <x-admin.field name="year_name" label="Academic Year" id="year-add-name" bag="add_year" placeholder="e.g. 2026-2027"
        :maxlength="9" />
</x-admin.form-modal>

{{-- <x-admin.form-modal id="year-edit-modal" title="Edit Academic Year" method="PUT" submit="Save Changes" :action="old('year_id') ? route('admin.academic-years.update', old('year_id')) : ''"
    :open="$errors->hasBag('edit_year')">
    <input type="hidden" name="year_id" value="{{ old('year_id') }}">
    <x-admin.field name="year_name" label="Academic Year" id="year-edit-name" bag="edit_year"
        placeholder="e.g. 2026-2027" :maxlength="9" />
</x-admin.form-modal> --}}
