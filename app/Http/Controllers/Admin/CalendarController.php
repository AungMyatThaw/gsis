<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicCalendar;
use App\Models\AcademicYear;
use App\Models\CalendarCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CalendarController extends Controller
{
    public function filterAdmin(string $type = 'all', ?string $year = null)
    {
        return view('pages.admin.calendars.admin_calendar', array_merge(
            $this->buildData($type, $year),
            [
                'categories' => CalendarCategory::orderBy('id')->get(),
                'academicYears' => AcademicYear::orderBy('year_name')->get(),
            ]
        ));
    }

    public function store(Request $request)
    {
        $contentLength = (int) ($_SERVER['CONTENT_LENGTH'] ?? 0);
        $postMax = $this->iniBytes((string) ini_get('post_max_size'));

        if ($contentLength > 0 && $postMax > 0 && $contentLength > $postMax && empty($_POST) && empty($_FILES)) {
            throw ValidationException::withMessages([
                'file' => 'The file is too large for the server (limit: '.ini_get('post_max_size').').',
            ])->errorBag('calendar');
        }

        $folders = ['all', 'primary', 'secondary', 'preIGCSE'];

        $validated = $request->validateWithBag('calendar', [
            'category_id' => ['required', 'integer', Rule::exists('calendar_categories', 'id')->whereIn('slug', $folders)],
            'academic_year_id' => ['required', 'integer', 'exists:academic_years,id'],
            'title' => ['required', 'string', 'max:250'],
            'file' => [
                'required',
                'file',
                'mimetypes:application/pdf,image/jpeg,image/png,image/gif,image/webp,image/bmp,image/x-ms-bmp,image/tiff,image/avif,image/heic,image/heif',
                'max:20480',
            ],
        ]);

        $uploaded = $request->file('file');
        $mimeType = (string) $uploaded->getMimeType();
        $isPdf = $mimeType === 'application/pdf';

        $title = trim($validated['title']);

        // Folder comes from the category, not the title
        $folder = CalendarCategory::findOrFail($validated['category_id'])->slug;
        $directory = public_path('assets/calendars/'.$folder);
        File::ensureDirectoryExists($directory);

        // File name comes from the title, minus characters that break paths or URLs
        $safe = preg_replace('/[\\\\\/:*?"<>|#%!\[\]\x00-\x1F]+/u', ' ', $title);
        $safe = trim(mb_strcut($safe, 0, 150), ' .') ?: 'calendar';

        // Don't overwrite an existing file with the same title
        $fileName = $safe;
        $suffix = 2;
        while (file_exists("{$directory}/{$fileName}.pdf") || file_exists("{$directory}/{$fileName}.jpg")) {
            $fileName = $safe.'-'.$suffix++;
        }

        $pdfFile = "{$directory}/{$fileName}.pdf";
        $jpgFile = "{$directory}/{$fileName}.jpg";
        $relative = "assets/calendars/{$folder}/{$fileName}";

        if ($isPdf) {
            $uploaded->move($directory, "{$fileName}.pdf");
            $pdfPath = "{$relative}.pdf";
            $imagePath = $this->convertPdfToJpeg($pdfFile, $jpgFile) ? "{$relative}.jpg" : null;
        } else {
            $sourcePath = $uploaded->getRealPath();
            if ($sourcePath === false || $sourcePath === '') {
                throw new \RuntimeException('Unable to read uploaded image file.');
            }

            $this->saveUploadedImageAsJpeg($sourcePath, $jpgFile, $mimeType);
            $this->convertJpegToPdf($jpgFile, $pdfFile);
            $pdfPath = "{$relative}.pdf";
            $imagePath = "{$relative}.jpg";
        }

        AcademicCalendar::create([
            'category_id' => $validated['category_id'],
            'academic_year_id' => $validated['academic_year_id'],
            'title' => $title,
            'folder' => $folder,
            'pdf_path' => $pdfPath,
            'image_path' => $imagePath,
        ]);

        $message = 'Calendar uploaded successfully.';
        if (! $imagePath) {
            $message .= ' PDF saved, but JPEG preview could not be generated on this server.';
        }

        return redirect()->route('admin.calendar')->with('success', $message);
    }

     private function buildData(string $type = 'all', ?string $year = null): array
    {
        $query = AcademicCalendar::query()->with(['category', 'academicYear']);

        if ($type !== 'all') {
            $category = CalendarCategory::where('slug', $type)->first();

            if (! $category) {
                abort(404);
            }

            $query->where('category_id', $category->id);
        }

        if ($year !== null) {
            $academicYear = AcademicYear::where('year_name', $year)->first();

            if (! $academicYear) {
                abort(404);
            }

            $query->where('academic_year_id', $academicYear->id);
        }

        $records = $query->get()
            ->sortBy(fn (AcademicCalendar $calendar) => implode('|', [
                $calendar->category?->name ?? '',
                $calendar->academicYear?->year_name ?? '',
                $calendar->title,
            ]))
            ->values();

        $data = [];
        foreach ($records as $record) {
            $slug = $record->category?->slug ?: Str::slug($record->category?->name ?? 'calendar');

            $data[$slug][] = [
                'id' => $record->id,
                'filename' => $record->title,
                'title' => $record->title,
                'category' => $record->category?->name ?? ucfirst($slug),
                'fileURL' => $record->pdf_path ?: $record->image_path,
                'image' => $record->image_path,
                'year' => $record->academicYear?->year_name ?? '',
            ];
        }

        return [
            'calendars' => $data,
            'title' => $type === 'all'
                ? 'Academic Calendars'
                : ($data[$type][0]['category'] ?? ucfirst($type)),
            'type' => $type,
            'year' => $year,
        ];
    }


}