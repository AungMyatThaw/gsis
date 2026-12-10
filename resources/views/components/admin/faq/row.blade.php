@props(['faq'])

<div class="faq-admin-row">
    <div class="faq-admin-text">
        <h2 class="faq-admin-question">{{ $faq->question }}</h2>
        <p class="faq-admin-answer">{{ Str::limit($faq->answer, 120) }}</p>
    </div>

    <div class="faq-admin-actions">
        <button type="button" class="btn-faq-edit" data-modal-open="faq-edit-modal"
            data-action="{{ route('admin.faqs.update', $faq) }}"
            data-fill="{{ json_encode(['faq_id' => $faq->id, 'question' => $faq->question, 'answer' => $faq->answer]) }}">
            Edit
        </button>

        <button type="button" class="btn-faq-delete" data-modal-open="faq-delete-modal"
            data-action="{{ route('admin.faqs.destroy', $faq) }}" data-text="{{ $faq->question }}">
            Delete
        </button>
    </div>
</div>
