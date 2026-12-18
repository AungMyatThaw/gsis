<?php

namespace App\Http\Controllers;

use App\Models\LibraryBook;
use App\Models\LibraryFolder;
use App\Models\Student;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class LibraryController extends Controller
{
    public function index(Request $request): View
    {
        $allowedSorts = ['folder_name', 'created_at'];
        $sort = in_array($request->query('sort'), $allowedSorts, true) ? $request->query('sort') : 'created_at';
        $direction = $request->query('direction') === 'asc' ? 'asc' : 'desc';

        $folders = LibraryFolder::query()
            ->withCount('books')
            ->orderBy($sort, $direction)
            ->paginate(5)
            ->withQueryString()->fragment('library-table');

        return view('pages.library', [
            'folders' => $folders,
            'sort' => $sort,
            'direction' => $direction,
        ]);
    }

    public function access(Request $request, LibraryFolder $folder): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:250'],
            'password' => ['required', 'string', 'max:255'],
        ]);

        $student = Student::query()
            ->where('name', trim($validated['name']))
            ->where('password', $validated['password'])
            ->first();

        if (! $student) {
            return response()->json([
                'ok' => false,
                'message' => 'Invalid student name or password.',
            ], 422);
        }

        $isAssigned = $student->enrollments()
            ->whereIn('class_id', $folder->classes()->select('classes.id'))
            ->exists();

        if (! $isAssigned) {
            return response()->json([
                'ok' => false,
                'message' => 'This student is not assigned to this library folder.',
            ], 403);
        }

        $token = Str::random(48);

        $request->session()->put('library_access.'.$folder->id, [
            'student_id' => $student->id,
            'student_name' => $student->name,
            'token' => $token,
            'granted_at' => now()->timestamp,
        ]);

        return response()->json([
            'ok' => true,
            'redirect' => route('library.books', $folder),
        ]);
    }

    public function books(Request $request, LibraryFolder $folder): View|RedirectResponse
    {
        $access = $this->folderAccess($request, $folder);
        if (! $access) {
            return redirect()->route('library.index')->with('library_error', 'Please verify student access first.');
        }

        $allowedSorts = ['book_name', 'created_at'];
        $sort = in_array($request->query('sort'), $allowedSorts, true) ? $request->query('sort') : 'created_at';
        $direction = $request->query('direction') === 'asc' ? 'asc' : 'desc';

        $books = $folder->books()
            ->orderBy($sort, $direction)
            ->paginate(5)
            ->withQueryString()->fragment('library-table');

        return view('pages.library-books', [
            'folder' => $folder,
            'books' => $books,
            'studentName' => $access['student_name'],
            'sort' => $sort,
            'direction' => $direction,
        ]);
    }

    public function reader(Request $request, LibraryFolder $folder, LibraryBook $book): View|RedirectResponse
    {
        $access = $this->folderAccess($request, $folder);
        if (! $access) {
            return redirect()->route('library.index')->with('library_error', 'Please verify student access first.');
        }

        $this->ensureBookBelongsToFolder($folder, $book);

        $extension = strtolower(pathinfo((string) $book->book_path, PATHINFO_EXTENSION));
        $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if ($extension !== 'pdf') {
            if (in_array($extension, $imageExtensions, true)) {
                return view('pages.library-reader', [
                    'folder' => $folder,
                    'book' => $book,
                    'pageCount' => 1,
                    'token' => $access['token'],
                    'studentName' => $access['student_name'],
                    'fileType' => 'image',
                    'fileUrl' => route('library.file', [$folder, $book]),
                ]);
            }

            return redirect()->route('library.file', [$folder, $book]);
        }

        $pdfPath = $this->bookAbsolutePath($book);
        $pageCount = $this->pdfPageCount($pdfPath);

        return view('pages.library-reader', [
            'folder' => $folder,
            'book' => $book,
            'pageCount' => $pageCount,
            'token' => $access['token'],
            'studentName' => $access['student_name'],
            'fileType' => 'pdf',
            'fileUrl' => null,
        ]);
    }

    public function pageImage(Request $request, LibraryFolder $folder, LibraryBook $book, int $page): BinaryFileResponse|Response
    {
        $access = $this->folderAccess($request, $folder);
        if (! $access || ! hash_equals((string) $access['token'], (string) $request->query('token', ''))) {
            abort(403);
        }

        $this->ensureBookBelongsToFolder($folder, $book);

        $pdfPath = $this->bookAbsolutePath($book);
        $pageCount = $this->pdfPageCount($pdfPath);
        if ($page < 1 || $page > $pageCount) {
            abort(404);
        }

        $imagePath = $this->renderPdfPage($pdfPath, $page, (string) $access['student_name'], (int) $access['student_id']);

        return response()->file($imagePath, [
            'Content-Type' => 'image/png',
            'Content-Disposition' => 'inline; filename="page-'.$page.'.png"',
            'Cache-Control' => 'private, no-store, no-cache, must-revalidate, max-age=0',
            'Pragma' => 'no-cache',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function file(Request $request, LibraryFolder $folder, LibraryBook $book): BinaryFileResponse|Response
    {
        $access = $this->folderAccess($request, $folder);
        if (! $access) {
            abort(403);
        }

        $this->ensureBookBelongsToFolder($folder, $book);

        $path = $this->bookAbsolutePath($book);
        $extension = strtolower(pathinfo((string) $book->book_path, PATHINFO_EXTENSION));
        $downloadName = Str::slug(pathinfo((string) $book->book_name, PATHINFO_FILENAME) ?: 'file', '_');
        $downloadName = ($downloadName !== '' ? $downloadName : 'file').'.'.$extension;

        $inlineTypes = ['pdf', 'jpg', 'jpeg', 'png', 'gif', 'webp', 'txt'];
        $disposition = in_array($extension, $inlineTypes, true) ? 'inline' : 'attachment';

        return response()->file($path, [
            'Content-Disposition' => $disposition.'; filename="'.$downloadName.'"',
            'Cache-Control' => 'private, no-store, no-cache, must-revalidate, max-age=0',
            'Pragma' => 'no-cache',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function folderAccess(Request $request, LibraryFolder $folder): ?array
    {
        $access = $request->session()->get('library_access.'.$folder->id);
        if (! is_array($access) || empty($access['student_id']) || empty($access['token'])) {
            return null;
        }

        return $access;
    }

    private function ensureBookBelongsToFolder(LibraryFolder $folder, LibraryBook $book): void
    {
        if ((int) $book->library_folder_id !== (int) $folder->id) {
            abort(404);
        }
    }

    private function bookAbsolutePath(LibraryBook $book): string
    {
        $path = Storage::disk('local')->path($book->book_path);
        if (! is_file($path)) {
            abort(404);
        }

        return $path;
    }

    private function pdfPageCount(string $pdfPath): int
    {
        $pdfinfo = $this->findExecutable('pdfinfo');
        if ($pdfinfo !== null) {
            $output = [];
            $exitCode = 1;
            $command = escapeshellarg($pdfinfo).' '.escapeshellarg($pdfPath);
            @exec($command, $output, $exitCode);
            if ($exitCode === 0) {
                foreach ($output as $line) {
                    if (preg_match('/^Pages:\s+(\d+)/i', trim((string) $line), $m)) {
                        return max(1, (int) $m[1]);
                    }
                }
            }
        }

        return 1;
    }

    private function renderPdfPage(string $pdfPath, int $page, string $studentName, int $studentId): string
    {
        $cacheDir = storage_path('app/private/library_page_cache');
        if (! is_dir($cacheDir)) {
            @mkdir($cacheDir, 0777, true);
        }

        $key = sha1($pdfPath.'|'.$page.'|'.filemtime($pdfPath).'|'.$studentName.'|'.$studentId);
        $finalPath = $cacheDir.DIRECTORY_SEPARATOR.$key.'.png';
        if (is_file($finalPath)) {
            return $finalPath;
        }

        $prefix = $cacheDir.DIRECTORY_SEPARATOR.'render_'.$key;
        $rendered = null;

        $pdftoppm = $this->findExecutable('pdftoppm');
        if ($pdftoppm !== null) {
            $output = [];
            $exitCode = 1;
            $command = escapeshellarg($pdftoppm).' -png -f '.((int) $page).' -singlefile -r 130 '
                .escapeshellarg($pdfPath).' '.escapeshellarg($prefix);
            @exec($command, $output, $exitCode);
            $candidate = $prefix.'.png';
            if ($exitCode === 0 && is_file($candidate)) {
                $rendered = $candidate;
            }
        }

        if ($rendered === null) {
            $pdftocairo = $this->findExecutable('pdftocairo');
            if ($pdftocairo !== null) {
                $output = [];
                $exitCode = 1;
                $command = escapeshellarg($pdftocairo).' -png -singlefile -f '.((int) $page).' -l '.((int) $page).' -r 130 '
                    .escapeshellarg($pdfPath).' '.escapeshellarg($prefix);
                @exec($command, $output, $exitCode);
                $candidate = $prefix.'.png';
                if ($exitCode === 0 && is_file($candidate)) {
                    $rendered = $candidate;
                }
            }
        }

        if ($rendered === null) {
            abort(500, 'Unable to render PDF page on this server.');
        }

        $this->watermarkImage($rendered, $finalPath, $studentName, $studentId);

        if ($rendered !== $finalPath && is_file($rendered)) {
            @unlink($rendered);
        }

        if (! is_file($finalPath)) {
            abort(500, 'Unable to prepare protected page image.');
        }

        return $finalPath;
    }

    private function watermarkImage(string $sourcePath, string $targetPath, string $studentName, int $studentId): void
    {
        if (! function_exists('imagecreatefrompng')) {
            @copy($sourcePath, $targetPath);

            return;
        }

        $image = @imagecreatefrompng($sourcePath);
        if ($image === false) {
            @copy($sourcePath, $targetPath);

            return;
        }

        $width = imagesx($image);
        $height = imagesy($image);
        $text = 'GSIS Library | '.$studentName.' (ID: '.$studentId.') | '.now()->format('Y-m-d H:i');

        $overlay = imagecolorallocatealpha($image, 220, 53, 69, 90);
        $font = 4;
        $textWidth = imagefontwidth($font) * strlen($text);
        $textHeight = imagefontheight($font);

        // Diagonal-ish repeating watermark
        for ($y = (int) ($height * 0.2); $y < $height; $y += 180) {
            for ($x = -(int) ($width * 0.2); $x < $width; $x += max(260, $textWidth + 80)) {
                @imagestring($image, $font, $x + (int) (($y % 360) / 3), $y, $text, $overlay);
            }
        }

        // Bottom bar watermark
        $barColor = imagecolorallocatealpha($image, 255, 255, 255, 35);
        imagefilledrectangle($image, 0, $height - $textHeight - 16, $width, $height, $barColor);
        $bottomColor = imagecolorallocatealpha($image, 36, 59, 130, 20);
        @imagestring($image, $font, 12, $height - $textHeight - 8, $text, $bottomColor);

        imagepng($image, $targetPath, 6);
        imagedestroy($image);
    }

    private function findExecutable(string $name): ?string
    {
        $command = PHP_OS_FAMILY === 'Windows' ? 'where '.$name.' 2>NUL' : 'which '.$name.' 2>/dev/null';
        $found = trim((string) shell_exec($command));
        if ($found !== '') {
            $lines = preg_split('/\r?\n/', $found);
            $first = trim((string) ($lines[0] ?? ''));
            if ($first !== '' && is_file($first)) {
                return $first;
            }
        }

        $localAppData = getenv('LOCALAPPDATA');
        if ($localAppData) {
            $wingetPackages = $localAppData.'\\Microsoft\\WinGet\\Packages';
            if (is_dir($wingetPackages)) {
                $iterator = new \RecursiveIteratorIterator(
                    new \RecursiveDirectoryIterator($wingetPackages, \FilesystemIterator::SKIP_DOTS)
                );
                foreach ($iterator as $file) {
                    if ($file->isFile() && strcasecmp($file->getFilename(), $name.'.exe') === 0) {
                        return $file->getPathname();
                    }
                }
            }
        }

        return null;
    }
}
