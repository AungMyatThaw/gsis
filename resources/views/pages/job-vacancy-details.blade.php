@extends('layouts.app')

@section('title', $jobVacancy->title)

@section('styles')
    <link href="{{ asset('css/job-vacancies.css') }}" rel="stylesheet">
@endsection

@section('content')
    @php
        $isAdmin = auth()->check() && in_array(auth()->user()->role, ['super_admin', 'page_admin'], true);
        $homeUrl = $isAdmin ? route('admin.home.index') : route('home');
        $listUrl = $isAdmin ? route('admin.job-vacancies.index') : route('job-vacancies');
    @endphp

    <main class="gsis-job-vacancies-page gsis-bg-gradient">
        <div class="job-vacancies-container">

            <a href="{{ $listUrl }}" class="job-vacancy-back-link">
                <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
                <span>Back to Job Vacancies</span>
            </a>

            <header class="job-vacancies-header job-vacancy-details-header">
                <x-breadcrumb class="job-vacancies-breadcrumb" :items="[
                    ['label' => 'Home', 'url' => $homeUrl],
                    ['label' => 'Information'],
                    ['label' => 'Job Vacancies', 'url' => $listUrl],
                    ['label' => \Illuminate\Support\Str::limit($jobVacancy->title, 45)],
                ]" />

                <h1 class="job-vacancies-title">{{ $jobVacancy->title }}</h1>

                <p class="job-vacancy-meta">
                    <span>
                        Posted by <strong>{{ $jobVacancy->creator?->name ?? 'Unknown' }}</strong>
                    </span>
                    <span aria-hidden="true">&middot;</span>
                    <time datetime="{{ $jobVacancy->published_at?->toDateString() }}">
                        {{ $jobVacancy->published_at?->format('M j, Y') }}
                        ({{ $jobVacancy->publishedForHumans() }})
                    </time>
                </p>

                @if (
                    $isAdmin &&
                        $jobVacancy->updated_at &&
                        $jobVacancy->created_at &&
                        $jobVacancy->updated_at->gt($jobVacancy->created_at))
                    <p class="job-vacancy-meta job-vacancy-meta--updated">
                        <span>
                            Last updated by
                            <strong>{{ $jobVacancy->updater?->name ?? ($jobVacancy->creator?->name ?? 'Unknown') }}</strong>
                        </span>
                        <span aria-hidden="true">&middot;</span>
                        <time datetime="{{ $jobVacancy->updated_at->toIso8601String() }}">
                            {{ $jobVacancy->updated_at->diffForHumans() }}
                        </time>
                    </p>
                @endif
            </header>

            <article class="job-vacancy-details-card gsis-card-shadow">
                <div class="job-vacancy-details-body">
                    {!! nl2br(e($jobVacancy->description)) !!}
                </div>
            </article>

        </div>
    </main>
@endsection
