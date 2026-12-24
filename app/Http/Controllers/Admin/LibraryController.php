<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LibraryBook;
use App\Models\LibraryFolder;
use App\Models\SchoolClass;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LibraryController extends Controller
{
    public function index(Request $request): View
    {
        $allowedSorts = ['folder_name', 'created_at'];
        $sort = in_array($request->query('sort'), $allowedSorts, true) ? $request->query('sort') : 'created_at';
        $direction = $request->query('direction') === 'asc' ? 'asc' : 'desc';
        $type = $request->query('type', LibraryFolder::TYPE_ADVANCED);
        if (! in_array($type, [LibraryFolder::TYPE_FREE, LibraryFolder::TYPE_ADVANCED], true)) {
            $type = LibraryFolder::TYPE_ADVANCED;
        }

        $folders = LibraryFolder::query()
            ->where('access_type', $type)
            ->withCount(['books', 'classes'])
            ->withMax('books as latest_book_created_at', 'created_at')
            ->orderBy($sort, $direction)
            ->paginate(5)
            ->withQueryString()->fragment('library-table');

        $viewData = [
            'folders' => $folders,
            'sort' => $sort,
            'direction' => $direction,
            'activeType' => $type,
        ];

        if ($request->ajax()) {
            return view('components.admin.library.folders-table', $viewData);
        }

        return view('pages.admin.library.library', $viewData);
    }

    public function createFolder(): View
    {
        return view('pages.admin.library.library-create');
    }

    public function storeFolder(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('libraryFolder', [
            'folder_name' => ['required', 'string', 'max:250', 'unique:library_folder,folder_name'],
            'access_type' => ['required', 'string', Rule::in([LibraryFolder::TYPE_FREE, LibraryFolder::TYPE_ADVANCED])],
        ]);

        $folder = LibraryFolder::create([
            'folder_name' => trim($validated['folder_name']),
            'access_type' => $validated['access_type'],
        ]);

        return redirect()->route('admin.library.folders.show', $folder)->with('success', 'Library folder created successfully.');
    }

    public function show(Request $request, LibraryFolder $folder): View
    {
        $folder->load('classes');
        $classes = SchoolClass::query()->orderBy('grade')->get();

        $allowedSorts = ['book_name', 'created_at'];
        $sort = in_array($request->query('sort'), $allowedSorts, true) ? $request->query('sort') : 'created_at';
        $direction = $request->query('direction') === 'asc' ? 'asc' : 'desc';

        $books = $folder->books()
            ->orderBy($sort, $direction)
            ->paginate(5)
            ->withQueryString()->fragment('library-table');

        $viewData = [
            'folder' => $folder,
            'classes' => $classes,
            'books' => $books,
            'sort' => $sort,
            'direction' => $direction,
        ];

        if ($request->ajax()) {
            return view('components.admin.library.books-table', $viewData);
        }

        return view('pages.admin.library.library-folder', $viewData);
    }

    public function updateFolder(Request $request, LibraryFolder $folder): RedirectResponse|JsonResponse
    {
        $request->merge(['folder_name' => trim((string) $request->input('folder_name'))]);

        $validated = $request->validateWithBag('libraryFolderUpdate', [
            'folder_name' => ['required', 'string', 'max:250', Rule::unique('library_folder', 'folder_name')],
        ], [
            'folder_name.unique' => 'A folder with this name already exists.',
        ]);

        $name = trim($validated['folder_name']);
        $folder->update([
            'folder_name' => $name,
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['ok' => true, 'folder_name' => $name]);
        }

        return redirect()->route('admin.library.folders.show', $folder)->with('success', 'Library folder updated successfully.');
    }

    public function destroyFolder(Request $request, LibraryFolder $folder): RedirectResponse|JsonResponse
    {
        $validated = $request->validateWithBag('libraryFolderDelete', [
            'confirm_folder_name' => ['required', 'string'],
        ]);

        if ($validated['confirm_folder_name'] !== $folder->folder_name) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'ok' => false,
                    'message' => 'Folder name does not match. Type the exact folder name to confirm deletion.',
                ], 422);
            }
            throw ValidationException::withMessages([
                'confirm_folder_name' => 'Folder name does not match. Type the exact folder name to confirm deletion.',
            ])->errorBag('libraryFolderDelete');
        }

        $type = $folder->access_type;
        $folder->load('books');

        foreach ($folder->books as $book) {
            if ($book->book_path && Storage::disk('local')->exists($book->book_path)) {
                Storage::disk('local')->delete($book->book_path);
            }
        }

        // Remove any remaining files in the folder directory.
        Storage::disk('local')->deleteDirectory('library/'.$folder->id);

        $folder->books()->delete();
        $folder->classes()->detach();
        if (method_exists($folder, 'assignments')) {
            $folder->assignments()->delete();
        }
        $folder->delete();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['ok' => true]);
        }

        return redirect()
            ->route('admin.library.index', ['type' => $type])
            ->with('success', 'Folder and its books were deleted successfully.');

    }

    public function assignClasses(Request $request, LibraryFolder $folder): RedirectResponse|JsonResponse
    {
        if ($folder->isFree()) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['ok' => false, 'message' => 'Free resource folders do not require class assignments.'], 422);
            }

            return redirect()->route('admin.library.folders.show', $folder)->with('success', 'Free resource folders do not require class assignments.');
        }

        $validated = $request->validateWithBag('libraryAssign', [
            'class_ids' => ['nullable', 'array'],
            'class_ids.*' => ['integer', 'exists:classes,id'],
        ]);

        $ids = $validated['class_ids'] ?? [];
        $folder->classes()->sync($ids);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['ok' => true, 'count' => count($ids)]);
        }

        return redirect()->route('admin.library.folders.show', $folder)->with('success', 'Folder class assignments updated successfully.');
    }

    // public function storeBook(Request $request, LibraryFolder $folder): RedirectResponse
    // {
    //     $contentLength = (int) ($_SERVER['CONTENT_LENGTH'] ?? 0);
    //     $postMax = $this->iniBytes((string) ini_get('post_max_size'));
    //     $uploadMax = $this->iniBytes((string) ini_get('upload_max_filesize'));
    //     $serverLimit = min($postMax > 0 ? $postMax : PHP_INT_MAX, $uploadMax > 0 ? $uploadMax : PHP_INT_MAX);

    //     if ($contentLength > 0 && $serverLimit !== PHP_INT_MAX && $contentLength > $serverLimit && empty($_POST) && empty($_FILES)) {
    //         throw ValidationException::withMessages([
    //             'book' => 'The file is too large for the server. Current server limit is '.ini_get('upload_max_filesize').' (upload_max_filesize) / '.ini_get('post_max_size').' (post_max_size).',
    //         ])->errorBag('libraryBook');
    //     }

    //     $validated = $request->validateWithBag('libraryBook', [
    //         'book_name' => ['required', 'string', 'max:250'],
    //         'book' => ['required', 'file', 'mimetypes:application/pdf', 'max:524288'],
    //     ]);

    //     $file = $request->file('book');
    //     $fileSize = $file->getSize(); // read before storeAs, while the temp file is guaranteed to exist

    //     $extension = $file->getClientOriginalExtension() ?: 'pdf';
    //     $safeName = preg_replace('/[^A-Za-z0-9_\-]+/', '_', pathinfo((string) $file->getClientOriginalName(), PATHINFO_FILENAME));
    //     $safeName = trim($safeName, '_') ?: 'book';
    //     $storedName = $safeName.'_'.now()->format('YmdHis').'.'.$extension;

    //     $path = $file->storeAs('library/'.$folder->id, $storedName, 'local');
    //     $fullPath = Storage::disk('local')->path($path);
    //     $header = is_file($fullPath) ? (string) @file_get_contents($fullPath, false, null, 0, 5) : '';

    //     if ($header !== '%PDF-') {
    //         Storage::disk('local')->delete($path);
    //         throw ValidationException::withMessages([
    //             'book' => 'Upload failed or file is corrupted (not a valid PDF). Please try again.',
    //         ])->errorBag('libraryBook');
    //     }

    //     LibraryBook::create([
    //         'library_folder_id' => $folder->id,
    //         'book_name' => trim($validated['book_name']),
    //         'book_path' => $path,
    //         'file_size' => $fileSize,
    //     ]);

    //     return redirect()->route('admin.library.folders.show', $folder)->with('success', 'Book uploaded successfully.');
    // }

    public function storeBook(Request $request, LibraryFolder $folder): RedirectResponse
    {
        $contentLength = (int) ($_SERVER['CONTENT_LENGTH'] ?? 0);
        $postMax = $this->iniBytes((string) ini_get('post_max_size'));
        $uploadMax = $this->iniBytes((string) ini_get('upload_max_filesize'));

        $serverLimit = min(
            $postMax > 0 ? $postMax : PHP_INT_MAX,
            $uploadMax > 0 ? $uploadMax : PHP_INT_MAX
        );

        if (
            $contentLength > 0 &&
            $serverLimit !== PHP_INT_MAX &&
            $contentLength > $serverLimit &&
            empty($_POST) &&
            empty($_FILES)
        ) {
            throw ValidationException::withMessages([
                'book' => 'The file is too large for the server.',
            ])->errorBag('libraryBook');
        }

        $validated = $request->validateWithBag('libraryBook', [
            'book_name' => ['required', 'string', 'max:250'],

            'book' => [
                'required',
                'file',
                'max:524288',
            ],
        ]);

        $file = $request->file('book');
        $extension = strtolower((string) ($file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'bin'));
        $blockedExtensions = ['php', 'phtml', 'phar', 'php3', 'php4', 'php5', 'phps', 'cgi', 'pl', 'asp', 'aspx', 'jsp', 'xls', 'xlsx', 'xlsm', 'xlsb', 'csv'];

        if (in_array($extension, $blockedExtensions, true)) {
            throw ValidationException::withMessages([
                'book' => 'This file type is not allowed.',
            ])->errorBag('libraryBook');
        }

        $fileSize = $file->getSize();

        $safeName = preg_replace(
            '/[^A-Za-z0-9_\-]+/',
            '_',
            pathinfo((string) $file->getClientOriginalName(), PATHINFO_FILENAME)
        );

        $safeName = trim($safeName, '_') ?: 'document';

        $storedName = $safeName.'_'.now()->format('YmdHis').'_'.Str::random(6).'.'.$extension;

        // Store privately
        $path = $file->storeAs(
            'library/'.$folder->id,
            $storedName,
            'local'
        );

        if (! $path) {
            throw new \RuntimeException('Unable to store uploaded file.');
        }

        LibraryBook::create([
            'library_folder_id' => $folder->id,
            'book_name' => trim($validated['book_name']),
            'book_path' => $path,
            'file_size' => $fileSize,
            'file_type' => strtolower($extension),
        ]);

        return redirect()
            ->route('admin.library.folders.show', $folder)
            ->with('success', 'File uploaded successfully.');
    }

    public function storeBookChunk(Request $request, LibraryFolder $folder): JsonResponse
    {
        $validated = $request->validate([
            'book_name' => ['required', 'string', 'max:250'],
            'upload_id' => ['required', 'string', 'max:120'],
            'chunk_index' => ['required', 'integer', 'min:0'],
            'total_chunks' => ['required', 'integer', 'min:1'],
            'original_name' => ['required', 'string', 'max:255'],
            'chunk' => ['required', 'file', 'max:15360'], // 15MB per chunk
        ]);

        $uploadId = preg_replace('/[^A-Za-z0-9_\-]/', '', (string) $validated['upload_id']);
        if ($uploadId === '') {
            return response()->json(['ok' => false, 'message' => 'Invalid upload id.'], 422);
        }

        $chunkIndex = (int) $validated['chunk_index'];
        $totalChunks = (int) $validated['total_chunks'];
        if ($chunkIndex >= $totalChunks) {
            return response()->json(['ok' => false, 'message' => 'Invalid chunk index.'], 422);
        }

        $tempDir = storage_path('app/private/library_chunks/'.$uploadId);
        if (! is_dir($tempDir)) {
            @mkdir($tempDir, 0777, true);
        }

        $chunkPath = $tempDir.DIRECTORY_SEPARATOR.$chunkIndex.'.part';
        $request->file('chunk')->move($tempDir, $chunkIndex.'.part');

        // Check if all chunks are present
        for ($i = 0; $i < $totalChunks; $i++) {
            if (! is_file($tempDir.DIRECTORY_SEPARATOR.$i.'.part')) {
                return response()->json([
                    'ok' => true,
                    'completed' => false,
                    'received' => $chunkIndex,
                ]);
            }
        }

        $originalName = (string) $validated['original_name'];
        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $blockedExtensions = ['php', 'phtml', 'phar', 'php3', 'php4', 'php5', 'phps', 'cgi', 'pl', 'asp', 'aspx', 'jsp', 'exe', 'sh', 'bat', 'cmd', 'com', 'xls', 'xlsx', 'xlsm', 'xlsb', 'csv'];

        if ($extension === '' || in_array($extension, $blockedExtensions, true)) {
            $this->cleanupChunkDir($tempDir);

            return response()->json([
                'ok' => false,
                'message' => 'This file type is not allowed.',
            ], 422);
        }

        $safeName = preg_replace('/[^A-Za-z0-9_\-]+/', '_', pathinfo($originalName, PATHINFO_FILENAME));
        $safeName = trim((string) $safeName, '_') ?: 'file';
        $storedName = $safeName.'_'.now()->format('YmdHis').'_'.Str::random(6).'.'.$extension;
        $finalRelative = 'library/'.$folder->id.'/'.$storedName;
        $finalFull = Storage::disk('local')->path($finalRelative);

        $finalDir = dirname($finalFull);
        if (! is_dir($finalDir)) {
            @mkdir($finalDir, 0777, true);
        }

        $out = @fopen($finalFull, 'wb');
        if ($out === false) {
            $this->cleanupChunkDir($tempDir);

            return response()->json(['ok' => false, 'message' => 'Unable to create final file.'], 500);
        }

        try {
            for ($i = 0; $i < $totalChunks; $i++) {
                $partPath = $tempDir.DIRECTORY_SEPARATOR.$i.'.part';
                $in = @fopen($partPath, 'rb');
                if ($in === false) {
                    throw new \RuntimeException('Missing chunk '.$i.'.');
                }
                stream_copy_to_stream($in, $out);
                fclose($in);
            }
        } catch (\Throwable $e) {
            fclose($out);
            @unlink($finalFull);
            $this->cleanupChunkDir($tempDir);

            return response()->json(['ok' => false, 'message' => 'Failed to assemble uploaded file.'], 500);
        }

        fclose($out);
        $this->cleanupChunkDir($tempDir);

        // Size of the fully assembled file (this variable was missing before)
        clearstatcache(true, $finalFull);
        $fileSize = filesize($finalFull);

        LibraryBook::create([
            'library_folder_id' => $folder->id,
            'book_name' => trim((string) $validated['book_name']),
            'book_path' => $finalRelative,
            'file_size' => $fileSize,
            'file_type' => strtolower($extension),
        ]);

        return response()->json([
            'ok' => true,
            'completed' => true,
            'message' => 'File uploaded successfully.',
        ]);
    }

    public function updateBook(Request $request, LibraryFolder $folder, LibraryBook $book): RedirectResponse|JsonResponse
    {
        $this->ensureBookBelongsToFolder($folder, $book);
        $request->merge(['book_name' => trim((string) $request->input('book_name'))]);

        $validated = $request->validateWithBag('libraryBookUpdate', [
            'book_name' => [
                'required',
                'string',
                'max:250',
                Rule::unique('libraries', 'book_name')
                    ->where('library_folder_id', $folder->id),
            ],
        ], [
            'book_name.unique' => 'A file with this name already exists in this folder.',
        ]);

        $name = trim((string) $validated['book_name']);
        $book->update([
            'book_name' => $name,
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['ok' => true, 'book_name' => $name]);
        }

        return redirect()
            ->route('admin.library.folders.show', $folder)
            ->with('success', 'File renamed successfully.');
    }

    public function destroyBook(Request $request, LibraryFolder $folder, LibraryBook $book): RedirectResponse|JsonResponse
    {
        $this->ensureBookBelongsToFolder($folder, $book);

        $path = $book->book_path;
        $book->delete();

        if ($path && Storage::disk('local')->exists($path)) {
            Storage::disk('local')->delete($path);
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['ok' => true]);
        }

        return redirect()
            ->route('admin.library.folders.show', $folder)
            ->with('success', 'File deleted successfully.');
    }

    public function destoryFolder(LibraryFolder $folder, LibraryBook $book): RedirectResponse
    {
        $this->ensureFolderExists($folder);

        $path = $folder->folder_name;
        $folder->delete();

        if ($path && Storage::disk('local')->exists($path)) {
            Storage::disk('local')->delete($path);
        }

        return redirect()
            ->route('admin.library.folders.show', $folder)
            ->with('success', 'File deleted successfully.');
    }

    private function ensureBookBelongsToFolder(LibraryFolder $folder, LibraryBook $book): void
    {
        if ((int) $book->library_folder_id !== (int) $folder->id) {
            abort(404);
        }
    }

    private function cleanupChunkDir(string $dir): void
    {
        if (! is_dir($dir)) {
            return;
        }

        $files = glob($dir.DIRECTORY_SEPARATOR.'*');
        if (is_array($files)) {
            foreach ($files as $file) {
                if (is_file($file)) {
                    @unlink($file);
                }
            }
        }
        @rmdir($dir);
    }

    private function iniBytes(string $value): int
    {
        $value = trim($value);
        if ($value === '') {
            return 0;
        }

        $unit = strtolower(substr($value, -1));
        $number = (float) $value;

        return (int) match ($unit) {
            'g' => $number * 1024 * 1024 * 1024,
            'm' => $number * 1024 * 1024,
            'k' => $number * 1024,
            default => (float) $value,
        };
    }
}
