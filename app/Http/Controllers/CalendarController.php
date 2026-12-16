<?php

namespace App\Http\Controllers;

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
    public function filter(string $type = 'all', ?string $year = null)
    {
        return view('pages.calendar', array_merge(
            $this->buildData($type, $year),
            [
                'academicYears' => AcademicYear::orderBy('year_name')->get(),
            ]
        ));
    }

    // public function filterAdmin(string $type = 'all', ?string $year = null)
    // {
    //     return view('pages.admin.calendars.admin_calendar', array_merge(
    //         $this->buildData($type, $year),
    //         [
    //             'categories' => CalendarCategory::orderBy('id')->get(),
    //             'academicYears' => AcademicYear::orderBy('year_name')->get(),
    //         ]
    //     ));
    // }

    // public function store(Request $request)
    // {
    //     $contentLength = (int) ($_SERVER['CONTENT_LENGTH'] ?? 0);
    //     $postMax = $this->iniBytes((string) ini_get('post_max_size'));

    //     if ($contentLength > 0 && $postMax > 0 && $contentLength > $postMax && empty($_POST) && empty($_FILES)) {
    //         throw ValidationException::withMessages([
    //             'file' => 'The file is too large for the server (limit: '.ini_get('post_max_size').').',
    //         ])->errorBag('calendar');
    //     }

    //     $folders = ['all', 'primary', 'secondary', 'preIGCSE'];

    //     $validated = $request->validateWithBag('calendar', [
    //         'category_id' => ['required', 'integer', Rule::exists('calendar_categories', 'id')->whereIn('slug', $folders)],
    //         'academic_year_id' => ['required', 'integer', 'exists:academic_years,id'],
    //         'title' => ['required', 'string', 'max:250'],
    //         'file' => [
    //             'required',
    //             'file',
    //             'mimetypes:application/pdf,image/jpeg,image/png,image/gif,image/webp,image/bmp,image/x-ms-bmp,image/tiff,image/avif,image/heic,image/heif',
    //             'max:20480',
    //         ],
    //     ]);

    //     $uploaded = $request->file('file');
    //     $mimeType = (string) $uploaded->getMimeType();
    //     $isPdf = $mimeType === 'application/pdf';

    //     $title = trim($validated['title']);

    //     // Folder comes from the category, not the title
    //     $folder = CalendarCategory::findOrFail($validated['category_id'])->slug;
    //     $directory = public_path('assets/calendars/'.$folder);
    //     File::ensureDirectoryExists($directory);

    //     // File name comes from the title, minus characters that break paths or URLs
    //     $safe = preg_replace('/[\\\\\/:*?"<>|#%!\[\]\x00-\x1F]+/u', ' ', $title);
    //     $safe = trim(mb_strcut($safe, 0, 150), ' .') ?: 'calendar';

    //     // Don't overwrite an existing file with the same title
    //     $fileName = $safe;
    //     $suffix = 2;
    //     while (file_exists("{$directory}/{$fileName}.pdf") || file_exists("{$directory}/{$fileName}.jpg")) {
    //         $fileName = $safe.'-'.$suffix++;
    //     }

    //     $pdfFile = "{$directory}/{$fileName}.pdf";
    //     $jpgFile = "{$directory}/{$fileName}.jpg";
    //     $relative = "assets/calendars/{$folder}/{$fileName}";

    //     if ($isPdf) {
    //         $uploaded->move($directory, "{$fileName}.pdf");
    //         $pdfPath = "{$relative}.pdf";
    //         $imagePath = $this->convertPdfToJpeg($pdfFile, $jpgFile) ? "{$relative}.jpg" : null;
    //     } else {
    //         $sourcePath = $uploaded->getRealPath();
    //         if ($sourcePath === false || $sourcePath === '') {
    //             throw new \RuntimeException('Unable to read uploaded image file.');
    //         }

    //         $this->saveUploadedImageAsJpeg($sourcePath, $jpgFile, $mimeType);
    //         $this->convertJpegToPdf($jpgFile, $pdfFile);
    //         $pdfPath = "{$relative}.pdf";
    //         $imagePath = "{$relative}.jpg";
    //     }

    //     AcademicCalendar::create([
    //         'category_id' => $validated['category_id'],
    //         'academic_year_id' => $validated['academic_year_id'],
    //         'title' => $title,
    //         'folder' => $folder,
    //         'pdf_path' => $pdfPath,
    //         'image_path' => $imagePath,
    //     ]);

    //     $message = 'Calendar uploaded successfully.';
    //     if (! $imagePath) {
    //         $message .= ' PDF saved, but JPEG preview could not be generated on this server.';
    //     }

    //     return redirect()->route('admin.calendar')->with('success', $message);
    // }

    private function saveUploadedImageAsJpeg(string $sourcePath, string $jpegPath, string $mimeType): void
    {
        $normalizedMime = strtolower(trim($mimeType));

        if (in_array($normalizedMime, ['image/jpeg', 'image/jpg', 'image/pjpeg'], true)) {
            if (! @copy($sourcePath, $jpegPath)) {
                throw new \RuntimeException('Unable to save uploaded JPEG file.');
            }

            return;
        }

        if (class_exists(\Imagick::class)) {
            try {
                $imagick = new \Imagick;
                $imagick->readImage($sourcePath);
                if (method_exists($imagick, 'autoOrientImage')) {
                    $imagick->autoOrientImage();
                }
                $imagick->setImageBackgroundColor('white');
                $imagick = $imagick->mergeImageLayers(\Imagick::LAYERMETHOD_FLATTEN);
                $imagick->setImageFormat('jpeg');
                $imagick->setImageCompressionQuality(90);
                $imagick->writeImage($jpegPath);
                $imagick->clear();
                $imagick->destroy();

                if (file_exists($jpegPath)) {
                    return;
                }
            } catch (\Throwable) {
                // Fall through to other strategies.
            }
        }

        if (function_exists('imagecreatefromstring')) {
            $data = @file_get_contents($sourcePath);
            if ($data !== false) {
                $image = @imagecreatefromstring($data);
                if ($image !== false) {
                    $width = imagesx($image);
                    $height = imagesy($image);
                    $canvas = imagecreatetruecolor($width, $height);
                    $white = imagecolorallocate($canvas, 255, 255, 255);
                    imagefill($canvas, 0, 0, $white);
                    imagecopy($canvas, $image, 0, 0, 0, 0, $width, $height);
                    $saved = imagejpeg($canvas, $jpegPath, 90);
                    imagedestroy($canvas);
                    imagedestroy($image);

                    if ($saved && file_exists($jpegPath)) {
                        return;
                    }
                }
            }
        }

        $magick = $this->findExecutable('magick');
        if ($magick !== null) {
            $command = escapeshellarg($magick).' '.escapeshellarg($sourcePath)
                .' -auto-orient -background white -flatten -quality 90 '.escapeshellarg($jpegPath);
            @exec($command, $output, $exitCode);
            if (($exitCode ?? 1) === 0 && file_exists($jpegPath)) {
                return;
            }
        }

        if ($this->convertImageToJpegWithDotNet($sourcePath, $jpegPath)) {
            return;
        }

        throw new \RuntimeException(
            'Unable to convert the uploaded image to JPEG on this server (no Imagick/GD/ImageMagick/.NET image converter available). '
            .'Please upload a JPEG/PDF, or enable the PHP GD or Imagick extension.'
        );
    }

    private function convertImageToJpegWithDotNet(string $sourcePath, string $jpegPath): bool
    {
        if (PHP_OS_FAMILY !== 'Windows') {
            return false;
        }

        $powershell = $this->findExecutable('powershell') ?? $this->findExecutable('pwsh');
        if ($powershell === null) {
            return false;
        }

        $in = str_replace("'", "''", $sourcePath);
        $out = str_replace("'", "''", $jpegPath);

        $script = <<<'PS'
Add-Type -AssemblyName System.Drawing
$src = [System.Drawing.Image]::FromFile('__IN__')
$bmp = New-Object System.Drawing.Bitmap($src.Width, $src.Height)
$g = [System.Drawing.Graphics]::FromImage($bmp)
$g.Clear([System.Drawing.Color]::White)
$g.DrawImage($src, 0, 0, $src.Width, $src.Height)
$codec = [System.Drawing.Imaging.ImageCodecInfo]::GetImageEncoders() | Where-Object { $_.MimeType -eq 'image/jpeg' }
$quality = [long]90
$enc = New-Object System.Drawing.Imaging.EncoderParameters(1)
$enc.Param[0] = New-Object System.Drawing.Imaging.EncoderParameter([System.Drawing.Imaging.Encoder]::Quality, $quality)
$bmp.Save('__OUT__', $codec, $enc)
$g.Dispose()
$bmp.Dispose()
$src.Dispose()
PS;

        $script = str_replace(['__IN__', '__OUT__'], [$in, $out], $script);
        $encoded = base64_encode(mb_convert_encoding($script, 'UTF-16LE', 'UTF-8'));
        $command = escapeshellarg($powershell)
            .' -NoProfile -NonInteractive -ExecutionPolicy Bypass -EncodedCommand '.$encoded;

        @exec($command, $output, $exitCode);

        return ($exitCode ?? 1) === 0 && file_exists($jpegPath) && filesize($jpegPath) > 0;
    }

    private function convertJpegToPdf(string $jpegPath, string $pdfPath): void
    {
        $data = file_get_contents($jpegPath);

        if ($data === false) {
            throw new \RuntimeException('Unable to read uploaded image file.');
        }

        [$width, $height] = $this->getJpegDimensions($data);

        $object1 = "1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n";
        $object2 = "2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj\n";
        $object3 = "3 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 {$width} {$height}] /Resources << /XObject << /Im0 4 0 R >> >> /Contents 5 0 R >>\nendobj\n";
        $imageDictionary = "4 0 obj\n<< /Type /XObject /Subtype /Image /Width {$width} /Height {$height} /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /DCTDecode /Length ".strlen($data)." >>\nstream\n";
        $imageEnd = "\nendstream\nendobj\n";
        $content = "q\n{$width} 0 0 {$height} 0 0 cm\n/Im0 Do\nQ\n";
        $object5 = "5 0 obj\n<< /Length ".strlen($content)." >>\nstream\n{$content}endstream\nendobj\n";

        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ([$object1, $object2, $object3] as $object) {
            $offsets[] = strlen($pdf);
            $pdf .= $object;
        }

        $offsets[] = strlen($pdf);
        $pdf .= $imageDictionary.$data.$imageEnd;

        $offsets[] = strlen($pdf);
        $pdf .= $object5;

        $xrefOffset = strlen($pdf);
        $pdf .= "xref\n0 6\n";
        $pdf .= "0000000000 65535 f \n";
        for ($i = 1; $i <= 5; $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }
        $pdf .= "trailer\n<< /Size 6 /Root 1 0 R >>\nstartxref\n{$xrefOffset}\n%%EOF";

        if (file_put_contents($pdfPath, $pdf) === false) {
            throw new \RuntimeException('Unable to write generated PDF file.');
        }
    }

    /**
     * @return array{0:int,1:int}
     */
    private function getJpegDimensions(string $data): array
    {
        $size = @getimagesizefromstring($data);

        if (is_array($size) && ! empty($size[0]) && ! empty($size[1])) {
            return [(int) $size[0], (int) $size[1]];
        }

        $length = strlen($data);
        $offset = 2;

        while ($offset + 9 < $length) {
            if (ord($data[$offset]) !== 0xFF) {
                $offset++;

                continue;
            }

            $marker = ord($data[$offset + 1]);
            $segmentLength = (ord($data[$offset + 2]) << 8) + ord($data[$offset + 3]);

            if (in_array($marker, [0xC0, 0xC1, 0xC2], true) && $offset + 8 < $length) {
                $height = (ord($data[$offset + 5]) << 8) + ord($data[$offset + 6]);
                $width = (ord($data[$offset + 7]) << 8) + ord($data[$offset + 8]);

                if ($width > 0 && $height > 0) {
                    return [$width, $height];
                }
            }

            if ($segmentLength < 2) {
                break;
            }

            $offset += 2 + $segmentLength;
        }

        return [1000, 1414];
    }

    private function convertPdfToJpeg(string $pdfPath, string $jpegPath): bool
    {
        if (class_exists(\Imagick::class)) {
            try {
                $imagick = new \Imagick;
                $imagick->setResolution(144, 144);
                $imagick->readImage($pdfPath.'[0]');
                $imagick->setImageAlphaChannel(\Imagick::ALPHACHANNEL_REMOVE);
                $imagick->setImageBackgroundColor('white');
                $imagick = $imagick->mergeImageLayers(\Imagick::LAYERMETHOD_FLATTEN);
                $imagick->setImageFormat('jpeg');
                $imagick->setImageCompressionQuality(90);
                $imagick->writeImage($jpegPath);
                $imagick->clear();
                $imagick->destroy();

                return file_exists($jpegPath);
            } catch (\Throwable) {
                // Fall through to other strategies.
            }
        }

        $magick = $this->findExecutable('magick');
        if ($magick !== null) {
            $command = escapeshellarg($magick).' -density 144 '.escapeshellarg($pdfPath.'[0]')
                .' -quality 90 -background white -flatten '.escapeshellarg($jpegPath);
            @exec($command, $output, $exitCode);
            if (($exitCode ?? 1) === 0 && file_exists($jpegPath)) {
                return true;
            }
        }

        $pdftoppm = $this->findExecutable('pdftoppm');
        if ($pdftoppm !== null) {
            $prefix = $jpegPath.'_tmp';
            $command = escapeshellarg($pdftoppm).' -jpeg -f 1 -singlefile -r 144 '
                .escapeshellarg($pdfPath).' '.escapeshellarg($prefix);
            @exec($command, $output, $exitCode);
            $generated = $prefix.'.jpg';
            if (($exitCode ?? 1) === 0 && file_exists($generated)) {
                @rename($generated, $jpegPath);

                return file_exists($jpegPath);
            }
        }

        $pdftocairo = $this->findExecutable('pdftocairo');
        if ($pdftocairo !== null) {
            $prefix = $jpegPath.'_tmp';
            $command = escapeshellarg($pdftocairo).' -jpeg -singlefile -f 1 -l 1 -r 144 '
                .escapeshellarg($pdfPath).' '.escapeshellarg($prefix);
            @exec($command, $output, $exitCode);
            $generated = $prefix.'.jpg';
            if (($exitCode ?? 1) === 0 && file_exists($generated)) {
                @rename($generated, $jpegPath);

                return file_exists($jpegPath);
            }
        }

        $gs = $this->findExecutable('gswin64c') ?? $this->findExecutable('gswin32c');
        if ($gs !== null) {
            $command = escapeshellarg($gs).' -dNOPAUSE -dBATCH -sDEVICE=jpeg -r144 -dFirstPage=1 -dLastPage=1 -sOutputFile='
                .escapeshellarg($jpegPath).' '.escapeshellarg($pdfPath);
            @exec($command, $output, $exitCode);
            if (($exitCode ?? 1) === 0 && file_exists($jpegPath)) {
                return true;
            }
        }

        return false;
    }

    private function iniBytes(string $value): int
    {
        $value = trim($value);

        if ($value === '') {
            return 0;
        }

        $unit = strtolower(substr($value, -1));
        $number = (int) $value;

        return match ($unit) {
            'g' => $number * 1024 * 1024 * 1024,
            'm' => $number * 1024 * 1024,
            'k' => $number * 1024,
            default => (int) $value,
        };
    }

    private function findExecutable(string $name): ?string
    {
        $found = trim((string) shell_exec('where '.$name.' 2>NUL'));
        if ($found !== '') {
            $lines = preg_split('/\r?\n/', $found);
            $first = trim((string) ($lines[0] ?? ''));

            if ($first !== '' && file_exists($first)) {
                return $first;
            }
        }

        // A web server started before an install may have a stale PATH.
        // Search the common WinGet install location as a fallback.
        $wingetPackages = getenv('LOCALAPPDATA')
            ? getenv('LOCALAPPDATA').'\\Microsoft\\WinGet\\Packages'
            : null;

        if ($wingetPackages && is_dir($wingetPackages)) {
            $iterator = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($wingetPackages, \FilesystemIterator::SKIP_DOTS)
            );

            foreach ($iterator as $file) {
                if (! $file->isFile()) {
                    continue;
                }

                if (strcasecmp($file->getFilename(), $name.'.exe') === 0) {
                    return $file->getPathname();
                }
            }
        }

        return null;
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
