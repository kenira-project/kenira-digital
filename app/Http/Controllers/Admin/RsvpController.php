<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Models\Rsvp;
use Illuminate\Http\RedirectResponse;

class RsvpController extends Controller
{
    public function index(Invitation $invitation)
    {
        $rows  = $invitation->rsvps()->latest()->get();
        $hadir = $rows->where('attendance', 'hadir');

        return view('admin.rsvps.index', [
            'invitation' => $invitation,
            'rows'       => $rows,
            'hadir'      => $hadir->count(),
            'orang'      => (int) $hadir->sum('guests'),
            'tidak'      => $rows->where('attendance', 'tidak')->count(),
        ]);
    }

    public function toggle(Rsvp $rsvp): RedirectResponse
    {
        $rsvp->update(['is_visible' => ! $rsvp->is_visible]);

        return back()->with('status', $rsvp->is_visible ? 'Ucapan ditampilkan.' : 'Ucapan disembunyikan.');
    }

    public function destroy(Rsvp $rsvp): RedirectResponse
    {
        $rsvp->delete();

        return back()->with('status', 'Data dihapus.');
    }
}