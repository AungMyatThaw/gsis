@extends('layouts.app')

@section('title', $title)

@section('styles')
    <link href="{{ asset('css/programs.css') }}" rel="stylesheet">
@endsection

@section('content')

<main class="gsis-program-page gsis-bg-gradient">
    <div class="program-container">

        <header class="program-header">
            <nav class="program-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ url('/programs/' . $slug . '/overview') }}">{{ $name }}</a>
                <span aria-hidden="true">&gt;</span>
                <span>{{ ucfirst($page) }}</span>
            </nav>

            <h1 class="program-title">{{ $title }}</h1>
        </header>

        @foreach ($sections as $section)
            <x-program-section :section="$section" />
        @endforeach

    </div>
</main>

@endsection
