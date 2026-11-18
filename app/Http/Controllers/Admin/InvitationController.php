<?php

namespace App\Http\Controllers\Admin;

use App\Support\YoutubeLink;
use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Models\Template;
use App\Support\ImageStore;
use App\Support\InvitationData;
use App\Support\VideoStore;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class InvitationController extends Controller
{
    protected function rules(?int $ignoreId = null): array
    {
        return [
            'template_id'   => ['required', 'exists:templates,id'],
            'code'          => ['required', 'max:60', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('invitations', 'code')->ignore($ignoreId)],
            'names_short'   => ['required', 'string', 'max:80'],
            'opening'       => ['required', 'string', 'max:600'],
            'verse_text'    => ['nullable', 'string', 'max:400'],
            'verse_source'  => ['nullable', 'string', 'max:100'],
            'closing'       => ['required', 'string', 'max:600'],
            'gift_address'  => ['nullable', 'string', 'max:200'],
            'rsvp_deadline' => ['nullable', 'string', 'max:40'],

            'couple'                => ['required', 'array', 'size:2'],
            'couple.*.full_name'    => ['required', 'string', 'max:100'],
            'couple.*.nick'         => ['required', 'string', 'max:40'],
            'couple.*.parents'      => ['nullable', 'string', 'max:200'],
            'couple.*.instagram'    => ['nullable', 'regex:/^[A-Za-z0-9._]{1,30}$/'],

            'events'                => ['required', 'array'],
            'events.*.name'         => ['nullable', 'string', 'max:60'],
            'events.*.start'        => ['nullable', 'date'],
            'events.*.end'          => ['nullable', 'date'],
            'events.*.place'        => ['nullable', 'string', 'max:100'],
            'events.*.address'      => ['nullable', 'string', 'max:200'],
            'events.*.maps_query'   => ['nullable', 'string', 'max:150'],

            'photo'          => ['nullable', 'array'],
            'photo.*'        => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'gallery'        => ['nullable', 'array', 'max:8'],
            'gallery.*'      => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_photo'   => ['nullable', 'array'],
            'remove_gallery' => ['nullable', 'array'],

            'story'          => ['nullable', 'array', 'max:6'],
            'story.*.when'   => ['nullable', 'string', 'max:20'],
            'story.*.title'  => ['nullable', 'string', 'max:60'],
            'story.*.text'   => ['nullable', 'string', 'max:400'],

            'gifts'          => ['nullable', 'array', 'max:4'],
            'gifts.*.bank'   => ['nullable', 'string', 'max:40', 'required_with:gifts.*.number,gifts.*.holder'],
            'gifts.*.number' => ['nullable', 'string', 'max:40', 'regex:/^[0-9 \-]{4,40}$/', 'required_with:gifts.*.bank,gifts.*.holder'],
            'gifts.*.holder' => ['nullable', 'string', 'max:80', 'required_with:gifts.*.bank,gifts.*.number'],

            'music'          => ['nullable', 'file', 'mimes:mp3,mpga', 'max:8192'],
            'remove_music'   => ['nullable'],
            'music_youtube'  => ['nullable', 'string', 'max:200', fn ($attr, $value, $fail) => YoutubeLink::id($value) ? null : $fail('Tautan YouTube tidak valid. Contoh: https://youtu.be/abcdefghijk')],
'music_start'    => ['nullable', 'regex:/^\d{1,2}:\d{2}(:\d{2})?$/'],

            'video'          => ['nullable', 'file', 'mimes:mp4,webm', 'max:' . VideoStore::MAX_KB],
            'remove_video'   => ['nullable'],

            // Acara 1 wajib. Acara 2 wajib lengkap hanya jika namanya diisi.
            'events.0.name'    => ['required'],
            'events.0.start'   => ['required'],
            'events.0.place'   => ['required'],
            'events.0.address' => ['required'],
            'events.1.start'   => ['required_with:events.1.name'],
            'events.1.place'   => ['required_with:events.1.name'],
            'events.1.address' => ['required_with:events.1.name'],
        ];
    }

    protected function messages(): array
    {
        return [
            'required'      => ':attribute wajib diisi.',
            'required_with' => ':attribute wajib diisi.',
            'max'           => ':attribute terlalu panjang.',
            'max.file'      => ':attribute terlalu besar.',
            'max.array'     => 'Maksimal :max data.',
            'mimes'         => 'Format :attribute tidak didukung.',
            'unique'        => ':attribute sudah dipakai undangan lain.',
            'regex'         => 'Format :attribute tidak valid.',
            'date'          => ':attribute bukan tanggal yang valid.',
            'exists'        => ':attribute tidak ditemukan.',
            'size'          => 'Data mempelai tidak lengkap.',
        ];
    }

    protected function attributes(): array
    {
        $a = [
            'template_id'   => 'Template',
            'code'          => 'Alamat undangan',
            'names_short'   => 'Nama singkat',
            'opening'       => 'Kalimat pembuka',
            'closing'       => 'Kalimat penutup',
            'verse_text'    => 'Kutipan',
            'verse_source'  => 'Sumber kutipan',
            'gift_address'  => 'Alamat kado',
            'rsvp_deadline' => 'Batas RSVP',
            'music'         => 'File musik (MP3, maks. 8 MB)',
        ];

        foreach ([0 => 'pria', 1 => 'wanita'] as $i => $who) {
            $a["couple.$i.full_name"] = "Nama lengkap mempelai $who";
            $a["couple.$i.nick"]      = "Nama panggilan mempelai $who";
            $a["couple.$i.parents"]   = "Orang tua mempelai $who";
            $a["couple.$i.instagram"] = "Instagram mempelai $who";
        }

        foreach ([0 => '1', 1 => '2'] as $i => $n) {
            $a["events.$i.name"]       = "Nama acara $n";
            $a["events.$i.start"]      = "Waktu mulai acara $n";
            $a["events.$i.end"]        = "Waktu selesai acara $n";
            $a["events.$i.place"]      = "Tempat acara $n";
            $a["events.$i.address"]    = "Alamat acara $n";
            $a["events.$i.maps_query"] = "Lokasi peta acara $n";
        }

        $a['photo.0']   = 'Foto mempelai pria (JPG/PNG/WEBP, maks. 4 MB)';
        $a['photo.1']   = 'Foto mempelai wanita (JPG/PNG/WEBP, maks. 4 MB)';
        $a['gallery']   = 'Galeri';
        $a['gallery.*'] = 'Foto galeri (JPG/PNG/WEBP, maks. 4 MB)';

        $a['story.*.when']  = 'Waktu kisah';
        $a['story.*.title'] = 'Judul kisah';
        $a['story.*.text']  = 'Isi kisah';

        $a['gifts.*.bank']   = 'Nama bank / dompet digital';
        $a['gifts.*.number'] = 'Nomor rekening';
        $a['gifts.*.holder'] = 'Nama pemilik rekening';

        $a['video']         = 'Video latar (MP4/WebM, maks. 20 MB)';
        $a['music_youtube'] = 'Tautan YouTube';
$a['music_start']   = 'Mulai dari menit (gunakan format menit:detik, contoh 1:30)';

        return $a;
    }

    /**
     * Terima nama pengguna Instagram dalam bentuk apa pun:
     * "raka.contoh", "@raka.contoh", atau tautan seperti
     * "https://www.instagram.com/raka.contoh/?igsh=abc". Hasilnya hanya nama penggunanya.
     * Tautan yang bukan milik instagram.com dikembalikan apa adanya agar ditolak validasi.
     */
    protected static function instagramName(string $value): string
    {
        $value = trim($value);

        if (preg_match('~^(?:https?://)?(?:www\.|m\.)?instagram\.com/([A-Za-z0-9._]+)~i', $value, $m)) {
            return $m[1];
        }

        return ltrim($value, '@ ');
    }

    /** Rapikan isian Instagram (tautan atau @nama) sebelum divalidasi. */
    protected function clean(Request $request): void
    {
        $couple = $request->input('couple');

        if (is_array($couple)) {
            foreach ($couple as $i => $c) {
                if (is_array($c) && isset($c['instagram'])) {
                    $couple[$i]['instagram'] = self::instagramName((string) $c['instagram']);
                }
            }
            $request->merge(['couple' => $couple]);
        }
    }

    /** Susun isi undangan yang disimpan di kolom data. */
    protected function payload(array $v, array $existing = []): array
    {
        $couple = [];
        foreach ([0 => 'Mempelai Pria', 1 => 'Mempelai Wanita'] as $i => $role) {
            $c = $v['couple'][$i];
            $couple[] = [
                'role'      => $role,
                'full_name' => trim($c['full_name']),
                'nick'      => trim($c['nick']),
                'parents'   => $c['parents'] ?? null,
                'instagram' => $c['instagram'] ?? null,
                'photo'     => $existing['couple'][$i]['photo'] ?? null,
            ];
        }

        $events = [];
        foreach ($v['events'] as $e) {
            if (empty($e['name'])) {
                continue;
            }
            $events[] = [
                'name'       => $e['name'],
                'start'      => $e['start'],
                'end'        => $e['end'] ?? null,
                'place'      => $e['place'],
                'address'    => $e['address'],
                'maps_query' => $e['maps_query'] ?? null,
            ];
        }

        // Kisah: baris tanpa judul dan isi dilewati.
        $story = [];
        foreach (($v['story'] ?? []) as $s) {
            $title = trim((string) ($s['title'] ?? ''));
            $text  = trim((string) ($s['text'] ?? ''));
            if ($title === '' && $text === '') {
                continue;
            }
            $story[] = [
                'when'  => trim((string) ($s['when'] ?? '')),
                'title' => $title,
                'text'  => $text,
            ];
        }

        // Kado: baris kosong dilewati.
        $gifts = [];
        foreach (($v['gifts'] ?? []) as $g) {
            if (empty($g['bank']) || empty($g['number']) || empty($g['holder'])) {
                continue;
            }
            $gifts[] = [
                'bank'   => trim($g['bank']),
                'number' => trim($g['number']),
                'holder' => trim($g['holder']),
            ];
        }

        return array_replace($existing, [
            'opening'       => $v['opening'],
            'verse'         => ['text' => $v['verse_text'] ?? null, 'source' => $v['verse_source'] ?? null],
            'couple'        => $couple,
            'events'        => $events,
            'story'         => $story,
            'gifts'         => $gifts,
            'gift_address'  => $v['gift_address'] ?? null,
            'rsvp_deadline' => $v['rsvp_deadline'] ?? null,
            'closing'       => $v['closing'],
            'music_yt'      => YoutubeLink::make($v['music_youtube'] ?? null, $v['music_start'] ?? null),
        ]);
    }

    /** Proses foto, musik, dan video yang diunggah/dihapus. Mengembalikan jumlah file yang gagal diproses. */
    protected function applyImages(Request $request, Invitation $invitation): int
    {
        $failed = 0;
        $data = $invitation->data ?? [];
        $dir  = 'uploads/inv/' . $invitation->id;

        // Foto mempelai
        $hapus = array_map('strval', (array) $request->input('remove_photo', []));
        foreach ([0, 1] as $i) {
            $lama = $data['couple'][$i]['photo'] ?? null;
            $baru = $request->file("photo.$i");

            if ($baru instanceof UploadedFile) {
                $path = ImageStore::save($baru, $dir);
                if ($path) {
                    ImageStore::delete($lama);
                    $data['couple'][$i]['photo'] = $path;
                } else {
                    $failed++;
                }
            } elseif (in_array((string) $i, $hapus, true)) {
                ImageStore::delete($lama);
                $data['couple'][$i]['photo'] = null;
            }
        }

        // Galeri
        $buang = array_map('intval', (array) $request->input('remove_gallery', []));
        $simpan = [];
        foreach (($data['gallery'] ?? []) as $idx => $g) {
            if (in_array($idx, $buang, true)) {
                ImageStore::delete($g['path'] ?? null);
            } else {
                $simpan[] = $g;
            }
        }

        foreach ((array) $request->file('gallery', []) as $file) {
            if (! $file instanceof UploadedFile) {
                continue;
            }
            if (count($simpan) >= 8) {
                break;
            }
            $path = ImageStore::save($file, $dir);
            if ($path) {
                $simpan[] = ['path' => $path];
            } else {
                $failed++;
            }
        }

        $data['gallery'] = $simpan;

        // Musik
        $lagu = $request->file('music');
        if ($lagu instanceof UploadedFile) {
            $nama = Str::random(24) . '.mp3';
            try {
                $lagu->move(public_path($dir), $nama);
                ImageStore::delete($data['music'] ?? null);
                $data['music'] = $dir . '/' . $nama;
            } catch (\Throwable $e) {
                $failed++;
            }
        } elseif ($request->boolean('remove_music')) {
            ImageStore::delete($data['music'] ?? null);
            $data['music'] = null;
        }

        // Video latar (MP4 / WebM)
        $video = $request->file('video');
        if ($video instanceof UploadedFile) {
            try {
                $baru = VideoStore::save($video, $invitation->id);
                VideoStore::delete($data['video'] ?? null);
                $data['video'] = $baru;
            } catch (\Throwable $e) {
                $failed++;
            }
        } elseif ($request->boolean('remove_video')) {
            VideoStore::delete($data['video'] ?? null);
            $data['video'] = null;
        }

        $invitation->update(['data' => $data]);

        return $failed;
    }

    /* ================= PRATINJAU ================= */

    /** Skrip kecil yang disisipkan ke halaman pratinjau: lewati sampul, ingat posisi gulir. */
    private const PREVIEW_SCRIPT = <<<'JS'
<script>
document.addEventListener('DOMContentLoaded', function () {
  var c = document.getElementById('cover'); if (c) c.remove();
  document.body.classList.remove('locked');
  var d = document.getElementById('dock'); if (d) d.hidden = false;
  document.querySelectorAll('.reveal').forEach(function (e) { e.classList.add('in'); });
});
(function () {
  var t;
  window.addEventListener('scroll', function () {
    clearTimeout(t);
    t = setTimeout(function () { parent.postMessage({ pvScroll: window.scrollY }, '*'); }, 80);
  }, { passive: true });
  window.addEventListener('message', function (e) {
    if (e.data && typeof e.data.pvRestore === 'number') {
      document.documentElement.style.scrollBehavior = 'auto';
      window.scrollTo(0, e.data.pvRestore);
    }
  });
})();
</script>
JS;

    protected function previewResponse(string $html)
    {
        return response($html)
            ->header('Content-Type', 'text/html; charset=UTF-8')
            ->header('Cache-Control', 'no-store');
    }

    protected function previewNote(string $text)
    {
        return $this->previewResponse(
            '<!doctype html><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">'
            . '<body style="margin:0;display:grid;place-items:center;min-height:100vh;font:16px/1.5 system-ui,sans-serif;'
            . 'color:#667069;background:#f4f2ee;text-align:center;padding:24px">' . e($text) . '</body>'
        );
    }

    /** Foto pilihan yang belum diunggah, dikirim browser sebagai data URL kecil. */
    protected static function dataImage(mixed $value): ?string
    {
        if (! is_string($value) || strlen($value) > 600000) {
            return null;
        }

        return preg_match('~^data:image/(?:jpeg|png|webp);base64,[A-Za-z0-9+/=]+$~', $value) ? $value : null;
    }

    /**
     * Unggah video sementara khusus untuk pratinjau (dipanggil sekali saat berkas dipilih).
     * Berkas disimpan di public/uploads/tmp dan yang lebih tua dari 2 jam dihapus otomatis.
     */
    public function previewVideo(Request $request)
    {
        $request->validate(
            ['video' => ['required', 'file', 'mimes:mp4,webm', 'max:' . VideoStore::MAX_KB]],
            $this->messages(),
            $this->attributes()
        );

        $dir = public_path('uploads/tmp');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        foreach (glob($dir . '/*') ?: [] as $old) {
            if (is_file($old) && filemtime($old) < time() - 7200) {
                @unlink($old);
            }
        }

        $file = $request->file('video');
        $ext  = $file->guessExtension() === 'webm' ? 'webm' : 'mp4';
        $name = bin2hex(random_bytes(8)) . '.' . $ext;
        $file->move($dir, $name);

        return response()->json(['path' => 'uploads/tmp/' . $name]);
    }

    /**
     * Render undangan dari isian form yang BELUM disimpan (tidak ada yang ditulis ke database).
     * Dipanggil dari halaman ubah/buat undangan untuk panel pratinjau.
     */
    public function preview(Request $request, ?Invitation $invitation = null)
    {
        try {
            $this->clean($request);
            $in = $request->all();

            $slug = Template::find((int) ($in['template_id'] ?? 0))?->demo_slug;
            if (! $slug || ! view()->exists('templates.' . $slug)) {
                return $this->previewNote('Pilih template untuk melihat pratinjau.');
            }

            // Mulai dari data tersimpan, lalu terapkan foto/video/musik yang ditandai "hapus".
            $existing = $invitation?->data ?? [];
            foreach ((array) ($in['remove_photo'] ?? []) as $i) {
                $existing['couple'][(int) $i]['photo'] = null;
            }
            $buang = array_map('intval', (array) ($in['remove_gallery'] ?? []));
            $existing['gallery'] = collect($existing['gallery'] ?? [])->values()
                ->reject(fn ($g, $i) => in_array($i, $buang, true))->values()->all();
            if (! empty($in['remove_video'])) {
                $existing['video'] = null;
            }
            if (! empty($in['remove_music'])) {
                $existing['music'] = null;
            }

            // Lengkapi isian yang kosong agar payload() tidak gagal saat form belum selesai diisi.
            $couple = [];
            foreach ([0, 1] as $i) {
                $c = (array) ($in['couple'][$i] ?? []);
                $couple[$i] = [
                    'full_name' => (string) ($c['full_name'] ?? ''),
                    'nick'      => (string) ($c['nick'] ?? ''),
                    'parents'   => $c['parents'] ?? null,
                    'instagram' => ($c['instagram'] ?? '') !== '' ? $c['instagram'] : null,
                ];
            }

            $v = [
                'opening'       => (string) ($in['opening'] ?? ''),
                'verse_text'    => $in['verse_text'] ?? null,
                'verse_source'  => $in['verse_source'] ?? null,
                'closing'       => (string) ($in['closing'] ?? ''),
                'gift_address'  => $in['gift_address'] ?? null,
                'rsvp_deadline' => $in['rsvp_deadline'] ?? null,
                'couple'        => $couple,
                'events'        => array_map(fn ($e) => (array) $e, (array) ($in['events'] ?? [])),
                'story'         => array_map(fn ($s) => (array) $s, (array) ($in['story'] ?? [])),
                'gifts'         => array_map(fn ($g) => (array) $g, (array) ($in['gifts'] ?? [])),
                'music_youtube' => null,   // musik tidak diputar di pratinjau
                'music_start'   => null,
            ];

            // Model sementara: tidak pernah disimpan.
            $tmp = $invitation ?? new Invitation();
            $tmp->forceFill([
                'names_short' => (string) ($in['names_short'] ?? ''),
                'code'        => ($in['code'] ?? '') !== '' ? (string) $in['code'] : 'pratinjau',
                'data'        => $this->payload($v, $existing),
            ]);

            $built = InvitationData::build($tmp);

            if (empty($built['events'])) {
                return $this->previewNote('Isi Acara 1 (nama dan waktu mulai) untuk melihat pratinjau.');
            }

            // Video yang baru dipilih (sudah diunggah sementara lewat previewVideo)
            $tmpVideo = $in['preview_video'] ?? null;
            if (is_string($tmpVideo)
                && preg_match('~^uploads/tmp/[a-f0-9]{16}\.(?:mp4|webm)$~', $tmpVideo)
                && is_file(public_path($tmpVideo))) {
                $built['video'] = asset($tmpVideo);
            }

            $built['music']    = null;
            $built['music_yt'] = null;
            $built['rsvp_url'] = null;   // formulir RSVP dalam mode demo

            // Foto baru yang belum diunggah
            foreach ([0, 1] as $i) {
                if ($img = self::dataImage($in['preview_photo'][$i] ?? null)) {
                    $built['couple'][$i]['photo'] = $img;
                }
            }
            foreach ((array) ($in['preview_gallery'] ?? []) as $g) {
                if (count($built['gallery']) >= 8) {
                    break;
                }
                if ($img = self::dataImage($g)) {
                    $built['gallery'][] = ['src' => $img, 'alt' => 'Foto ' . (count($built['gallery']) + 1)];
                }
            }

            $html = view('templates.' . $slug, ['inv' => $built, 'guest' => 'Tamu Undangan'])->render();

            $pos = strripos($html, '</body>');
            $html = $pos === false ? $html . self::PREVIEW_SCRIPT : substr_replace($html, self::PREVIEW_SCRIPT, $pos, 0);

            return $this->previewResponse($html);
        } catch (\Throwable $e) {
            Log::warning('Pratinjau undangan gagal: ' . $e->getMessage());

            return $this->previewNote('Pratinjau belum bisa ditampilkan. Lengkapi isian wajib (mempelai dan Acara 1).');
        }
    }

    protected function formData(Invitation $invitation): array
    {
        return [
            'invitation' => $invitation,
            'templates'  => Template::whereNotNull('demo_slug')->ordered()->get(),
        ];
    }

  public function index()
{
    return view('admin.invitations.index', [
        'invitations' => Invitation::with('template')->withCount('rsvps')->latest()->get(),
    ]);
}
    public function create()
    {
        return view('admin.invitations.form', $this->formData(new Invitation()));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->clean($request);
        $v = $request->validate($this->rules(), $this->messages(), $this->attributes());

        $invitation = Invitation::create([
            'template_id' => $v['template_id'],
            'code'        => $v['code'],
            'names_short' => $v['names_short'],
            'data'        => $this->payload($v),
        ]);

        $failed = $this->applyImages($request, $invitation);

        return redirect()->route('admin.invitations')
            ->with('status', 'Undangan dibuat.' . ($failed ? " $failed file gagal diproses." : ''));
    }

    public function edit(Invitation $invitation)
    {
        return view('admin.invitations.form', $this->formData($invitation));
    }

    public function update(Request $request, Invitation $invitation): RedirectResponse
    {
        $this->clean($request);
        $v = $request->validate($this->rules($invitation->id), $this->messages(), $this->attributes());

        $invitation->update([
            'template_id' => $v['template_id'],
            'code'        => $v['code'],
            'names_short' => $v['names_short'],
            'data'        => $this->payload($v, $invitation->data ?? []),
        ]);

        $failed = $this->applyImages($request, $invitation);

        return redirect()->route('admin.invitations')
            ->with('status', 'Undangan diperbarui.' . ($failed ? " $failed file gagal diproses." : ''));
    }

    public function destroy(Invitation $invitation): RedirectResponse
    {
        File::deleteDirectory(public_path('uploads/inv/' . $invitation->id));
        $invitation->guests()->delete();
$invitation->rsvps()->delete();
        $invitation->delete();

        return redirect()->route('admin.invitations')->with('status', 'Undangan dihapus.');
    }
}