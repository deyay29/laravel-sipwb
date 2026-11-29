<?php

namespace App\Support;

use GdImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Konversi & kompresi otomatis gambar unggahan ke format WebP.
 *
 * Setiap gambar (JPG, PNG, WebP, GIF) diubah ukurannya secara proporsional
 * agar tidak melampaui batas piksel maksimal, diperbaiki orientasi EXIF-nya,
 * dipertahankan transparansinya, lalu dikodekan ulang sebagai `.webp` sehingga
 * ukuran file jauh lebih kecil dan metadata EXIF ikut terhapus.
 */
final class ImageUpload
{
    public const DEFAULT_MAX_DIMENSION = 1600;

    public const AVATAR_MAX_DIMENSION = 512;

    public const DEFAULT_QUALITY = 80;

    /**
     * Simpan file gambar ke disk sebagai WebP terkompresi.
     *
     * Bila dukungan GD/WebP tidak tersedia atau byte gambar tidak dapat
     * didekodekan, penyimpanan otomatis kembali ke `$file->store()`.
     */
    public static function storeAsWebp(
        UploadedFile $file,
        string $directory,
        int $maxDimension = self::DEFAULT_MAX_DIMENSION,
        int $quality = self::DEFAULT_QUALITY,
        string $disk = 'public',
    ): string {
        $directory = trim($directory, '/');

        if (! function_exists('imagewebp') || ! function_exists('imagecreatefromstring')) {
            return (string) $file->store($directory, $disk);
        }

        $realPath = $file->getRealPath();
        if (! is_string($realPath) || $realPath === '' || ! is_file($realPath)) {
            return (string) $file->store($directory, $disk);
        }

        $rawBytes = @file_get_contents($realPath);
        if (! is_string($rawBytes) || $rawBytes === '') {
            return (string) $file->store($directory, $disk);
        }

        $source = @imagecreatefromstring($rawBytes);
        if (! $source instanceof GdImage) {
            return (string) $file->store($directory, $disk);
        }

        $source = self::fixOrientation($source, $realPath);

        if (! imageistruecolor($source)) {
            imagepalettetotruecolor($source);
        }

        imagealphablending($source, true);
        imagesavealpha($source, true);

        $width = imagesx($source);
        $height = imagesy($source);
        $canvas = $source;

        if ($maxDimension > 0 && ($width > $maxDimension || $height > $maxDimension)) {
            $scale = min($maxDimension / $width, $maxDimension / $height);
            $newWidth = max(1, (int) round($width * $scale));
            $newHeight = max(1, (int) round($height * $scale));

            $resized = imagecreatetruecolor($newWidth, $newHeight);
            if ($resized instanceof GdImage) {
                imagealphablending($resized, false);
                imagesavealpha($resized, true);
                $transparent = imagecolorallocatealpha($resized, 0, 0, 0, 127);
                imagefilledrectangle($resized, 0, 0, $newWidth, $newHeight, $transparent);
                imagecopyresampled($resized, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
                imagedestroy($source);
                $canvas = $resized;
            }
        }

        $quality = max(1, min(100, $quality));

        ob_start();
        $encoded = @imagewebp($canvas, null, $quality);
        $webpBytes = ob_get_clean();
        imagedestroy($canvas);

        if (! $encoded || ! is_string($webpBytes) || $webpBytes === '') {
            return (string) $file->store($directory, $disk);
        }

        $path = ($directory !== '' ? $directory.'/' : '').Str::random(40).'.webp';
        Storage::disk($disk)->put($path, $webpBytes);

        return $path;
    }

    /**
     * Perbaiki rotasi/cermin foto kamera berdasarkan tag EXIF Orientation.
     */
    private static function fixOrientation(GdImage $image, string $path): GdImage
    {
        if (! function_exists('exif_read_data')) {
            return $image;
        }

        $exif = @exif_read_data($path);
        $orientation = is_array($exif) ? (int) ($exif['Orientation'] ?? 1) : 1;

        return match ($orientation) {
            2 => self::flip($image, IMG_FLIP_HORIZONTAL),
            3 => self::rotate($image, 180),
            4 => self::flip($image, IMG_FLIP_VERTICAL),
            5 => self::flip(self::rotate($image, -90), IMG_FLIP_HORIZONTAL),
            6 => self::rotate($image, -90),
            7 => self::flip(self::rotate($image, 90), IMG_FLIP_HORIZONTAL),
            8 => self::rotate($image, 90),
            default => $image,
        };
    }

    private static function rotate(GdImage $image, float $angle): GdImage
    {
        $rotated = @imagerotate($image, $angle, 0);

        if ($rotated instanceof GdImage) {
            imagedestroy($image);

            return $rotated;
        }

        return $image;
    }

    private static function flip(GdImage $image, int $mode): GdImage
    {
        @imageflip($image, $mode);

        return $image;
    }
}
