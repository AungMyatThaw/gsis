<x-admin.form-modal id="faq-edit-modal" title="Edit Question" method="PUT" submit="Save Changes" :action="old('faq_id') ? route('admin.faqs.update', old('faq_id')) : ''"
    :open="$errors->hasBag('edit')">
    <input type="hidden" name="faq_id" value="{{ old('faq_id') }}">
    <x-admin.faq.fields prefix="edit" bag="edit" />
</x-admin.form-modal>
