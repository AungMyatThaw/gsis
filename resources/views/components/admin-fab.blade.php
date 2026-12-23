@if (auth()->check() && in_array(auth()->user()->role, ['super_admin', 'page_admin'], true))
@php
$isOnDashboard = request()->routeIs(
    'admin.super-admins.*',
    'admin.page-admins.*',
    'admin.students.*',
    'admin.classes.*',
    'admin.academic-years.*'
);
$dashboardRoute = auth()->user()->role === 'super_admin'
    ? route('admin.super-admins.index')
    : route('admin.students.index');
@endphp
<div id="gsisAdminFab" class="gsis-admin-fab" aria-label="Admin quick actions">
    <div id="gsisAdminFabList" class="gsis-admin-fab__list" aria-hidden="true">
        @if ($isOnDashboard)
        <div class="gsis-admin-fab__item">
            <span class="gsis-admin-fab__label">Client View</span>
            <a href="{{ route('admin.home.index') }}" class="gsis-admin-fab__btn" aria-label="Client View">
                <i class="ti ti-world" aria-hidden="true"></i>
            </a>
        </div>
        @else
        <div class="gsis-admin-fab__item">
            <span class="gsis-admin-fab__label">Dashboard</span>
            <a href="{{ $dashboardRoute }}" class="gsis-admin-fab__btn" aria-label="Dashboard">
                <i class="ti ti-menu-2" aria-hidden="true"></i>
            </a>
        </div>
        @endif

        <div class="gsis-admin-fab__item">
            <span class="gsis-admin-fab__label">Logout</span>
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="gsis-admin-fab__btn gsis-admin-fab__btn--danger" aria-label="Logout">
                    <i class="ti ti-logout" aria-hidden="true"></i>
                </button>
            </form>
        </div>
    </div>

    <div class="gsis-admin-fab__item">
        <span id="gsisAdminFabCloseLabel" class="gsis-admin-fab__label" style="display: none;">Close</span>
        <button
            type="button"
            id="gsisAdminFabToggle"
            class="gsis-admin-fab__main"
            aria-expanded="false"
            aria-controls="gsisAdminFabList"
            aria-label="Open admin menu">
            <i class="ti ti-user gsis-admin-fab__icon-user" aria-hidden="true"></i>
            <i class="ti ti-x gsis-admin-fab__icon-close" aria-hidden="true"></i>
        </button>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const fab = document.getElementById('gsisAdminFab');
        const toggleBtn = document.getElementById('gsisAdminFabToggle');
        const list = document.getElementById('gsisAdminFabList');
        const closeLabel = document.getElementById('gsisAdminFabCloseLabel');

        if (!fab || !toggleBtn || !list) {
            return;
        }

        function setOpen(open) {
            fab.classList.toggle('is-open', open);
            toggleBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
            toggleBtn.setAttribute('aria-label', open ? 'Close admin menu' : 'Open admin menu');
            list.setAttribute('aria-hidden', open ? 'false' : 'true');

            if (closeLabel) {
                closeLabel.style.display = open ? 'inline-block' : 'none';
            }
        }

        toggleBtn.addEventListener('click', function(event) {
            event.stopPropagation();
            setOpen(!fab.classList.contains('is-open'));
        });

        document.addEventListener('click', function(event) {
            if (!fab.contains(event.target)) {
                setOpen(false);
            }
        });

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                setOpen(false);
            }
        });
    });
</script>
@endif