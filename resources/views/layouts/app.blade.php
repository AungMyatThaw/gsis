<!DOCTYPE html>
<html lang="en" data-theme="mytheme">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') | GSIS</title>

    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('css/home.css') }}" rel="stylesheet">
    <link href="{{ asset('css/alert.css') }}" rel="stylesheet">
    <link href="{{ asset('css/nav&footer.css') }}" rel="stylesheet">
    <link href="{{ asset('css/loader.css') }}" rel="stylesheet">
    <link href="{{ asset('css/pagination.css') }}" rel="stylesheet">
    <link rel="icon" type="image/jpeg" href="{{ asset('images/home/gsisLogo.jpeg') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">


    {{-- {-- Tom Select CSS --} --}}
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.4.0/dist/css/tom-select.min.css" rel="stylesheet">

    @yield('styles')
</head>
@php
    $isAdminUser = auth()->check() && in_array(auth()->user()->role, ['super_admin', 'page_admin'], true);
    $homeUrl = $isAdminUser ? route('admin.home.index') : route('home');

    // Menu data: edit here, and both desktop and mobile menus update.
    $menu = [
        [
            'label' => 'Home',
            'url' => $homeUrl,
            'active' => request()->routeIs('home', 'admin.home.index'),
        ],
        [
            'label' => 'About Us',
            'url' => route('about'),
            'active' => request()->routeIs('about'),
        ],
        [
            'label' => 'Receptions',
            'children' => [
                ['label' => 'Overview', 'url' => route('programs.overview', 'receptions')],
                ['label' => 'Curriculum', 'url' => route('programs.curriculum', 'receptions')],
                ['label' => 'Principal Message', 'url' => route('programs.principal-message', 'receptions')],
            ],
        ],
        [
            'label' => 'Primary',
            'children' => [
                ['label' => 'Overview', 'url' => route('programs.overview', 'primary')],
                ['label' => 'Curriculum', 'url' => route('programs.curriculum', 'primary')],
                ['label' => 'Principal Message', 'url' => route('programs.principal-message', 'primary')],
            ],
        ],
        [
            'label' => 'Secondary',
            'children' => [
                ['label' => 'Overview', 'url' => route('programs.overview', 'secondary')],
                ['label' => 'Curriculum', 'url' => route('programs.curriculum', 'secondary')],
                ['label' => 'Principal Message', 'url' => route('programs.principal-message', 'secondary')],
            ],
        ],
        [
            'label' => 'Gallery',
            'url' => $isAdminUser ? route('admin.gallery.index') : route('gallery'),
            'active' => request()->routeIs('gallery', 'gallery.show', 'admin.gallery.*'),
        ],
        [
            'label' => 'Information',
            'children' => [
                ['label' => 'Contact Us', 'url' => route('contact'), 'active' => request()->routeIs('contact')],
                ['label' => 'Registration Form', 'url' => route('register'), 'active' => request()->routeIs('register')],
                ['label' => 'News', 'url' => $isAdminUser ? route('admin.news.index') : route('news'), 'active' => request()->routeIs('news', 'news.details', 'admin.news.*')],
                ['label' => 'Academic Calendar', 'url' => $isAdminUser ? route('admin.calendar') : route('calendar.filter'), 'active' => request()->routeIs('calendar.*', 'admin.calendar*')],
                ['label' => 'Library', 'url' => $isAdminUser ? route('admin.library.index') : route('library.index'), 'active' => request()->routeIs('library.*', 'admin.library.*')],
                ['label' => 'FAQ', 'url' => $isAdminUser ? route('admin.faqs.index') : route('faqs'), 'active' => request()->routeIs('faqs', 'admin.faqs.*')],
                ['label' => 'Job Vacancies', 'url' => $isAdminUser ? route('admin.job-vacancies.index') : route('job-vacancies'), 'active' => request()->routeIs('job-vacancies*', 'admin.job-vacancies.*')],
            ],
        ],
    ];

    $menu = array_map(function (array $item): array {
        if (isset($item['children'])) {
            $item['children'] = array_map(function (array $child): array {
                $child['active'] = $child['active'] ?? (url()->current() === $child['url']);
                return $child;
            }, $item['children']);

            $item['active'] = collect($item['children'])->contains(fn (array $child): bool => $child['active']);
        } else {
            $item['active'] = $item['active'] ?? (url()->current() === $item['url']);
        }

        return $item;
    }, $menu);

    // Social icons: Tabler & Font Awesome classes
    $socials = [
        [
            'icon' => 'fa-brands fa-facebook',
            'label' => 'Facebook',
            'url' => 'https://www.facebook.com/globalstarsinternationalschool',
        ],
        // ['icon' => 'fa-brands fa-viber', 'label' => 'Viber', 'url' => '#'],
        ['icon' => 'fa-brands fa-tiktok', 'label' => 'TikTok', 'url' => 'https://www.tiktok.com/@gsis_pearson?_r=1'],
        // ['icon' => 'fa-brands fa-telegram', 'label' => 'Telegram', 'url' => '#'],
    ];
