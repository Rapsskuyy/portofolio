<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

trait HandlesOptimizedImages
{
    /**
     * Store an uploaded image, converting JPEG/PNG to WebP when GD supports it.
     */
    protected function storeOptimizedImage(
        UploadedFile $file,
        string $directory,
        string $filenamePrefix,
        string $diskName,
        string $errorLabel = 'Image'
    ): string {
        $extension = strtolower($file->getClientOriginalExtension());
        $prefix = $filenamePrefix.'_'.time().'_'.bin2hex(random_bytes(4));

        if (in_array($extension, ['jpg', 'jpeg', 'png'], true) && function_exists('imagewebp')) {
            $sourcePath = $file->getRealPath();
            $image = ($extension === 'png') ? @imagecreatefrompng($sourcePath) : @imagecreatefromjpeg($sourcePath);

            if ($image !== false) {
                if ($extension === 'png') {
                    imagepalettetotruecolor($image);
                    imagealphablending($image, true);
                    imagesavealpha($image, true);
                }

                if (imagesx($image) > 1600) {
                    $scaled = imagescale($image, 1600);
                    if ($scaled !== false) {
                        if ($extension === 'png') {
                            imagealphablending($scaled, false);
                            imagesavealpha($scaled, true);
                        }
                        imagedestroy($image);
                        $image = $scaled;
                    }
                }

                $tempPath = tempnam(sys_get_temp_dir(), 'webp_');
                if ($tempPath !== false && imagewebp($image, $tempPath, 82)) {
                    imagedestroy($image);
                    $path = $directory.'/'.$prefix.'.webp';
                    $stream = fopen($tempPath, 'r');
                    $stored = Storage::disk($diskName)->put($path, $stream);
                    if (is_resource($stream)) {
                        fclose($stream);
                    }
                    @unlink($tempPath);

                    if (! $stored) {
                        throw new \RuntimeException("{$errorLabel} could not be stored.");
                    }

                    return Storage::disk($diskName)->url($path);
                }

                imagedestroy($image);
                if ($tempPath !== false && file_exists($tempPath)) {
                    @unlink($tempPath);
                }
            }
        }

        $path = $file->storeAs($directory, $prefix.'.'.$extension, $diskName);
        if ($path === false) {
            throw new \RuntimeException("{$errorLabel} could not be stored.");
        }

        return Storage::disk($diskName)->url($path);
    }

    /**
     * Store an uploaded document (PDF or image). JPEG/PNG images reuse WebP optimization.
     */
    protected function storeUploadedDocument(
        UploadedFile $file,
        string $directory,
        string $filenamePrefix,
        string $diskName,
        string $errorLabel = 'Document'
    ): string {
        $extension = strtolower($file->getClientOriginalExtension());
        if (in_array($extension, ['jpg', 'jpeg', 'png'], true)) {
            return $this->storeOptimizedImage($file, $directory, $filenamePrefix, $diskName, $errorLabel);
        }

        $safeExtension = in_array($extension, ['pdf', 'webp'], true) ? $extension : 'pdf';
        $filename = $filenamePrefix.'_'.time().'_'.bin2hex(random_bytes(4)).'.'.$safeExtension;
        $path = $file->storeAs($directory, $filename, $diskName);
        if ($path === false) {
            throw new \RuntimeException("{$errorLabel} could not be stored.");
        }

        return Storage::disk($diskName)->url($path);
    }

    protected function resolveStorageDisk(): string
    {
        return config('filesystems.default') === 'supabase' ? 'supabase' : 'public';
    }

    protected function cleanupOldImage(
        ?string $imageUrl,
        string $directory,
        string $diskName,
        string $errorLabel = 'Existing image'
    ): void {
        if (empty($imageUrl)) {
            return;
        }

        $matchesDirectory = str_contains($imageUrl, "/{$directory}/")
            || str_contains($imageUrl, "/storage/{$directory}/")
            || str_contains($imageUrl, '/object/public/');

        if (! $matchesDirectory) {
            return;
        }

        $parsedPath = parse_url($imageUrl, PHP_URL_PATH);
        if (! $parsedPath) {
            return;
        }

        $storagePath = $directory.'/'.basename($parsedPath);
        if (Storage::disk($diskName)->exists($storagePath) && ! Storage::disk($diskName)->delete($storagePath)) {
            throw new \RuntimeException("{$errorLabel} could not be removed.");
        }
    }
}
