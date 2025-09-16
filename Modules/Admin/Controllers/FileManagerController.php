<?php

namespace Modules\Admin\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

class FileManagerController extends MasterAdminController
{
    private $basePath = 'uploads';
    private $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'pdf', 'doc', 'docx', 'txt', 'zip', 'rar'];
    private $maxFileSize = 10240; // 10MB in KB

    public function __construct()
    {
        $this->middleware('auth');

        // Apply permission middleware to specific methods
        $this->middleware('permission:file_manager.view')->only(['index', 'getFiles', 'getFileInfo']);
        $this->middleware('permission:file_manager.upload')->only(['upload']);
        $this->middleware('permission:file_manager.create_folder')->only(['createFolder']);
        $this->middleware('permission:file_manager.delete')->only(['delete']);
        $this->middleware('permission:file_manager.rename')->only(['rename']);
    }

    /**
     * Display file manager interface
     */
    public function index()
    {
        try {
            $currentPath = request('path', '');
            $files = $this->getFiles($currentPath);
            $breadcrumbs = $this->getBreadcrumbs($currentPath);

            // If AJAX request, return JSON
            if (request()->ajax() || request()->wantsJson()) {
                return response()->json([
                    'files' => $files,
                    'currentPath' => $currentPath,
                    'breadcrumbs' => $breadcrumbs
                ]);
            }

            return view('Admin::file-manager.index', compact('files', 'currentPath', 'breadcrumbs'));
        } catch (\Exception $e) {
            Log::error('FileManager index error: ' . $e->getMessage());

            if (request()->ajax() || request()->wantsJson()) {
                return response()->json([
                    'files' => [],
                    'currentPath' => '',
                    'breadcrumbs' => [],
                    'error' => $e->getMessage()
                ], 500);
            }

            return view('Admin::file-manager.index', [
                'files' => [],
                'currentPath' => '',
                'breadcrumbs' => []
            ]);
        }
    }

    /**
     * Get files and folders for AJAX requests
     */
    public function getFiles(string $path = ''): array
    {
        try {
            $publicPath = public_path($this->basePath . ($path ? '/' . $path : ''));

            if (!File::exists($publicPath)) {
                File::makeDirectory($publicPath, 0755, true);
            }

            // Get directories
            $directories = File::directories($publicPath);
            // Get files
            $allFiles = File::files($publicPath);

            $files = [];

            // Process directories
            foreach ($directories as $directory) {
                $relativePath = $path ? $path . '/' . basename($directory) : basename($directory);

                $files[] = [
                    'name' => basename($directory),
                    'path' => $relativePath,
                    'type' => 'dir',
                    'size' => null,
                    'lastModified' => File::lastModified($directory),
                    'extension' => null,
                    'isImage' => false,
                    'url' => null,
                    'icon' => 'fa-folder'
                ];
            }

            // Process files
            foreach ($allFiles as $file) {
                $relativePath = $path ? $path . '/' . basename($file) : basename($file);
                $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));

                $fileInfo = [
                    'name' => basename($file),
                    'path' => $relativePath,
                    'type' => 'file',
                    'size' => $this->formatBytes(File::size($file)),
                    'lastModified' => File::lastModified($file),
                    'extension' => $extension,
                    'isImage' => in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg']),
                    'url' => route('uploads', $relativePath),
                    'icon' => $this->getFileIcon($extension)
                ];

                $files[] = $fileInfo;
            }

            // Sort: folders first, then files
            usort($files, function ($a, $b) {
                if ($a['type'] !== $b['type']) {
                    return $a['type'] === 'dir' ? -1 : 1;
                }
                return strcasecmp($a['name'], $b['name']);
            });

            return $files;
        } catch (\Exception $e) {
            Log::error('FileManager getFiles error: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Upload files
     */
    public function upload(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'files.*' => [
                    'required',
                    'file',
                    'max:' . $this->maxFileSize,
                    function ($attribute, $value, $fail) {
                        $extension = strtolower($value->getClientOriginalExtension());
                        if (!in_array($extension, $this->allowedExtensions)) {
                            $fail('File type not allowed. Allowed types: ' . implode(', ', $this->allowedExtensions));
                        }
                    }
                ],
                'path' => 'string|nullable'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first()
                ], 422);
            }

            $path = $request->input('path', '');
            $uploadPath = public_path($this->basePath . ($path ? '/' . $path : ''));
            $uploadedFiles = [];

            // Ensure upload directory exists
            if (!File::exists($uploadPath)) {
                File::makeDirectory($uploadPath, 0755, true);
            }

            foreach ($request->file('files') as $file) {
                $originalName = $file->getClientOriginalName();
                $extension = $file->getClientOriginalExtension();
                $filename = $this->generateUniqueFilename($originalName, $uploadPath);

                // Get file size before moving
                $fileSize = $file->getSize();
                $filePath = $uploadPath . '/' . $filename;

                if ($file->move($uploadPath, $filename)) {
                    $relativePath = $path ? $path . '/' . $filename : $filename;

                    $uploadedFiles[] = [
                        'name' => $filename,
                        'original_name' => $originalName,
                        'path' => $relativePath,
                        'size' => $this->formatBytes($fileSize),
                        'url' => route('uploads', $relativePath)
                    ];
                }
            }

            return response()->json([
                'success' => true,
                'message' => count($uploadedFiles) . ' file(s) uploaded successfully',
                'files' => $uploadedFiles
            ]);
        } catch (\Exception $e) {
            Log::error('FileManager upload error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Upload failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Create new folder
     */
    public function createFolder(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255|regex:/^[a-zA-Z0-9_\-\s]+$/',
                'path' => 'string|nullable'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first()
                ], 422);
            }

            $folderName = $request->input('name');
            $currentPath = $request->input('path', '');
            $newFolderPath = public_path($this->basePath . ($currentPath ? '/' . $currentPath : '') . '/' . $folderName);

            if (File::exists($newFolderPath)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Folder already exists'
                ], 422);
            }

            File::makeDirectory($newFolderPath, 0755, true);

            return response()->json([
                'success' => true,
                'message' => 'Folder created successfully',
                'folder' => [
                    'name' => $folderName,
                    'path' => ($currentPath ? $currentPath . '/' : '') . $folderName,
                    'type' => 'dir'
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('FileManager createFolder error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to create folder: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete file or folder
     */
    public function delete(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'path' => 'required|string'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first()
                ], 422);
            }

            $fullPath = public_path($this->basePath . '/' . $request->input('path'));

            if (!File::exists($fullPath)) {
                return response()->json([
                    'success' => false,
                    'message' => 'File or folder not found'
                ], 404);
            }

            // Check if it's a directory
            if (File::isDirectory($fullPath)) {
                File::deleteDirectory($fullPath);
                $message = 'Folder deleted successfully';
            } else {
                File::delete($fullPath);
                $message = 'File deleted successfully';
            }

            return response()->json([
                'success' => true,
                'message' => $message
            ]);
        } catch (\Exception $e) {
            Log::error('FileManager delete error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Rename file or folder
     */
    public function rename(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'path' => 'required|string',
                'new_name' => 'required|string|max:255'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first()
                ], 422);
            }

            $oldPath = public_path($this->basePath . '/' . $request->input('path'));
            $newName = $request->input('new_name');
            $directory = dirname($oldPath);
            $newPath = $directory . '/' . $newName;

            if (!File::exists($oldPath)) {
                return response()->json([
                    'success' => false,
                    'message' => 'File or folder not found'
                ], 404);
            }

            if (File::exists($newPath)) {
                return response()->json([
                    'success' => false,
                    'message' => 'A file or folder with this name already exists'
                ], 422);
            }

            File::move($oldPath, $newPath);

            $relativePath = str_replace(public_path($this->basePath) . '/', '', $newPath);

            return response()->json([
                'success' => true,
                'message' => 'Renamed successfully',
                'new_path' => $relativePath
            ]);
        } catch (\Exception $e) {
            Log::error('FileManager rename error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to rename: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get file info
     */
    public function getFileInfo(Request $request): JsonResponse
    {
        try {
            $fullPath = public_path($this->basePath . '/' . $request->input('path'));

            if (!File::exists($fullPath)) {
                return response()->json([
                    'success' => false,
                    'message' => 'File not found'
                ], 404);
            }

            $relativePath = $request->input('path');
            $mimeType = File::mimeType($fullPath);

            $info = [
                'name' => basename($fullPath),
                'path' => $relativePath,
                'size' => $this->formatBytes(File::size($fullPath)),
                'last_modified' => date('Y-m-d H:i:s', File::lastModified($fullPath)),
                'url' => route('uploads', $relativePath),
                'mime_type' => $mimeType
            ];

            return response()->json([
                'success' => true,
                'info' => $info
            ]);
        } catch (\Exception $e) {
            Log::error('FileManager getFileInfo error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to get file info: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Generate unique filename
     */
    private function generateUniqueFilename(string $originalName, string $path): string
    {
        $extension = pathinfo($originalName, PATHINFO_EXTENSION);
        $basename = pathinfo($originalName, PATHINFO_FILENAME);
        $filename = Str::slug($basename) . '.' . $extension;

        $counter = 1;
        while (File::exists($path . '/' . $filename)) {
            $filename = Str::slug($basename) . '_' . $counter . '.' . $extension;
            $counter++;
        }

        return $filename;
    }

    /**
     * Format bytes to human readable format
     */
    private function formatBytes(int $bytes, int $precision = 2): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];

        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, $precision) . ' ' . $units[$i];
    }

    /**
     * Get file icon based on extension
     */
    private function getFileIcon(string $extension): string
    {
        $icons = [
            'pdf' => 'fa-file-pdf',
            'doc' => 'fa-file-word',
            'docx' => 'fa-file-word',
            'txt' => 'fa-file-text',
            'zip' => 'fa-file-archive',
            'rar' => 'fa-file-archive',
            'jpg' => 'fa-file-image',
            'jpeg' => 'fa-file-image',
            'png' => 'fa-file-image',
            'gif' => 'fa-file-image',
            'webp' => 'fa-file-image',
            'svg' => 'fa-file-image'
        ];

        return $icons[$extension] ?? 'fa-file';
    }

    /**
     * Get breadcrumbs for navigation
     */
    private function getBreadcrumbs(string $currentPath): array
    {
        if (empty($currentPath)) {
            return [['name' => 'Home', 'path' => '']];
        }

        $breadcrumbs = [['name' => 'Home', 'path' => '']];
        $pathParts = explode('/', $currentPath);
        $buildPath = '';

        foreach ($pathParts as $part) {
            $buildPath .= ($buildPath ? '/' : '') . $part;
            $breadcrumbs[] = [
                'name' => $part,
                'path' => $buildPath
            ];
        }

        return $breadcrumbs;
    }
}
