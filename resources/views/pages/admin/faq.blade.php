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

            <header class="faq-header">
                <nav class="faq-breadcrumb" aria-label="Breadcrumb">
                    <a href="{{ route('home') }}">Home</a>
                    <span aria-hidden="true">&gt;</span>
                    <span>Manage FAQ</span>
                </nav>

                <h1 class="faq-title">Manage FAQ</h1>
                <p class="faq-subtitle">
                    Add, edit or delete the questions shown on the FAQ page.
                </p>
            </header>

            <div class="faq-admin-toolbar">
                <button type="button" class="btn-faq-add" data-modal-open="faq-add-modal">
                    <i class="ti ti-plus" aria-hidden="true"></i>
                    <span>Add Question</span>
                </button>
            </div>

            <div class="faq-card gsis-card-shadow">
                @forelse ($faqs as $faq)
                    <x-admin.faq.row :faq="$faq" />
                @empty
                    <p class="faq-empty">No questions yet. Click "Add Question" to create one.</p>
                @endforelse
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
