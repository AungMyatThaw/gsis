<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Enrollment;
use App\Models\SchoolClass;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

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

    private function messages(): array
    {
        return [
            'phone.digits_between' => 'Phone must contain numbers only (7 to 15 digits).',
            'phone.unique'         => 'This phone number is already used by another student.',
            'dob.before'           => 'Date of birth must be in the past.',
        ];
    }

    public function store(Request $request)
    {
        $request->validateWithBag('add_student', [
            'name' => ['required', 'string', 'max:250'],
            'phone' => ['required', 'digits_between:7,15', 'unique:students,phone'],
            'password' => ['required', 'string', 'min:6', 'max:100'],
            'dob' => ['required', 'date', 'before:today'],
            'address' => ['required', 'string', 'max:50'],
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
            'phone'    => ['required', 'digits_between:7,15', Rule::unique('students', 'phone')->ignore($student->id)],
            'password' => ['required', 'string', 'min:6', 'max:100'],
            'dob' => ['required', 'date', 'before:today'],
            'address' => ['required', 'string', 'max:50'],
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
