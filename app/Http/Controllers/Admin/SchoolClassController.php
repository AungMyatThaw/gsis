<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SchoolClassController extends Controller
{
    private function messages(): array
    {
        return [
            'grade.required' => 'Please enter a class name.',
            'grade.max'      => 'The class name is too long.',
            'grade.unique'   => 'This class already exists.',
        ];
    }

    public function store(Request $request)
    {
        $request->validateWithBag('add_class', [
            'grade' => ['required', 'string', 'max:50', 'unique:classes,grade'],
        ], $this->messages());

        SchoolClass::create($request->only('grade'));

        return redirect()->route('admin.classes.index')->with('success', 'Class added.');
    }

    public function update(Request $request, SchoolClass $schoolClass)
    {
        $request->validateWithBag('edit_class', [
            'grade' => [
                'required',
                'string',
                'max:50',
                Rule::unique('classes', 'grade')->ignore($schoolClass->id),
            ],
        ], $this->messages());

        $schoolClass->update($request->only('grade'));

        return redirect()->route('admin.classes.index')->with('success', 'Class updated.');
    }

    public function destroy(SchoolClass $schoolClass)
    {
        if ($schoolClass->enrollments()->exists()) {
            return redirect()->route('admin.classes.index')
                ->with('error', 'This class has students assigned, so it cannot be deleted.');
        }

        $schoolClass->delete();

        return redirect()->route('admin.classes.index')->with('success', 'Class deleted.');
    }
}
