{{-- <!DOCTYPE html>
<html lang="en" data-theme="mytheme">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | GSIS</title>

    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    @yield('styles')
</head>

<body>

    @yield('content')
    @yield('scripts')

</body>
</body>

</html> --}}


<!DOCTYPE html>
<html lang="en" data-theme="mytheme">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | GSIS</title>

    <link href="{{ asset('css/app.css') }}" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700&display=swap" rel="stylesheet">

    @yield('styles')
</head>

@php
    // Menu data: edit here, and both desktop and mobile menus update.
    $menu = [
        ['label' => 'Home', 'url' => '#'],
        ['label' => 'About Us', 'url' => '#'],
        [
            'label' => 'Receptions',
            'children' => [['label' => 'Overview', 'url' => '#'], ['label' => 'Curriculum', 'url' => '#']],
        ],
        [
            'label' => 'Primary',
            'children' => [['label' => 'Overview', 'url' => '#'], ['label' => 'Curriculum', 'url' => '#']],
        ],
        [
            'label' => 'Secondary',
            'children' => [['label' => 'Overview', 'url' => '#'], ['label' => 'Curriculum', 'url' => '#']],
        ],
        ['label' => 'Gallery', 'url' => '#'],
        [
            'label' => 'Information',
            'children' => [['label' => 'Link 1', 'url' => '#'], ['label' => 'Link 2', 'url' => '#']],
        ],
    ];

    // Social icons: "icon" must match a name in components/icon.blade.php
    $socials = [
        ['icon' => 'facebook', 'label' => 'Facebook', 'url' => '#'],
        ['icon' => 'x', 'label' => 'X', 'url' => '#'],
        ['icon' => 'instagram', 'label' => 'Instagram', 'url' => '#'],
        ['icon' => 'linkedin', 'label' => 'LinkedIn', 'url' => '#'],
        ['icon' => 'tiktok', 'label' => 'TikTok', 'url' => '#'],
    ];
@endphp

<body class="min-h-screen flex flex-col font-sans bg-gradient-to-b from-white via-navy/40 to-orange/20">

    <!-- ===== Header & Navbar ===== -->
    <header class="sticky top-0 z-50 bg-navy text-white shadow-md">
        <div class="navbar max-w-7xl mx-auto min-h-16 px-4 sm:px-6 lg:px-8">

            <!-- Logo + School name -->
            <div class="flex-1 min-w-0">
                <a href="/" class="flex items-center gap-3">
                    <div class="w-9 h-9 bg-gray-300 rounded-md shrink-0"></div>

                    <!-- Short name on phones, full name on bigger screens -->
                    <span class="text-lg font-semibold sm:hidden">GSIS</span>
                    <span class="hidden sm:inline text-lg lg:text-xl font-semibold truncate">
                        Global Stars International School
                    </span>
                </a>
            </div>

            <!-- Desktop menu (shows from lg screens and up) -->
            <div class="hidden lg:flex flex-none">
                <ul class="menu menu-horizontal px-1 gap-1">
                    @foreach ($menu as $item)
                        @if (isset($item['children']))
                            <li>
                                <details>
                                    <summary>{{ $item['label'] }}</summary>
                                    <ul class="bg-base-100 text-base-content rounded-box p-2 w-44 shadow-lg">
                                        @foreach ($item['children'] as $child)
                                            <li><a href="{{ $child['url'] }}">{{ $child['label'] }}</a></li>
                                        @endforeach
                                    </ul>
                                </details>
                            </li>
                        @else
                            <li><a href="{{ $item['url'] }}">{{ $item['label'] }}</a></li>
                        @endif
                    @endforeach
                </ul>
            </div>

            <!-- Mobile menu (hidden from lg screens and up) -->
            <div class="dropdown dropdown-end lg:hidden flex-none">
                <div tabindex="0" role="button" class="btn btn-ghost btn-square" aria-label="Open menu">
                    <x-icon name="menu" class="w-7 h-7" />
                </div>

                <ul tabindex="0"
                    class="menu dropdown-content bg-base-100 text-base-content rounded-box
                           z-50 mt-3 w-64 p-2 shadow-lg max-h-[80vh] overflow-y-auto flex-nowrap">
                    @foreach ($menu as $item)
                        @if (isset($item['children']))
                            <li>
                                <details>
                                    <summary>{{ $item['label'] }}</summary>
                                    <ul>
                                        @foreach ($item['children'] as $child)
                                            <li><a href="{{ $child['url'] }}">{{ $child['label'] }}</a></li>
                                        @endforeach
                                    </ul>
                                </details>
                            </li>
                        @else
                            <li><a href="{{ $item['url'] }}">{{ $item['label'] }}</a></li>
                        @endif
                    @endforeach
                </ul>
            </div>

        </div>
    </header>


    <!-- ===== Main Content ===== -->
    <main class="flex-1">
        @yield('content')
    </main>


    <!-- ===== Footer ===== -->
    <footer class="bg-navy text-white py-4">
        <div
            class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8
                    flex flex-col md:flex-row items-center justify-between gap-6">

            <!-- Logo + Copyright -->
            <div class="flex flex-col sm:flex-row items-center gap-3 text-center sm:text-left">
                <div class="w-9 h-9 bg-gray-300 rounded-md shrink-0"></div>

                <!-- Divider only on bigger screens -->
                <div class="hidden sm:block h-8 w-px bg-white/30"></div>

                <p class="text-xs sm:text-sm text-white/70">
                    © {{ date('Y') }} Global Stars International School.
                    All rights reserved.
                </p>
            </div>

            <!-- Social links -->
            <div class="flex items-center gap-3">
                @foreach ($socials as $social)
                    <a href="{{ $social['url'] }}" aria-label="{{ $social['label'] }}"
                        class="w-9 h-9 rounded-full bg-white/10 flex items-center justify-center
                               text-white hover:text-white transition-colors">
                        <x-icon :name="$social['icon']" class="w-5 h-5 text-current" />
                    </a>
                @endforeach
            </div>

        </div>
    </footer>

    @yield('scripts')

</body>

</html>
