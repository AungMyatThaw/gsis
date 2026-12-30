<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class News extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'content',
        'published_at',
        'created_by',
        'updated_by',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    /**
     * Get all images associated with this news item, cover image first.
     */
    public function images(): HasMany
    {
        return $this->hasMany(NewsImage::class, 'news_id')
            ->orderByDesc('is_cover')
            ->orderBy('id');
    }

    /**
     * Get the cover image for this news item.
     */
    public function coverImage(): HasOne
    {
        return $this->hasOne(NewsImage::class, 'news_id')
            ->where('is_cover', true);
    }
}
