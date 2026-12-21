<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;


class AcademicYearController extends Controller
{
    private function messages(): array
    {
        return [
            'year_name.required' => 'Please enter an academic year.',
            'year_name.regex'    => 'Use the format 2026-2027.',
            'year_name.unique'   => 'This academic year already exists.',
        ];
    }

    public function store(Request $request)
    {
        $request->validateWithBag('add_year', [
            'year_name' => ['required', 'regex:/^\d{4}-\d{4}$/', 'unique:academic_years,year_name'],
        ], $this->messages());

        AcademicYear::create($request->only('year_name'));

        return redirect()->route('admin.classes.index')->with('success', 'Academic year added.');
    }

    // public function update(Request $request, AcademicYear $academicYear)
    // {
    //     $request->validateWithBag('edit_year', [
    //         'year_name' => [
    //             'required',
    //             'regex:/^\d{4}-\d{4}$/',
    //             Rule::unique('academic_years', 'year_name')->ignore($academicYear->id),
    //         ],
    //     ], $this->messages());

    //     $academicYear->update($request->only('year_name'));

    //     return redirect()->route('admin.classes.index')->with('success', 'Academic year updated.');
    // }

    public function destroy(AcademicYear $academicYear)
    {
        $message = $academicYear->deletionBlockedMessage(
            $academicYear->enrollments()->count(),
            $academicYear->academicCalendars()->count(),
        );

        if ($message) {
            return redirect()->route('admin.classes.index')
                ->with('error', $message);
        }

        // if ($academicYear->enrollments()->exists()) {
        //     return redirect()->route('admin.classes.index')
        //         ->with('error', 'This academic year has students assigned, so it cannot be deleted.');
        // }

        $academicYear->delete();

        return redirect()->route('admin.classes.index')->with('success', 'Academic year deleted.');
    }
}
