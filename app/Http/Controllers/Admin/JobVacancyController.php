<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JobVacancy;
use Illuminate\Http\RedirectResponse;

class JobVacancyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $jobVacancies = JobVacancy::query()
            ->with(['creator', 'updater'])
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(9);

        return view('pages.admin.job-vacancies', compact('jobVacancies'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validateWithBag('add', [
            'title' => ['required', 'string', 'max:255'],
            'published_at' => ['required', 'date', 'before_or_equal:today'],
            'description' => ['required', 'string'],
        ]);

        JobVacancy::create([
            'title' => $request->input('title'),
            'description' => $request->input('description'),
            'published_at' => $request->date('published_at'),
            'created_by' => $request->user()->id,
            'updated_by' => $request->user()->id,
        ]);

        return redirect()
            ->route('admin.job-vacancies.index')
            ->with('success', 'Job post added successfully.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, JobVacancy $jobVacancy): RedirectResponse
    {
        $request->validateWithBag('edit', [
            'title' => ['required', 'string', 'max:255'],
            'published_at' => ['required', 'date', 'before_or_equal:today'],
            'description' => ['required', 'string'],
        ]);

        $jobVacancy->update([
            'title' => $request->input('title'),
            'description' => $request->input('description'),
            'published_at' => $request->date('published_at'),
            'updated_by' => $request->user()->id,
        ]);

        return redirect()
            ->route('admin.job-vacancies.index')
            ->with('success', 'Job post updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(JobVacancy $jobVacancy): RedirectResponse
    {
        $jobVacancy->delete();

        return redirect()
            ->route('admin.job-vacancies.index')
            ->with('success', 'Job post deleted successfully.');
    }
}
