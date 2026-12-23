@php
    // TODO: when login is ready, use the real role: auth()->user()->role
    // $role = auth()->user()?->role ?? 'super_admin';

    $tabs = [
        [
            'label' => 'Super Admin',
            'icon' => 'fa-user-shield',
            'route' => 'admin.super-admins.index',
            'active' => ['admin.super-admins.*'],
            'roles' => ['super_admin'],
        ],
        [
            'label' => 'Page Admin',
            'icon' => 'fa-user-gear',
            'route' => 'admin.page-admins.index',
            'active' => ['admin.page-admins.*'],
            'roles' => ['super_admin'],
        ],
        [
            'label' => 'Students',
            'icon' => 'fa-user-graduate',
            'route' => 'admin.students.index',
            'active' => ['admin.students.*'],
            'roles' => ['super_admin', 'page_admin'],
        ],
        [
            'label' => 'Academic Years',
            'icon' => 'fa-school',
            'route' => 'admin.classes.index',
            'active' => ['admin.classes.*', 'admin.academic-years.*'],
            'roles' => ['super_admin', 'page_admin'],
        ],
    ];
@endphp

<nav class="dash-tabs" aria-label="Dashboard sections">
    @foreach ($tabs as $tab)
        {{-- Skip tabs this role cannot see, and pages that are not built yet --}}
        @continue(!in_array($role, $tab['roles']) || !Route::has($tab['route']))

        @php $isActive = request()->routeIs(...$tab['active']); @endphp

        <a href="{{ route($tab['route']) }}" class="dash-tab {{ $isActive ? 'is-active' : '' }}"
            @if ($isActive) aria-current="page" @endif>
            <i class="fa-solid {{ $tab['icon'] }}" aria-hidden="true"></i>
            <span>{{ $tab['label'] }}</span>
        </a>
    @endforeach
</nav>