@endphp

<body class="min-h-screen flex flex-col font-sans">

    <x-loader />
    <x-loading-modal
        id="globalLoadingModal"
        title="Please wait"
        text="Please wait while your request is being processed."
    />
    <x-alert />

    <!-- ===== Header & Navbar ===== -->
    <header class="sticky top-0 z-50 bg-navy text-white shadow-md">
        <div class="navbar max-w-7xl mx-auto min-h-16 px-4 sm:px-6 lg:px-8">

            <!-- Logo + School name -->
            <div class="flex-1 min-w-0">
                <a href="{{ $homeUrl }}" class="flex items-center gap-3">
                    <img src="{{ asset('images/home/gsisLogo.jpeg') }}" alt="GSIS Logo"
                        class="w-9 h-9 rounded-md object-cover shrink-0">

                    <!-- Short name on phones, full name on bigger screens -->
                    <span class="text-lg font-semibold sm:hidden">GSIS</span>
                    <span class="hidden sm:inline text-lg lg:text-xl font-semibold truncate">
                        Global Stars International School
                    </span>
                </a>
            </div>

            <!-- Desktop menu (shows from lg screens and up) -->
            <div class="hidden lg:flex flex-none">
                <ul id="desktop-menu" class="menu menu-horizontal px-1 gap-1">
                    @foreach ($menu as $item)
                        @if (isset($item['children']))
                            <li>
                                <details>
                                    <summary class="{{ $item['active'] ? 'is-active' : '' }}">{{ $item['label'] }}</summary>
                                    <ul class="bg-base-100 text-base-content rounded-box p-2 w-44 shadow-lg">
                                        @foreach ($item['children'] as $child)
                                            <li>
                                                <a href="{{ $child['url'] }}" class="{{ $child['active'] ? 'is-active' : '' }}" @if ($child['active']) aria-current="page" @endif>
                                                    {{ $child['label'] }}
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </details>
                            </li>
                        @else
                            <li>
                                <a href="{{ $item['url'] }}" class="{{ $item['active'] ? 'is-active' : '' }}" @if ($item['active']) aria-current="page" @endif>
                                    {{ $item['label'] }}
                                </a>
                            </li>
                        @endif
                    @endforeach
                </ul>
            </div>

            <!-- Mobile menu (hidden from lg screens and up) -->
            <div class="lg:hidden flex-none">
                <button
                    type="button"
                    id="mobileMenuToggle"
                    class="mobile-menu-toggle"
                    aria-label="Open menu"
                    aria-expanded="false"
                    aria-controls="mobile-menu"
                >
                    <span class="mobile-menu-toggle__line"></span>
                    <span class="mobile-menu-toggle__line"></span>
                    <span class="mobile-menu-toggle__line"></span>
                </button>
            </div>

        </div>

        <nav id="mobile-menu" class="mobile-menu-drawer lg:hidden" aria-label="Mobile Navigation" aria-hidden="true">
            <ul class="menu mobile-menu-list">
                @foreach ($menu as $item)
                    @if (isset($item['children']))
                        <li>
                            <details @if ($item['active']) open @endif>
                                <summary class="{{ $item['active'] ? 'is-active' : '' }}">{{ $item['label'] }}</summary>
                                <ul>
                                    @foreach ($item['children'] as $child)
                                        <li>
                                            <a href="{{ $child['url'] }}" class="{{ $child['active'] ? 'is-active' : '' }}" @if ($child['active']) aria-current="page" @endif>
                                                {{ $child['label'] }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </details>
                        </li>
                    @else
                        <li>
                            <a href="{{ $item['url'] }}" class="{{ $item['active'] ? 'is-active' : '' }}" @if ($item['active']) aria-current="page" @endif>
                                {{ $item['label'] }}
                            </a>
                        </li>
                    @endif
                @endforeach
            </ul>
        </nav>
    </header>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const toggleBtn = document.getElementById('mobileMenuToggle');
            const drawer = document.getElementById('mobile-menu');
            if (!toggleBtn || !drawer) return;

            function setMobileMenuOpen(open) {
                toggleBtn.classList.toggle('is-open', open);
                drawer.classList.toggle('is-open', open);
                document.body.classList.toggle('mobile-menu-open', open);
                toggleBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
                toggleBtn.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
                drawer.setAttribute('aria-hidden', open ? 'false' : 'true');
            }

            toggleBtn.addEventListener('click', function () {
                setMobileMenuOpen(!drawer.classList.contains('is-open'));
            });

            drawer.querySelectorAll('a[href]').forEach(function (link) {
                link.addEventListener('click', function () {
                    setMobileMenuOpen(false);
                });
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape' && drawer.classList.contains('is-open')) {
                    setMobileMenuOpen(false);
                }
            });

            window.addEventListener('resize', function () {
                if (window.innerWidth >= 1024 && drawer.classList.contains('is-open')) {
                    setMobileMenuOpen(false);
                }
            });
        });
    </script>


    <!-- ===== Main Content ===== -->
    <main class="flex-1 flex flex-col">
        @yield('content')
    </main>


    <!-- ===== Footer ===== -->
    <footer class="bg-navy text-white">
        <div
            class="footer-inner max-w-7xl mx-auto px-4 sm:px-6 lg:px-8
                    flex flex-col md:flex-row items-center justify-between gap-4">

            <!-- Copyright -->
            <div class="flex items-center justify-center md:justify-start">
                <p class="text-xs sm:text-sm text-white/70 text-center md:text-left">
                    © {{ date('Y') }} Global Stars International School.
                    All rights reserved.
                </p>
                <a
                    href="{{ route('admin.login') }}"
                    class="footer-admin-link"
                    aria-label="Admin Login"
                >
                    <i class="ti ti-lock-cog" aria-hidden="true"></i>
                </a>
            </div>

            <!-- Social links -->
            <div class="flex items-center gap-3">
                @foreach ($socials as $social)
                    <a href="{{ $social['url'] }}" aria-label="{{ $social['label'] }}"
                        class="w-9 h-9 rounded-full bg-white flex items-center justify-center
                                   text-[var(--gsis-primary)] hover:text-white transition-colors"
                        target="_blank">
                        <i class="{{ $social['icon'] }}" aria-hidden="true"></i>

                    </a>
                @endforeach
            </div>

        </div>
    </footer>

    <x-admin-fab />


    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.4.0/dist/js/tom-select.complete.min.js"></script>
    <script src="{{ asset('js/alert.js') }}" defer></script>
    <script src="{{ asset('js/nav.js') }}" defer></script>
    <script src="{{ asset('js/loader.js') }}" defer></script>
    @if (request()->routeIs('admin.*'))
        <script src="{{ asset('js/admin/loading.js') }}" defer></script>
    @endif
    @yield('scripts')

</body>

</html>
