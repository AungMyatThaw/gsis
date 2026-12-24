@props(['faq'])

<div class="faq-item {{ isset($actions) ? 'faq-item--admin' : '' }}">

    <details class="faq-details" name="faq">
        <summary class="faq-question">
            <span class="faq-question-text">{{ $faq->question }}</span>
            <span class="faq-chevron" aria-hidden="true">
                <i class="fa-solid fa-chevron-down"></i>
            </span>
        </summary>

        <div class="faq-answer">
            {!! nl2br(e($faq->answer)) !!}
        </div>
    </details>

    @isset($actions)
        <div class="faq-item-actions">
            {{ $actions }}
        </div>
    @endisset

</div>
