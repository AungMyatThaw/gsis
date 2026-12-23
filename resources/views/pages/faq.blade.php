@extends('layouts.app')

@section('title', 'FAQ')

@section('styles')
    <link href="{{ asset('css/faq.css') }}" rel="stylesheet">
@endsection

@section('content')
    <section class="gsis-faq-page gsis-bg-gradient">
        <div class="faq-container">

            <header class="faq-header">
                <nav class="faq-breadcrumb" aria-label="Breadcrumb">
                    <a href="{{ (auth()->check() && in_array(auth()->user()->role, ['super_admin', 'page_admin'], true)) ? route('admin.home.index') : route('home') }}">Home</a>
                    <span aria-hidden="true">&gt;</span>
                    <span>FAQ</span>
                </nav>

                <h1 class="faq-title">Frequently Asked Questions</h1>
                <p class="faq-subtitle">
                    Find quick answers to the questions we hear most often.
                </p>
            </header>

            <div class="faq-list">
                @forelse ($faqs as $faq)
                    <x-faq-item :faq="$faq" />
                @empty
                    <p class="faq-empty">No questions yet. Please check back soon.</p>
                @endforelse
            </div>

            <div class="faq-cta">
                <div>
                    <h2 class="faq-cta-title">Still have questions?</h2>
                    <p class="faq-cta-text">Our office team is happy to help.</p>
                </div>
                <a href="{{ route('contact') }}" class="faq-cta-btn">
                    <span>Contact Us</span>
                    <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </a>
            </div>

        </div>
    </section>
@endsection
