@props(['academicYears', 'classes', 'townships'])

{{-- Add Student --}}
<x-admin.form-modal id="student-add-modal" title="Add New Student" :action="route('admin.students.store')" :open="$errors->hasBag('add_student')">
    <x-admin.field name="name" label="Student Name" id="student-add-name" bag="add_student" placeholder="e.g. John Doe"
        :maxlength="250" />
    <x-admin.field name="phone" label="Phone" id="student-add-phone" bag="add_student" placeholder="e.g. 09123456789"
        :maxlength="15" :digits="true" />

    <div class="app-field password-field-wrapper">
        <label for="student-add-password">Password <span class="alert-pw-text">(Minimum 6 characters!)</span></label>
        <div class="app-password-input">
            <input type="password" id="student-add-password" name="password"
                value="{{ $errors->hasBag('add_student') ? old('password') : '' }}" placeholder="••••••••"
                maxlength="255" required>
            <button type="button" class="btn-toggle-pw" id="toggle-add-password" title="Show/Hide password"
                aria-label="Toggle password visibility">
                <i class="fa-solid fa-eye" aria-hidden="true"></i>
            </button>
        </div>
        @error('password', 'add_student')
            <p class="app-error">{{ $message }}</p>
        @enderror
    </div>

    <x-admin.field name="dob" label="Date of Birth" type="date" id="student-add-dob" bag="add_student"
        :max="today()->subDay()->format('Y-m-d')" />
    {{-- <x-admin.field name="address" label="Address" id="student-add-address" bag="add_student"
        placeholder="e.g. 123 Street, City" :maxlength="500" /> --}}
    <div class="app-field">
        <label for="student-add-address">Township / Address</label>
        <select name="address" id="student-add-address" class="township-searchable" required>
            <option value="">Select township</option>
            @if ($errors->hasBag('add_student') && old('address') && !$townships->contains(old('address')))
                <option value="{{ old('address') }}" selected>{{ old('address') }}</option>
            @endif
            @foreach ($townships as $township)
                <option value="{{ $township }}" @selected($errors->hasBag('add_student') && old('address') === $township)>
                    {{ $township }}
                </option>
            @endforeach
        </select>
        @error('address', 'add_student')
            <p class="app-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="app-field">
        <label>Academic Year</label>
        <select name="academic_year_id" id="student-add-year" required>
            <option value="">Select year</option>
            @foreach ($academicYears as $year)
                <option value="{{ $year->id }}" @selected($errors->hasBag('add_student') && old('academic_year_id') == $year->id)>
                    {{ $year->year_name }}
                </option>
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
                <option value="{{ $class->id }}" @selected($errors->hasBag('add_student') && old('class_id') == $class->id)>
                    {{ $class->grade }}
                </option>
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
        <label for="student-edit-password">Password <span class="alert-pw-text">(Minimum 6 characters!)</span></label>
        <div class="app-password-input">
            <input type="password" id="student-edit-password" name="password"
                value="{{ $errors->hasBag('edit_student') ? old('password') : '' }}" placeholder="••••••••"
                maxlength="255" required>
            <button type="button" class="btn-toggle-pw" id="toggle-edit-password" title="Show/Hide password"
                aria-label="Toggle password visibility">
                <i class="fa-solid fa-eye" aria-hidden="true"></i>
            </button>
        </div>
        @error('password', 'edit_student')
            <p class="app-error">{{ $message }}</p>
        @enderror
    </div>
    <x-admin.field name="dob" label="Date of Birth" type="date" id="student-edit-dob" bag="edit_student"
        :max="today()->subDay()->format('Y-m-d')" />
    {{-- <x-admin.field name="address" label="Address" id="student-edit-address" bag="edit_student" placeholder="e.g. Insein"
        :maxlength="500" /> --}}
    <div class="app-field">
        <label for="student-edit-address">Township / Address</label>
        <select name="address" id="student-edit-address" class="township-searchable" required>
            <option value="">Select township</option>
            @if ($errors->hasBag('edit_student') && old('address') && !$townships->contains(old('address')))
                <option value="{{ old('address') }}" selected>{{ old('address') }}</option>
            @endif
            @foreach ($townships as $township)
                <option value="{{ $township }}" @selected($errors->hasBag('edit_student') && old('address') === $township)>
                    {{ $township }}
                </option>
            @endforeach
        </select>
        @error('address', 'edit_student')
            <p class="app-error">{{ $message }}</p>
        @enderror
    </div>

</x-admin.form-modal>

{{-- Update Academic Year & Grade (current -> new) --}}
<x-admin.form-modal id="student-year-grade-modal" title="Update Academic Year & Grade" method="PATCH"
    submit="Update Enrollment" :action="old('student_id') ? route('admin.students.enrollment', old('student_id')) : ''" :open="$errors->hasBag('student_enrollment')">
    <input type="hidden" name="student_id" value="{{ old('student_id') }}">

    {{-- Student name on top (full width, display-only — not edited here) --}}
    <div class="app-field yg-name">
        <label>Student</label>
        <span class="yg-display" id="student-yg-name-display">{{ old('student_name') }}</span>
    </div>

    {{-- Side-by-side comparison: Current vs New --}}
    <div class="yg-compare">
        <div class="yg-col yg-col--current">
            <span class="yg-col-label">Current</span>

            <div class="app-field yg-field--current">
                <label>Academic Year</label>
                <span class="yg-display"
                    id="student-yg-current-year-display">{{ old('current_year_name') ?? '-' }}</span>
                <input type="hidden" name="current_year_id" value="{{ old('current_year_id') }}">
            </div>

            <div class="app-field yg-field--current">
                <label>Class / Grade</label>
                <span class="yg-display"
                    id="student-yg-current-class-display">{{ old('current_class_name') ?? '-' }}</span>
                <input type="hidden" name="current_class_id" value="{{ old('current_class_id') }}">
            </div>
        </div>

        <div class="yg-arrow" aria-hidden="true">&rarr;</div>

        <div class="yg-col yg-col--new">
            <span class="yg-col-label">New</span>

            <div class="app-field yg-field--new">
                <label>Academic Year</label>
                <select name="academic_year_id" id="student-yg-new-year">
                    <option value="">— Keep current —</option>
                    @foreach ($academicYears as $year)
                        <option value="{{ $year->id }}" @selected($errors->hasBag('student_enrollment') && old('academic_year_id') == $year->id)>
                            {{ $year->year_name }}
                        </option>
                    @endforeach
                </select>
                @error('academic_year_id', 'student_enrollment')
                    <p class="app-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="app-field yg-field--new">
                <label>Class / Grade</label>
                <select name="class_id" id="student-yg-new-class">
                    <option value="">— Keep current —</option>
                    @foreach ($classes as $class)
                        <option value="{{ $class->id }}" @selected($errors->hasBag('student_enrollment') && old('class_id') == $class->id)>
                            {{ $class->grade }}
                        </option>
                    @endforeach
                </select>
                @error('class_id', 'student_enrollment')
                    <p class="app-error">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </div>
</x-admin.form-modal>
