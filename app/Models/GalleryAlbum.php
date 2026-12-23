<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GalleryAlbum extends Model
{
    protected $fillable = ['title', 'event_date'];

    /**
     * Get the images belonging to the album.
     */
    public function galleries(): HasMany
    {
        return $this->hasMany(Gallery::class, 'album_id');
    }
}
