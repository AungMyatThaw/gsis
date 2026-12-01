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
    $markerKey  = $section['marker'] ?? $marker;
    $markerChar = $markers[$markerKey] ?? null;

    // Each block is a string, ['list' => [...], 'style' => '...'] or ['table' => [...]]
    $blocks = array_merge($section['paragraphs'] ?? [], $section['content'] ?? []);

    // Counts paragraphs (strings only) so the 2nd one onward can be indented
    $paraCount = 0;
@endphp

<section class="mb-6 {{ ($level > 2 && !$markerChar) ? 'ml-4 pl-4 border-l-2 border-base-300' : '' }}">

    @if (!empty($section['title']))
        <{{ $tag }} class="{{ $sizes[$level] ?? 'text-base font-medium' }} mb-2 {{ $markerChar ? 'flex gap-3' : '' }}">
            @if ($markerChar)
                <span class="shrink-0" aria-hidden="true">{{ $markerChar }}</span>
            @endif
            <span>{{ $section['title'] }}</span>
        </{{ $tag }}>
    @endif

    @foreach ($blocks as $block)

        @if (is_string($block))
            @php
                $paraCount++;

                // Look at the block right after this one: is it a list?
                $next       = $blocks[$loop->index + 1] ?? null;
                $beforeList = is_array($next) && isset($next['list']);
            @endphp

            <p class="mb-3 leading-relaxed {{ ($paraCount > 1 && !$beforeList) ? 'indent-8' : '' }}">{{ $block }}</p>

        @elseif (isset($block['list']))
            @php $style = $block['style'] ?? 'bullet'; @endphp

            @if (isset($markers[$style]))
                <ul role="list" class="mb-3 ml-2 space-y-2">
                    @foreach ($block['list'] as $item)
                        <li class="flex gap-3">
                            <span class="shrink-0" aria-hidden="true">{{ $markers[$style] }}</span>
                            <span>{{ $item }}</span>
                        </li>
                    @endforeach
                </ul>
            @else
                <ul class="list-disc ml-6 mb-3 space-y-1">
                    @foreach ($block['list'] as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            @endif

        @elseif (isset($block['table']))
            <div class="overflow-x-auto mb-4">
                <table class="w-full text-left border-collapse">

                    <thead>
                        <tr class="bg-[#988a86] text-white">
                            @foreach ($block['table']['headers'] as $header)
                                <th class="px-4 py-2 font-semibold">{{ $header }}</th>
                            @endforeach
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($block['table']['rows'] as $row)
                            <tr class="border-b border-base-content">
                                @foreach ($row as $i => $cell)
                                    <td class="px-4 py-3 align-top {{ $i === 0 ? 'font-semibold' : '' }}">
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
        <x-program-section
            :section="$child"
            :level="$level + 1"
            :marker="$section['child_marker'] ?? null"
        />
    @endforeach

</section>