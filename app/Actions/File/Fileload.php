<?php

namespace App\Actions\File;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Exception;
use Illuminate\Http\UploadedFile;
use RuntimeException;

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
        $allowedTypes = $options['allowed_types'] ?? ['image/jpeg', 'image/png', 'application/pdf'];
        $maxSize = $options['max_size'] ?? 2048;

        try {
            // Check file type
            if (!in_array($file->getMimeType(), $allowedTypes)) {
                throw new \InvalidArgumentException("File type not allowed" . $file->getMimeType());
            }

            // Check file size
            if ($file->getSize() / 1024 > $maxSize) {
                throw new \InvalidArgumentException("File exceeds maximum size of {$maxSize} KB.");
            }

            // Create unique filename
            $filename = $prefix .
                now()->format('Y-m-d_H-i-s') .
                '_' . Str::random(8) . '.' .
                $file->getClientOriginalExtension();

            // Save file
            try {
                $path = $file->storeAs($folder, $filename, 'public');
            } catch (RuntimeException $e) {
                throw new RuntimeException("Failed to upload file: " . $e->getMessage());
            }

            return Storage::url($path);

        } catch (\Throwable $e) {
            report($e);
            throw $e;
        }
    }
}
