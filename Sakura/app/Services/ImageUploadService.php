<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ImageUploadService
{
    public const MAX_SIZE_BYTES = 5242880; // 5 MB
    public const THUMBNAIL_WIDTH = 400;

    private const MIME_EXTENSION_MAP = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    /**
     * Validate actual file MIME/content, store original with random filename,
     * and create a ~400px-wide thumbnail on public disk.
     *
     * @return array{image_path: string, thumbnail_path: string}
     */
    public function storeWithThumbnail(UploadedFile $file, string $directory, string $errorKey = 'images'): array
    {
        if (!$file->isValid()) {
            throw ValidationException::withMessages([
                $errorKey => 'File gambar gagal diunggah atau rusak.',
            ]);
        }

        if (($file->getSize() ?? 0) > self::MAX_SIZE_BYTES) {
            throw ValidationException::withMessages([
                $errorKey => 'Ukuran foto maksimal 5 MB per file.',
            ]);
        }

        $realPath = $file->getRealPath();
        if (!$realPath || !is_file($realPath)) {
            throw ValidationException::withMessages([
                $errorKey => 'File gambar tidak valid.',
            ]);
        }

        $mime = $this->detectRealMime($realPath);
        if (!isset(self::MIME_EXTENSION_MAP[$mime])) {
            throw ValidationException::withMessages([
                $errorKey => 'Format file tidak didukung. Gunakan gambar JPG, PNG, atau WEBP asli.',
            ]);
        }

        $imageInfo = @getimagesize($realPath);
        if (
            !$imageInfo
            || ($imageInfo[0] ?? 0) < 1
            || ($imageInfo[1] ?? 0) < 1
            || !in_array($imageInfo[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true)
        ) {
            throw ValidationException::withMessages([
                $errorKey => 'Konten file bukan gambar JPG, PNG, atau WEBP yang valid.',
            ]);
        }

        $rawBytes = @file_get_contents($realPath);
        if ($rawBytes === false) {
            throw ValidationException::withMessages([
                $errorKey => 'File gambar tidak dapat dibaca.',
            ]);
        }

        $gdSource = $this->decodeImage($rawBytes, $mime);
        if (!$gdSource) {
            throw ValidationException::withMessages([
                $errorKey => 'File gambar rusak atau tidak dapat diproses sebagai gambar.',
            ]);
        }

        $ext = self::MIME_EXTENSION_MAP[$mime];
        $uuid = Str::uuid()->toString();
        $cleanDir = trim($directory, '/');
        $imagePath = "{$cleanDir}/{$uuid}.{$ext}";
        $thumbPath = "{$cleanDir}/thumbs/{$uuid}.{$ext}";

        Storage::disk('public')->put($imagePath, $rawBytes);

        $thumbBytes = $this->renderThumbnailBytes($gdSource, imagesx($gdSource), imagesy($gdSource), $mime, self::THUMBNAIL_WIDTH);
        imagedestroy($gdSource);

        if ($thumbBytes !== null) {
            Storage::disk('public')->put($thumbPath, $thumbBytes);
        } else {
            Storage::disk('public')->put($thumbPath, $rawBytes);
        }

        return [
            'image_path' => $imagePath,
            'thumbnail_path' => $thumbPath,
        ];
    }

    /**
     * Generate a thumbnail from an existing file already stored on public disk (used by seeders).
     */
    public function ensureThumbnailForStoredImage(string $storedPath, string $thumbPath, int $targetWidth = self::THUMBNAIL_WIDTH): string
    {
        if (Storage::disk('public')->exists($thumbPath)) {
            return $thumbPath;
        }

        if (!Storage::disk('public')->exists($storedPath)) {
            return $storedPath;
        }

        $rawBytes = Storage::disk('public')->get($storedPath);
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->buffer($rawBytes) ?: 'image/png';
        $gdSource = $this->decodeImage($rawBytes, $mime);

        if ($gdSource) {
            $thumbBytes = $this->renderThumbnailBytes($gdSource, imagesx($gdSource), imagesy($gdSource), $mime, $targetWidth);
            imagedestroy($gdSource);
            if ($thumbBytes !== null) {
                Storage::disk('public')->put($thumbPath, $thumbBytes);
                return $thumbPath;
            }
        }

        Storage::disk('public')->put($thumbPath, $rawBytes);
        return $thumbPath;
    }

    public function deletePair(?string $imagePath, ?string $thumbnailPath = null): void
    {
        if ($imagePath) {
            Storage::disk('public')->delete($imagePath);
        }
        if ($thumbnailPath && $thumbnailPath !== $imagePath) {
            Storage::disk('public')->delete($thumbnailPath);
        }
    }

    private function detectRealMime(string $realPath): string
    {
        if (class_exists(\finfo::class)) {
            $finfo = new \finfo(FILEINFO_MIME_TYPE);
            $detected = $finfo->file($realPath);
            if (is_string($detected) && $detected !== '') {
                return strtolower($detected);
            }
        }

        if (function_exists('mime_content_type')) {
            $detected = @mime_content_type($realPath);
            if (is_string($detected)) {
                return strtolower($detected);
            }
        }

        return '';
    }

    private function decodeImage(string $rawBytes, string $mime)
    {
        if (!function_exists('imagecreatefromstring')) {
            return false;
        }

        return @imagecreatefromstring($rawBytes);
    }

    private function renderThumbnailBytes($source, int $srcW, int $srcH, string $mime, int $targetWidth): ?string
    {
        if ($srcW <= 0 || $srcH <= 0 || !function_exists('imagecreatetruecolor')) {
            return null;
        }

        $newW = $srcW > $targetWidth ? $targetWidth : $srcW;
        $newH = max(1, (int) round($srcH * ($newW / $srcW)));

        $thumb = imagecreatetruecolor($newW, $newH);
        if (!$thumb) {
            return null;
        }

        if ($mime === 'image/png' || $mime === 'image/webp') {
            imagealphablending($thumb, false);
            imagesavealpha($thumb, true);
            $transparent = imagecolorallocatealpha($thumb, 0, 0, 0, 127);
            imagefilledrectangle($thumb, 0, 0, $newW, $newH, $transparent);
        }

        imagecopyresampled($thumb, $source, 0, 0, 0, 0, $newW, $newH, $srcW, $srcH);

        ob_start();
        $ok = match ($mime) {
            'image/jpeg' => imagejpeg($thumb, null, 82),
            'image/png' => imagepng($thumb, null, 6),
            'image/webp' => function_exists('imagewebp') ? imagewebp($thumb, null, 82) : imagejpeg($thumb, null, 82),
            default => false,
        };
        $bytes = ob_get_clean();
        imagedestroy($thumb);

        return ($ok && is_string($bytes) && $bytes !== '') ? $bytes : null;
    }
}
