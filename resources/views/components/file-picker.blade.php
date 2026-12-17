@props([
    'id',
    'name' => 'file',
    'accept' => null,
    'required' => false,
])

<div class="gsis-file-picker">
    <input
        type="file"
        id="{{ $id }}"
        name="{{ $name }}"
        class="gsis-file-input"
        @if($accept) accept="{{ $accept }}" @endif
        @if($required) required @endif
        {{ $attributes }}
    >
    <label for="{{ $id }}" class="gsis-file-btn">
        <i class="ti ti-upload" aria-hidden="true"></i>
        <span>Browse</span>
    </label>
    <span class="gsis-file-name" data-file-name-for="{{ $id }}">No file selected</span>
</div>

@once
    <style>
        .gsis-file-picker { display:flex; align-items:center; gap:0.85rem; flex-wrap:wrap; }
        .gsis-file-input { position:absolute; width:1px; height:1px; padding:0; margin:-1px; overflow:hidden; clip:rect(0,0,0,0); white-space:nowrap; border:0; }
        .gsis-file-btn { display:inline-flex; align-items:center; gap:0.5rem; padding:0.7rem 1rem; border:1px solid var(--gsis-primary, #243B82); border-radius:0.75rem; background:#fff; color:var(--gsis-primary, #243B82); font-size:0.9rem; font-weight:600; cursor:pointer; transition:background-color .2s ease, color .2s ease; }
        .gsis-file-btn:hover { background:#EEF2FA; }
        .gsis-file-input:focus-visible + .gsis-file-btn { outline:2px solid var(--gsis-primary, #243B82); outline-offset:2px; }
        .gsis-file-name { font-size:0.88rem; color:var(--gsis-text-muted, #6b7280); min-width:0; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; max-width:100%; }
    </style>
    <script>
        document.addEventListener('change', function (e) {
            const input = e.target;
            if (!input || !input.classList || !input.classList.contains('gsis-file-input')) return;
            const nameEl = document.querySelector('[data-file-name-for="' + input.id + '"]');
            if (!nameEl) return;
            nameEl.textContent = input.files && input.files[0] ? input.files[0].name : 'No file selected';
        });
    </script>
@endonce
