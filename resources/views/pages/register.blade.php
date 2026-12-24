@extends('layouts.app')

@section('title', 'Register')

@section('styles')
    <link href="{{ asset('css/register.css') }}" rel="stylesheet">
@endsection

@section('content')
<main class="gsis-register gsis-bg-gradient">
    <section class="register-split">

        {{-- Left Column: Breadcrumb, Heading, Text, Link, Download Button --}}
         <div class="register-left">
            <img src="{{ asset('images/register/gsisSchool.jpeg') }}" alt="Global Stars International School Registration">
        </div>

        {{-- Right Column: Full-Height Image --}}
      
        <div class="register-right">
            <div class="register-content">
                <nav class="register-breadcrumb" aria-label="Breadcrumb">
                    <a href="{{ (auth()->check() && in_array(auth()->user()->role, ['super_admin', 'page_admin'], true)) ? route('admin.home.index') : route('home') }}">Home</a>
                    <span aria-hidden="true">&gt;</span>
                    <span>Register</span>
                </nav>

                <h1 class="register-title">Register</h1>

                <p class="register-text">
                    Join the Global Stars family. Make online registration by using the link below, or download the registration form, fill it in, and submit it to our school office.
                </p>

                <div class="register-link-wrap">
                    <a href="https://docs.google.com/forms/d/e/1FAIpQLSepD7SEB0PXijS7pOICg3nH97BMaS9-sKt2ijn3_86afyGG1A/viewform" class="register-link"  target="_blank" >Register Online<i class="ti ti-link"></i></a>
                </div>

                <div>
                    <button
                        type="button"
                        class="btn-register-download"
                        id="registerPreviewBtn"
                        data-pdf-url="{{ asset('assets/register/schoolAdmissionForm.pdf') }}#toolbar=0&navpanes=0"
                    >
                        <i class="ti ti-download" aria-hidden="true"></i>
                        <span>Download Registration Form</span>
                    </button>
                </div>
            </div>
        </div>

    </section>

    {{-- Large PDF Preview Modal --}}
    <div
        id="registerPreviewModal"
        class="register-modal"
        role="dialog"
        aria-modal="true"
        aria-labelledby="registerModalTitle"
    >
        <div class="register-modal-dialog">
            <div class="register-modal-header">
                <h2 class="register-modal-title" id="registerModalTitle">School Admission Form</h2>

                <div class="register-modal-actions">
                    <a
                        href="{{ asset('assets/register/schoolAdmissionForm.pdf') }}"
                        class="btn-register-download btn-register-modal-dl"
                        id="registerDownloadBtn"
                        download="schoolAdmissionForm.pdf"
                    >
                        <i class="ti ti-download" aria-hidden="true"></i>
                        <span>Download</span>
                    </a>

                    <button
                        type="button"
                        class="register-modal-close"
                        id="registerModalCloseBtn"
                        aria-label="Close preview modal"
                    >
                        <i class="ti ti-x" aria-hidden="true"></i>
                    </button>
                </div>
            </div>

            <iframe
                id="registerPreviewFrame"
                class="register-modal-frame"
                src=""
                title="Student Admission Form PDF Preview"
            ></iframe>
        </div>
    </div>
</main>
@endsection

@section('scripts')
    <script src="{{ asset('js/register.js') }}" defer></script>
@endsection
