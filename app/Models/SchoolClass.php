<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SchoolClass extends Model
{
    public $timestamps = false;

    protected $table = 'classes';

    protected $fillable = ['grade'];

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class, 'class_id');
    }

    public function libraryAssignments(): HasMany
    {
        return $this->hasMany(LibraryAssignment::class, 'class_id');
    }
}
