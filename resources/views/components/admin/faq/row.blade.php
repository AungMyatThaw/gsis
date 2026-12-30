@props(['faq'])

<x-faq-item :faq="$faq">
    <x-slot:actions>
        <button type="button" class="faq-icon-btn faq-icon-btn--edit gsis-tooltip" data-tooltip="Edit" aria-label="Edit question"
            data-modal-open="faq-edit-modal" data-action="{{ route('admin.faqs.update', $faq) }}"
            data-fill="{{ json_encode(['faq_id' => $faq->id, 'question' => $faq->question, 'answer' => $faq->answer]) }}">
            <i class="fa-solid fa-pencil" aria-hidden="true"></i>
        </button>

        <button type="button" class="faq-icon-btn faq-icon-btn--delete gsis-tooltip" data-tooltip="Delete" aria-label="Delete question"
            data-modal-open="faq-delete-modal" data-action="{{ route('admin.faqs.destroy', $faq) }}"
            data-text="{{ $faq->question }}">
            <i class="fa-solid fa-trash-can" aria-hidden="true"></i>
        </button>
    </x-slot:actions>
</x-faq-item>
