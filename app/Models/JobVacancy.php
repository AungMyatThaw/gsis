<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JobVacancy extends Model
{
    protected $fillable = [
        'title',
        'description',
        'published_at',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function publishedForHumans(): string
    {
        if (! $this->published_at) {
            return '';
        }

        if ($this->published_at->isToday()) {
            return 'Today';
        }

        if ($this->published_at->isYesterday()) {
            return 'Yesterday';
        }

        return $this->published_at->diffForHumans();
    }
}
