<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    /**
     * Daftar pengaturan: label di form, nilai bawaan, dan petunjuk.
     * Nanti bila ingin menambah pengaturan baru, cukup tambah satu baris di sini.
     */
    public const FIELDS = [
        'brand'      => ['label' => 'Nama brand',          'default' => 'Kenira',         'hint' => 'Tampil di navigasi dan footer.'],
        'domain'     => ['label' => 'Domain',              'default' => 'kenira.id',      'hint' => 'Tanpa https://. Contoh: kenira.id'],
        'wa'         => ['label' => 'Nomor WhatsApp',      'default' => '6281234567890',  'hint' => 'Format 62..., tanpa +, spasi, atau tanda hubung.'],
        'instagram'  => ['label' => 'Akun Instagram',      'default' => 'kenira.id',      'hint' => 'Tanpa @. Kosongkan bila tidak ada.'],
        'price_from' => ['label' => 'Harga mulai dari',    'default' => 'Rp 59.000',      'hint' => 'Teks bebas. Contoh: Rp 59.000'],
        'duration'   => ['label' => 'Estimasi pengerjaan', 'default' => '2-3 hari kerja', 'hint' => 'Contoh: 2-3 hari kerja'],
        'active'     => ['label' => 'Masa aktif standar',  'default' => '3 bulan',        'hint' => 'Contoh: 3 bulan'],
    ];

    /** Semua pengaturan sebagai array [kunci => nilai]. Memakai nilai bawaan bila belum pernah disimpan. */
    public static function values(): array
    {
        $saved = static::pluck('value', 'key')->all();
        $out = [];

        foreach (self::FIELDS as $key => $meta) {
            $out[$key] = array_key_exists($key, $saved)
                ? (string) ($saved[$key] ?? '')
                : $meta['default'];
        }

        return $out;
    }
}