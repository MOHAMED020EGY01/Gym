<?php

namespace App\Actions\File;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Exception;
use Illuminate\Http\UploadedFile;

class Fileload
{
    /**
     * Summary of loadSingle
     * @param \Illuminate\Http\UploadedFile $file
     * @param array $options [
     *       'prefix' => '', 
     *       'folder' => 'files',
     *       'allowed_types' => ['jpg','jpeg','png','pdf'],
     *       'max_size' => 2048 // in KB
     * ]
     * @throws \Exception
     * @return [
     *      'status' => bool,
     *      'message' => string,
     *      'path' => string
     * ]
     */
    public function uploadSingle(UploadedFile $file, array $options = [])
    {
        $prefix = $options['prefix'] ?? '';
        $folder = $options['folder'] ?? 'files';
        $allowedTypes = $options['allowed_types'] ?? ['image/jpeg','image/png','application/pdf'];
        $maxSize = $options['max_size'] ?? 2048;

        // Check file type
        if (!in_array($file->getMimeType(), $allowedTypes)) {
            return [
                'status' => false,
                'data' => $file->getMimeType(),
                'message' => 'File type not allowed',
            ];
        }

        // Check file size
        if ($file->getSize() / 1024 > $maxSize) {
            return [
                'status' => false,
                'data' => $file->getSize() / 1024,
                'message' => 'File exceeds maximum size of ' . $maxSize . ' KB.',
            ];
        }

        // Create unique filename
        $filename = $prefix . now()->format('Y-m-d_H-i-s') . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();

        // Save file
        try {
            $path = $file->storeAs($folder, $filename, 'public');
        } catch (Exception $e) {
            return [
                'status' => false,
                'data' => $e->getMessage(),
                'message' => 'Failed to upload file: ' . $e->getMessage(),
            ];
        }

        return [
            'status' => true,
            'data' => Storage::url($path),
            'message' => 'File uploaded successfully',
        ];
    }

    /**
     * Summary of loadMultiple
     * @param array $files
     * @param array $options [
     *      'prefix' => '', 
     *      'folder' => 'files',
     *      'allowed_types' => ['jpg','jpeg','png','pdf'],
     *      'max_size' => 2048 // in KB
     * ]
     * @throws \Exception
     * @return array
     */
    public function loadMultiple(array $files, array $options = [])
    {
        $prefix = $options['prefix'] ?? '';
        $folder = $options['folder'] ?? 'files';
        $allowedTypes = $options['allowed_types'] ?? ['jpg','jpeg','png','pdf'];
        $maxSize = $options['max_size'] ?? 2048;

        if (empty($files)) {
            throw new Exception("No files uploaded");
        }

        $files = is_array($files) ? $files : [$files];

        $uploadedFiles = [];

        foreach ($files as $file) {
            $extension = strtolower($file->getClientOriginalExtension());

            // Check file type and size
            if (!in_array($extension, $allowedTypes) || $file->getSize() / 1024 > $maxSize) {
                continue;
            }

            // Create unique filename
            $filename = $prefix . now()->format('Y-m-d_H-i-s') . '_' . Str::random(8) . '.' . $extension;

            // Save file
            $path = $file->storeAs($folder, $filename, 'public');

            // Add file URL to array
            $uploadedFiles[] = Storage::url($path);
        }

        if (empty($uploadedFiles)) {
            throw new Exception("No valid files uploaded or files did not meet requirements.");
        }

        return $uploadedFiles;
    }
}
