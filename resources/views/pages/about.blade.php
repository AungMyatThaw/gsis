@extends('layouts.app')

@section('title', 'About Us')

@section('styles')
    <link href="{{ asset('css/about.css') }}" rel="stylesheet">
@endsection

@section('content')
    <main class="gsis-about">

        {{-- 1. About Us + Welcome Section --}}
        <section class="about-hero-section">
            <div class="about-container">
                <x-breadcrumb class="about-breadcrumb" :items="[['label' => 'About Us']]" />

                <h1 class="about-page-title">ABOUT US</h1>

                <div class="about-welcome-columns about-reveal">
                    <p>
                        Welcome to Global Stars International School's website! We are delighted to welcome you to our
                        school community. Whether you are a parent exploring
                        educational opportunities for your child, a current member of our school community, or simply
                        interested in learning more about GSIS, we hope this website provides you with valuable insights
                        into who we are and what we believe in.
                    </p>

                    <p>
                        Established in 2022, GSIS is committed to providing quality international education in a positive,
                        supportive and engaging learning environment. We believe that every child is unique, with
                        individual abilities, interests and potential. Our aim is to nurture these qualities while helping
                        students develop the knowledge, skills and confidence they need for the future.
                    </p>

                    <p>
                        At GSIS, we follow the UK Pearson Edexcel Curriculum, providing an educational pathway from
                        Reception Years through to the International General Certificate of Secondary Education (IGCSE).
                        Looking ahead, we aspire to further extend this pathway to GCE A Level, offering students the
                        opportunity to continue their international education journey within our school community.
                    </p>

                    <p>
                        We believe that education goes beyond textbooks and examinations. It is about developing curious
                        minds, encouraging independent thinking, building effective communication skills and inspiring a
                        lifelong love of learning. We aim to create opportunities for students to discover their strengths,
                        explore their interests and become responsible, confident individuals.
                    </p>

                    <p>
                        We also value the importance of a strong partnership between school and family. A supportive
                        relationship between parents, teachers and students plays an essential role in creating a positive
                        educational experience and helping every child progress.
                    </p>

                    <p>
                        As GSIS continues to develop, we remain dedicated to providing meaningful learning experiences and
                        maintaining a caring school community where every student is encouraged to learn, grow and achieve
                        their personal best.
                    </p>

                    <p>
                        Thank you for taking the time to learn about GSIS. We invite you to explore our website and
                        discover more about our educational programmes and school community. We look forward to welcoming
                        you to GSIS!
                    </p>
                </div>
            </div>
        </section>

        {{-- 2. Mission & Vision Section (Primary Background) --}}
        <section class="about-welcome-section">
            <div class="about-container">
                <div class="mission-vision-grid">
                    <article class="mv-item gsis-card-shadow about-reveal">
                        <div class="mv-icon-wrap">
                            <img src="{{ asset('images/home/mission.svg') }}" alt="GSIS Mission Icon">
                        </div>
                        <h2 class="mv-title">MISSION</h2>
                        <p class="mv-text">
                            To provide quality education, promote positive relationships and discipline, and nurture
                            students with good character, responsibility and respect for others.
                        </p>
                    </article>

                    <article class="mv-item gsis-card-shadow about-reveal">
                        <div class="mv-icon-wrap">
                            <img src="{{ asset('images/home/vision.svg') }}" alt="GSIS Vision Icon">
                        </div>
                        <h2 class="mv-title">VISION</h2>
                        <p class="mv-text">
                            To nurture knowledgeable, responsible and well-rounded students who contribute positively
                            to society.
                        </p>
                    </article>
                </div>
            </div>
        </section>

        {{-- 3. A Welcome Message from the Principal --}}
        <section class="principal-section gsis-bg-gradient">
            <div class="principal-container">
                <h2 class="principal-heading">A Welcome Message from the Principal</h2>

                <article class="principal-card gsis-card-shadow about-reveal">
                    <div class="principal-photo-wrap">
                        <img src="{{ asset('images/home/gsisPrinciple.jpg') }}"
                            alt="The Principal of Global Stars International School">
                    </div>

                    <div class="principal-message">
                        <p class="principal-salutation">Dear Parents, Students and Visitors,</p>

                        <p>
                            Welcome to Global Stars International School (GSIS). It is a pleasure to have you as part of
                            our school community.
                        </p>

                        <p>
                            Since opening our doors in 2022, GSIS has been committed to providing students with a quality
                            education and a positive learning environment. We believe that every child has the ability to
                            learn, grow and succeed, although each may have different strengths, interests and ways of
                            learning. As educators, we want to recognise these differences and give every student the
                            guidance and encouragement they need.
                        </p>

                        <p>
                            At GSIS, we follow the UK Pearson Edexcel Curriculum, providing students with a solid academic
                            foundation while helping them develop important skills such as critical thinking,
                            communication, creativity and independent learning. From Reception to IGCSE, we want our
                            students to enjoy learning, develop confidence and make steady progress in their studies.
                        </p>

                        <p>
                            We also look forward to expanding our academic programmes in the future, with the aim of
                            introducing GCE A Level as the next stage of our educational pathway. This will give our
                            students more opportunities to continue their studies and work towards their future goals.
                        </p>

                        <p>
                            However, education is about more than examination results. We believe that respect,
                            responsibility, kindness and cooperation are equally important in helping children become
                            confident and responsible individuals. We want GSIS to be a school where students feel safe,
                            supported and encouraged to do their best.
                        </p>

                        <p>
                            I would like to thank our parents for trusting us with their children's education. Your support
                            and cooperation mean a great deal to our school. To our students, my message is simple: be
                            curious, do not be afraid of challenges, learn from your mistakes and always try to become
                            better than you were yesterday.
                        </p>

                        <p>
                            I look forward to seeing GSIS continue to grow and to sharing many more achievements with our
                            students, parents and teachers.
                        </p>
                    </div>

                    <div class="principal-signoff-row">
                        <div class="principal-signoff">
                            <span>Warm regards,</span>
                            <strong>The Principal</strong>
                            <span>Global Stars International School (GSIS)</span>
                        </div>
                    </div>
                </article>
            </div>
        </section>

    </main>
@endsection

@section('scripts')
    <script src="{{ asset('js/about.js') }}" defer></script>
@endsection
