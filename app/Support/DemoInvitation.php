<?php

namespace App\Support;

/**
 * Data contoh untuk demo template.
 * Nanti data ini diganti dengan data dari database yang bentuknya (kunci-kuncinya) sama,
 * sehingga template tidak perlu diubah.
 */
class DemoInvitation
{
    public static function melati(): array
    {
        return [
            'brand'       => 'Kenira',
            'names_short' => 'Raka & Sekar',

            // Kalimat pembuka. Bisa diganti ayat, doa, atau kutipan sesuai keyakinan pasangan.
            'opening' => 'Di antara sekian banyak hari, kami memilih satu hari untuk memulai perjalanan panjang. '
                . 'Dengan segala kerendahan hati, kami mengundang Anda menjadi bagian dari hari bahagia kami.',

            // Opsional: isi null bila tidak diperlukan.
            'verse' => [
                'text'   => 'Kita tidak menemukan pasangan yang sempurna. Kita belajar menyempurnakan satu sama lain, hari demi hari.',
                'source' => null,
            ],

            // Urutan tampil mengikuti urutan array ini.
            'couple' => [
                [
                    'role'      => 'Mempelai Pria',
                    'full_name' => 'Raka Aditya Pratama',
                    'nick'      => 'Raka',
                    'parents'   => 'Putra kedua dari Bapak Hendra Pratama & Ibu Wulan Sari',
                    'instagram' => 'raka.contoh',
                    'photo'     => null,
                ],
                [
                    'role'      => 'Mempelai Wanita',
                    'full_name' => 'Sekar Ayu Maharani',
                    'nick'      => 'Sekar',
                    'parents'   => 'Putri pertama dari Bapak Surya Maharani & Ibu Lestari Dewi',
                    'instagram' => 'sekar.contoh',
                    'photo'     => null,
                ],
            ],

            'events' => [
                [
                    'name'       => 'Akad Nikah',
                    'date_label' => 'Sabtu, 12 Desember 2026',
                    'time_label' => '08.00 - 10.00 WIB',
                    'start'      => '2026-12-12 08:00',
                    'end'        => '2026-12-12 10:00',
                    'place'      => 'Gedung Contoh Melati',
                    'address'    => 'Jl. Contoh No. 12, Bandung',
                    'maps_query' => 'Bandung, Jawa Barat',
                ],
                [
                    'name'       => 'Resepsi',
                    'date_label' => 'Sabtu, 12 Desember 2026',
                    'time_label' => '11.00 - 14.00 WIB',
                    'start'      => '2026-12-12 11:00',
                    'end'        => '2026-12-12 14:00',
                    'place'      => 'Gedung Contoh Melati',
                    'address'    => 'Jl. Contoh No. 12, Bandung',
                    'maps_query' => 'Bandung, Jawa Barat',
                ],
            ],

            // Waktu target countdown (zona WIB).
            'countdown' => '2026-12-12T08:00:00+07:00',

            'story' => [
                ['when' => '2019', 'title' => 'Pertemuan Pertama', 'text' => 'Kami dipertemukan di sebuah acara kecil. Percakapan singkat malam itu ternyata menjadi awal dari cerita panjang.'],
                ['when' => '2021', 'title' => 'Saling Mengenal', 'text' => 'Dari teman bercerita menjadi tempat pulang. Kami belajar saling mengerti, termasuk saat tidak sepakat.'],
                ['when' => '2025', 'title' => 'Lamaran', 'text' => 'Dengan restu kedua keluarga, kami memantapkan langkah untuk melangkah ke jenjang yang lebih serius.'],
                ['when' => '2026', 'title' => 'Hari Bahagia', 'text' => 'Kini kami siap memulai babak baru dan berharap Anda ikut hadir merayakannya.'],
            ],

            // 'src' berisi alamat gambar. null = tampil bingkai kosong.
            'gallery' => [
                ['src' => null, 'alt' => 'Foto 1'],
                ['src' => null, 'alt' => 'Foto 2'],
                ['src' => null, 'alt' => 'Foto 3'],
                ['src' => null, 'alt' => 'Foto 4'],
                ['src' => null, 'alt' => 'Foto 5'],
                ['src' => null, 'alt' => 'Foto 6'],
            ],

            'gifts' => [
                ['bank' => 'Bank Contoh', 'number' => '1234567890', 'holder' => 'Raka Aditya Pratama'],
                ['bank' => 'Dompet Digital Contoh', 'number' => '081234567890', 'holder' => 'Sekar Ayu Maharani'],
            ],
            'gift_address' => 'Jl. Contoh No. 12, Bandung (a.n. Sekar Ayu Maharani)',

            'wishes' => [
                ['name' => 'Pak Andi & Keluarga', 'message' => 'Selamat menempuh hidup baru. Semoga menjadi keluarga yang sakinah dan penuh berkah.', 'time' => '2 hari lalu'],
                ['name' => 'Kak Dimas', 'message' => 'Happy wedding! Bahagia selalu untuk kalian berdua.', 'time' => '3 hari lalu'],
                ['name' => 'Tim Kantor', 'message' => 'Selamat berbahagia, semoga langgeng sampai kakek nenek.', 'time' => '5 hari lalu'],
            ],

            'music'         => null,   // alamat file musik, null = tanpa musik
            'rsvp_url'      => null,   // null = mode demo (tidak mengirim ke server)
            'rsvp_deadline' => '5 Desember 2026',

            'closing' => 'Merupakan kebahagiaan dan kehormatan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir '
                . 'dan memberikan doa restu. Atas kehadiran dan doa restunya, kami ucapkan terima kasih.',
        ];
    }
}
