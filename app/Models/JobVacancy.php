<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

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

    /**
     * Render the description Markdown as safe HTML for the details page.
     */
    public function descriptionHtml(): string
    {
        return Str::markdown((string) $this->description, [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
            'renderer' => [
                'soft_break' => "<br />\n",
            ],
        ]);
    }

    /**
     * Get a plain-text version of the description for job cards.
     */
    public function plainDescription(): string
    {
        $text = html_entity_decode(
            strip_tags($this->descriptionHtml()),
            ENT_QUOTES | ENT_HTML5,
            'UTF-8'
        );

        return trim((string) preg_replace('/\s+/u', ' ', $text));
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
