<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;

/**
 * Menyimpan video latar undangan (mp4 / webm) di public/uploads/inv/{id}/.
 * Hanya menghapus file di dalam folder uploads/inv/ (aman dari path nakal).
 */
class VideoStore
{
    public const MAX_KB = 20480;                 // 20 MB
    public const MIMES  = ['mp4', 'webm'];

    /** Simpan video, kembalikan path relatif (mis. uploads/inv/3/video-ab12cd.mp4). */
    public static function save(UploadedFile $file, int $invitationId): string
    {
        $ext = strtolower($file->getClientOriginalExtension());
        if (! in_array($ext, self::MIMES, true)) {
            $ext = $file->guessExtension() === 'webm' ? 'webm' : 'mp4';
        }

        $dir = public_path('uploads/inv/' . $invitationId);
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $name = 'video-' . bin2hex(random_bytes(4)) . '.' . $ext;
        $file->move($dir, $name);

        return 'uploads/inv/' . $invitationId . '/' . $name;
    }

    /** Hapus video lama bila path-nya benar-benar di uploads/inv/. */
    public static function delete(?string $path): void
    {
        if (! $path || ! str_starts_with($path, 'uploads/inv/') || str_contains($path, '..')) {
            return;
        }
        $full = public_path($path);
        if (is_file($full)) {
            @unlink($full);
        }
    }
}
