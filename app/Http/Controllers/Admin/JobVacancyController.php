<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JobVacancy;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use Mews\Purifier\Facades\Purifier;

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

        $description = $this->sanitizeDescription($request->input('description'), 'add');

        JobVacancy::create([
            'title' => $request->input('title'),
            'description' => $description,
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

        $description = $this->sanitizeDescription($request->input('description'), 'edit');

        $jobVacancy->update([
            'title' => $request->input('title'),
            'description' => $description,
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

    private function sanitizeDescription(?string $html, string $errorBag): string
    {
        $clean = Purifier::clean((string) $html, 'job_description');

        $plainText = trim((string) preg_replace(
            '/\s+/u',
            ' ',
            html_entity_decode(strip_tags($clean), ENT_QUOTES | ENT_HTML5, 'UTF-8')
        ));

        if ($plainText === '') {
            throw ValidationException::withMessages([
                'description' => 'The description field is required.',
            ])->errorBag($errorBag);
        }

        return $clean;
    }
}
