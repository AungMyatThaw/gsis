@props(['items' => [], 'class' => ''])

<nav class="{{ $class }}" aria-label="Breadcrumb">
    @foreach ($items as $item)
        @if (!empty($item['url']))
            <a href="{{ $item['url'] }}">{{ $item['label'] }}</a>
        @else
            <span @if ($loop->last) aria-current="page" @endif>{{ $item['label'] }}</span>
        @endif

        @unless ($loop->last)
            <span aria-hidden="true">&gt;</span>
        @endunless
    @endforeach
</nav>
