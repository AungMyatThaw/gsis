<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    protected $fillable = ['name', 'phone', 'password', 'dob', 'address'];

    protected $hidden = ['password'];

    protected function casts(): array
    {
        return [
            'dob'      => 'date',
        ];
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function currentEnrollment()
    {
        return $this->enrollments()->latest('id')->first();
    }
}
