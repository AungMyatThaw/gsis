@props(['title', 'subtitle' => null, 'wide' => false, 'tableClass' => ''])

<section class="dash-card">
    <header class="dash-card-head">
        <div>
            <h2 class="dash-card-title">{{ $title }}</h2>
            @if ($subtitle)
                <p class="dash-card-sub">{{ $subtitle }}</p>
            @endif
        </div>

        @isset($actions)
            <div class="dash-card-actions">{{ $actions }}</div>
        @endisset
    </header>

    @isset($toolbar)
        <div class="dash-toolbar">{{ $toolbar }}</div>
    @endisset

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
