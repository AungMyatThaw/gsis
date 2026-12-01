@extends('layouts.app')

@section('title', $title)

@section('content')

    <div class="container mx-auto px-8 md:px-16 lg:px-32 py-10">

        {{-- Breadcrumb: Primary › Curriculum --}}
        <div class="breadcrumbs text-xs mb-4">
            <ul class="flex gap-2">
                <li>
                    <a href="{{ url('/programs/' . $slug . '/overview') }}">
                        {{ $name }}
                    </a>
                </li>
                &gt;
                </li>
                <li>{{ ucfirst($page) }}</li>
            </ul>
        </div>

        <h1 class="text-4xl font-bold mb-8">{{ $title }}</h1>

        @foreach ($sections as $section)
            <x-program-section :section="$section" />
        @endforeach

    </div>

@endsection
