@props(['name'])

<svg {{ $attributes->class(['w-5 h-5']) }} xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($name)
        @case('facebook')
            <path d="M7 10v4h3v7h4v-7h3l1 -4h-4v-2a1 1 0 0 1 1 -1h3v-4h-3a5 5 0 0 0 -5 5v2h-3" />
        @break

        @case('telegram')
            <path d="M15 10l-4 4l6 6l4 -16l-18 7l4 2l2 6l3 -4" />
        @break

        @case('viber')
            <path
                d="M12 3c-4.97 0 -9 3.582 -9 8c0 2.13 .94 4.06 2.47 5.49l-.47 3.51l3.64 -1.45c1.06 .29 2.19 .45 3.36 .45c4.97 0 9 -3.582 9 -8s-4.03 -8 -9 -8z" />
            <path d="M9.5 8.5c.3 2.5 2.5 4.7 5 5l1.5 -1.5l-2 -1l-1 1c-1.2 -.6 -2.4 -1.8 -3 -3l1 -1l-1 -2l-1 1.5z" />
            <path d="M13 7a3 3 0 0 1 3 3" />
            <path d="M13 5a5 5 0 0 1 5 5" />
        @break

        @case('tiktok')
            <path
                d="M21 7.917v4.034a9.948 9.948 0 0 1 -5 -1.951v4.5a6.5 6.5 0 1 1 -8 -6.326v4.326a2.5 2.5 0 1 0 4 2v-11.5h4.083a6.005 6.005 0 0 0 4.917 4.917z" />
        @break

        @case('menu')
            <path d="M4 6l16 0" />
            <path d="M4 12l16 0" />
            <path d="M4 18l16 0" />
        @break
    @endswitch
</svg>
