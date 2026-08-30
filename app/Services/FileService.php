<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;

class FileService
{
    protected string $disk = 'public';

    public function upload($file, string $directory): ?string
    {
        // Check if it is an object and has the 'store' method (Laravel file objects)
        if (is_object($file) && method_exists($file, 'store')) {
            return $file->store($directory, $this->disk);
        }

        return null;
    }

    public function uploadMultiple($files, string $directory, ?string $oldPathsString = null): ?string
    {
        // If no new files are provided, safely return the old paths
        if (empty($files) || ! is_array($files)) {
            return $oldPathsString;
        }

        // Clean up old files only if valid new files are being uploaded
        if ($oldPathsString) {
            $this->deleteMultiple($oldPathsString);
        }

        $paths = [];
        foreach ($files as $file) {
            if (is_object($file) && method_exists($file, 'store')) {
                $paths[] = $file->store($directory, $this->disk);
            }
        }

        return ! empty($paths) ? implode(',', $paths) : null;
    }

    public function delete($path): bool
    {
        if ($path && is_string($path) && Storage::disk($this->disk)->exists($path)) {
            return Storage::disk($this->disk)->delete($path);
        }

        return false;
    }

    public function deleteMultiple($pathsString): void
    {
        if (! $pathsString || ! is_string($pathsString)) {
            return;
        }

        $paths = explode(',', $pathsString);
        foreach ($paths as $path) {
            $this->delete(trim($path));
        }
    }
}
