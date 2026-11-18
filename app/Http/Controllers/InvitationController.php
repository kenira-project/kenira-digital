<?php

namespace App\Http\Controllers;


use App\Models\Invitation;
use App\Support\InvitationData;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class InvitationController extends Controller
{
    public function show(Request $request, string $code)
    {
        $inv  = Invitation::with('template')->where('code', $code)->where('is_active', true)->firstOrFail();
        $slug = $inv->template?->demo_slug;

        abort_unless($slug && view()->exists('templates.' . $slug), 404);

        $to = $request->query('to');
        $to = is_string($to) ? trim(strip_tags($to)) : '';

        $guest = $to !== ''
            ? Str::limit(Str::title(str_replace(['-', '_'], ' ', $to)), 60, '')
            : 'Tamu Undangan';

        return view('templates.' . $slug, [
            'inv'   => InvitationData::build($inv),
            'guest' => $guest,
        ]);
    }
}