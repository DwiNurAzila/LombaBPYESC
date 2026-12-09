<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageWatermarkService
{
    public static function storeWithWatermark(UploadedFile $file, string $directory = 'inspirations', string $watermarkText = 'SAKURA'): string
    {
        $ext = strtolower($file->getClientOriginalExtension() ?: 'png');
        $filename = Str::uuid()->toString() . '.' . $ext;
        $relativePath = "{$directory}/{$filename}";

        $bytes = file_get_contents($file->getRealPath());
        if ($bytes === false) {
            return $file->store($directory, 'public');
        }

        if (function_exists('imagecreatefromstring')) {
            $img = @imagecreatefromstring($bytes);
            if ($img !== false) {
                $width = imagesx($img);
                $height = imagesy($img);

                $overlayColor = imagecolorallocatealpha($img, 255, 255, 255, 45);
                $shadowColor = imagecolorallocatealpha($img, 60, 40, 25, 65);
                $font = 5;
                $textWidth = imagefontwidth($font) * strlen($watermarkText);
                $x = max(12, $width - $textWidth - 18);
                $y = max(12, $height - 28);

                imagestring($img, $font, $x + 1, $y + 1, $watermarkText, $shadowColor);
                imagestring($img, $font, $x, $y, $watermarkText, $overlayColor);

                ob_start();
                if (in_array($ext, ['jpg', 'jpeg'], true)) {
                    imagejpeg($img, null, 90);
                } else {
                    imagepng($img);
                }
                $watermarked = ob_get_clean();
                imagedestroy($img);

                if ($watermarked !== false) {
                    Storage::disk('public')->put($relativePath, $watermarked);
                    return $relativePath;
                }
            }
        }

        Storage::disk('public')->put($relativePath, $bytes);

        return $relativePath;
    }
}
