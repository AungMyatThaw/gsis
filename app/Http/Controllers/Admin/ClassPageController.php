<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\SchoolClass;
use Illuminate\Http\Request;

class ClassPageController extends Controller
{
    public function index()
    {
        $academicYears = AcademicYear::withCount(['enrollments', 'academicCalendars'])
            ->orderByDesc('id')
            ->get();

        $classes = SchoolClass::withCount('enrollments')
            ->orderBy('id')
            ->get();

        return view('pages.admin.classes', compact('academicYears', 'classes'));
    }
}
