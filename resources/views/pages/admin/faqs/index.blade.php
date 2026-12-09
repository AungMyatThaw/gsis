@extends('layouts.app')

@section('title', 'Manage FAQ')

@section('styles')
    <link href="{{ asset('css/faq.css') }}" rel="stylesheet">
    <link href="{{ asset('css/admin-faq.css') }}" rel="stylesheet">
@endsection

@section('scripts')
    <script src="{{ asset('js/admin-faq.js') }}" defer></script>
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
                {{-- <a href="{{ route('admin.faqs.create') }}" class="btn-faq-add">
                    <i class="ti ti-plus" aria-hidden="true"></i>
                    <span>Add Question</span>
                </a> --}}
                <button type="button" class="btn-faq-add" data-modal-open="faq-add-modal">
                    <i class="ti ti-plus" aria-hidden="true"></i>
                    <span>Add Question</span>
                </button>
            </div>

            <div class="faq-card gsis-card-shadow">
                @forelse ($faqs as $faq)
                    <div class="faq-admin-row">
                        <div class="faq-admin-text">
                            <h2 class="faq-admin-question">{{ $faq->question }}</h2>
                            <p class="faq-admin-answer">{{ Str::limit($faq->answer, 120) }}</p>
                        </div>

                        <div class="faq-admin-actions">
                            {{-- <a href="{{ route('admin.faqs.edit', $faq) }}" class="btn-faq-edit">Edit</a> --}}
                            <button type="button" class="btn-faq-edit">Edit</button>

                            <form action="{{ route('admin.faqs.destroy', $faq) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-faq-delete">Delete</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="faq-empty">No questions yet. Click "Add Question" to create one.</p>
                @endforelse
            </div>

        </div>
    </section>

    <dialog id="faq-add-modal" class="faq-modal" @if ($errors->hasBag('add')) data-open="true" @endif>
        <form method="POST" action="{{ route('admin.faqs.store') }}" class="faq-modal-box">
            @csrf

            <h2 class="faq-modal-title">Add Question</h2>

            <div class="faq-field">
                <label for="add-question">Question</label>
                <input type="text" id="add-question" name="question" value="{{ old('question') }}" maxlength="255"
                    required>
                @error('question', 'add')
                    <p class="faq-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="faq-field">
                <label for="add-answer">Answer</label>
                <textarea id="add-answer" name="answer" rows="5" required>{{ old('answer') }}</textarea>
                @error('answer', 'add')
                    <p class="faq-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="faq-modal-actions">
                <button type="button" class="btn-faq-cancel" data-modal-close>Cancel</button>
                <button type="submit" class="btn-faq-save">Save</button>
            </div>
        </form>
    </dialog>
@endsection
