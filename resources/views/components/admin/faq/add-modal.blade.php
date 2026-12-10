<x-admin.form-modal id="faq-add-modal" title="Add Question" :action="route('admin.faqs.store')" :open="$errors->hasBag('add')">
    <x-admin.faq.fields prefix="add" bag="add" />
</x-admin.form-modal>
