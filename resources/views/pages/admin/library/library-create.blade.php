@extends('layouts.app')

@section('title', 'Create Library Folder')

@section('styles')
    <link href="{{ asset('css/admin/admin-dashboard.css') }}" rel="stylesheet">
    <link href="{{ asset('css/library.css') }}" rel="stylesheet">
    <style>
        .library-panel {
            background: var(--gsis-surface);
            border: 1px solid var(--gsis-border);
            border-radius: 1rem;
            padding: 1.5rem;
            box-shadow: 0 10px 24px rgba(17, 24, 39, 0.06);
            max-width: 720px;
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

        .library-type-options {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.85rem;
        }

        .library-type-option {
            display: flex;
            gap: 0.75rem;
            align-items: flex-start;
            padding: 0.9rem 1rem;
            border: 1px solid var(--gsis-border);
            border-radius: 0.85rem;
            background: #fff;
            cursor: pointer;
        }

        .library-type-option input {
            margin-top: 0.2rem;
            accent-color: var(--gsis-primary);
        }

        .library-type-option strong {
            display: block;
            color: var(--gsis-text);
            font-size: 0.92rem;
        }

        .library-type-option span {
            display: block;
            color: var(--gsis-text-muted);
            font-size: 0.8rem;
            margin-top: 0.2rem;
        }

        @media (max-width: 640px) {
            .library-type-options {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endsection

@section('content')
    <main class="gsis-library-page gsis-bg-gradient flex items-center justify-center">
        <div class="library-container">
            <header class="library-header">
                <x-breadcrumb class="library-breadcrumb" :items="[
                    ['label' => 'Information'],
                    [
                        'label' => 'Admin Library',
                        'url' => route('admin.library.index', ['type' => request('type', 'advanced')]),
                    ],
                    ['label' => 'Create Folder'],
                ]" />
                <h1 class="library-title">Create Library Folder</h1>
                <p class="library-subtitle">Choose folder type and name. Free resources are public; Advanced requires student
                    login.</p>
            </header>

            <section class="library-panel">
                <div style="margin-bottom:1.25rem;">
                    <h2 class="library-panel-title">Folder Details</h2>
                    <p class="library-panel-sub">Choose a clear folder name for students and admins.</p>
                </div>

                <form id="createLibraryFolderForm" action="{{ route('admin.library.folders.store') }}" method="POST">
                    @csrf
                    <div class="library-form-field">
                        <label>Folder Type</label>
                        <div class="library-type-options pb-3">
                            <label class="library-type-option">
                                <input type="radio" name="access_type" value="free"
                                    {{ old('access_type', request('type')) === 'free' ? 'checked' : '' }} required>
                                <div>
                                    <strong>Free Resources</strong>
                                    <span>Public. No student login required.</span>
                                </div>
                            </label>
                            <label class="library-type-option">
                                <input type="radio" name="access_type" value="advanced"
                                    {{ old('access_type', request('type', 'advanced')) === 'advanced' ? 'checked' : '' }}
                                    required>
                                <div>
                                    <strong>Advanced</strong>
                                    <span>Requires student login. Shows assigned folders only.</span>
                                </div>
                            </label>
                        </div>
                        @error('access_type', 'libraryFolder')
                            <p class="library-form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="library-form-field">
                        <label for="folder_name">Folder Name</label>
                        <input type="text" id="folder_name" name="folder_name" value="{{ old('folder_name') }}"
                            maxlength="250" placeholder="e.g. Grade 5 Reading" required>
                        @error('folder_name', 'libraryFolder')
                            <p class="library-form-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="library-form-actions" style="justify-content:flex-start;">
                        <a href="{{ route('admin.library.index', ['type' => request('type', 'advanced')]) }}"
                            class="library-action-btn" style="text-decoration:none;">Cancel</a>
                        <button type="submit" class="library-create-submit" id="createLibraryFolderSubmit">Create
                            Folder</button>
                    </div>
                </form>
            </section>
        </div>
    </main>
@endsection
