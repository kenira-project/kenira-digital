<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GuestRsvpController extends Controller
{
    public function store(Request $request, string $code): JsonResponse
    {
        $inv = Invitation::where('code', $code)->where('is_active', true)->firstOrFail();

        // Kolom jebakan bot: manusia tidak mengisinya. Pura-pura berhasil agar bot tidak tahu.
        if ($request->filled('website')) {
            return response()->json(['ok' => true, 'wish' => null]);
        }

        $v = $request->validate([
            'name'       => ['required', 'string', 'min:2', 'max:100'],
            'attendance' => ['required', 'in:hadir,tidak'],
            'guests'     => ['nullable', 'integer', 'between:1,5'],
            'message'    => ['nullable', 'string', 'max:500'],
        ], [
            'name.required'       => 'Nama wajib diisi.',
            'name.min'            => 'Nama minimal 2 karakter.',
            'name.max'            => 'Nama maksimal 100 karakter.',
            'attendance.required' => 'Pilih hadir atau tidak hadir.',
            'attendance.in'       => 'Pilihan kehadiran tidak valid.',
            'guests.integer'      => 'Jumlah tamu tidak valid.',
            'guests.between'      => 'Jumlah tamu 1 sampai 5 orang.',
            'message.max'         => 'Ucapan maksimal 500 karakter.',
        ]);

        $hadir = $v['attendance'] === 'hadir';

        $rsvp = $inv->rsvps()->create([
            'name'       => trim($v['name']),
            'attendance' => $v['attendance'],
            'guests'     => $hadir ? (int) ($v['guests'] ?? 1) : 0,
            'message'    => isset($v['message']) ? trim($v['message']) : null,
        ]);

        return response()->json([
            'ok'   => true,
            'wish' => $rsvp->message ? ['name' => $rsvp->name, 'message' => $rsvp->message] : null,
        ]);
    }
}