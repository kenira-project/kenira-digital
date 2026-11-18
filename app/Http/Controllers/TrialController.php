<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Admin\InvitationController as AdminInvitationController;
use App\Models\Invitation;
use App\Models\Template;
use Carbon\Carbon;
use Illuminate\Http\Request;

/**
 * Halaman publik "Coba buat undangan" di landing page.
 * Memakai ulang logika pratinjau milik controller admin, dengan batasan untuk pengunjung:
 * hanya template yang tampil, tanpa video, dan pratinjau diberi tanda air.
 */
class TrialController extends AdminInvitationController
{
    private const MARK = '<style>.pvmark{position:fixed;top:12px;left:50%;transform:translateX(-50%);z-index:9999;'
        . 'background:rgba(31,42,36,.88);color:#fff;font:600 11px/1 system-ui,sans-serif;letter-spacing:.12em;'
        . 'padding:7px 12px;border-radius:999px;pointer-events:none;white-space:nowrap}</style>'
        . '<div class="pvmark">CONTOH &middot; BELUM AKTIF</div>';

    /** Isian contoh agar pratinjau langsung terlihat bagus sebelum pengunjung mengetik apa pun. */
    private static function sample(): array
    {
        $day = Carbon::now('Asia/Jakarta')->addDays(60)->setTime(8, 0);

        return [
            'opening' => 'Dengan memohon rahmat dan ridho Tuhan Yang Maha Esa, kami mengundang Bapak/Ibu/Saudara/i untuk hadir dalam acara pernikahan kami.',
            'closing' => 'Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir dan memberikan doa restu.',
            'couple'  => [
                ['full_name' => 'Raka Aditya Pratama', 'nick' => 'Raka', 'parents' => 'Putra pertama dari Bapak Hendra & Ibu Wulan', 'instagram' => ''],
                ['full_name' => 'Sekar Ayu Lestari', 'nick' => 'Sekar', 'parents' => 'Putri kedua dari Bapak Surya & Ibu Dewi', 'instagram' => ''],
            ],
            'events'  => [
                [
                    'name' => 'Akad Nikah', 'start' => $day->format('Y-m-d\TH:i'), 'end' => $day->copy()->setTime(10, 0)->format('Y-m-d\TH:i'),
                    'place' => 'Gedung Serbaguna Melati', 'address' => 'Jl. Merdeka No. 12, Yogyakarta', 'maps_query' => '',
                ],
                [
                    'name' => 'Resepsi', 'start' => $day->copy()->setTime(11, 0)->format('Y-m-d\TH:i'), 'end' => $day->copy()->setTime(14, 0)->format('Y-m-d\TH:i'),
                    'place' => 'Gedung Serbaguna Melati', 'address' => 'Jl. Merdeka No. 12, Yogyakarta', 'maps_query' => '',
                ],
            ],
        ];
    }

    /** Halaman coba untuk satu template: /coba/hening */
    public function show(string $slug)
    {
        $template = Template::visibleOrdered()->where('demo_slug', $slug)->firstOrFail();
        abort_unless(view()->exists('templates.' . $slug), 404);

        $invitation = new Invitation(['template_id' => $template->id, 'names_short' => 'Raka & Sekar']);
        $invitation->data = self::sample();

        return view('coba.builder', [
            'invitation' => $invitation,
            'templates'  => Template::visibleOrdered()->whereNotNull('demo_slug')->get(),
            'template'   => $template,
        ]);
    }

    /** Pratinjau publik: tidak ada yang disimpan, dan tidak ada data undangan orang lain yang terbaca. */
    public function preview(Request $request, ?Invitation $invitation = null)
    {
        $request->request->remove('preview_video');   // video baru terbuka setelah membeli

        $templateId = (int) $request->input('template_id');
        $ok = Template::visibleOrdered()->whereKey($templateId)->whereNotNull('demo_slug')->exists();
        if (! $ok) {
            return $this->previewNote('Template tidak tersedia.');
        }

        $response = parent::preview($request, null);   // selalu undangan baru, abaikan parameter apa pun
        $html     = (string) $response->getContent();

        $pos  = strripos($html, '</body>');
        $html = $pos === false ? $html . self::MARK : substr_replace($html, self::MARK, $pos, 0);

        return $this->previewResponse($html);
    }
}