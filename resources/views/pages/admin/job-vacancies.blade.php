@extends('layouts.app')

@section('title', 'Manage Job Vacancies')

@section('styles')
    <link href="{{ asset('css/admin/admin-dashboard.css') }}" rel="stylesheet">
    <link href="{{ asset('css/admin/modal.css') }}" rel="stylesheet">
    <link href="{{ asset('css/job-vacancies.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
@endsection

@section('content')
    <section class="gsis-job-vacancies-page gsis-bg-gradient">
        <div class="job-vacancies-container">

            <div class="job-vacancies-top">
                <header class="job-vacancies-header">
                    <x-breadcrumb class="job-vacancies-breadcrumb" :items="[
                        ['label' => 'Home', 'url' => route('admin.home.index')],
                        ['label' => 'Information'],
                        ['label' => 'Job Vacancies'],
                    ]" />

                    <h1 class="job-vacancies-title">Manage Job Vacancies</h1>

                    <p class="job-vacancies-subtitle">
                        Add, edit or delete the job posts shown on the Job Vacancies page.
                    </p>
                </header>

                <button type="button" class="btn-job-vacancy-add" data-modal-open="job-vacancy-add-modal">
                    <i class="fa-solid fa-plus" aria-hidden="true"></i>
                    <span>Add New Job Post</span>
                </button>
            </div>

            <div class="job-vacancies-grid">
                @forelse ($jobVacancies as $jobVacancy)
                    <x-job-vacancy-card :jobVacancy="$jobVacancy" :showUpdater="true">
                        <x-slot:actions>
                            <div class="job-vacancy-card-admin-actions">
                                <x-admin.icon-btn variant="edit" modal="job-vacancy-edit-modal" :action="route('admin.job-vacancies.update', $jobVacancy)"
                                    :fill="[
                                        'job_vacancy_id' => $jobVacancy->id,
                                        'title' => $jobVacancy->title,
                                        'published_at' => $jobVacancy->published_at?->toDateString(),
                                        'description' => $jobVacancy->descriptionForEditor(),
                                    ]" />

                                <x-admin.icon-btn variant="delete" modal="job-vacancy-delete-modal" :action="route('admin.job-vacancies.destroy', $jobVacancy)"
                                    :text="$jobVacancy->title" />
                            </div>

                            <a href="{{ route('job-vacancies.show', $jobVacancy) }}" class="job-vacancy-btn-details">
                                <span>View Details</span>
                                <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                            </a>
                        </x-slot:actions>
                    </x-job-vacancy-card>
                @empty
                    <p class="job-vacancies-empty">
                        No job vacancies yet. Click "Add New Job Post" to create one.
                    </p>
                @endforelse
            </div>

            <x-pagination :paginator="$jobVacancies" simple />

        </div>
    </section>

    <x-admin.job-vacancy.modal />
    <x-admin.confirm-delete-modal id="job-vacancy-delete-modal" title="Delete Job Post" />
@endsection

@section('scripts')
    <script src="{{ asset('js/admin/modal.js') }}" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js" defer></script>
    <script src="{{ asset('js/admin/job-description-editor.js') }}" defer></script>
@endsection
