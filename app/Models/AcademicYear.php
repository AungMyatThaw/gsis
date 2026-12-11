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
}
