@extends('layouts.app')

@section('title', $title)

@section('styles')
    <link href="{{ asset('css/programs.css') }}" rel="stylesheet">
@endsection

@section('content')

<main class="gsis-program-page gsis-bg-gradient">
    <div class="program-container">

        <header class="program-header">
@php
    $pageLabels = [
        'overview' => 'Overview',
        'curriculum' => 'Curriculum',
        'principal-message' => 'Principal Message',
    ];

    $breadcrumbItems = [
        ['label' => $name],
        ['label' => $pageLabels[$page] ?? ucfirst($page)],
    ];
@endphp

            <x-breadcrumb class="program-breadcrumb" :items="$breadcrumbItems" />

            <h1 class="program-title">{{ $title }}</h1>
        </header>

        @foreach ($sections as $section)
            <x-program-section :section="$section" />
        @endforeach

    </div>
</main>

@endsection
