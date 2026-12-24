@extends('layouts.app')

@section('title', $jobVacancy->title)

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

    <main class="gsis-job-vacancies-page gsis-bg-gradient">
        <div class="job-vacancies-container">

            <header class="job-vacancies-header job-vacancy-details-header">
                <x-breadcrumb class="job-vacancies-breadcrumb" :items="[
                    ['label' => 'Home', 'url' => $homeUrl],
                    ['label' => 'Information'],
                    ['label' => 'Job Vacancies', 'url' => route('job-vacancies')],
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

                @if ($jobVacancy->updated_at && $jobVacancy->created_at && $jobVacancy->updated_at->gt($jobVacancy->created_at))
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

                <div class="job-vacancy-details-actions">
                    <a href="{{ route('job-vacancies') }}" class="job-vacancy-btn-back">
                        <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
                        <span>Back to Job Vacancies</span>
                    </a>
                </div>
            </article>

        </div>
    </main>
@endsection
