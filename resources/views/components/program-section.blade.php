@props(['section', 'level' => 2, 'marker' => null])

@php
    $tag = 'h' . min($level, 6);

    $sizes = [
        2 => 'text-2xl font-semibold',
        3 => 'text-xl font-semibold',
        4 => 'text-lg font-medium',
    ];

    // Marker characters, shared by lists and section titles
    $markers = [
        'check' => '✓',
        'arrow' => '➤',
    ];

    // This section's own `marker` wins, otherwise use the one passed down by the parent
    $markerKey = $section['marker'] ?? $marker;
    $markerChar = $markers[$markerKey] ?? null;

    // Each block is a string, ['list' => [...], 'style' => '...'] or ['table' => [...]]
    $blocks = array_merge($section['paragraphs'] ?? [], $section['content'] ?? []);

    // Counts paragraphs (strings only) so the 2nd one onward can be indented
    $paraCount = 0;

    // Only show outer border for the first 2 nested levels (level 2 and level 3)
    $showBorder = $level <= 3;

@endphp

<section
    class="text-justify bg-white rounded-xl p-6 shadow-sm mb-6 @if ($showBorder) border border-base-100 {{ $level > 2 && !$markerChar ? 'ml-4 pl-4 border-l-4 border-orange/60 border-base-200' : '' }} @endif">

    @if (!empty($section['title']))
        <{{ $tag }}
            class="{{ $sizes[$level] ?? 'text-base font-medium' }} mb-4 text-gray-900 {{ $markerChar ? 'flex gap-3 items-center' : '' }}">
            @if ($markerChar)
                <span class="shrink-0 text-navy" aria-hidden="true">{{ $markerChar }}</span>
            @endif
            <span>{{ $section['title'] }}</span>
            </{{ $tag }}>
    @endif

    @foreach ($blocks as $block)

        @if (is_string($block))
            @php
                $paraCount++;

                // Look at the block right after this one: is it a list?
                $next = $blocks[$loop->index + 1] ?? null;
                $beforeList = is_array($next) && isset($next['list']);
            @endphp

            <p class="mb-4
    text-gray-700 leading-relaxed">
                {{ $block }}</p>
        @elseif (isset($block['list']))
            @php $style = $block['style'] ?? 'bullet'; @endphp

            @if (isset($markers[$style]))
                <ul role="list" class="mb-4 ml-4 space-y-3">
                    @foreach ($block['list'] as $item)
                        <li class="flex gap-3">
                            <span class="shrink-0 text-navy" aria-hidden="true">{{ $markers[$style] }}</span>
                            <span class="text-gray-700">{{ $item }}</span>
                        </li>
                    @endforeach
                </ul>
            @else
                <ul class="list-disc ml-6 mb-4 space-y-2 text-gray-700">
                    @foreach ($block['list'] as $item)
                        <li class="text-gray-700">{{ $item }}</li>
                    @endforeach
                </ul>
            @endif
        @elseif (isset($block['table']))
            <div class="overflow-x-auto mb-4 rounded-lg border border-base-200">
                <table class="w-full text-left border-collapse">

                    <thead>
                        <tr class="bg-navy text-white">
                            @foreach ($block['table']['headers'] as $header)
                                <th class="px-4 py-3 font-semibold text-sm">{{ $header }}</th>
                            @endforeach
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($block['table']['rows'] as $row)
                            <tr class="border-b border-base-200 hover:bg-base-100/50 transition-colors">
                                @foreach ($row as $i => $cell)
                                    <td
                                        class="px-4 py-3 align-top text-gray-700 {{ $i === 0 ? 'font-semibold text-gray-900' : '' }}">
                                        {{ $cell }}
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>
        @endif

    @endforeach

    {{-- Nested sections: pass this section's child_marker down to its direct children --}}
    @foreach ($section['children'] ?? [] as $child)
        <x-program-section :section="$child" :level="$level + 1" :marker="$section['child_marker'] ?? null" />
    @endforeach

</section>
