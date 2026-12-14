<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Enrollment;
use App\Models\SchoolClass;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with(['enrollments.academicYear', 'enrollments.schoolClass'])
            ->latest()
            ->get();

        $academicYears = AcademicYear::orderByDesc('year_name')->get();
        $classes = SchoolClass::orderBy('id')->get();

        return view('pages.admin.students', compact('students', 'academicYears', 'classes'));
    }

    public function store(Request $request)
    {
        $request->validateWithBag('add_student', [
            'name' => ['required', 'string', 'max:250'],
            'phone' => ['required', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:6', 'max:255'],
            'dob' => ['required', 'date'],
            'address' => ['required', 'string', 'max:500'],
            'academic_year_id' => ['required', 'exists:academic_years,id'],
            'class_id' => ['required', 'exists:classes,id'],
        ]);

        $student = Student::create($request->only([
            'name',
            'phone',
            'password',
            'dob',
            'address',
        ]));

        Enrollment::create([
            'student_id' => $student->id,
            'academic_year_id' => $request->academic_year_id,
            'class_id' => $request->class_id,
        ]);

        return redirect()->route('admin.students.index')->with('success', 'Student added.');
    }

    public function update(Request $request, Student $student)
    {
        $request->validateWithBag('edit_student', [
            'name' => ['required', 'string', 'max:250'],
            'phone' => ['required', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:6', 'max:255'],
            'dob' => ['required', 'date'],
            'address' => ['required', 'string', 'max:500'],
        ]);

        $student->update($request->only(['name', 'phone', 'password', 'dob', 'address']));

        return redirect()->route('admin.students.index')->with('success', 'Student updated.');
    }

    public function updateEnrollment(Request $request, Student $student)
    {
        $request->validateWithBag('student_enrollment', [
            'academic_year_id' => ['required', 'exists:academic_years,id'],
            'class_id' => ['required', 'exists:classes,id'],
        ]);

        $data = $request->only(['academic_year_id', 'class_id']);

        $enrollment = $student->enrollments()->latest('id')->first();

        if ($enrollment) {
            $enrollment->update($data);
        } else {
            Enrollment::create(array_merge($data, ['student_id' => $student->id]));
        }

        if ($request->expectsJson()) {
            return response()->json(['success' => true]);
        }

        return redirect()->route('admin.students.index')
            ->with('success', "Enrollment updated for {$student->name}.");
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('admin.students.index')
            ->with('success', 'Student and enrollment records deleted.');
    }
}
