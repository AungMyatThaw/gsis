<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AcademicCalendar extends Model
{
    protected $table = 'academic_calendars';

    const UPDATED_AT = null;

    protected $fillable = ['category_id', 'academic_year_id', 'title', 'file_path'];

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }
}
