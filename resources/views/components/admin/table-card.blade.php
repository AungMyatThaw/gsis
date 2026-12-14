{{-- @props(['title', 'subtitle' => null])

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

    <div class="dash-table-wrap">
        <table class="dash-table">
            {{ $slot }}
        </table>
    </div>
</section> --}}


@props(['title', 'subtitle' => null, 'wide' => false])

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

    <div class="dash-table-wrap">
        <table class="dash-table {{ $wide ? 'dash-table--wide' : '' }}">
            {{ $slot }}
        </table>
    </div>
</section>
