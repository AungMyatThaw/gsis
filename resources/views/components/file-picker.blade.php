@props([
    'id',
    'name' => 'file',
    'accept' => null,
    'required' => false,
])

<div class="gsis-file-picker">
    <div class="gsis-file-btn-wrap">
        <input
            type="file"
            id="{{ $id }}"
            name="{{ $name }}"
            class="gsis-file-input"
            @if($accept) accept="{{ $accept }}" @endif
            @if($required) required @endif
            {{ $attributes }}
        >
        <span class="gsis-file-btn">
            <i class="ti ti-upload" aria-hidden="true"></i>
            <span>Browse</span>
        </span>
    </div>
    <span class="gsis-file-name" data-file-name-for="{{ $id }}">No file selected</span>
</div>

@once
    <style>
        .gsis-file-picker { display:flex; align-items:center; gap:0.85rem; flex-wrap:wrap; min-width:0; max-width:100%; }
        .gsis-file-btn-wrap { position:relative; display:inline-flex; flex-shrink:0; }
        .gsis-file-input { position:absolute; inset:0; width:100%; height:100%; opacity:0; cursor:pointer; }
        .gsis-file-btn { display:inline-flex; align-items:center; gap:0.5rem; padding:0.45rem 0.85rem; font-size: 0.82rem; border:1px solid var(--gsis-primary, #243B82); border-radius:0.75rem; background:var(--gsis-primary, #243B82); color:#fff !important; font-size:0.9rem; font-weight:600; cursor:pointer; transition:background-color .2s ease, border-color .2s ease, color .2s ease; white-space:nowrap; }
        .gsis-file-btn-wrap:hover .gsis-file-btn { background:var(--gsis-primary-hover, #1e3270); border-color:var(--gsis-primary-hover, #1e3270); }
        .gsis-file-input:focus-visible + .gsis-file-btn { outline:2px solid var(--gsis-primary, #243B82); outline-offset:2px; }
        .gsis-file-name { font-size:0.88rem; color:var(--gsis-text-muted, #6b7280); min-width:0; flex:1 1 8rem; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; max-width:100%; }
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
