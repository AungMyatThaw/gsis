@props([
    'variant' => 'edit',
    'modal',
    'action',
    'fill' => null,
    'text' => null,
    'blockedModal' => null,
    'blockedMessage' => null,
])

@php
    $icons = [
        'edit' => ['fa-pencil', 'Edit'],
        'delete' => ['fa-trash-can', 'Delete'],
        'assign' => ['fa-user-pen', 'Assign'],
        'reset' => ['fa-key', 'Reset Password'], // new: a key icon
    ];
    [$icon, $label] = $icons[$variant];
@endphp

<button type="button" class="icon-btn icon-btn--{{ $variant }} gsis-tooltip" data-tooltip="{{ $label }}"
    aria-label="{{ $label }}" data-modal-open="{{ $modal }}" data-action="{{ $action }}"
    @if ($fill) data-fill="{{ json_encode($fill) }}" @endif
    @if ($text !== null) data-text="{{ $text }}" @endif
    @if ($blockedModal) data-modal-blocked="{{ $blockedModal }}" @endif
    @if ($blockedMessage) data-blocked-message="{{ $blockedMessage }}" @endif>
    <i class="fa-solid {{ $icon }}" aria-hidden="true"></i>
</button>
