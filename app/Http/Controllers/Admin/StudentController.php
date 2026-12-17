<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Enrollment;
use App\Models\SchoolClass;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        // $students = Student::with(['enrollments.academicYear', 'enrollments.schoolClass'])
        //     ->latest()
        //     ->get();

        $students = Student::query()
            ->with(['enrollments.academicYear', 'enrollments.schoolClass'])
            ->when(
                $request->filled('academic_year_id') || $request->filled('class_id'),
                function ($query) use ($request) {
                    $query->whereHas('enrollments', function ($enrollment) use ($request) {
                        $enrollment
                            ->when(
                                $request->filled('academic_year_id'),
                                fn ($e) => $e->where('academic_year_id', $request->academic_year_id)
                            )
                            ->when(
                                $request->filled('class_id'),
                                fn ($e) => $e->where('class_id', $request->class_id)
                            );
                    });
                }
            )
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%'.$request->q.'%';

                $query->where(function ($search) use ($term) {
                    $search->where('name', 'like', $term)
                        ->orWhere('phone', 'like', $term)
                        ->orWhere('address', 'like', $term);
                });
            })
            ->latest()
            ->get();

        $academicYears = AcademicYear::orderByDesc('year_name')->get();
        $classes = SchoolClass::orderBy('id')->get();

        $path = storage_path('app/data/townships.json');
        $townships = File::exists($path)
            ? collect(json_decode(File::get($path), true))
                ->filter(function ($item) {
                    return collect($item['ancestors'] ?? [])->contains('id', 'MMR013');
                })
                ->pluck('name.en')
                ->filter()
                ->unique()
                ->sort()
                ->values()
            : collect();

        return view('pages.admin.students', compact('students', 'academicYears', 'classes', 'townships'));
    }

    private function messages(): array
    {
        return [
            'phone.digits_between' => 'Phone must contain numbers only (7 to 15 digits).',
            'phone.unique' => 'This phone number is already used by another student.',
            'dob.before' => 'Date of birth must be in the past.',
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

        // return redirect()->route('admin.students.index')->with('success', 'Student added.');
        return redirect()->back()->with('success', 'Student added.');
    }

    public function update(Request $request, Student $student)
    {
        $request->validateWithBag('edit_student', [
            'name' => ['required', 'string', 'max:250'],
            'phone' => ['required', 'digits_between:7,15', Rule::unique('students', 'phone')->ignore($student->id)],
            'password' => ['required', 'string', 'min:6', 'max:100'],
            'dob' => ['required', 'date', 'before:today'],
            'address' => ['required', 'string', 'max:50'],
        ]);

        $student->update($request->only(['name', 'phone', 'password', 'dob', 'address']));

        // return redirect()->route('admin.students.index')->with('success', 'Student updated.');
        return redirect()->back()->with('success', 'Student updated.');
    }

    // public function updateEnrollment(Request $request, Student $student)
    // {
    //     $request->validateWithBag('student_enrollment', [
    //         'academic_year_id' => ['required', 'exists:academic_years,id'],
    //         'class_id' => ['required', 'exists:classes,id'],
    //     ]);

    //     $data = $request->only(['academic_year_id', 'class_id']);

    //     $enrollment = $student->enrollments()->latest('id')->first();

    //     if ($enrollment) {
    //         $enrollment->update($data);
    //     } else {
    //         Enrollment::create(array_merge($data, ['student_id' => $student->id]));
    //     }

    //     if ($request->expectsJson()) {
    //         return response()->json(['success' => true]);
    //     }

    //     return redirect()->route('admin.students.index')
    //         ->with('success', "Enrollment updated for {$student->name}.");
    // }

    public function updateEnrollment(Request $request, Student $student)
    {
        $current = $student->enrollments()->latest('id')->first();

        if (! $current) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No current enrollment found for this student.',
                ], 422);
            }

            return back()
                ->withErrors(['student_enrollment' => 'No current enrollment found for this student.'])
                ->withInput();
        }

        $request->validateWithBag('student_enrollment', [
            'academic_year_id' => ['nullable', 'exists:academic_years,id'],
            'class_id' => [
                'nullable',
                'exists:classes,id',
                function ($attribute, $value, $fail) use ($current): void {
                    if (empty($value)) {
                        return;
                    }
                    // Fixed grades are added in ascending order, so class id
                    // order matches the grade order. Same class (repeat) or
                    // higher class (promote) is allowed; lower is not.
                    if ((int) $value < (int) $current->class_id) {
                        $fail('The new class/grade cannot be lower than the current class/grade.');
                    }
                },
            ],
        ]);

        $data = array_filter(
            $request->only(['academic_year_id', 'class_id']),
            fn ($value) => $value !== null && $value !== ''
        );

        if (empty($data)) {
            return back();
            // ->withErrors(['academic_year_id' => 'Choose at least a new academic year or class.'], 'student_enrollment')
            // ->withInput();
        }
        $current->update($data);

        if ($request->expectsJson()) {
            return response()->json(['success' => true]);
        }

        // return redirect()->route('admin.students.index')
        //     ->with('success', "Enrollment updated for {$student->name}.");
        return redirect()->back()->with('success', "Enrollment updated for {$student->name}.");
    }

    public function destroy(Student $student)
    {
        $student->delete();

        // return redirect()->route('admin.students.index')
        //     ->with('success', 'Student and enrollment records deleted.');
        return redirect()->back()->with('success', 'Student and enrollment records deleted.');
    }

    public function bulkAssign(Request $request)
    {
        $students = Student::query()
            ->with(['enrollments.academicYear', 'enrollments.schoolClass'])
            ->when(
                $request->filled('current_year_id') || $request->filled('current_class_id'),
                function ($query) use ($request) {
                    $query->whereHas('enrollments', function ($enrollment) use ($request) {
                        $enrollment
                            ->when(
                                $request->filled('current_year_id'),
                                fn ($e) => $e->where('academic_year_id', $request->current_year_id)
                            )
                            ->when(
                                $request->filled('current_class_id'),
                                fn ($e) => $e->where('class_id', $request->current_class_id)
                            );
                    });
                }
            )
            ->orderBy('name')
            ->get();

        return view('pages.admin.students-bulk-assign', [
            'students' => $students,
            'academicYears' => AcademicYear::orderByDesc('year_name')->get(),
            'classes' => SchoolClass::orderBy('id')->get(),
        ]);
    }

    public function bulkAssignUpdate(Request $request)
    {
        $data = $request->validateWithBag('bulk_assign', [
            'student_ids' => ['required', 'array', 'min:1'],
            'student_ids.*' => ['integer', 'exists:students,id'],
            'academic_year_id' => ['nullable', 'exists:academic_years,id'],
            'class_id' => [
                'nullable',
                'exists:classes,id',
                function ($attribute, $value, $fail) use ($request): void {
                    if (empty($value)) {
                        return;
                    }

                    $ids = (array) $request->input('student_ids', []);

                    if (empty($ids)) {
                        return;
                    }

                    // Latest enrollment per selected student = current class.
                    $currentClassIds = Enrollment::whereIn('student_id', $ids)
                        ->orderByDesc('id')
                        ->get(['student_id', 'class_id'])
                        ->unique('student_id')
                        ->pluck('class_id')
                        ->filter()
                        ->map(fn ($classId) => (int) $classId)
                        ->unique()
                        ->values();

                    if ($currentClassIds->isEmpty()) {
                        return;
                    }

                    // Students from different classes cannot be changed to one
                    // new class together; they can still change year only.
                    if ($currentClassIds->count() > 1) {
                        $fail('The selected students are in different classes. To change the class/grade, select students from the same class, or change only the academic year.');

                        return;
                    }

                    // Fixed grades are added in ascending order, so class id
                    // order matches the grade order. Same class (repeat) or
                    // higher class (promote) is allowed; lower is not.
                    if ($currentClassIds->first() > (int) $value) {
                        $fail("The new class/grade cannot be lower than a selected student's current class/grade.");
                    }
                },
            ],
        ], [
            'student_ids.required' => 'Select at least one student.',
            'student_ids.min' => 'Select at least one student.',
        ]);

        $ids = $data['student_ids'];
        $values = [];

        if (! empty($data['academic_year_id'])) {
            $values['academic_year_id'] = $data['academic_year_id'];
        }

        if (! empty($data['class_id'])) {
            $values['class_id'] = $data['class_id'];
        }

        if (empty($values)) {
            return back();
            // ->withErrors(['bulk_assign' => 'Choose at least a year or a class to assign.'])
            // ->withInput();
        }

        DB::transaction(function () use ($ids, $values) {
            // Students who already have an enrollment
            $already = Enrollment::whereIn('student_id', $ids)->pluck('student_id')->all();

            // 1. One UPDATE query for all of them
            Enrollment::whereIn('student_id', $ids)->update($values);

            // 2. Students with no enrollment yet get a new row
            foreach (array_diff($ids, $already) as $studentId) {
                Enrollment::create($values + ['student_id' => $studentId]);
            }
        });

        $labels = [];
        if (isset($values['academic_year_id'])) {
            $year = AcademicYear::find($values['academic_year_id']);
            $labels[] = $year ? $year->year_name : '?';
        } else {
            $labels[] = 'current year';
        }

        if (isset($values['class_id'])) {
            $class = SchoolClass::find($values['class_id']);
            $labels[] = $class ? $class->grade : '?';
        } else {
            $labels[] = 'current class';
        }

        return redirect()->back()
            ->with('success', count($ids).' student(s) assigned to '.implode(' / ', $labels).'.');
    }
}
