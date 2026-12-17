<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LibraryBook extends Model
{
    public const UPDATED_AT = null;

    protected $table = 'libraries';

    protected $fillable = ['library_folder_id', 'book_name', 'book_path', 'file_size', 'file_type'];

    public function folder(): BelongsTo
    {
        return $this->belongsTo(LibraryFolder::class, 'library_folder_id');
    }
}
