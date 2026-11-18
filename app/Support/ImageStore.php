<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class ImageStore
{
    /**
     * Simpan foto: dikecilkan, diputar sesuai orientasi, dan disimpan ulang
     * sebagai JPEG (metadata EXIF ikut terbuang).
     * Mengembalikan alamat relatif (mis. uploads/inv/3/abc.jpg) atau null bila gagal.
     */
    public static function save(UploadedFile $file, string $relDir, int $max = 1600): ?string
    {
        if (! function_exists('imagecreatetruecolor')) {
            return null;
        }

        $path = $file->getRealPath();
        $info = @getimagesize($path);

        if (! $info || $info[0] > 8000 || $info[1] > 8000) {
            return null;
        }

        $src = match ($info[2]) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($path),
            IMAGETYPE_PNG  => @imagecreatefrompng($path),
            IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($path) : false,
            default        => false,
        };

        if (! $src) {
            return null;
        }

        if ($info[2] === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
            $exif = @exif_read_data($path);
            $rot  = match ((int) ($exif['Orientation'] ?? 1)) {
                3 => 180,
                6 => -90,
                8 => 90,
                default => 0,
            };
            if ($rot !== 0) {
                $rotated = imagerotate($src, $rot, 0);
                if ($rotated) {
                    $src = $rotated;
                }
            }
        }

        $w = imagesx($src);
        $h = imagesy($src);
        $scale = min(1, $max / max($w, $h));
        $nw = max(1, (int) round($w * $scale));
        $nh = max(1, (int) round($h * $scale));

        $dst = imagecreatetruecolor($nw, $nh);
        imagefill($dst, 0, 0, imagecolorallocate($dst, 255, 255, 255));
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);

        $relDir = trim($relDir, '/');
        $dir = public_path($relDir);
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $name = Str::random(24) . '.jpg';
        if (! imagejpeg($dst, $dir . DIRECTORY_SEPARATOR . $name, 82)) {
            return null;
        }

        return $relDir . '/' . $name;
    }

    /** Hapus foto. Hanya file di dalam uploads/inv/ yang boleh dihapus. */
    public static function delete(?string $rel): void
    {
        if (! $rel || ! str_starts_with($rel, 'uploads/inv/') || str_contains($rel, '..')) {
            return;
        }

        $full = public_path($rel);
        if (is_file($full)) {
            @unlink($full);
        }
    }
}