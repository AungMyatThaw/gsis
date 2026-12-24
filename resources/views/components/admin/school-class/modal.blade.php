<x-admin.form-modal id="class-add-modal" title="Add Class" :action="route('admin.classes.store')" :open="$errors->hasBag('add_class')">
    <x-admin.field name="grade" label="Class" id="class-add-name" bag="add_class" placeholder="e.g. Grade-4"
        :maxlength="50" />
</x-admin.form-modal>

<x-admin.form-modal id="class-edit-modal" title="Edit Class" method="PUT" submit="Save Changes" :action="old('class_id') ? route('admin.classes.update', old('class_id')) : ''"
    :open="$errors->hasBag('edit_class')">
    <input type="hidden" name="class_id" value="{{ old('class_id') }}">
    <x-admin.field name="grade" label="Class" id="class-edit-name" bag="edit_class" placeholder="e.g. Grade-4"
        :maxlength="50" />
</x-admin.form-modal>
