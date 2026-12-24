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
            ->where('access_type', LibraryFolder::TYPE_FREE)
            ->withCount('books')
            ->orderBy($sort, $direction)
            ->paginate(5)
            ->withQueryString()
            ->fragment('library-table');

        $viewData = [
            'folders' => $folders,
            'sort' => $sort,
            'direction' => $direction,
            'activeType' => LibraryFolder::TYPE_FREE,
            'advancedStudent' => null,
        ];

        if ($request->ajax()) {
            return view('components.library.folders-table', $viewData);
        }

        return view('pages.library', $viewData);
    }

    public function advanced(Request $request): View
    {
        $allowedSorts = ['folder_name', 'created_at'];
        $sort = in_array($request->query('sort'), $allowedSorts, true) ? $request->query('sort') : 'created_at';
        $direction = $request->query('direction') === 'asc' ? 'asc' : 'desc';

        $advancedAccess = $this->advancedAccessData($request);
        $folders = null;
        $studentName = null;

        if ($advancedAccess) {
            $student = Student::query()->find($advancedAccess['student_id']);
            if ($student) {
                $studentName = $student->name;
                $folders = LibraryFolder::query()
                    ->where('access_type', LibraryFolder::TYPE_ADVANCED)
                    ->whereHas('classes.enrollments', function ($query) use ($student) {
                        $query->where('student_id', $student->id);
                    })
                    ->withCount('books')
                    ->orderBy($sort, $direction)
                    ->paginate(5)
                    ->withQueryString()
                    ->fragment('library-table');
            } else {
                $request->session()->forget('library_access.advanced');
            }
        }

        $viewData = [
            'folders' => $folders,
            'sort' => $sort,
            'direction' => $direction,
            'activeType' => LibraryFolder::TYPE_ADVANCED,
            'advancedStudent' => $studentName,
        ];

        if ($request->ajax()) {
            return view('components.library.folders-table', $viewData);
        }

        return view('pages.library', $viewData);
    }

    public function advancedAccess(Request $request): JsonResponse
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

        $request->session()->put('library_access.advanced', [
            'student_id' => $student->id,
            'student_name' => $student->name,
            'granted_at' => now()->timestamp,
        ]);

        return response()->json([
            'ok' => true,
            'redirect' => route('library.advanced'),
        ]);
    }

    public function advancedLogout(Request $request): RedirectResponse
    {
        $request->session()->forget('library_access.advanced');

        return redirect()->route('library.advanced');
    }

    public function books(Request $request, LibraryFolder $folder): View|RedirectResponse
    {
        $accessError = $this->ensureFolderAccess($request, $folder);
        if ($accessError) {
            return $accessError;
        }

        $allowedSorts = ['book_name', 'created_at'];
        $sort = in_array($request->query('sort'), $allowedSorts, true) ? $request->query('sort') : 'created_at';
        $direction = $request->query('direction') === 'asc' ? 'asc' : 'desc';

        $books = $folder->books()
            ->orderBy($sort, $direction)
            ->paginate(5)
            ->withQueryString()
            ->fragment('library-table');

        $studentName = $folder->isFree()
            ? 'Guest'
            : (string) ($this->advancedAccessData($request)['student_name'] ?? 'Student');

        $viewData = [
            'folder' => $folder,
            'books' => $books,
            'studentName' => $studentName,
            'sort' => $sort,
            'direction' => $direction,
            'activeType' => $folder->access_type,
        ];

        if ($request->ajax()) {
            return view('components.library.books-table', $viewData);
        }

        return view('pages.library-books', $viewData);
    }

    public function reader(Request $request, LibraryFolder $folder, LibraryBook $book): View|RedirectResponse
    {
        $accessError = $this->ensureFolderAccess($request, $folder);
        if ($accessError) {
            return $accessError;
        }

        $this->ensureBookBelongsToFolder($folder, $book);

        $extension = strtolower(pathinfo((string) $book->book_path, PATHINFO_EXTENSION));
        $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        [$studentName, $studentId, $token] = $this->viewerIdentity($request, $folder);
        $isPreview = $request->boolean('preview');

        if ($extension !== 'pdf') {
            if (in_array($extension, $imageExtensions, true)) {
                return view('pages.library-reader', [
                    'folder' => $folder,
                    'book' => $book,
                    'pageCount' => 1,
                    'token' => $token,
                    'studentName' => $studentName,
                    'fileType' => 'image',
                    'fileUrl' => route('library.file', [$folder, $book]),
                    'isPreview' => $isPreview,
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
            'token' => $token,
            'studentName' => $studentName,
            'fileType' => 'pdf',
            'fileUrl' => null,
            'isPreview' => $isPreview,
        ]);
    }

    public function pageImage(Request $request, LibraryFolder $folder, LibraryBook $book, int $page): BinaryFileResponse|Response
    {
        $accessError = $this->ensureFolderAccess($request, $folder);
        if ($accessError) {
            abort(403);
        }

        $this->ensureBookBelongsToFolder($folder, $book);

        $pdfPath = $this->bookAbsolutePath($book);
        $pageCount = $this->pdfPageCount($pdfPath);
        if ($page < 1 || $page > $pageCount) {
            abort(404);
        }

        [$studentName, $studentId] = $this->viewerIdentity($request, $folder);
        $imagePath = $this->renderPdfPage($pdfPath, $page, $studentName, $studentId);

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
        $accessError = $this->ensureFolderAccess($request, $folder);
        if ($accessError) {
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

    private function ensureFolderAccess(Request $request, LibraryFolder $folder): ?RedirectResponse
    {
        if ($folder->isFree()) {
            return null;
        }

        if ($this->isAdminUser()) {
            return null;
        }

        $access = $this->advancedAccessData($request);
        if (! $access) {
            return redirect()->route('library.advanced')->with('library_error', 'Please login to access Advanced library.');
        }

        $isAssigned = Student::query()
            ->whereKey($access['student_id'])
            ->whereHas('enrollments', function ($query) use ($folder) {
                $query->whereIn('class_id', $folder->classes()->select('classes.id'));
            })
            ->exists();

        if (! $isAssigned) {
            return redirect()->route('library.advanced')->with('library_error', 'This account is not assigned to this folder.');
        }

        return null;
    }

    private function advancedAccessData(Request $request): ?array
    {
        $access = $request->session()->get('library_access.advanced');
        if (! is_array($access) || empty($access['student_id'])) {
            return null;
        }

        return $access;
    }

    private function isAdminUser(): bool
    {
        $user = auth()->user();

        return $user !== null && in_array($user->role, ['super_admin', 'page_admin'], true);
    }

    private function viewerIdentity(Request $request, LibraryFolder $folder): array
    {
        if ($this->isAdminUser()) {
            return ['Admin Preview', (int) auth()->id(), 'admin'];
        }

        if ($folder->isFree()) {
            return ['Guest', 0, 'public'];
        }

        $access = $this->advancedAccessData($request);

        return [
            (string) ($access['student_name'] ?? 'Student'),
            (int) ($access['student_id'] ?? 0),
            (string) ($access['token'] ?? 'public'),
        ];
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

        for ($y = (int) ($height * 0.2); $y < $height; $y += 180) {
            for ($x = -(int) ($width * 0.2); $x < $width; $x += max(260, $textWidth + 80)) {
                @imagestring($image, $font, $x + (int) (($y % 360) / 3), $y, $text, $overlay);
            }
        }

        $barColor = imagecolorallocatealpha($image, 255, 255, 255, 35);
        imagefilledrectangle($image, 0, $height - $textHeight - 16, $width, $height, $barColor);
        $bottom = imagecolorallocatealpha($image, 30, 41, 59, 20);
        @imagestring($image, $font, 12, $height - $textHeight - 8, $text, $bottom);

        imagepng($image, $targetPath);
        imagedestroy($image);
    }

    private function findExecutable(string $name): ?string
    {
        $candidates = [$name];
        if (PHP_OS_FAMILY === 'Windows') {
            $candidates[] = $name.'.exe';
        }

        foreach ($candidates as $candidate) {
            $command = PHP_OS_FAMILY === 'Windows'
                ? 'where '.escapeshellarg($candidate)
                : 'command -v '.escapeshellarg($candidate);

            $output = [];
            $exitCode = 1;
            @exec($command, $output, $exitCode);
            if ($exitCode === 0 && ! empty($output[0])) {
                return trim((string) $output[0]);
            }
        }

        return null;
    }
}
