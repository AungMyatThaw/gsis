@extends('layouts.app')

@section('title', 'Job Vacancies')

@section('styles')
    <link href="{{ asset('css/job-vacancies.css') }}" rel="stylesheet">
@endsection

@section('content')
    @php
        $homeUrl =
            auth()->check() && in_array(auth()->user()->role, ['super_admin', 'page_admin'], true)
                ? route('admin.home.index')
                : route('home');
    @endphp

    <section class="gsis-job-vacancies-page gsis-bg-gradient">
        <div class="job-vacancies-container">

            <header class="job-vacancies-header">
                <x-breadcrumb class="job-vacancies-breadcrumb" :items="[
                    ['label' => 'Home', 'url' => $homeUrl],
                    ['label' => 'Information'],
                    ['label' => 'Job Vacancies'],
                ]" />

                <h1 class="job-vacancies-title">Job Vacancies</h1>

                <p class="job-vacancies-subtitle">
                    Explore current job opportunities and join our school community.
                </p>
            </header>

            <div class="job-vacancies-grid">
                @forelse ($jobVacancies as $jobVacancy)
                    <x-job-vacancy-card :jobVacancy="$jobVacancy">
                        <x-slot:actions>
                            <a href="{{ route('job-vacancies.show', $jobVacancy) }}" class="job-vacancy-btn-details">
                                <span>View Details</span>
                                <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                            </a>
                        </x-slot:actions>
                    </x-job-vacancy-card>
                @empty
                    <p class="job-vacancies-empty">
                        No job vacancies available right now. Please check back soon.
                    </p>
                @endforelse
            </div>

            <x-pagination :paginator="$jobVacancies" simple />

        </div>
    </section>
@endsection
