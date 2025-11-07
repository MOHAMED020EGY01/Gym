<?php

namespace App\Actions\File;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Exception;
class Fileload
{
    /**
     * Summary of loadSingle
     * @param \Illuminate\Http\Request $request
     * @param string $field
     * @param array $options [
     *       'prefix' => '', 
     *       'folder' => 'files',
     *       'allowed_types' => ['jpg','jpeg','png','pdf'],
     *       'max_size' => 2048 // in KB
     * ]
     * @throws \Exception
     * @return string
     */
    public function loadSingle(Request $request, string $field, array $options = [])
    {
        $prefix = $options['prefix'] ?? '';
        $folder = $options['folder'] ?? 'files';
        $allowedTypes = $options['allowed_types'] ?? ['jpg','jpeg','png','pdf'];
        $maxSize = $options['max_size'] ?? 2048;

        if (!$request->hasFile($field)) {
            throw new Exception("No file uploaded for field: $field");
        }

        $file = $request->file($field);

        $extension = strtolower($file->getClientOriginalExtension());

        // Check file type
        if (!in_array($extension, $allowedTypes)) {
            throw new Exception("File type '$extension' not allowed.");
        }

        // Check file size
        if ($file->getSize() / 1024 > $maxSize) {
            throw new Exception("File exceeds maximum size of {$maxSize} KB.");
        }

        // Create unique filename
        $filename = $prefix . now()->format('Y-m-d_H-i-s') . '_' . Str::random(8) . '.' . $extension;

        // Save file
        $path = $file->storeAs($folder, $filename, 'public');

        return Storage::url($path);
    }

    /**
     * Summary of loadMultiple
     * @param \Illuminate\Http\Request $request
     * @param string $field
     * @param array $options [
     *      'prefix' => '', 
     *      'folder' => 'files',
     *      'allowed_types' => ['jpg','jpeg','png','pdf'],
     *      'max_size' => 2048 // in KB
     * ]
     * @throws \Exception
     * @return array
     */
    public function loadMultiple(Request $request, string $field, array $options = [])
    {
        $prefix = $options['prefix'] ?? '';
        $folder = $options['folder'] ?? 'files';
        $allowedTypes = $options['allowed_types'] ?? ['jpg','jpeg','png','pdf'];
        $maxSize = $options['max_size'] ?? 2048;

        if (!$request->hasFile($field)) {
            throw new Exception("No files uploaded for field: $field");
        }

        $files = $request->file($field);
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
