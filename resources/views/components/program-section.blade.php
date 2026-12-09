@props(['section', 'level' => 2, 'marker' => null])

@php
    $tag = 'h' . min($level, 6);

    $sizes = [
        2 => 'text-xl md:text-2xl lg:text-3xl font-semibold',
        3 => 'text-lg md:text-xl font-semibold',
        4 => 'text-base md:text-lg font-medium',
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

    // Only the top-level section (level 2) keeps border, shadow and title background
    // All children (level 3+) are plain: separated by font size and indentation only
    $showBorder = $level === 2;
    $showShadow = $level === 2;
    $showTitleBg = $level === 2;
    $paragraphIndent = match ($level) {
        default => '',
    };

    // Spacing: top-level gets full padding + centered container, children get compact spacing
    // $sectionPadding = $level === 2 ? 'p-6' : 'p-2';

    $sectionPadding = match (true) {
        $level === 2 => 'py-5 px-5 md:py-6 md:px-8',
        $level === 3 => 'p-2',
        default => '',
    };

    // $sectionMargin = $level === 2 ? 'mb-6' : '';

    $sectionMargin = match (true) {
        $level === 2 => 'mb-6',
        $level === 3 => 'mb-2',
        default => '',
    };
    $sectionContainer = $level === 2 ? 'max-w-[1000px] mx-auto' : '';
    $sectionBox = $level === 2 ? 'bg-white rounded-xl gsis-card-shadow border border-base-200' : '';

@endphp

<section
    class="text-left md:text-justify {{ $sectionPadding }} {{ $sectionMargin }} {{ $sectionContainer }} {{ $sectionBox }}
    @if ($level > 2) mx-2 md:mx-4 px-2 md:px-4 @endif">

    @if (!empty($section['title']))
        <{{ $tag }}
            class="font-gsis-serif {{ $sizes[$level] ?? 'text-base font-medium' }} {{ $level === 2 ? 'my-4' : ($level === 3 ? 'my-3' : 'my-2') }} text-navy {{ $markerChar ? 'flex gap-3 items-center' : '' }} {{ !$showTitleBg ? 'text-navy/80' : '' }}">
            @if ($markerChar)
                <span class="shrink-0 text-orange" aria-hidden="true">{{ $markerChar }}</span>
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

            <p class="mb-4 text-gray-700 leading-relaxed text-base {{ $paragraphIndent }}">
                {{ $block }}</p>
        @elseif (isset($block['list']))
            @php $style = $block['style'] ?? 'bullet'; @endphp

            @if (isset($markers[$style]))
                <ul role="list" class="mb-4 ml-4 space-y-3">
                    @foreach ($block['list'] as $item)
                        <li class="flex gap-3">
                            <span class="shrink-0 text-orange" aria-hidden="true">{{ $markers[$style] }}</span>
                            <span class="text-gray-700">{{ $item }}</span>
                        </li>
                    @endforeach
                </ul>
            @else
                <ul class="list-disc ml-4 mb-4 space-y-3 text-gray-700">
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
