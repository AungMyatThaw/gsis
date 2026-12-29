@extends('layouts.app')

@section('title', 'Contact Us')

@section('styles')
    <link href="{{ asset('css/contact.css') }}" rel="stylesheet">
@endsection

@section('content')
    <main class="gsis-contact-page gsis-bg-gradient">
        <div class="contact-container">

            <header class="contact-header">
                <x-breadcrumb class="contact-breadcrumb" :items="[
                    ['label' => 'Information'],
                    ['label' => 'Contact Us'],
                ]" />

                <h1 class="contact-title">Contact Us</h1>
                <p class="contact-subtitle">
                    Get in touch with us directly via phone, email, or visit our office.
                </p>
            </header>

            <div class="contact-grid gsis-card-shadow">

                {{-- Left: Contact Info Card --}}
                <div class="contact-info-card">
                    <div class="contact-list">
                        {{-- Office Address --}}
                        <div class="contact-item">
                            <div class="contact-icon-box">
                                <i class="ti ti-map-pin" aria-hidden="true"></i>
                            </div>
                            <div>
                                <h2 class="contact-item-title">School Address</h2>
                                <p class="contact-item-text">
                                    No.43, Corner of Aung Chan Tha (2) Street and Nilar Street, Aung Myay Tha Si Housing,
                                    Kamayut Township, Yango, 11041, Myanmar
                                </p>
                            </div>
                        </div>

                        {{-- Phone --}}
                        <div class="contact-item">
                            <div class="contact-icon-box">
                                <i class="ti ti-phone" aria-hidden="true"></i>
                            </div>
                            <div>
                                <h2 class="contact-item-title">Phone Number</h2>
                                <p class="contact-item-text">
                                    09 786738115, 09 771098582
                                </p>
                            </div>
                        </div>

                        {{-- Email --}}
                        <div class="contact-item">
                            <div class="contact-icon-box">
                                <i class="ti ti-mail" aria-hidden="true"></i>
                            </div>
                            <div>
                                <h2 class="contact-item-title">Email Address</h2>
                                <p class="contact-item-text">
                                    gsis@globalstarsis.com, hr@globalstarsis.com
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="contact-divider"></div>

                    {{-- Application Form --}}
                    <div class="contact-apply-box">
                        <p class="contact-apply-text">If you want to apply for waiting application list:</p>
                        <a href="https://docs.google.com/forms/d/e/1FAIpQLSdw3jJD1ULWKYKap3sTeFlVB1-IsKq_YJbWmx8YH9HeRUbGQQ/viewform"
                            class="btn-contact-book" target="_blank" rel="noopener noreferrer">
                            <span>Book Here</span>
                            <i class="ti ti-chevron-right" aria-hidden="true"></i>
                        </a>
                    </div>

                    <div class="contact-divider"></div>

                    {{-- Working Hours --}}
                    <p class="contact-hours">
                        <i class="ti ti-clock" aria-hidden="true"></i>
                        <span>Working Hours: Mon – Fri, 9:00 AM – 5:00 PM</span>
                    </p>
                </div>

                {{-- Right: Map --}}
                <div class="contact-map-card">
                    <!-- <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d348142.114780858!2d96.01676559540176!3d16.83907673074682!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30c1949e223e196b%3A0x56fbd271f8080bb4!2sYangon%2C%20Myanmar%20(Burma)!5e1!3m2!1sen!2snl!4v1795770680970!5m2!1sen!2snl"
                                allowfullscreen=""
                                loading="lazy"
                                referrerpolicy="strict-origin-when-cross-origin"
                                title="GSIS Location Map"></iframe> -->

                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d488.71763957986946!2d96.12467809280598!3d16.831245768256235!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30c1953c67078b8d%3A0xbd3df6341f064899!2sGlobal%20Stars%20International%20School!5e1!3m2!1sen!2smm!4v1796872633823!5m2!1sen!2smm"
                        width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="strict-origin-when-cross-origin"></iframe>
                </div>

            </div>

        </div>
    </main>
@endsection
