<?php

namespace App\Http\Controllers;

use App\Models\GalleryAlbum;
use Illuminate\Support\Str;
use Illuminate\View\View;

class GalleryController extends Controller
{
    /**
     * Display paginated gallery albums (9 per page).
     */
    public function index(): View
    {
        $images = GalleryAlbum::with('galleries')
            ->orderByRaw("COALESCE(STR_TO_DATE(CONCAT('01 ', event_date), '%d %b %Y'), DATE(created_at)) DESC")
            ->orderByDesc('id')
            ->paginate(9)
            ->through(fn(GalleryAlbum $album): array => $this->formatAlbum($album));

        return view('pages.gallery', compact('images'));
    }

    /**
     * Display paginated images in a single gallery album (9 per page, cover first).
     */
    public function show(string $slug): View
    {
        $albumId = $this->extractAlbumId($slug);

        $albumModel = $albumId !== null
            ? GalleryAlbum::withCount('galleries')->find($albumId)
            : null;

        abort_if($albumModel === null, 404);

        $photos = $albumModel->galleries()
            ->orderByDesc('is_cover')
            ->orderBy('id')
            ->paginate(9);

        $allPhotoIds = $albumModel->galleries()
            ->orderByDesc('is_cover')
            ->orderBy('id')
            ->pluck('id')
            ->all();

        $displayDate = $albumModel->event_date ?: ($albumModel->created_at?->format('M Y') ?? date('M Y'));
        [$month, $year] = array_pad(explode(' ', $displayDate, 2), 2, '');

        $album = [
            'id' => $albumModel->id,
            'slug' => Str::slug($albumModel->title) . '-' . $albumModel->id,
            'title' => $albumModel->title,
            'date' => $displayDate,
            'month' => $month ?: date('M'),
            'year' => $year ?: date('Y'),
            'total_photos' => $albumModel->galleries_count,
            'all_photo_ids' => $allPhotoIds,
        ];

        return view('pages.multipleGallery', compact('album', 'photos'));
    }

    /**
     * Format a GalleryAlbum model into the array shape expected by gallery views.
     *
     * @return array{
     *     id: int,
     *     slug: string,
     *     path: string,
     *     images: array<int, string>,
     *     gallery_items: array<int, array{id: int, path: string, is_cover: bool}>,
     *     title: string,
     *     date: string
     * }
     */
    private function formatAlbum(GalleryAlbum $album): array
    {
        $orderedGalleries = $album->galleries
            ->sortByDesc('is_cover')
            ->values();

        $imagePaths = $orderedGalleries
            ->pluck('image_path')
            ->values()
            ->all();

        return [
            'id' => $album->id,
            'slug' => Str::slug($album->title) . '-' . $album->id,
            'path' => $imagePaths[0] ?? 'images/gallery/image1.jpeg',
            'images' => $imagePaths,
            'gallery_items' => $orderedGalleries->map(fn($gallery): array => [
                'id' => $gallery->id,
                'path' => $gallery->image_path,
                'is_cover' => $gallery->is_cover,
            ])->all(),
            'title' => $album->title,
            'date' => $album->event_date ?: ($album->created_at?->format('M Y') ?? date('M Y')),
        ];
    }

    /**
     * Extract the numeric album ID from a slug such as "planting-day-1" or "1".
     */
    private function extractAlbumId(string $slug): ?int
    {
        if (ctype_digit($slug)) {
            return (int) $slug;
        }

        if (preg_match('/-(\d+)$/', $slug, $matches) === 1) {
            return (int) $matches[1];
        }

        return null;
    }
}
