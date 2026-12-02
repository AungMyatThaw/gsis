@extends('layouts.app')

@section('title', $title)

@section('content')

    <div class="container mx-auto px-8 md:px-16 lg:px-32 py-10">

        {{-- Breadcrumb: Primary › Curriculum --}}
        <div class="inline-block bg-base-100 py-2 mb-6 text-sm">
            <ul class="flex gap-2 items-center">
                <li>
                    <a href="{{ url('/programs/' . $slug . '/overview') }}" class="text-navy hover:text-navy/80 font-medium">
                        {{ $name }}
                    </a>
                </li>
                <span class="text-gray-400 mx-1">&gt;</span>
                <li class="text-gray-600 font-medium">{{ ucfirst($page) }}</li>
            </ul>
        </div>

        <h1 class="text-4xl font-bold text-gray-900 mb-6 border-b-2 border-navy/20 pb-3 bg-">{{ $title }}</h1>

        @foreach ($sections as $section)
            <x-program-section :section="$section" />
        @endforeach

    </div>

@endsection
