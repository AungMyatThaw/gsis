<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\View\View;

class NewsController extends Controller
{
    /**
     * Display paginated news articles (9 per page).
     */
    public function index(): View
    {
        $newsList = News::with('images')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(9);

        $allNewsIds = News::query()
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->pluck('id')
            ->all();

        return view('pages.news', compact('newsList', 'allNewsIds'));
    }

    /**
     * Display a single news article and its images.
     */
    public function show(News $news): View
    {
        $news->load('images');

        return view('pages.news-details', compact('news'));
    }
}
