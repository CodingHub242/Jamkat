<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

trait HandlesPublicUploads
{
    protected function storePublicFile(UploadedFile $file, string $folder): string
    {
        $directory = public_path("uploads/{$folder}");
        File::ensureDirectoryExists($directory);
        
        $filename = Str::random(40) . '.' . $file->getClientOriginalExtension();
        $file->move($directory, $filename);
        
        return "uploads/{$folder}/{$filename}";
    }

    protected function storePublicFiles(array $files, string $folder): array
    {
        $paths = [];
        foreach ($files as $file) {
            $paths[] = $this->storePublicFile($file, $folder);
        }
        return $paths;
    }

    protected function deletePublicFile(string $path): void
    {
        $fullPath = public_path($path);
        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }
    }

    protected function deletePublicFiles(array $paths): void
    {
        foreach ($paths as $path) {
            $this->deletePublicFile($path);
        }
    }
}