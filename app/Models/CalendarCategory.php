<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CalendarCategory extends Model
{
    public $timestamps = false;

    protected $fillable = ['name', 'slug'];

    public function calendars(): HasMany
    {
        return $this->hasMany(AcademicCalendar::class, 'category_id');
    }
}
