@extends('layouts.app')

@section('title', 'Home')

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

                {{-- Right Column: Single-Image Hero Slider --}}
                <div class="hero-welcome-right">
                    <div class="hero-slider" id="gsisHeroSlider">
                        <div class="hero-slider-stage">
                            <div class="hero-slide is-active">
                                <img src="{{ asset('images/register/gsisSchool.jpeg') }}" alt="Global Stars International School campus highlight 1">
                            </div>
                            <div class="hero-slide">
                                <img src="{{ asset('images/gallery/image3.jpeg') }}" alt="Global Stars International School campus highlight 2">
                            </div>
                            <div class="hero-slide">
                                <img src="{{ asset('images/gallery/image8.jpeg') }}" alt="Global Stars International School campus highlight 3">
                            </div>
                            
                        </div>
                    </div>

                    <div class="hero-slider-controls">
                        <button
                            type="button"
                            class="hero-nav-btn"
                            id="heroPrevBtn"
                            aria-label="Previous slide"
                        >
                            <i class="ti ti-chevron-left text-xl" aria-hidden="true"></i>
                        </button>

                        <div class="hero-dots" role="tablist" aria-label="Slide indicators">
                            <button type="button" class="hero-dot is-active" data-slide="0" aria-label="Go to slide 1"></button>
                            <button type="button" class="hero-dot" data-slide="1" aria-label="Go to slide 2"></button>
                            <button type="button" class="hero-dot" data-slide="2" aria-label="Go to slide 3"></button>
                        </div>

                        <button
                            type="button"
                            class="hero-nav-btn"
                            id="heroNextBtn"
                            aria-label="Next slide"
                        >
                            <i class="ti ti-chevron-right text-xl" aria-hidden="true"></i>
                        </button>
                    </div>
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
                    Everything you need to begin and follow your child's learning journey at Global Stars International School, from registration to academic calendar and school news.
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
student registration form, and our admissions team will contact to guide you through the next steps.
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
                           Plan your school year with ease. View our academic calendars for school schedule, holidays, examinations, parent-teacher meetings, and special events for each year group.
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
                            Discover what's happening at Global Stars. Read about our latest activities, student achievements, celebrations, and important announcements from our school community.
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

<script src="{{ asset('js/home.js') }}" defer></script>
@endsection
