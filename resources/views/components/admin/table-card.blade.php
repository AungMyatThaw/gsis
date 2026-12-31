@props([
    'title' => null,
    'subtitle' => null,
    'wide' => false,
    'tableClass' => '',
    'isEmpty' => false,
    'emptyTitle' => null,
    'emptyText' => null,
])

@php
$hasHeaderText = (bool) ($title || $subtitle || isset($info));
@endphp

<div class="dash-table-section">
    @if ($hasHeaderText)
    <header class="dash-card-head">
        <div>
            @if ($title || isset($info))
            <div class="dash-card-title-row">
                @if ($title)
                <h2 class="dash-card-title">{{ $title }}</h2>
                @endif

                @isset($info)
                <div class="dash-info">
                    <button type="button" class="dash-info-btn" aria-label="Information about {{ $title }}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round"
                            class="icon icon-tabler icons-tabler-outline icon-tabler-info-circle" aria-hidden="true">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0" />
                            <path d="M12 9h.01" />
                            <path d="M11 12h1v4h1" />
                        </svg>
                    </button>
                    <div class="dash-info-tip" role="tooltip">{{ $info }}</div>
                </div>
                @endisset
            </div>
            @endif

            @if ($subtitle)
            <p class="dash-card-sub">{{ $subtitle }}</p>
            @endif
        </div>

        @isset($actions)
        <div class="dash-card-actions">{{ $actions }}</div>
        @endisset
    </header>

    @if (! $isEmpty)
    @isset($toolbar)
    <div class="dash-toolbar">{{ $toolbar }}</div>
    @endisset
    @endif
    @else
    @if (isset($actions) || (! $isEmpty && isset($toolbar)))
    <div class="dash-toolbar-row {{ $isEmpty || ! isset($toolbar) ? 'dash-toolbar-row--end' : '' }}">
        @if (! $isEmpty)
        @isset($toolbar)
        <div class="dash-toolbar dash-toolbar--inline">{{ $toolbar }}</div>
        @endisset
        @endif

        @isset($actions)
        <div class="dash-card-actions">{{ $actions }}</div>
        @endisset
    </div>
    @endif
    @endif

    @if ($isEmpty)
    <div class="dash-empty-state">
        @if ($emptyTitle)
        <h2>{{ $emptyTitle }}</h2>
        @endif
        <p>{{ $emptyText ?? 'No records yet.' }}</p>
    </div>
    @else
    <section class="dash-card">
        <div class="dash-table-wrap">
            <table class="dash-table {{ $wide ? 'dash-table--wide' : '' }} {{ $tableClass }}">
                {{ $slot }}
            </table>
        </div>

        @isset($footer)
        <div class="dash-card-footer">
            {{ $footer }}
        </div>
        @endisset
    </section>
    @endif
</div>