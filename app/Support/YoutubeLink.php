<?php

namespace App\Support;

class YoutubeLink
{
    private static function normalize(string $url): string
    {
        $url = trim($url);

        return preg_match('#^https?://#i', $url) ? $url : 'https://' . $url;
    }

    /** Ambil ID video (11 karakter) dari berbagai bentuk tautan YouTube. Null jika tidak valid. */
    public static function id(?string $url): ?string
    {
        if (trim((string) $url) === '') {
            return null;
        }

        $p = parse_url(self::normalize($url));
        if (! $p || empty($p['host'])) {
            return null;
        }

        $host = strtolower(preg_replace('/^(www\.|m\.|music\.)/', '', $p['host']));
        $path = $p['path'] ?? '';
        $id   = null;

        if ($host === 'youtu.be') {
            $id = explode('/', trim($path, '/'))[0];
        } elseif ($host === 'youtube.com' || $host === 'youtube-nocookie.com') {
            if (preg_match('#^/(shorts|embed|live|v)/([^/?]+)#', $path, $m)) {
                $id = $m[2];
            } elseif ($path === '/watch') {
                parse_str($p['query'] ?? '', $q);
                $id = is_string($q['v'] ?? null) ? $q['v'] : null;
            }
        }

        return ($id && preg_match('/^[A-Za-z0-9_-]{11}$/', $id)) ? $id : null;
    }

    /** "1:30" atau "1:02:03" menjadi detik. Jika kosong, pakai parameter t/start dari tautan. */
    public static function seconds(?string $text, ?string $url = null): int
    {
        $text = trim((string) $text);

        if ($text === '') {
            if (! $url) {
                return 0;
            }
            parse_str(parse_url(self::normalize($url), PHP_URL_QUERY) ?? '', $q);
            $t = (string) ($q['t'] ?? $q['start'] ?? '');

            return preg_match('/^(\d{1,5})s?$/', $t, $m) ? (int) $m[1] : 0;
        }

        $total = 0;
        foreach (explode(':', $text) as $n) {
            $total = $total * 60 + (int) $n;
        }

        return min($total, 86399);
    }

    /** Bentuk data yang disimpan. Null jika tautan tidak valid/kosong. */
    public static function make(?string $url, ?string $startText): ?array
    {
        $id = self::id($url);

        if (! $id) {
            return null;
        }

        return [
            'id'    => $id,
            'start' => self::seconds($startText, $url),
            'url'   => trim((string) $url),
        ];
    }
}