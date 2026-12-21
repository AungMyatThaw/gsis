@extends('layouts.app')

@section('title', 'Home')

@section('styles')
    @if ($canManageCarousel)
        <link href="{{ asset('css/admin/modal.css') }}" rel="stylesheet">
    @endif
@endsection

@section('content')
    <main class="gsis-home">

        {{-- 1. Combined Welcome & Hero Carousel Section (2-Column Layout) --}}
        <section class="hero-welcome-section" aria-label="Welcome and Campus Highlights">
            <div class="hero-welcome-container">
                <div class="hero-welcome-grid">

                    {{-- Left Column: Badge, Heading, Text, Buttons --}}
                    <div class="hero-welcome-left">
                        <div class="hero-badge">
                            <span>Global Stars International School</span>
                        </div>

                        <h1 class="hero-welcome-title">
                            Welcome to<br>GSIS Community
                        </h1>

                        <p class="hero-welcome-text">
                            Welcome to Global Stars International School's website! We are delighted to welcome you
                            to our school community. Whether you are a parent exploring educational opportunities
                            for your child, a current member of our school family, or simply interested in learning
                            more about our international programmes, we are proud to share our academic vision,
                            dedicated faculty, and nurturing learning environment with you.
                        </p>

                        <div class="hero-actions">
                            <a href="{{ route('about') }}" class="hero-cta-pill">
                                <span>Show More</span>
                                <span class="hero-cta-chevrons" aria-hidden="true">
                                    <i class="ti ti-chevron-right hero-chevron-first"></i>
                                    <i class="ti ti-chevron-right hero-chevron-extra"></i>
                                    <i class="ti ti-chevron-right hero-chevron-extra"></i>
                                </span>
                            </a>
                        </div>
                    </div>

                    {{-- Right Column: Hero Carousel (editable on /admin/home) --}}
                    <div class="hero-welcome-right">
                        @if ($carouselPhotos->isNotEmpty() || $canManageCarousel)
                            <div class="hero-slider" id="gsisHeroSlider">
                                <div class="hero-slider-stage">
                                    @foreach ($carouselPhotos as $photo)
                                        <div class="hero-slide {{ $loop->first ? 'is-active' : '' }}">
                                            <img src="{{ asset($photo->image_path) }}"
                                                alt="Global Stars International School campus highlight {{ $loop->iteration }}">

                                            @if ($canManageCarousel)
                                                <div class="hero-slide-admin">
                                                    <button type="button" class="hero-admin-btn" title="Edit photo"
                                                        aria-label="Edit carousel photo" data-modal-open="carousel-edit-modal"
                                                        data-action="{{ route('admin.home-carousel.update', $photo) }}"
                                                        data-fill="{{ json_encode(['photo_id' => $photo->id]) }}">
                                                        <i class="fa-solid fa-pencil" aria-hidden="true"></i>
                                                    </button>

                                                    <button type="button"
                                                        class="hero-admin-btn hero-admin-btn--danger" title="Delete photo"
                                                        aria-label="Delete carousel photo"
                                                        data-modal-open="carousel-delete-modal"
                                                        data-action="{{ route('admin.home-carousel.destroy', $photo) }}"
                                                        data-text="carousel photo #{{ $photo->id }}">
                                                        <i class="fa-solid fa-trash-can" aria-hidden="true"></i>
                                                    </button>
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>

                                @if ($canManageCarousel)
                                    @if ($carouselPhotos->isEmpty())
                                        <p class="hero-empty-text">
                                            No carousel photos yet. Click the plus button to add one.
                                        </p>
                                    @endif

                                    <button type="button" class="hero-admin-add" title="Add photo"
                                        aria-label="Add carousel photo" data-modal-open="carousel-add-modal">
                                        <i class="fa-solid fa-plus" aria-hidden="true"></i>
                                    </button>
                                @endif
                            </div>

                            @if ($carouselPhotos->isNotEmpty())
                                <div class="hero-slider-controls">
                                    <button type="button" class="hero-nav-btn" id="heroPrevBtn"
                                        aria-label="Previous slide">
                                        <i class="ti ti-chevron-left text-xl" aria-hidden="true"></i>
                                    </button>

                                    <div class="hero-dots" role="tablist" aria-label="Slide indicators">
                                        @foreach ($carouselPhotos as $photo)
                                            <button type="button"
                                                class="hero-dot {{ $loop->first ? 'is-active' : '' }}"
                                                data-slide="{{ $loop->index }}"
                                                aria-label="Go to slide {{ $loop->iteration }}"></button>
                                        @endforeach
                                    </div>

                                    <button type="button" class="hero-nav-btn" id="heroNextBtn"
                                        aria-label="Next slide">
                                        <i class="ti ti-chevron-right text-xl" aria-hidden="true"></i>
                                    </button>
                                </div>
                            @endif
                        @endif
                    </div>

                </div>
            </div>
        </section>

        {{-- 3. Accreditation / Partners Section --}}
        <section class="partners-band" aria-label="Accreditations and Partners">
            <h2 class="partners-heading">Accredited by</h2>
            <div class="partners-container">
                <div class="partner-pill">
                    <img src="{{ asset('images/home/pearson.svg') }}" alt="Pearson">
                </div>
                <div class="partner-pill">
                    <img src="{{ asset('images/home/edxcel.svg') }}" alt="Edexcel Approved Centre">
                </div>
            </div>
        </section>

        {{-- 4. Three-Card Section --}}
        <section class="cards-section" id="pathways">
            <div class="cards-container">
                <div class="cards-header">
                    <h2 class="cards-heading">Our Academic Pathways</h2>
                    <p class="cards-subheading">
                        Everything you need to begin and follow your child's learning journey at Global Stars International
                        School, from registration to academic calendar and school news.
                    </p>
                </div>

                <div class="cards-grid">
                    <article class="gsis-card gsis-card-shadow">
                        <div class="gsis-card-media">
                            <img src="{{ asset('images/home/register.svg') }}" alt="Early Years & Reception">
                        </div>
                        <div class="gsis-card-body">
                            <h3 class="gsis-card-title">Register</h3>
                            <p class="gsis-card-text">
                                Begin your child's journey with Global Stars International School. Complete our simple
                                student registration form, and our admissions team will contact to guide you through the
                                next steps.
                            </p>
                            <div class="gsis-card-footer">
                                <a href="{{ route('register') }}" class="btn-gsis-primary">Show More</a>
                            </div>
                        </div>
                    </article>

                    <article class="gsis-card gsis-card-shadow">
                        <div class="gsis-card-media">
                            <img src="{{ asset('images/home/calendar.svg') }}" alt="Secondary Programme">
                        </div>
                        <div class="gsis-card-body">
                            <h3 class="gsis-card-title">Academic Calendar</h3>
                            <p class="gsis-card-text">
                                Plan your school year with ease. View our academic calendars for school schedule, holidays,
                                examinations, parent-teacher meetings, and special events for each year group.
                            </p>
                            <div class="gsis-card-footer">
                                <a href="{{ route('calendar.filter') }}" class="btn-gsis-primary">Show More</a>
                            </div>
                        </div>
                    </article>

                    <article class="gsis-card gsis-card-shadow">
                        <div class="gsis-card-media">
                            <img src="{{ asset('images/home/latestNews.svg') }}" alt="Primary Programme">
                        </div>
                        <div class="gsis-card-body">
                            <h3 class="gsis-card-title">Latest News</h3>
                            <p class="gsis-card-text">
                                Discover what's happening at Global Stars. Read about our latest activities, student
                                achievements, celebrations, and important announcements from our school community.
                            </p>
                            <div class="gsis-card-footer">
                                <a href="{{ route('news') }}" class="btn-gsis-primary">Show More</a>
                            </div>
                        </div>
                    </article>


                </div>
            </div>
        </section>

    </main>

    @if ($canManageCarousel)
        <x-admin.home-carousel.add-modal />
        <x-admin.home-carousel.edit-modal />
        <x-admin.confirm-delete-modal id="carousel-delete-modal" title="Delete Carousel Photo" />
    @endif

@endsection

@section('scripts')
    <script src="{{ asset('js/home.js') }}" defer></script>
    @if ($canManageCarousel)
        <script src="{{ asset('js/admin/modal.js') }}" defer></script>
    @endif
@endsection
