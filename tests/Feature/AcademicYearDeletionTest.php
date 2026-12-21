<?php

namespace Tests\Feature;

use App\Models\AcademicCalendar;
use App\Models\AcademicYear;
use App\Models\Enrollment;
use App\Models\SchoolClass;
use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AcademicYearDeletionTest extends TestCase
{
    use RefreshDatabase;

    private function addEnrollment(AcademicYear $year): void
    {
        $student = Student::create([
            'name' => 'Test Student',
            'phone' => '09123456789',
            'password' => 'secret1',
            'dob' => '2010-01-01',
            'address' => 'Yangon',
        ]);

        $class = SchoolClass::create(['grade' => 'Grade-1']);

        Enrollment::create([
            'student_id' => $student->id,
            'academic_year_id' => $year->id,
            'class_id' => $class->id,
        ]);
    }

    private function addCalendar(AcademicYear $year): void
    {
        $categoryId = DB::table('calendar_categories')->insertGetId(['name' => 'Test']);

        AcademicCalendar::create([
            'category_id' => $categoryId,
            'academic_year_id' => $year->id,
            'title' => 'Test Calendar',
            'file_path' => 'assets/calendars/test.pdf',
        ]);
    }

    public function test_unused_year_can_be_deleted(): void
    {
        $year = AcademicYear::create(['year_name' => '2026-2027']);

        $response = $this->delete(route('admin.academic-years.destroy', $year));

        $response->assertRedirect(route('admin.classes.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('academic_years', ['id' => $year->id]);
    }

    public function test_year_with_enrollments_cannot_be_deleted(): void
    {
        $year = AcademicYear::create(['year_name' => '2026-2027']);
        $this->addEnrollment($year);

        $response = $this->delete(route('admin.academic-years.destroy', $year));

        $response->assertRedirect(route('admin.classes.index'));
        $response->assertSessionHas('error', fn (string $message) => str_contains($message, 'student enrollment'));
        $this->assertDatabaseHas('academic_years', ['id' => $year->id]);
    }

    public function test_year_with_calendars_cannot_be_deleted(): void
    {
        $year = AcademicYear::create(['year_name' => '2026-2027']);
        $this->addCalendar($year);

        $response = $this->delete(route('admin.academic-years.destroy', $year));

        $response->assertRedirect(route('admin.classes.index'));
        $response->assertSessionHas('error', fn (string $message) => str_contains($message, 'academic calendar'));
        $this->assertDatabaseHas('academic_years', ['id' => $year->id]);
    }

    public function test_year_with_both_links_cannot_be_deleted(): void
    {
        $year = AcademicYear::create(['year_name' => '2026-2027']);
        $this->addEnrollment($year);
        $this->addCalendar($year);

        $response = $this->delete(route('admin.academic-years.destroy', $year));

        $response->assertRedirect(route('admin.classes.index'));
        $response->assertSessionHas('error', function (string $message) {
            return str_contains($message, 'student enrollment')
                && str_contains($message, 'academic calendar');
        });
        $this->assertDatabaseHas('academic_years', ['id' => $year->id]);
    }

    public function test_classes_page_marks_only_linked_years_as_blocked(): void
    {
        $unusedYear = AcademicYear::create(['year_name' => '2025-2026']);
        $linkedYear = AcademicYear::create(['year_name' => '2026-2027']);
        $this->addCalendar($linkedYear);

        $response = $this->get(route('admin.classes.index'));

        $response->assertOk();
        $response->assertSee('data-blocked-message=', false);
        $response->assertSee('used by 1 academic calendar(s)', false);
        $this->assertSame(
            1,
            substr_count($response->getContent(), 'data-blocked-message='),
            'Only the linked year should render a blocked-delete button.',
        );
        $response->assertSee($unusedYear->year_name);
        $response->assertSee($linkedYear->year_name);
    }
}
