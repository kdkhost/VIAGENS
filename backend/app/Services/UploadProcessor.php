<?php

namespace App\Services;

use App\Models\UploadAsset;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class UploadProcessor
{
    public function handle(UploadedFile $file, ?int $userId = null): UploadAsset
    {
        $extension = strtolower($file->getClientOriginalExtension() ?: $file->extension());
        $storedName = Str::uuid().'.'.$extension;
        $path = $file->storeAs('uploads/'.date('Y/m'), $storedName, 'public');

        [$width, $height] = $this->dimensions($file->getPathname());
        $convertedPath = null;

        if ($this->isImage($file)) {
            $convertedPath = $this->convertToWebp($file, $path);
        }

        return UploadAsset::query()->create([
            'disk' => 'public',
            'original_name' => $file->getClientOriginalName(),
            'stored_name' => $storedName,
            'path' => $path,
            'mime_type' => $file->getMimeType() ?: 'application/octet-stream',
            'size' => $file->getSize() ?: 0,
            'width' => $width,
            'height' => $height,
            'extension' => $extension,
            'converted_path' => $convertedPath,
            'created_by' => $userId,
            'metadata' => [
                'human_size' => $this->humanSize((int) ($file->getSize() ?: 0)),
            ],
        ]);
    }

    /** @return array{0: int|null, 1: int|null} */
    private function dimensions(string $path): array
    {
        $size = @getimagesize($path);

        return $size ? [(int) $size[0], (int) $size[1]] : [null, null];
    }

    private function isImage(UploadedFile $file): bool
    {
        return str_starts_with((string) $file->getMimeType(), 'image/');
    }

    private function convertToWebp(UploadedFile $file, string $path): ?string
    {
        if (! extension_loaded('gd')) {
            return null;
        }

        $manager = new ImageManager(new Driver());
        $image = $manager->read($file->getPathname());
        $image->scaleDown(width: 1920, height: 1920);

        $webpPath = preg_replace('/\.[^.]+$/', '.webp', $path) ?: ($path.'.webp');
        Storage::disk('public')->put($webpPath, (string) $image->toWebp(quality: 82));

        return $webpPath;
    }

    private function humanSize(int $bytes): string
    {
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2, ',', '.').' MB';
        }

        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 2, ',', '.').' KB';
        }

        return $bytes.' B';
    }
}
