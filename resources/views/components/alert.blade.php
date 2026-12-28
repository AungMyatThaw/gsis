@props([
    'type' => null,
    'message' => null,
])

@php
    $flashType = $type;
    $flashMessage = $message;

    if (!$flashMessage) {
        if (session('success')) {
            $flashType = 'success';
            $flashMessage = session('success');
        } elseif (session('warning')) {
            $flashType = 'warning';
            $flashMessage = session('warning');
        } elseif (session('error')) {
            $flashType = 'error';
            $flashMessage = session('error');
        }
    }

    $activeType = in_array($flashType, ['success', 'warning', 'error'], true) ? $flashType : 'success';
    $iconMap = [
        'success' => 'ti-circle-check',
        'warning' => 'ti-alert-triangle',
        'error' => 'ti-circle-x',
    ];
@endphp

<div
    class="alert alert-{{ $activeType }} gsis-toast-alert {{ $flashMessage ? 'is-visible' : '' }}"
    id="gsisToastAlert"
    data-type="{{ $activeType }}"
    popover="manual"
    role="alert"
    aria-live="polite"
>
    <div class="gsis-alert-body">
        <i class="ti {{ $iconMap[$activeType] }} gsis-alert-icon" id="gsisAlertIcon" aria-hidden="true"></i>
        <span class="gsis-alert-text" id="gsisAlertText">{{ $flashMessage }}</span>
        <button type="button" class="gsis-alert-close" id="gsisAlertCloseBtn" aria-label="Close notification">
            <i class="ti ti-x" aria-hidden="true"></i>
        </button>
    </div>
    <div class="gsis-alert-progress" id="gsisAlertProgress"></div>
</div>
