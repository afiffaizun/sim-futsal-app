<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageService
{
    /**
     * Store an uploaded image, resizing it so its width does not exceed 1600px.
     * Returns the path relative to the public storage disk.
     */
    public function store(UploadedFile $file, string $folder = 'uploads'): string
    {
        $maxWidth = 1600;
        $extension = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

        if (! in_array($extension, $allowed, true)) {
            $extension = 'jpg';
        }

        $raw = @file_get_contents($file->getRealPath());
        $image = $raw ? @imagecreatefromstring($raw) : false;

        if (! $image) {
            return $file->store($folder, 'public');
        }

        $width = imagesx($image);
        $height = imagesy($image);

        if ($width > $maxWidth) {
            $newWidth = $maxWidth;
            $newHeight = (int) round($height * ($maxWidth / $width));

            $resized = imagecreatetruecolor($newWidth, $newHeight);
            imagealphablending($resized, false);
            imagesavealpha($resized, true);
            $transparent = imagecolorallocatealpha($resized, 0, 0, 0, 127);
            imagefilledrectangle($resized, 0, 0, $newWidth, $newHeight, $transparent);
            imagecopyresampled($resized, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

            imagedestroy($image);
            $image = $resized;
        }

        $outputExt = in_array($extension, ['png', 'webp', 'gif'], true) ? $extension : 'jpg';
        $path = $folder.'/'.Str::random(24).'.'.$outputExt;

        ob_start();
        match ($outputExt) {
            'png' => imagepng($image),
            'webp' => imagewebp($image, null, 85),
            'gif' => imagegif($image),
            default => imagejpeg($image, null, 85),
        };
        $contents = ob_get_clean();

        imagedestroy($image);

        Storage::disk('public')->put($path, $contents);

        return $path;
    }

    public function delete(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
