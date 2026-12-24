<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AcademicYear extends Model
{
    public $timestamps = false;

    protected $fillable = ['year_name'];

    public function calendars(): HasMany
    {
        return $this->hasMany(AcademicCalendar::class);
    }
    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function academicCalendars(): HasMany
    {
        return $this->hasMany(AcademicCalendar::class);
    }


    /**
     * Returns null when the year has no links and can be deleted.
     * Otherwise returns the sentence explaining why it is blocked.
     */

    public function deletionBlockedMessage(int $enrollments, int $calendars): ?string
    {
        if ($enrollments === 0 && $calendars === 0) {
            return null;
        }

        $uses = [];

        if ($enrollments > 0) {
            $uses[] = $enrollments . ' student enrollment(s)';
        }

        if ($calendars > 0) {
            $uses[] = $calendars . ' academic calendar(s)';
        }

        return 'This academic year cannot be deleted because it is used by ' . implode(' and ', $uses) . '.';
    }
}
