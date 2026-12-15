@props(['academicYears', 'classes'])

{{-- Add Student --}}
<x-admin.form-modal id="student-add-modal" title="Add New Student" :action="route('admin.students.store')" :open="$errors->hasBag('add_student')">
    <x-admin.field name="name" label="Student Name" id="student-add-name" bag="add_student" placeholder="e.g. John Doe"
        :maxlength="250" />
    <x-admin.field name="phone" label="Phone" id="student-add-phone" bag="add_student" placeholder="e.g. 09123456789"
        :maxlength="15" :digits="true" />

    <div class="app-field password-field-wrapper">
        <label for="student-add-password">Password</label>
        <div class="app-password-input">
            <input type="password" id="student-add-password" name="password" placeholder="••••••••" maxlength="255"
                required>
            <button type="button" class="btn-toggle-pw" id="toggle-add-password" title="Show/Hide password"
                aria-label="Toggle password visibility">
                <i class="fa-solid fa-eye" aria-hidden="true"></i>
            </button>
        </div>
        @error('password', 'add_student')
            <p class="app-error">{{ $message }}</p>
        @enderror
    </div>

    <x-admin.field name="dob" label="Date of Birth" type="date" id="student-add-dob" bag="add_student" />
    <x-admin.field name="address" label="Address" id="student-add-address" bag="add_student"
        placeholder="e.g. 123 Street, City" :maxlength="500" />

    <div class="app-field">
        <label>Academic Year</label>
        <select name="academic_year_id" id="student-add-year" required>
            <option value="">Select year</option>
            @foreach ($academicYears as $year)
                <option value="{{ $year->id }}">{{ $year->year_name }}</option>
            @endforeach
        </select>
        @error('academic_year_id', 'add_student')
            <p class="app-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="app-field">
        <label>Class / Grade</label>
        <select name="class_id" id="student-add-class" required>
            <option value="">Select class</option>
            @foreach ($classes as $class)
                <option value="{{ $class->id }}">{{ $class->grade }}</option>
            @endforeach
        </select>
        @error('class_id', 'add_student')
            <p class="app-error">{{ $message }}</p>
        @enderror
    </div>
</x-admin.form-modal>

{{-- Edit Student (details only — no class / year) --}}
<x-admin.form-modal id="student-edit-modal" title="Edit Student" method="PUT" submit="Save Changes" :action="old('student_id') ? route('admin.students.update', old('student_id')) : ''"
    :open="$errors->hasBag('edit_student')">
    <input type="hidden" name="student_id" value="{{ old('student_id') }}">
    <x-admin.field name="name" label="Student Name" id="student-edit-name" bag="edit_student"
        placeholder="e.g. John Doe" :maxlength="250" />
    <x-admin.field name="phone" label="Phone" id="student-edit-phone" bag="edit_student"
        placeholder="e.g. 09123456789" :maxlength="15" :digits="true" />
    <div class="app-field password-field-wrapper">
        <label for="student-edit-password">Password</label>
        <div class="app-password-input">
            <input type="password" id="student-edit-password" name="password" value="{{ old('password') }}"
                placeholder="••••••••" maxlength="255" required>
            <button type="button" class="btn-toggle-pw" id="toggle-edit-password" title="Show/Hide password"
                aria-label="Toggle password visibility">
                <i class="fa-solid fa-eye" aria-hidden="true"></i>
            </button>
        </div>
        @error('password', 'edit_student')
            <p class="app-error">{{ $message }}</p>
        @enderror
    </div>
    <x-admin.field name="dob" label="Date of Birth" type="date" id="student-edit-dob" bag="edit_student" />
    <x-admin.field name="address" label="Address" id="student-edit-address" bag="edit_student" placeholder="e.g. Insein"
        :maxlength="500" />
</x-admin.form-modal>

{{-- Update Academic Year & Grade (current -> new) --}}
<x-admin.form-modal id="student-year-grade-modal" title="Update Academic Year & Grade" method="PATCH"
    submit="Update Enrollment" :action="old('student_id') ? route('admin.students.enrollment', old('student_id')) : ''" :open="$errors->hasBag('student_enrollment')">
    <input type="hidden" name="student_id" value="{{ old('student_id') }}">

    {{-- Student name on top --}}
    <div class="app-field">
        <label>Student</label>
        <input type="text" name="student_name" id="student-yg-name" readonly value="{{ old('student_name') }}">
    </div>

    {{-- Current Year (from old data) --}}
    <div class="app-field">
        <label>Current Academic Year</label>
        <input type="text" name="current_year_name" id="student-yg-current-year" readonly
            value="{{ old('current_year_name') }}">
        <input type="hidden" name="current_year_id" value="{{ old('current_year_id') }}">
    </div>

    {{-- New Year (dropdown) --}}
    <div class="app-field">
        <label>New Academic Year</label>
        <select name="academic_year_id" id="student-yg-new-year" required>
            <option value="">Select year</option>
            @foreach ($academicYears as $year)
                <option value="{{ $year->id }}" {{ old('academic_year_id') == $year->id ? 'selected' : '' }}>
                    {{ $year->year_name }}
                </option>
            @endforeach
        </select>
        @error('academic_year_id', 'student_enrollment')
            <p class="app-error">{{ $message }}</p>
        @enderror
    </div>

    {{-- Current Grade (from old data) --}}
    <div class="app-field">
        <label>Current Class / Grade</label>
        <input type="text" name="current_class_name" id="student-yg-current-class" readonly
            value="{{ old('current_class_name') }}">
        <input type="hidden" name="current_class_id" value="{{ old('current_class_id') }}">
    </div>

    {{-- New Grade (dropdown) --}}
    <div class="app-field">
        <label>New Class / Grade</label>
        <select name="class_id" id="student-yg-new-class" required>
            <option value="">Select class</option>
            @foreach ($classes as $class)
                <option value="{{ $class->id }}" {{ old('class_id') == $class->id ? 'selected' : '' }}>
                    {{ $class->grade }}
                </option>
            @endforeach
        </select>
        @error('class_id', 'student_enrollment')
            <p class="app-error">{{ $message }}</p>
        @enderror
    </div>
</x-admin.form-modal>
