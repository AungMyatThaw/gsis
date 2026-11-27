
@extends('layouts.app')

@section('title', 'Gallery')

@section('content')

<div class="container mx-auto p-8">

    <h1 class="text-3xl font-bold mb-6">
        Our Photo Gallery
    </h1>

    @if(galleryType('multiple'))
        @foreach($galleryImages as $image)
            <div class="card-body">
                <h2 class="card-title">Image 1</h2>
                <p>@{{ $created_at }}</p>
            </div>
        @endforeach
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-4">

        <div class="card bg-base-100 shadow-xl">
            <figure>
                <img src="{{ asset('images/gallery/image1.jpg') }}" alt="Image 1">
            </figure>

            <div class="card-body">
                <h2 class="card-title">Image 1</h2>
                <p>2026 - Nov</p>
            </div>
        </div>
                <div class="card bg-base-100 shadow-xl">
            <figure>
                <img src="{{ asset('images/gallery/image1.jpg') }}" alt="Image 1">
            </figure>

            <div class="card-body">
                <h2 class="card-title">Image 1</h2>
                <p>2026 - Nov</p>
            </div>
        </div>
        <div class="card bg-base-100 shadow-xl">
            <figure>
                <img src="{{ asset('images/gallery/image1.jpg') }}" alt="Image 1">
            </figure>

            <div class="card-body">
                <h2 class="card-title">Image 1</h2>
                <p>2026 - Nov</p>
            </div>
        </div>

    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-4">

        <div class="card bg-base-100 shadow-xl">
            <figure>
                <img src="{{ asset('images/gallery/image1.jpg') }}" alt="Image 1">
            </figure>

            <div class="card-body">
                <h2 class="card-title">Image 1</h2>
                <p>2026 - Nov</p>
            </div>
        </div>
                <div class="card bg-base-100 shadow-xl">
            <figure>
                <img src="{{ asset('images/gallery/image1.jpg') }}" alt="Image 1">
            </figure>

            <div class="card-body">
                <h2 class="card-title">Image 1</h2>
                <p>2026 - Nov</p>
            </div>
        </div>
        <div class="card bg-base-100 shadow-xl">
            <figure>
                <img src="{{ asset('images/gallery/image1.jpg') }}" alt="Image 1">
            </figure>

            <div class="card-body">
                <h2 class="card-title">Image 1</h2>
                <p>2026 - Nov</p>
            </div>
        </div>

    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-4">

        <div class="card bg-base-100 shadow-xl mb-2">
            <figure>
                <img src="{{ asset('images/gallery/image1.jpg') }}" alt="Image 1">
            </figure>

            <div class="card-body">
                <h2 class="card-title">Image 1</h2>
                <p>2026 - Nov</p>
            </div>
        </div>
                <div class="card bg-base-100 shadow-xl mb-2">
            <figure>
                <img src="{{ asset('images/gallery/image1.jpg') }}" alt="Image 1">
            </figure>

            <div class="card-body">
                <h2 class="card-title">Image 1</h2>
                <p>2026 - Nov</p>
            </div>
        </div>
        <div class="card bg-base-100 shadow-xl mb-2">
            <figure>
                <img src="{{ asset('images/gallery/image1.jpg') }}" alt="Image 1">
            </figure>

            <div class="card-body">
                <h2 class="card-title">Image 1</h2>
                <p>2026 - Nov</p>
            </div>
        </div>

    </div>

   
    <div class="flex justify-center mt-8">  
    
        <ul class="pagination">
            <li class="page-item btn"><a class="page-link" href="#"><</a></li>
            <li class="page-item btn"><a class="page-link" href="#">1</a></li>
            <li class="page-item btn"><a class="page-link" href="#">2</a></li>
            <li class="page-item btn"><a class="page-link" href="#">3</a></li>
            <li class="page-item btn"><a class="page-link" href="#">...</a></li>
            <li class="page-item btn"><a class="page-link" href="#">></a></li>
        </ul>

</div>

@endsection
