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
                    <a href="{{ route('home') }}">Home</a>
                    <span aria-hidden="true">&gt;</span>
                    <span>FAQ</span>
                </nav>

                <h1 class="faq-title">Frequently Asked Questions</h1>
                <p class="faq-subtitle">
                    Find quick answers to the questions we hear most often.
                </p>
            </header>

            <div class="faq-card gsis-card-shadow">
                @forelse ($faqs as $faq)
                    <details class="faq-item">
                        <summary class="faq-question">
                            <span>{{ $faq->question }}</span>
                            <i class="ti ti-chevron-down faq-chevron" aria-hidden="true"></i>
                        </summary>
                        <div class="faq-answer">
                            {!! nl2br(e($faq->answer)) !!}
                        </div>
                    </details>
                @empty
                    <p class="faq-empty">No questions yet.</p>
                @endforelse
            </div>

        </div>
    </section>
@endsection
