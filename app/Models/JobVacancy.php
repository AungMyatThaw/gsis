<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;
use Mews\Purifier\Facades\Purifier;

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
     * Render the description as safe HTML for the details page.
     * New records store HTML; old records may still contain Markdown.
     */
    public function descriptionHtml(): string
    {
        $raw = (string) $this->description;

        // No HTML tags found -> treat as legacy Markdown and convert it.
        if (! preg_match('/<(p|br|strong|b|em|i|u|s|ul|ol|li|h[1-6]|blockquote|a|span)\b/i', $raw)) {
            $raw = Str::markdown($raw, [
                'html_input' => 'strip',
                'allow_unsafe_links' => false,
                'renderer' => [
                    'soft_break' => "<br />\n",
                ],
            ]);
        }

        return Purifier::clean($raw, 'job_description');
    }

    /**
     * HTML used to prefill the Quill editor when editing an old or new post.
     */
    public function descriptionForEditor(): string
    {
        return $this->descriptionHtml();
    }

    /**
     * Get a plain-text version of the description for job cards.
     */
    public function plainDescription(): string
    {
        $html = (string) preg_replace(
            '/<\s*\/?\s*(?:p|div|br|li|ul|ol|h[1-6]|blockquote|td|th|tr)\b[^>]*>/i',
            ' ',
            $this->descriptionHtml()
        );

        $text = html_entity_decode(
            strip_tags($html),
            ENT_QUOTES | ENT_HTML5,
            'UTF-8'
        );

        return trim((string) preg_replace('/\s+/u', ' ', $text));
    }

    public function descriptionExcerpt(int $sentences = 2): string
    {
        $text = $this->plainDescription();

        if ($text === '') {
            return '';
        }

        $parts = preg_split('/(?<=[.!?])\s+/u', $text, -1, PREG_SPLIT_NO_EMPTY);

        if (! is_array($parts) || count($parts) <= $sentences) {
            return $text;
        }

        return implode(' ', array_slice($parts, 0, $sentences)).'…';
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
