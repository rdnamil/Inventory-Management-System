<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Stores an uploaded item picture plus a 100x100 (tn_) and a 300x300 (lrg_)
 * square version on the public disk, and removes all three again.
 */
class ItemImageService
{
    public const DISK = 'public';
    public const DIRECTORY = 'images';
    public const THUMB_PREFIX = 'tn_';
    public const LARGE_PREFIX = 'lrg_';
    public const THUMB_SIZE = 100;
    public const LARGE_SIZE = 300;

    /**
     * Save the original (original name + timestamp) and both resized copies.
     *
     * @return string Path of the original, relative to the public disk
     */
    public function store(UploadedFile $file): string
    {
        if (! extension_loaded('gd')) {
            throw new RuntimeException('The PHP GD extension is required to resize images.');
        }

        $extension = strtolower($file->extension() ?: $file->getClientOriginalExtension());
        $extension = $extension === 'jpeg' ? 'jpg' : $extension;

        $base = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'image';
        $filename = $base.'_'.now()->format('YmdHisv').'.'.$extension;

        $disk = Storage::disk(self::DISK);
        $original = self::DIRECTORY.'/'.$filename;
        $thumb = self::variantPath($original, self::THUMB_PREFIX);
        $large = self::variantPath($original, self::LARGE_PREFIX);

        $contents = $file->get();
        $written = [];

        try {
            $disk->putFileAs(self::DIRECTORY, $file, $filename);
            $written[] = $original;

            $disk->put($thumb, $this->resizeSquare($contents, self::THUMB_SIZE, $extension));
            $written[] = $thumb;

            $disk->put($large, $this->resizeSquare($contents, self::LARGE_SIZE, $extension));
            $written[] = $large;
        } catch (\Throwable $e) {
            $disk->delete($written);

            throw $e;
        }

        return $original;
    }

    /**
     * Delete the original and both resized copies.
     */
    public function delete(?string $path): void
    {
        if (! $path) {
            return;
        }

        Storage::disk(self::DISK)->delete([
            $path,
            self::variantPath($path, self::THUMB_PREFIX),
            self::variantPath($path, self::LARGE_PREFIX),
        ]);
    }

    /**
     * images/foo_2026.jpg + "tn_" => images/tn_foo_2026.jpg
     */
    public static function variantPath(string $path, string $prefix): string
    {
        $dir = dirname($path);
        $name = basename($path);

        return ($dir === '.' ? '' : $dir.'/').$prefix.$name;
    }

    /**
     * Center-crop to a square, then scale to $size x $size.
     */
    private function resizeSquare(string $contents, int $size, string $extension): string
    {
        $src = @imagecreatefromstring($contents);

        if ($src === false) {
            throw new RuntimeException('The uploaded file is not a readable image.');
        }

        $width = imagesx($src);
        $height = imagesy($src);
        $side = min($width, $height);
        $srcX = intdiv($width - $side, 2);
        $srcY = intdiv($height - $side, 2);

        $dst = imagecreatetruecolor($size, $size);

        if ($extension === 'jpg') {
            imagefill($dst, 0, 0, imagecolorallocate($dst, 255, 255, 255));
        } else {
            // Keep transparency for png / gif / webp
            imagealphablending($dst, false);
            imagesavealpha($dst, true);
            imagefill($dst, 0, 0, imagecolorallocatealpha($dst, 0, 0, 0, 127));
        }

        imagecopyresampled($dst, $src, 0, 0, $srcX, $srcY, $size, $size, $side, $side);

        ob_start();
        match ($extension) {
            'png' => imagepng($dst),
            'gif' => imagegif($dst),
            'webp' => imagewebp($dst, null, 85),
            default => imagejpeg($dst, null, 85),
        };
        $output = ob_get_clean();

        return $output;
    }
}
