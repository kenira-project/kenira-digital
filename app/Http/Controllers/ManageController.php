<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ManageController extends Controller
{
    private const MAX_GUESTS = 1000;
    private const MAX_ROWS   = 2000;

    private function find(string $token): Invitation
    {
        return Invitation::where('manage_token', $token)->firstOrFail();
    }

    /** 0812... atau 812... menjadi 62812... */
    private function phone(?string $raw): ?string
    {
        $d = preg_replace('/\D/', '', (string) $raw);

        if ($d === '') {
            return null;
        }
        if (str_starts_with($d, '0')) {
            $d = '62' . substr($d, 1);
        } elseif (str_starts_with($d, '8')) {
            $d = '62' . $d;
        }

        return (strlen($d) >= 9 && strlen($d) <= 15) ? $d : null;
    }

    /** Daftar tamu lengkap dengan tautan, tautan WhatsApp, dan status RSVP. */
    private function guestRows(Invitation $inv, $rsvps)
    {
        $byName    = $rsvps->keyBy(fn ($r) => mb_strtolower($r->name));   // $rsvps urut lama ke baru: yang terbaru menang
        $publicUrl = url('/u/' . $inv->code);

        return $inv->guests()->orderBy('name')->get()->map(function ($g) use ($inv, $publicUrl, $byName) {
            $link = $publicUrl . '?to=' . rawurlencode($g->name);
            $text = "Kepada Yth. {$g->name},\n\n"
                . "Dengan hormat, kami mengundang Anda untuk hadir di acara pernikahan {$inv->names_short}. "
                . "Silakan buka undangan digital kami melalui tautan berikut:\n{$link}\n\n"
                . "Merupakan kehormatan bagi kami atas kehadiran dan doa restu Anda.";

            return [
                'model' => $g,
                'link'  => $link,
                'wa'    => 'https://wa.me/' . ($g->phone ?: '') . '?text=' . rawurlencode($text),
                'rsvp'  => $byName[mb_strtolower($g->name)] ?? null,
            ];
        });
    }

    /** Isi sel selalu sebagai teks, supaya rumus (=, +, -, @) tidak dijalankan dan nomor 62... tidak rusak. */
    private function put(Worksheet $sheet, string $col, int $row, ?string $value): void
    {
        $sheet->setCellValueExplicit($col . $row, (string) $value, DataType::TYPE_STRING);
    }

    private function download(Spreadsheet $ss, string $filename): StreamedResponse
    {
        return response()->streamDownload(function () use ($ss) {
            (new Xlsx($ss))->save('php://output');
        }, $filename, ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']);
    }

    private function cell(mixed $v): string
    {
        if (is_int($v)) {
            return (string) $v;
        }
        if (is_float($v)) {
            return number_format($v, 0, '', '');   // nomor panjang tidak menjadi 6.28E+11
        }

        return trim((string) $v);
    }

    public function show(string $token)
    {
        $inv    = $this->find($token);
        $rsvps  = $inv->rsvps()->orderBy('created_at')->get();
        $hadir  = $rsvps->where('attendance', 'hadir');

        return view('manage', [
            'inv'       => $inv,
            'publicUrl' => url('/u/' . $inv->code),
            'guests'    => $this->guestRows($inv, $rsvps),
            'wishes'    => $rsvps->where('is_visible', true)->sortByDesc('created_at')->values()->take(100),
            'hadir'     => $hadir->count(),
            'orang'     => (int) $hadir->sum('guests'),
            'tidak'     => $rsvps->where('attendance', 'tidak')->count(),
        ]);
    }

    public function storeGuest(Request $request, string $token): RedirectResponse
    {
        $inv = $this->find($token);

        $v = $request->validate([
            'name'  => ['required', 'string', 'min:2', 'max:100'],
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s()]{8,20}$/'],
        ], [
            'name.required' => 'Nama tamu wajib diisi.',
            'name.min'      => 'Nama tamu minimal 2 karakter.',
            'name.max'      => 'Nama tamu terlalu panjang.',
            'phone.regex'   => 'Nomor WhatsApp tidak valid. Contoh: 0812 3456 7890',
            'phone.max'     => 'Nomor WhatsApp terlalu panjang.',
        ]);

        if ($inv->guests()->count() >= self::MAX_GUESTS) {
            return back()->withInput()->withErrors(['name' => 'Batas jumlah tamu sudah tercapai.']);
        }

        $inv->guests()->create([
            'name'  => trim($v['name']),
            'phone' => $this->phone($v['phone'] ?? null),
        ]);

        return redirect()->route('manage.show', $token)->with('status', 'Tamu ditambahkan.');
    }

    public function destroyGuest(string $token, int $guest): RedirectResponse
    {
        $inv = $this->find($token);

        // Dicari lewat undangan ini, jadi tidak bisa menghapus tamu milik undangan lain.
        $inv->guests()->whereKey($guest)->delete();

        return redirect()->route('manage.show', $token)->with('status', 'Tamu dihapus.');
    }

    /** Unduh file contoh untuk diisi. */
    public function sample(string $token): StreamedResponse
    {
        $this->find($token);

        $ss    = new Spreadsheet();
        $sheet = $ss->getActiveSheet();
        $sheet->setTitle('Tamu');

        $this->put($sheet, 'A', 1, 'Nama');
        $this->put($sheet, 'B', 1, 'No. WhatsApp');
        $this->put($sheet, 'A', 2, 'Pak Andi & Keluarga');
        $this->put($sheet, 'B', 2, '081234567890');
        $this->put($sheet, 'A', 3, 'Ibu Sari');
        $this->put($sheet, 'B', 3, '');

        $sheet->getStyle('A1:B1')->getFont()->setBold(true);
        $sheet->getColumnDimension('A')->setWidth(36);
        $sheet->getColumnDimension('B')->setWidth(20);

        return $this->download($ss, 'contoh-daftar-tamu.xlsx');
    }

    /** Unggah daftar tamu dari .xlsx / .csv */
    public function import(Request $request, string $token): RedirectResponse
    {
        $inv = $this->find($token);

        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,csv,txt', 'max:2048'],
        ], [
            'file.required' => 'Pilih file Excel terlebih dahulu.',
            'file.mimes'    => 'File harus berformat .xlsx atau .csv.',
            'file.max'      => 'Ukuran file maksimal 2 MB.',
            'file.uploaded' => 'File gagal diunggah (mungkin terlalu besar).',
        ]);

        $file = $request->file('file');
        $ext  = strtolower($file->getClientOriginalExtension());

        try {
            $reader = IOFactory::createReader($ext === 'xlsx' ? 'Xlsx' : 'Csv');
            $reader->setReadDataOnly(true);
            $sheet = $reader->load($file->getRealPath())->getActiveSheet();

            if ($sheet->getHighestDataRow() > self::MAX_ROWS) {
                return back()->withErrors(['file' => 'Maksimal ' . self::MAX_ROWS . ' baris per file.']);
            }

            $rows = $sheet->toArray(null, false, false, false);
        } catch (\Throwable $e) {
            return back()->withErrors(['file' => 'File tidak bisa dibaca. Pastikan formatnya .xlsx atau .csv.']);
        }

        $existing = $inv->guests()->pluck('name')->map(fn ($n) => mb_strtolower($n))->flip()->all();
        $room     = self::MAX_GUESTS - $inv->guests()->count();
        $added    = 0;
        $skipped  = 0;

        foreach ($rows as $i => $row) {
            $name = $this->cell($row[0] ?? null);

            // Lewati baris judul
            if ($i === 0 && in_array(mb_strtolower($name), ['nama', 'name', 'nama tamu'], true)) {
                continue;
            }

            $name = trim((string) preg_replace('/[\x00-\x1F\x7F]+/u', ' ', strip_tags($name)));
            $name = mb_substr($name, 0, 100);

            if ($name === '') {
                continue;   // baris kosong
            }

            $key = mb_strtolower($name);

            if (mb_strlen($name) < 2 || isset($existing[$key]) || $room <= 0) {
                $skipped++;
                continue;
            }

            $inv->guests()->create([
                'name'  => $name,
                'phone' => $this->phone($this->cell($row[1] ?? null)),
            ]);

            $existing[$key] = true;
            $room--;
            $added++;
        }

        if ($added === 0 && $skipped === 0) {
            return back()->withErrors(['file' => 'Tidak ada nama tamu di file itu. Isi nama di kolom A.']);
        }

        $msg = "{$added} tamu ditambahkan.";
        if ($skipped > 0) {
            $msg .= " {$skipped} baris dilewati (nama ganda, terlalu pendek, atau melebihi batas).";
        }

        return redirect()->route('manage.show', $token)->with('status', $msg);
    }

    /** Unduh rekap tamu beserta status kehadiran. */
    public function export(string $token): StreamedResponse
    {
        $inv   = $this->find($token);
        $rsvps = $inv->rsvps()->orderBy('created_at')->get();
        $rows  = $this->guestRows($inv, $rsvps);

        $ss    = new Spreadsheet();
        $sheet = $ss->getActiveSheet();
        $sheet->setTitle('Tamu');

        foreach (['A' => 'Nama', 'B' => 'No. WhatsApp', 'C' => 'Tautan undangan', 'D' => 'Status', 'E' => 'Jumlah tamu', 'F' => 'Ucapan'] as $col => $label) {
            $this->put($sheet, $col, 1, $label);
        }

        $r = 2;
        foreach ($rows as $g) {
            $rsvp = $g['rsvp'];

            $this->put($sheet, 'A', $r, $g['model']->name);
            $this->put($sheet, 'B', $r, $g['model']->phone);
            $this->put($sheet, 'C', $r, $g['link']);
            $this->put($sheet, 'D', $r, $rsvp ? ($rsvp->attendance === 'hadir' ? 'Hadir' : 'Tidak hadir') : 'Belum konfirmasi');
            $this->put($sheet, 'E', $r, $rsvp && $rsvp->attendance === 'hadir' ? (string) $rsvp->guests : '');
            $this->put($sheet, 'F', $r, $rsvp?->message);
            $r++;
        }

        $sheet->getStyle('A1:F1')->getFont()->setBold(true);
        $sheet->freezePane('A2');
        foreach (['A' => 32, 'B' => 18, 'C' => 60, 'D' => 18, 'E' => 14, 'F' => 50] as $col => $w) {
            $sheet->getColumnDimension($col)->setWidth($w);
        }

        return $this->download($ss, 'daftar-tamu-' . $inv->code . '.xlsx');
    }
}