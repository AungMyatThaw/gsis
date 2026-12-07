@extends('layouts.app')

@section('title', 'Register')

@section('styles')
    <link href="{{ asset('css/register.css') }}" rel="stylesheet">
@endsection

@section('content')
<main class="gsis-register">
    <section class="register-split">

        {{-- Left Column: Breadcrumb, Heading, Text, Link, Download Button --}}
        <div class="register-left">
            <div class="register-content">
                <nav class="register-breadcrumb" aria-label="Breadcrumb">
                    <a href="{{ route('home') }}">Home</a>
                    <span aria-hidden="true">&gt;</span>
                    <span>Register</span>
                </nav>

                <h1 class="register-title">Register</h1>

                <p class="register-text">
                    Lorem ipsum dolor sit amet consectetur. Praesent bibendum amet bibendum convallis.
                    Consequat massa a commodo magna urna in elementum. Nec cras sit placerat convallis sed.
                    Lectus convallis amet arcu cras eget ac.
                </p>

                <div class="register-link-wrap">
                    <a href="#" class="register-link">Lorem ipsum elit massa amet</a>
                </div>

                <div>
                    <a href="#" class="btn-register-download" id="registerDownloadBtn" download>
                        <i class="ti ti-download" aria-hidden="true"></i>
                        <span>Download</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- Right Column: Full-Height Image --}}
        <div class="register-right">
            <img src="{{ asset('images/home/image1.jpeg') }}" alt="Global Stars International School Registration">
        </div>

    </section>
</main>
@endsection

@section('scripts')
    <script src="{{ asset('js/register.js') }}" defer></script>
@endsection
