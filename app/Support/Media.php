<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Resolver path gambar yang disimpan di database.
 *
 * Kolom gambar di database hanya berisi path relatif, misalnya
 * `images/beranda.png` atau `berita/gedung-sate.jpg`. Path tersebut bisa
 * menunjuk ke folder `public/` maupun ke `storage/app/public/`.
 *
 * Media::url() mengembalikan URL yang benar-benar bisa diakses browser,
 * atau null bila file-nya tidak ada. Null dipakai oleh komponen
 * <x-public.media> untuk menampilkan ikon sebagai pengganti.
 */
final class Media
{
    /**
     * URL gambar, atau null bila path kosong / file tidak ditemukan.
     */
    public static function url(?string $path): ?string
    {
        $path = trim((string) $path);

        if ($path === '' || str_contains($path, "\0")) {
            return null;
        }

        // URL eksternal (hanya http/https) dipakai langsung.
        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        // Data URL hanya diizinkan untuk gambar raster base64 (bukan SVG/HTML).
        if (preg_match('#^data:image/(?:png|jpe?g|webp|gif);base64,[A-Za-z0-9+/=\s]+$#i', $path) === 1) {
            return $path;
        }

        if (Str::startsWith(strtolower($path), ['data:', 'javascript:', '//'])) {
            return null;
        }

        // Tolak path traversal (.. atau backslash) sebelum menyentuh filesystem.
        $normalized = str_replace('\\', '/', $path);
        if (preg_match('#(^|/)\.\.(/|$)#', $normalized) === 1) {
            return null;
        }

        $path = ltrim($normalized, '/');

        // 1. Berada di dalam folder public/.
        if (is_file(public_path($path))) {
            return asset($path);
        }

        // 2. Berada di storage/app/public dan sudah bisa diakses lewat symlink
        //    public/storage. Pengecekan memakai is_file() pada path publik,
        //    bukan is_link(), karena is_link() bisa mengembalikan false untuk
        //    symlink/junction di Windows meskipun tautannya tetap berfungsi.
        if (is_file(storage_path('app/public/'.$path)) && is_file(public_path('storage/'.$path))) {
            return asset('storage/'.$path);
        }

        return null;
    }

    /**
     * True bila gambar tersedia dan bisa ditampilkan.
     */
    public static function exists(?string $path): bool
    {
        return self::url($path) !== null;
    }
}
