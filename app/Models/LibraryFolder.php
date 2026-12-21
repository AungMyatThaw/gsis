<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LibraryFolder extends Model
{
    public const UPDATED_AT = null;

    public const TYPE_FREE = 'free';

    public const TYPE_ADVANCED = 'advanced';

    protected $table = 'library_folder';

    protected $fillable = ['folder_name', 'access_type'];

    public function books(): HasMany
    {
        return $this->hasMany(LibraryBook::class, 'library_folder_id');
    }

    public function classes(): BelongsToMany
    {
        return $this->belongsToMany(SchoolClass::class, 'library_assign_table', 'library_folder_id', 'class_id');
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(LibraryAssignment::class, 'library_folder_id');
    }

    public function isFree(): bool
    {
        return $this->access_type === self::TYPE_FREE;
    }

    public function isAdvanced(): bool
    {
        return $this->access_type === self::TYPE_ADVANCED;
    }
}
