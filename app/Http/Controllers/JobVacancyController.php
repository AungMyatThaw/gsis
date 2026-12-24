<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JobVacancy;
use Illuminate\View\View;

class JobVacancyController extends Controller
{
    public function index(): View
    {
        $jobVacancies = JobVacancy::query()
            ->with('creator')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(9);

        return view('pages.job-vacancies', compact('jobVacancies'));
    }

    public function show(JobVacancy $jobVacancy): View
    {
        $jobVacancy->load(['creator', 'updater']);
        return view('pages.job-vacancy-details', compact('jobVacancy'));
    }
}
