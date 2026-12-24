@props(['jobVacancy'])

<article class="job-vacancy-card gsis-card-shadow">
    <div class="job-vacancy-card-body">
        <p class="job-vacancy-card-date">
            <i class="fa-regular fa-calendar" aria-hidden="true"></i>
            <time datetime="{{ $jobVacancy->published_at?->toDateString() }}">
                {{ $jobVacancy->published_at?->format('M j, Y') }}
            </time>
        </p>

        <h2 class="job-vacancy-card-title">{{ $jobVacancy->title }}</h2>

        <p class="job-vacancy-card-description">{{ $jobVacancy->description }}</p>

        @isset($actions)
            <div class="job-vacancy-card-actions">
                {{ $actions }}
            </div>
        @endisset
    </div>
</article>
