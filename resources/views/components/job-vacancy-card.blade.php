@props(['jobVacancy', 'showUpdater' => false])

<article class="job-vacancy-card gsis-card-shadow">
    <div class="job-vacancy-card-body">
        <div class="job-vacancy-card-top">
            <p class="job-vacancy-card-date">
                <i class="fa-regular fa-calendar" aria-hidden="true"></i>
                <time datetime="{{ $jobVacancy->published_at?->toDateString() }}">
                    {{ $jobVacancy->published_at?->format('F j, Y') }}
                </time>
            </p>

            @isset($topActions)
                <div class="job-vacancy-card-top-actions">
                    {{ $topActions }}
                </div>
            @endisset
        </div>

        <div class="job-vacancy-card-main">
            <h2 class="job-vacancy-card-title" title="{{ $jobVacancy->title }}">
                {{ $jobVacancy->title }}
            </h2>

            @php
                $plainDescription = $jobVacancy->plainDescription();
                $descriptionPreview = $jobVacancy->descriptionExcerpt(2);
            @endphp

            <p class="job-vacancy-card-description" title="{{ $plainDescription }}">
                {{ $descriptionPreview }}
            </p>
        </div>

        <div class="job-vacancy-card-bottom">
            <div class="job-vacancy-card-meta">
                <p class="job-vacancy-card-meta-line">
                    <i class="fa-solid fa-user" aria-hidden="true"></i>
                    <span>Posted by {{ $jobVacancy->creator?->name ?? 'Unknown' }}</span>
                </p>

                @if ($showUpdater)
                    <p class="job-vacancy-card-meta-line job-vacancy-card-meta-line--updated">
                        <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                        <span>
                            Last updated by {{ $jobVacancy->updater?->name ?? 'Unknown' }}
                            @if ($jobVacancy->updated_at)
                                &middot; {{ $jobVacancy->updated_at->diffForHumans() }}
                            @endif
                        </span>
                    </p>
                @endif
            </div>

            @isset($actions)
                <div class="job-vacancy-card-actions">
                    {{ $actions }}
                </div>
            @endisset
        </div>
    </div>
</article>
