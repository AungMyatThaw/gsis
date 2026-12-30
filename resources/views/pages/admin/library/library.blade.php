@extends('layouts.app')

@section('title', 'Admin Library')

@section('styles')
    <link href="{{ asset('css/library.css') }}" rel="stylesheet">
    <style>
        .library-tabs {
            display: flex;
            gap: 0.75rem;
            flex-wrap: wrap;
            margin: 0 auto 1.5rem;
        }

        .library-tab {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 0.75rem;
            border-radius: 0.65rem;
            border: 1px solid var(--gsis-border);
            background: #fff;
            color: var(--gsis-text);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.92rem;
        }

        .library-tab.is-active {
            background: var(--gsis-primary);
            color: #fff;
            border-color: var(--gsis-primary);
        }

        .library-admin-grid {
            display: grid;
            gap: 1.5rem;
        }

        .library-panel {
            background: var(--gsis-surface);
            border: 1px solid var(--gsis-border);
            border-radius: 1rem;
            padding: 1.5rem;
            box-shadow: 0 10px 24px rgba(17, 24, 39, 0.06);
        }

        .library-panel-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 1rem;
            flex-wrap: wrap;
        }

        .library-panel-title {
            font-family: var(--font-serif);
            font-size: 1.35rem;
            font-weight: 700;
            color: var(--gsis-primary);
            margin: 0;
        }

        .library-panel-sub {
            margin: 0.3rem 0 0;
            color: var(--gsis-text-muted);
            font-size: 0.9rem;
        }

        .library-alert {
            margin-bottom: 1.5rem;
            padding: 1rem 1.25rem;
            border-radius: 0.85rem;
            border: 1px solid #BBF7D0;
            background: #F0FDF4;
            color: #166534;
            font-weight: 600;
        }
    </style>
@endsection

@section('content')
    <main class="gsis-library-page gsis-bg-gradient">
        <div class="library-container">
            <header class="library-header">
                <x-breadcrumb class="library-breadcrumb" :items="[['label' => 'Information'], ['label' => 'Admin Library']]" />
                <h1 class="library-title">Library Management</h1>
                <p class="library-subtitle">Manage Free Resources and Advanced library folders separately.</p>
            </header>

            <div class="library-admin-toolbar"
                style="display:flex; align-items:center; justify-content:space-between; gap:1rem; flex-wrap:wrap; margin-bottom:1.5rem;">
                <div style="display:flex; gap:0.75rem; flex-wrap:wrap;">
                    <a href="{{ route('admin.library.index', ['type' => 'free']) }}"
                        class="library-tab {{ ($activeType ?? 'advanced') === 'free' ? 'is-active' : '' }}"
                        style="text-decoration:none;">
                        <i class="ti ti-book" aria-hidden="true"></i><span>Free Resources</span>
                    </a>
                    <a href="{{ route('admin.library.index', ['type' => 'advanced']) }}"
                        class="library-tab {{ ($activeType ?? 'advanced') === 'advanced' ? 'is-active' : '' }}"
                        style="text-decoration:none;">
                        <i class="ti ti-lock" aria-hidden="true"></i><span>Advanced</span>
                    </a>
                </div>
                <a href="{{ route('admin.library.folders.create', ['type' => $activeType ?? 'advanced']) }}"
                    class="library-create-submit"
                    style="text-decoration:none; display:inline-flex; align-items:center; gap:0.5rem;">
                    <i class="ti ti-plus" aria-hidden="true"></i>
                    <span>Add Folder</span>
                </a>
            </div>

            @if ($errors->libraryFolderDelete->any())
                <div class="library-alert" style="border-color:#FECACA; background:#FEF2F2; color:#B91C1C;">
                    {{ $errors->libraryFolderDelete->first() }}
                </div>
            @endif

            @include('components.admin.library.folders-table')
        </div>
        @include('components.admin.library.delete-folder-modal')
    </main>
@endsection

@section('scripts')
    <script src="{{ asset('js/admin/library-table.js') }}" defer></script>
    <script src="{{ asset('js/admin/library-folder-modal.js') }}" defer></script>
@endsection
