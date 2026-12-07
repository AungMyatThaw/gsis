@extends('layouts.app')

@section('title', 'News')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/news.css') }}">
@endsection

@section('content')

<?php 

    $news = '';

    if (empty($news)): ?>

    <div class="empty-news">
        <img
            src="../assets/gif/news/Isometric Laptop.svg"
            alt="Coming soon"
            class="news-gif"
        >

        <h2>Coming Soon!</h2>

        <p>
            We're preparing exciting news and updates.
            Stay tuned!
        </p>
    </div>

<?php else: ?>

    <?php foreach ($news as $article): ?>
        <!-- Your news card -->
    <?php endforeach; ?>

<?php endif; ?>