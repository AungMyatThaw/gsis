@extends('layouts.app')

@section('title', 'Manage FAQ')

@section('styles')
    <link href="{{ asset('css/faq.css') }}" rel="stylesheet">
    <link href="{{ asset('css/admin/admin-faq.css') }}" rel="stylesheet">
    <link href="{{ asset('css/admin/modal.css') }}" rel="stylesheet">
@endsection

@section('content')
    <section class="gsis-faq-page gsis-bg-gradient">
        <div class="faq-container">

            <div class="faq-top">
                <header class="faq-header">
                    <nav class="faq-breadcrumb" aria-label="Breadcrumb">
                        <a href="{{ route('admin.home.index') }}">Home</a>
                        <span aria-hidden="true">&gt;</span>
                        <span>Manage FAQ</span>
                    </nav>

                    <h1 class="faq-title">Manage FAQ</h1>
                    <p class="faq-subtitle">
                        Add, edit or delete the questions shown on the FAQ page.
                    </p>
                </header>

                <button type="button" class="btn-faq-add" data-modal-open="faq-add-modal">
                    <i class="fa-solid fa-plus" aria-hidden="true"></i>
                    <span>Add Question</span>
                </button>
            </div>

            <div class="faq-list">
                @forelse ($faqs as $faq)
                    <x-admin.faq.row :faq="$faq" />
                @empty
                    <p class="faq-empty">No questions yet. Click "Add Question" to create one.</p>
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

    <x-admin.faq.add-modal />
    <x-admin.faq.edit-modal />
    <x-admin.confirm-delete-modal id="faq-delete-modal" title="Delete Question" />
@endsection

@section('scripts')
    <script src="{{ asset('js/admin/modal.js') }}" defer></script>
@endsection
