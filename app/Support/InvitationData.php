<?php

namespace App\Support;

use App\Models\Invitation;
use App\Models\Setting;
use Carbon\Carbon;

class InvitationData
{
    public static function build(Invitation $inv): array
    {
        $d = $inv->data ?? [];

        $events = [];
        foreach (($d['events'] ?? []) as $e) {
            if (empty($e['name']) || empty($e['start'])) {
                continue;
            }
            $start = Carbon::parse($e['start'], 'Asia/Jakarta')->locale('id');
            $end   = ! empty($e['end']) ? Carbon::parse($e['end'], 'Asia/Jakarta') : $start->copy()->addHours(2);
            $place = $e['place'] ?? '';
            $addr  = $e['address'] ?? '';

            $events[] = [
                'name'       => $e['name'],
                'date_label' => $start->translatedFormat('l, j F Y'),
                'time_label' => $start->format('H.i') . ' - ' . $end->format('H.i') . ' WIB',
                'start'      => $start->format('Y-m-d H:i'),
                'end'        => $end->format('Y-m-d H:i'),
                'place'      => $place,
                'address'    => $addr,
                'maps_query' => ! empty($e['maps_query']) ? $e['maps_query'] : trim($place . ' ' . $addr),
            ];
        }

        $first = Carbon::parse($events[0]['start'] ?? 'now', 'Asia/Jakarta');

        return [
            'brand'       => Setting::values()['brand'] ?? 'Kenira',
            'names_short' => $inv->names_short,
            'opening'     => $d['opening'] ?? '',
            'verse'       => ! empty($d['verse']['text']) ? $d['verse'] : null,
            'couple'      => array_map(function ($p) {
                $p['photo'] = ! empty($p['photo']) ? asset($p['photo']) : null;
                return $p;
            }, $d['couple'] ?? []),
            'events'      => $events,
            'countdown'   => $first->format('Y-m-d\TH:i:sP'),
            'story'       => $d['story'] ?? [],
            'gallery'     => collect($d['gallery'] ?? [])->values()
                ->map(fn ($g, $i) => ['src' => asset($g['path']), 'alt' => 'Foto ' . ($i + 1)])
                ->all(),
            'gifts'        => $d['gifts'] ?? [],
            'gift_address' => $d['gift_address'] ?? null,
            'wishes'      => $inv->rsvps()
                ->where('is_visible', true)
                ->whereNotNull('message')
                ->latest()
                ->limit(50)
                ->get()
                ->map(fn ($r) => [
                    'name'    => $r->name,
                    'message' => $r->message,
                    'time'    => $r->created_at->locale('id')->diffForHumans(),
                ])
                ->all(),
            // MP3 yang diunggah (dipakai bila tidak ada tautan YouTube)
            'music'       => ! empty($d['music']) ? asset($d['music']) : null,
            'music_yt'    => ! empty($d['music_yt']['id'])
                ? ['id' => $d['music_yt']['id'], 'start' => (int) ($d['music_yt']['start'] ?? 0)]
                : null,
            // Video latar (dipakai template Hening)
            'video'       => ! empty($d['video']) ? asset($d['video']) : null,
            'rsvp_url'    => route('invitation.rsvp', $inv->code),
            'rsvp_deadline' => ! empty($d['rsvp_deadline'])
                ? $d['rsvp_deadline']
                : $first->copy()->subDays(7)->locale('id')->translatedFormat('j F Y'),
            'closing'     => $d['closing'] ?? '',
        ];
    }
}
