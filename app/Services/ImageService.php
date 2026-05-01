<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Intervention\Image\Laravel\Facades\Image;

class ImageService
{
    public function upload(UploadedFile $file, string $type, ?string $existingPath = null): array
    {
        $filename = Str::uuid() . '.jpg';
        $basePath = 'uploads/' . $type;
        $originalPath = $basePath . '/original/' . $filename;
        $webpPath = $basePath . '/webp/' . Str::uuid() . '.webp';
        $thumbPath = $basePath . '/thumb/' . $filename;

        // Ensure directories exist
        foreach ([$originalPath, $webpPath, $thumbPath] as $p) {
            $dir = dirname(storage_path('app/public/' . $p));
            if (!is_dir($dir)) mkdir($dir, 0755, true);
        }

        $img = Image::decode($file);
        $img->save(storage_path('app/public/' . $originalPath));

        $webp = Image::decode($file);
        $webp->save(storage_path('app/public/' . $webpPath), quality: 85);

        $thumb = Image::decode($file);
        $thumb->scale(width: 400);
        $thumb->save(storage_path('app/public/' . $thumbPath));

        if ($existingPath) {
            $this->delete($existingPath);
        }

        return [
            'original' => $originalPath,
            'webp' => $webpPath,
            'thumb' => $thumbPath,
        ];
    }

    public function delete(?string $path): void
    {
        if ($path && file_exists(storage_path('app/public/' . $path))) {
            unlink(storage_path('app/public/' . $path));
        }
    }
}
