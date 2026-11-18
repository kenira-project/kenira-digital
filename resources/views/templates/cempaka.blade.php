@php
    /*
     * Template "Cempaka" (merah anggur, krem, emas; bingkai lengkung bernuansa Jawa).
     * Membutuhkan dua variabel:
     *   $inv   = data undangan (bentuknya sama dengan template Melati)
     *   $guest = nama tamu yang disapa di sampul
     */
    $couple = $inv['couple'];
    $events = $inv['events'];
    $first  = $events[0];

    $icons = [
        'pin'    => '<path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/>',
        'music'  => '<path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/>',
        'image'  => '<rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/>',
        'copy'   => '<rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>',
        'gift'   => '<rect x="3" y="8" width="18" height="4" rx="1"/><path d="M12 8v13"/><path d="M19 12v7a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-7"/><path d="M7.5 8a2.5 2.5 0 0 1 0-5C11 3 12 8 12 8s1-5 4.5-5a2.5 2.5 0 0 1 0 5"/>',
        'cal'    => '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>',
        'down'   => '<path d="M12 5v14M5 12l7 7 7-7"/>',
    ];

    /* Foto sampul: foto galeri pertama, atau foto mempelai bila galeri kosong */
    $coverPhoto = null;
    foreach ($inv['gallery'] as $g) {
        if (! empty($g['src'])) { $coverPhoto = $g['src']; break; }
    }
    if (! $coverPhoto) {
        foreach ($couple as $p) {
            if (! empty($p['photo'])) { $coverPhoto = $p['photo']; break; }
        }
    }

    $introDate = date('d . m . y', strtotime($first['start']));
    $initials  = mb_strtoupper(mb_substr($couple[0]['nick'], 0, 1)) . ' & ' . mb_strtoupper(mb_substr($couple[1]['nick'], 0, 1));

    $calendarUrl = fn (array $e) => 'https://calendar.google.com/calendar/render?action=TEMPLATE'
        . '&text=' . rawurlencode($e['name'] . ' ' . $inv['names_short'])
        . '&dates=' . date('Ymd\THis', strtotime($e['start'])) . '/' . date('Ymd\THis', strtotime($e['end']))
        . '&ctz=Asia/Jakarta'
        . '&location=' . rawurlencode($e['place'] . ', ' . $e['address']);

    $mapsLink  = fn (array $e) => 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($e['maps_query']);
    $mapsEmbed = fn (array $e) => 'https://www.google.com/maps?q=' . rawurlencode($e['maps_query']) . '&output=embed';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#3f0a1d">
    <title>The Wedding of {{ $inv['names_short'] }}</title>
    <meta property="og:title" content="The Wedding of {{ $inv['names_short'] }}">
    <meta property="og:description" content="Kami mengundang Anda di hari bahagia kami.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=EB+Garamond:ital,wght@0,400;0,500;1,400&family=Jost:wght@400;500;600&family=Pinyon+Script&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('templates/cempaka/cempaka.css') }}">
    <script>document.documentElement.classList.add('js');</script>
</head>
<body class="locked">

{{-- Gambar bunga, lambang, dan pembatas yang dipakai ulang --}}
<svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false"><defs><symbol id="garland" viewBox="0 0 480 130"><path d="M-10 14C60 4 120 26 190 12S330 4 400 18 470 10 490 14" fill="none" stroke="#5d6846" stroke-width="2.2"/><path transform="translate(-6.0 13.1) rotate(53) scale(0.90)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#7b8660" opacity="0.95"/><path transform="translate(1.0 13.1) rotate(-42) scale(0.75)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#8a9568" opacity="0.95"/><path transform="translate(5.0 14.8) rotate(36) scale(0.87)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#7b8660" opacity="0.95"/><path transform="translate(12.0 14.8) rotate(-30) scale(0.80)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#8a9568" opacity="0.95"/><path transform="translate(16.0 16.5) rotate(31) scale(0.73)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#8a9568" opacity="0.95"/><path transform="translate(23.0 16.5) rotate(-65) scale(0.77)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#6f7a55" opacity="0.95"/><path transform="translate(27.0 17.9) rotate(63) scale(0.94)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#7b8660" opacity="0.95"/><path transform="translate(34.0 17.9) rotate(-29) scale(0.85)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#8a9568" opacity="0.95"/><path transform="translate(38.0 19.0) rotate(64) scale(0.56)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#6f7a55" opacity="0.95"/><path transform="translate(45.0 19.0) rotate(-67) scale(0.56)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#8a9568" opacity="0.95"/><path transform="translate(49.0 19.8) rotate(63) scale(0.56)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#7b8660" opacity="0.95"/><path transform="translate(56.0 19.8) rotate(-50) scale(0.73)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#8a9568" opacity="0.95"/><path transform="translate(60.0 20.0) rotate(58) scale(0.64)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#5d6846" opacity="0.95"/><path transform="translate(67.0 20.0) rotate(-39) scale(0.55)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#6f7a55" opacity="0.95"/><path transform="translate(71.0 19.7) rotate(54) scale(0.81)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#7b8660" opacity="0.95"/><path transform="translate(78.0 19.7) rotate(-35) scale(0.95)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#6f7a55" opacity="0.95"/><path transform="translate(82.0 19.0) rotate(70) scale(0.65)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#8a9568" opacity="0.95"/><path transform="translate(89.0 19.0) rotate(-38) scale(0.67)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#6f7a55" opacity="0.95"/><path transform="translate(93.0 17.8) rotate(61) scale(0.86)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#7b8660" opacity="0.95"/><path transform="translate(100.0 17.8) rotate(-64) scale(0.89)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#7b8660" opacity="0.95"/><path transform="translate(104.0 16.4) rotate(29) scale(0.93)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#6f7a55" opacity="0.95"/><path transform="translate(111.0 16.4) rotate(-57) scale(0.63)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#6f7a55" opacity="0.95"/><path transform="translate(115.0 14.7) rotate(55) scale(0.70)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#7b8660" opacity="0.95"/><path transform="translate(122.0 14.7) rotate(-44) scale(0.58)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#8a9568" opacity="0.95"/><path transform="translate(126.0 13.0) rotate(68) scale(0.66)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#6f7a55" opacity="0.95"/><path transform="translate(133.0 13.0) rotate(-51) scale(0.68)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#7b8660" opacity="0.95"/><path transform="translate(137.0 11.3) rotate(32) scale(0.60)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#6f7a55" opacity="0.95"/><path transform="translate(144.0 11.3) rotate(-70) scale(0.57)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#7b8660" opacity="0.95"/><path transform="translate(148.0 9.9) rotate(36) scale(0.82)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#8a9568" opacity="0.95"/><path transform="translate(155.0 9.9) rotate(-42) scale(0.75)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#8a9568" opacity="0.95"/><path transform="translate(159.0 8.8) rotate(51) scale(0.81)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#6f7a55" opacity="0.95"/><path transform="translate(166.0 8.8) rotate(-45) scale(0.72)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#8a9568" opacity="0.95"/><path transform="translate(170.0 8.2) rotate(25) scale(0.66)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#5d6846" opacity="0.95"/><path transform="translate(177.0 8.2) rotate(-69) scale(0.63)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#7b8660" opacity="0.95"/><path transform="translate(181.0 8.0) rotate(63) scale(0.81)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#6f7a55" opacity="0.95"/><path transform="translate(188.0 8.0) rotate(-68) scale(0.95)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#8a9568" opacity="0.95"/><path transform="translate(192.0 8.3) rotate(53) scale(0.65)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#5d6846" opacity="0.95"/><path transform="translate(199.0 8.3) rotate(-52) scale(0.70)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#6f7a55" opacity="0.95"/><path transform="translate(203.0 9.2) rotate(30) scale(0.63)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#8a9568" opacity="0.95"/><path transform="translate(210.0 9.2) rotate(-70) scale(0.79)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#5d6846" opacity="0.95"/><path transform="translate(214.0 10.4) rotate(64) scale(0.73)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#7b8660" opacity="0.95"/><path transform="translate(221.0 10.4) rotate(-34) scale(0.60)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#7b8660" opacity="0.95"/><path transform="translate(225.0 11.9) rotate(36) scale(0.80)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#5d6846" opacity="0.95"/><path transform="translate(232.0 11.9) rotate(-56) scale(0.88)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#8a9568" opacity="0.95"/><path transform="translate(236.0 13.6) rotate(37) scale(0.61)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#8a9568" opacity="0.95"/><path transform="translate(243.0 13.6) rotate(-27) scale(0.93)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#7b8660" opacity="0.95"/><path transform="translate(247.0 15.3) rotate(63) scale(0.58)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#6f7a55" opacity="0.95"/><path transform="translate(254.0 15.3) rotate(-64) scale(0.59)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#5d6846" opacity="0.95"/><path transform="translate(258.0 16.9) rotate(40) scale(0.85)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#7b8660" opacity="0.95"/><path transform="translate(265.0 16.9) rotate(-54) scale(0.72)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#7b8660" opacity="0.95"/><path transform="translate(269.0 18.3) rotate(43) scale(0.76)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#6f7a55" opacity="0.95"/><path transform="translate(276.0 18.3) rotate(-62) scale(0.64)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#6f7a55" opacity="0.95"/><path transform="translate(280.0 19.3) rotate(42) scale(0.63)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#8a9568" opacity="0.95"/><path transform="translate(287.0 19.3) rotate(-69) scale(0.58)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#7b8660" opacity="0.95"/><path transform="translate(291.0 19.9) rotate(53) scale(0.65)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#6f7a55" opacity="0.95"/><path transform="translate(298.0 19.9) rotate(-59) scale(0.66)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#8a9568" opacity="0.95"/><path transform="translate(302.0 20.0) rotate(30) scale(0.69)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#7b8660" opacity="0.95"/><path transform="translate(309.0 20.0) rotate(-49) scale(0.81)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#8a9568" opacity="0.95"/><path transform="translate(313.0 19.6) rotate(62) scale(0.56)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#6f7a55" opacity="0.95"/><path transform="translate(320.0 19.6) rotate(-40) scale(0.91)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#5d6846" opacity="0.95"/><path transform="translate(324.0 18.7) rotate(27) scale(0.56)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#6f7a55" opacity="0.95"/><path transform="translate(331.0 18.7) rotate(-40) scale(0.58)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#5d6846" opacity="0.95"/><path transform="translate(335.0 17.4) rotate(45) scale(0.60)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#6f7a55" opacity="0.95"/><path transform="translate(342.0 17.4) rotate(-66) scale(0.73)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#5d6846" opacity="0.95"/><path transform="translate(346.0 15.9) rotate(27) scale(0.91)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#8a9568" opacity="0.95"/><path transform="translate(353.0 15.9) rotate(-49) scale(0.69)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#7b8660" opacity="0.95"/><path transform="translate(357.0 14.2) rotate(29) scale(0.90)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#7b8660" opacity="0.95"/><path transform="translate(364.0 14.2) rotate(-69) scale(0.90)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#6f7a55" opacity="0.95"/><path transform="translate(368.0 12.5) rotate(64) scale(0.81)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#7b8660" opacity="0.95"/><path transform="translate(375.0 12.5) rotate(-33) scale(0.55)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#6f7a55" opacity="0.95"/><path transform="translate(379.0 10.9) rotate(30) scale(0.59)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#6f7a55" opacity="0.95"/><path transform="translate(386.0 10.9) rotate(-54) scale(0.90)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#5d6846" opacity="0.95"/><path transform="translate(390.0 9.5) rotate(49) scale(0.92)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#7b8660" opacity="0.95"/><path transform="translate(397.0 9.5) rotate(-42) scale(0.74)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#6f7a55" opacity="0.95"/><path transform="translate(401.0 8.6) rotate(58) scale(0.85)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#6f7a55" opacity="0.95"/><path transform="translate(408.0 8.6) rotate(-51) scale(0.79)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#7b8660" opacity="0.95"/><path transform="translate(412.0 8.1) rotate(26) scale(0.64)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#6f7a55" opacity="0.95"/><path transform="translate(419.0 8.1) rotate(-39) scale(0.86)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#7b8660" opacity="0.95"/><path transform="translate(423.0 8.1) rotate(41) scale(0.91)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#5d6846" opacity="0.95"/><path transform="translate(430.0 8.1) rotate(-51) scale(0.61)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#8a9568" opacity="0.95"/><path transform="translate(434.0 8.5) rotate(58) scale(0.62)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#5d6846" opacity="0.95"/><path transform="translate(441.0 8.5) rotate(-28) scale(0.92)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#7b8660" opacity="0.95"/><path transform="translate(445.0 9.5) rotate(40) scale(0.68)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#5d6846" opacity="0.95"/><path transform="translate(452.0 9.5) rotate(-58) scale(0.80)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#8a9568" opacity="0.95"/><path transform="translate(456.0 10.8) rotate(38) scale(0.70)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#5d6846" opacity="0.95"/><path transform="translate(463.0 10.8) rotate(-57) scale(0.60)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#7b8660" opacity="0.95"/><path transform="translate(467.0 12.4) rotate(47) scale(0.88)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#6f7a55" opacity="0.95"/><path transform="translate(474.0 12.4) rotate(-25) scale(0.58)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#5d6846" opacity="0.95"/><path transform="translate(478.0 14.1) rotate(35) scale(0.60)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#7b8660" opacity="0.95"/><path transform="translate(485.0 14.1) rotate(-53) scale(0.92)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#7b8660" opacity="0.95"/><path transform="translate(489.0 15.8) rotate(49) scale(0.80)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#7b8660" opacity="0.95"/><path transform="translate(496.0 15.8) rotate(-27) scale(0.68)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#7b8660" opacity="0.95"/><path d="M44 14C50 40 38 62 44 92" fill="none" stroke="#5d6846" stroke-width="1.8"/><path transform="translate(44.0 24.0) rotate(30) scale(0.60)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#6f7a55" opacity="1.0"/><path transform="translate(44.0 28.0) rotate(132) scale(0.60)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#5d6846" opacity="1.0"/><path transform="translate(44.0 36.4) rotate(48) scale(0.60)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#6f7a55" opacity="1.0"/><path transform="translate(44.0 40.4) rotate(147) scale(0.60)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#5d6846" opacity="1.0"/><path transform="translate(44.0 48.8) rotate(29) scale(0.60)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#6f7a55" opacity="1.0"/><path transform="translate(44.0 52.8) rotate(138) scale(0.60)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#7b8660" opacity="1.0"/><path transform="translate(44.0 61.2) rotate(39) scale(0.60)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#8a9568" opacity="1.0"/><path transform="translate(44.0 65.2) rotate(131) scale(0.60)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#5d6846" opacity="1.0"/><path transform="translate(44.0 73.6) rotate(25) scale(0.60)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#8a9568" opacity="1.0"/><path transform="translate(44.0 77.6) rotate(133) scale(0.60)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#6f7a55" opacity="1.0"/><g transform="translate(44.0 92.0)"><circle cx="8.2" cy="2.2" r="7.1" fill="#8f2036"/><circle cx="2.2" cy="8.2" r="7.1" fill="#8f2036"/><circle cx="-6.0" cy="6.0" r="7.1" fill="#8f2036"/><circle cx="-8.2" cy="-2.2" r="7.1" fill="#8f2036"/><circle cx="-2.2" cy="-8.2" r="7.1" fill="#8f2036"/><circle cx="6.0" cy="-6.0" r="7.1" fill="#8f2036"/><circle r="7.5" fill="#6d1331"/><circle r="4.1" fill="#8f2036" opacity=".85"/><circle r="1.9" fill="#f0cf8f"/></g><path d="M150 14C156 40 144 40 150 70" fill="none" stroke="#5d6846" stroke-width="1.8"/><path transform="translate(150.0 24.0) rotate(44) scale(0.60)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#5d6846" opacity="1.0"/><path transform="translate(150.0 28.0) rotate(134) scale(0.60)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#8a9568" opacity="1.0"/><path transform="translate(150.0 32.0) rotate(22) scale(0.60)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#7b8660" opacity="1.0"/><path transform="translate(150.0 36.0) rotate(146) scale(0.60)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#8a9568" opacity="1.0"/><path transform="translate(150.0 40.0) rotate(10) scale(0.60)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#7b8660" opacity="1.0"/><path transform="translate(150.0 44.0) rotate(164) scale(0.60)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#6f7a55" opacity="1.0"/><path transform="translate(150.0 48.0) rotate(21) scale(0.60)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#8a9568" opacity="1.0"/><path transform="translate(150.0 52.0) rotate(147) scale(0.60)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#5d6846" opacity="1.0"/><path transform="translate(150.0 56.0) rotate(44) scale(0.60)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#8a9568" opacity="1.0"/><path transform="translate(150.0 60.0) rotate(155) scale(0.60)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#8a9568" opacity="1.0"/><g transform="translate(150.0 70.0)"><circle cx="9.3" cy="2.5" r="8.0" fill="#a4283f"/><circle cx="2.5" cy="9.3" r="8.0" fill="#a4283f"/><circle cx="-6.8" cy="6.8" r="8.0" fill="#a4283f"/><circle cx="-9.3" cy="-2.5" r="8.0" fill="#a4283f"/><circle cx="-2.5" cy="-9.3" r="8.0" fill="#a4283f"/><circle cx="6.8" cy="-6.8" r="8.0" fill="#a4283f"/><circle r="8.5" fill="#7d1730"/><circle r="4.6" fill="#a4283f" opacity=".85"/><circle r="2.2" fill="#f0cf8f"/></g><path d="M262 14C268 40 256 74 262 104" fill="none" stroke="#5d6846" stroke-width="1.8"/><path transform="translate(262.0 24.0) rotate(34) scale(0.60)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#8a9568" opacity="1.0"/><path transform="translate(262.0 28.0) rotate(158) scale(0.60)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#7b8660" opacity="1.0"/><path transform="translate(262.0 38.8) rotate(22) scale(0.60)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#6f7a55" opacity="1.0"/><path transform="translate(262.0 42.8) rotate(154) scale(0.60)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#5d6846" opacity="1.0"/><path transform="translate(262.0 53.6) rotate(39) scale(0.60)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#5d6846" opacity="1.0"/><path transform="translate(262.0 57.6) rotate(143) scale(0.60)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#6f7a55" opacity="1.0"/><path transform="translate(262.0 68.4) rotate(17) scale(0.60)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#8a9568" opacity="1.0"/><path transform="translate(262.0 72.4) rotate(145) scale(0.60)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#7b8660" opacity="1.0"/><path transform="translate(262.0 83.2) rotate(15) scale(0.60)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#5d6846" opacity="1.0"/><path transform="translate(262.0 87.2) rotate(164) scale(0.60)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#5d6846" opacity="1.0"/><g transform="translate(262.0 104.0)"><circle cx="11.1" cy="3.0" r="9.6" fill="#f3e3cf"/><circle cx="3.0" cy="11.1" r="9.6" fill="#f3e3cf"/><circle cx="-8.1" cy="8.1" r="9.6" fill="#f3e3cf"/><circle cx="-11.1" cy="-3.0" r="9.6" fill="#f3e3cf"/><circle cx="-3.0" cy="-11.1" r="9.6" fill="#f3e3cf"/><circle cx="8.1" cy="-8.1" r="9.6" fill="#f3e3cf"/><circle r="10.2" fill="#e2c9ab"/><circle r="5.5" fill="#f3e3cf" opacity=".85"/><circle r="2.6" fill="#c9692f"/></g><path d="M372 14C378 40 366 48 372 78" fill="none" stroke="#5d6846" stroke-width="1.8"/><path transform="translate(372.0 24.0) rotate(11) scale(0.60)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#5d6846" opacity="1.0"/><path transform="translate(372.0 28.0) rotate(162) scale(0.60)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#6f7a55" opacity="1.0"/><path transform="translate(372.0 33.6) rotate(12) scale(0.60)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#7b8660" opacity="1.0"/><path transform="translate(372.0 37.6) rotate(151) scale(0.60)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#7b8660" opacity="1.0"/><path transform="translate(372.0 43.2) rotate(27) scale(0.60)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#7b8660" opacity="1.0"/><path transform="translate(372.0 47.2) rotate(131) scale(0.60)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#8a9568" opacity="1.0"/><path transform="translate(372.0 52.8) rotate(14) scale(0.60)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#7b8660" opacity="1.0"/><path transform="translate(372.0 56.8) rotate(132) scale(0.60)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#8a9568" opacity="1.0"/><path transform="translate(372.0 62.4) rotate(44) scale(0.60)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#5d6846" opacity="1.0"/><path transform="translate(372.0 66.4) rotate(138) scale(0.60)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#7b8660" opacity="1.0"/><g transform="translate(372.0 78.0)"><circle cx="11.4" cy="3.0" r="9.9" fill="#c9692f"/><circle cx="3.0" cy="11.4" r="9.9" fill="#c9692f"/><circle cx="-8.3" cy="8.3" r="9.9" fill="#c9692f"/><circle cx="-11.4" cy="-3.0" r="9.9" fill="#c9692f"/><circle cx="-3.0" cy="-11.4" r="9.9" fill="#c9692f"/><circle cx="8.3" cy="-8.3" r="9.9" fill="#c9692f"/><circle r="10.4" fill="#a24f1f"/><circle r="5.7" fill="#c9692f" opacity=".85"/><circle r="2.7" fill="#fbe6b8"/></g><path d="M452 14C458 40 446 30 452 60" fill="none" stroke="#5d6846" stroke-width="1.8"/><path transform="translate(452.0 24.0) rotate(43) scale(0.60)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#7b8660" opacity="1.0"/><path transform="translate(452.0 28.0) rotate(161) scale(0.60)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#6f7a55" opacity="1.0"/><path transform="translate(452.0 30.0) rotate(24) scale(0.60)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#7b8660" opacity="1.0"/><path transform="translate(452.0 34.0) rotate(163) scale(0.60)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#5d6846" opacity="1.0"/><path transform="translate(452.0 36.0) rotate(45) scale(0.60)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#8a9568" opacity="1.0"/><path transform="translate(452.0 40.0) rotate(163) scale(0.60)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#5d6846" opacity="1.0"/><path transform="translate(452.0 42.0) rotate(29) scale(0.60)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#7b8660" opacity="1.0"/><path transform="translate(452.0 46.0) rotate(169) scale(0.60)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#8a9568" opacity="1.0"/><path transform="translate(452.0 48.0) rotate(29) scale(0.60)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#8a9568" opacity="1.0"/><path transform="translate(452.0 52.0) rotate(164) scale(0.60)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#5d6846" opacity="1.0"/><g transform="translate(452.0 60.0)"><circle cx="8.5" cy="2.3" r="7.4" fill="#8f2036"/><circle cx="2.3" cy="8.5" r="7.4" fill="#8f2036"/><circle cx="-6.2" cy="6.2" r="7.4" fill="#8f2036"/><circle cx="-8.5" cy="-2.3" r="7.4" fill="#8f2036"/><circle cx="-2.3" cy="-8.5" r="7.4" fill="#8f2036"/><circle cx="6.2" cy="-6.2" r="7.4" fill="#8f2036"/><circle r="7.8" fill="#6d1331"/><circle r="4.3" fill="#8f2036" opacity=".85"/><circle r="2.0" fill="#f0cf8f"/></g><g transform="translate(92.0 30.0)"><circle cx="7.8" cy="2.1" r="6.8" fill="#a4283f"/><circle cx="2.1" cy="7.8" r="6.8" fill="#a4283f"/><circle cx="-5.7" cy="5.7" r="6.8" fill="#a4283f"/><circle cx="-7.8" cy="-2.1" r="6.8" fill="#a4283f"/><circle cx="-2.1" cy="-7.8" r="6.8" fill="#a4283f"/><circle cx="5.7" cy="-5.7" r="6.8" fill="#a4283f"/><circle r="7.2" fill="#7d1730"/><circle r="3.9" fill="#a4283f" opacity=".85"/><circle r="1.8" fill="#f0cf8f"/></g><g transform="translate(205.0 26.0)"><circle cx="6.7" cy="1.8" r="5.8" fill="#8f2036"/><circle cx="1.8" cy="6.7" r="5.8" fill="#8f2036"/><circle cx="-4.9" cy="4.9" r="5.8" fill="#8f2036"/><circle cx="-6.7" cy="-1.8" r="5.8" fill="#8f2036"/><circle cx="-1.8" cy="-6.7" r="5.8" fill="#8f2036"/><circle cx="4.9" cy="-4.9" r="5.8" fill="#8f2036"/><circle r="6.1" fill="#6d1331"/><circle r="3.3" fill="#8f2036" opacity=".85"/><circle r="1.6" fill="#f0cf8f"/></g><g transform="translate(318.0 32.0)"><circle cx="7.8" cy="2.1" r="6.8" fill="#a4283f"/><circle cx="2.1" cy="7.8" r="6.8" fill="#a4283f"/><circle cx="-5.7" cy="5.7" r="6.8" fill="#a4283f"/><circle cx="-7.8" cy="-2.1" r="6.8" fill="#a4283f"/><circle cx="-2.1" cy="-7.8" r="6.8" fill="#a4283f"/><circle cx="5.7" cy="-5.7" r="6.8" fill="#a4283f"/><circle r="7.2" fill="#7d1730"/><circle r="3.9" fill="#a4283f" opacity=".85"/><circle r="1.8" fill="#f0cf8f"/></g><g transform="translate(420.0 28.0)"><circle cx="7.9" cy="2.1" r="6.9" fill="#8f2036"/><circle cx="2.1" cy="7.9" r="6.9" fill="#8f2036"/><circle cx="-5.8" cy="5.8" r="6.9" fill="#8f2036"/><circle cx="-7.9" cy="-2.1" r="6.9" fill="#8f2036"/><circle cx="-2.1" cy="-7.9" r="6.9" fill="#8f2036"/><circle cx="5.8" cy="-5.8" r="6.9" fill="#8f2036"/><circle r="7.2" fill="#6d1331"/><circle r="4.0" fill="#8f2036" opacity=".85"/><circle r="1.8" fill="#f0cf8f"/></g><g transform="translate(8.0 34.0)"><circle cx="7.2" cy="1.9" r="6.2" fill="#a4283f"/><circle cx="1.9" cy="7.2" r="6.2" fill="#a4283f"/><circle cx="-5.3" cy="5.3" r="6.2" fill="#a4283f"/><circle cx="-7.2" cy="-1.9" r="6.2" fill="#a4283f"/><circle cx="-1.9" cy="-7.2" r="6.2" fill="#a4283f"/><circle cx="5.3" cy="-5.3" r="6.2" fill="#a4283f"/><circle r="6.6" fill="#7d1730"/><circle r="3.6" fill="#a4283f" opacity=".85"/><circle r="1.7" fill="#f0cf8f"/></g><g transform="translate(484.0 40.0)"><circle cx="7.2" cy="1.9" r="6.2" fill="#a4283f"/><circle cx="1.9" cy="7.2" r="6.2" fill="#a4283f"/><circle cx="-5.3" cy="5.3" r="6.2" fill="#a4283f"/><circle cx="-7.2" cy="-1.9" r="6.2" fill="#a4283f"/><circle cx="-1.9" cy="-7.2" r="6.2" fill="#a4283f"/><circle cx="5.3" cy="-5.3" r="6.2" fill="#a4283f"/><circle r="6.6" fill="#7d1730"/><circle r="3.6" fill="#a4283f" opacity=".85"/><circle r="1.7" fill="#f0cf8f"/></g></symbol><symbol id="corner" viewBox="0 0 170 190"><path d="M-4 -4C40 30 70 70 118 152" fill="none" stroke="#5d6846" stroke-width="2.2"/><path transform="translate(-4.0 -4.0) rotate(22) scale(1.00)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#6f7a55" opacity="1.0"/><path transform="translate(-4.0 -4.0) rotate(163) scale(0.89)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#8a9568" opacity="1.0"/><path transform="translate(8.1 -0.8) rotate(-4) scale(1.06)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#6f7a55" opacity="1.0"/><path transform="translate(8.1 -0.8) rotate(133) scale(0.89)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#8a9568" opacity="1.0"/><path transform="translate(19.6 4.3) rotate(38) scale(0.92)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#8a9568" opacity="1.0"/><path transform="translate(19.6 4.3) rotate(110) scale(0.99)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#7b8660" opacity="1.0"/><path transform="translate(30.1 11.2) rotate(25) scale(0.77)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#7b8660" opacity="1.0"/><path transform="translate(30.1 11.2) rotate(120) scale(1.00)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#6f7a55" opacity="1.0"/><path transform="translate(39.3 20.0) rotate(7) scale(0.95)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#7b8660" opacity="1.0"/><path transform="translate(39.3 20.0) rotate(118) scale(0.75)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#6f7a55" opacity="1.0"/><path transform="translate(47.4 30.6) rotate(16) scale(1.01)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#8a9568" opacity="1.0"/><path transform="translate(47.4 30.6) rotate(165) scale(0.77)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#5d6846" opacity="1.0"/><path transform="translate(54.5 43.1) rotate(15) scale(0.92)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#8a9568" opacity="1.0"/><path transform="translate(54.5 43.1) rotate(121) scale(1.08)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#8a9568" opacity="1.0"/><path transform="translate(61.2 57.4) rotate(39) scale(0.82)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#5d6846" opacity="1.0"/><path transform="translate(61.2 57.4) rotate(136) scale(0.77)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#8a9568" opacity="1.0"/><path transform="translate(67.9 73.5) rotate(23) scale(0.73)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#5d6846" opacity="1.0"/><path transform="translate(67.9 73.5) rotate(162) scale(0.94)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#6f7a55" opacity="1.0"/><path transform="translate(75.4 91.5) rotate(33) scale(0.73)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#5d6846" opacity="1.0"/><path transform="translate(75.4 91.5) rotate(162) scale(0.82)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#5d6846" opacity="1.0"/><path transform="translate(83.9 111.4) rotate(13) scale(0.89)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#8a9568" opacity="1.0"/><path transform="translate(83.9 111.4) rotate(113) scale(0.80)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#6f7a55" opacity="1.0"/><path transform="translate(93.6 133.1) rotate(35) scale(1.04)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#6f7a55" opacity="1.0"/><path transform="translate(93.6 133.1) rotate(145) scale(1.02)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#5d6846" opacity="1.0"/><path transform="translate(104.5 156.6) rotate(38) scale(0.93)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#6f7a55" opacity="1.0"/><path transform="translate(104.5 156.6) rotate(138) scale(0.72)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#8a9568" opacity="1.0"/><path transform="translate(116.3 182.0) rotate(15) scale(0.75)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#8a9568" opacity="1.0"/><path transform="translate(116.3 182.0) rotate(169) scale(1.03)" d="M0 0C6-9 20-9 28 0 20 9 6 9 0 0Z" fill="#7b8660" opacity="1.0"/><g transform="translate(36.0 40.0)"><circle cx="12.0" cy="3.2" r="10.4" fill="#a4283f"/><circle cx="3.2" cy="12.0" r="10.4" fill="#a4283f"/><circle cx="-8.8" cy="8.8" r="10.4" fill="#a4283f"/><circle cx="-12.0" cy="-3.2" r="10.4" fill="#a4283f"/><circle cx="-3.2" cy="-12.0" r="10.4" fill="#a4283f"/><circle cx="8.8" cy="-8.8" r="10.4" fill="#a4283f"/><circle r="11.0" fill="#7d1730"/><circle r="6.0" fill="#a4283f" opacity=".85"/><circle r="2.8" fill="#f0cf8f"/></g><g transform="translate(86.0 98.0)"><circle cx="9.0" cy="2.4" r="7.8" fill="#c9692f"/><circle cx="2.4" cy="9.0" r="7.8" fill="#c9692f"/><circle cx="-6.6" cy="6.6" r="7.8" fill="#c9692f"/><circle cx="-9.0" cy="-2.4" r="7.8" fill="#c9692f"/><circle cx="-2.4" cy="-9.0" r="7.8" fill="#c9692f"/><circle cx="6.6" cy="-6.6" r="7.8" fill="#c9692f"/><circle r="8.2" fill="#a24f1f"/><circle r="4.5" fill="#c9692f" opacity=".85"/><circle r="2.1" fill="#fbe6b8"/></g><g transform="translate(118.0 150.0)"><circle cx="6.6" cy="1.8" r="5.7" fill="#f3e3cf"/><circle cx="1.8" cy="6.6" r="5.7" fill="#f3e3cf"/><circle cx="-4.8" cy="4.8" r="5.7" fill="#f3e3cf"/><circle cx="-6.6" cy="-1.8" r="5.7" fill="#f3e3cf"/><circle cx="-1.8" cy="-6.6" r="5.7" fill="#f3e3cf"/><circle cx="4.8" cy="-4.8" r="5.7" fill="#f3e3cf"/><circle r="6.1" fill="#e2c9ab"/><circle r="3.3" fill="#f3e3cf" opacity=".85"/><circle r="1.5" fill="#c9692f"/></g><g transform="translate(10.0 84.0)"><circle cx="6.6" cy="1.8" r="5.7" fill="#8f2036"/><circle cx="1.8" cy="6.6" r="5.7" fill="#8f2036"/><circle cx="-4.8" cy="4.8" r="5.7" fill="#8f2036"/><circle cx="-6.6" cy="-1.8" r="5.7" fill="#8f2036"/><circle cx="-1.8" cy="-6.6" r="5.7" fill="#8f2036"/><circle cx="4.8" cy="-4.8" r="5.7" fill="#8f2036"/><circle r="6.1" fill="#6d1331"/><circle r="3.3" fill="#8f2036" opacity=".85"/><circle r="1.5" fill="#f0cf8f"/></g><g transform="translate(78.0 20.0)"><circle cx="6.0" cy="1.6" r="5.2" fill="#f3e3cf"/><circle cx="1.6" cy="6.0" r="5.2" fill="#f3e3cf"/><circle cx="-4.4" cy="4.4" r="5.2" fill="#f3e3cf"/><circle cx="-6.0" cy="-1.6" r="5.2" fill="#f3e3cf"/><circle cx="-1.6" cy="-6.0" r="5.2" fill="#f3e3cf"/><circle cx="4.4" cy="-4.4" r="5.2" fill="#f3e3cf"/><circle r="5.5" fill="#e2c9ab"/><circle r="3.0" fill="#f3e3cf" opacity=".85"/><circle r="1.4" fill="#c9692f"/></g></symbol><symbol id="emblem" viewBox="0 0 100 120">
<g fill="none" stroke="#b68a4a" stroke-linecap="round" stroke-linejoin="round">
<path stroke-width="2.4" d="M50 4C66 27 90 47 90 77c0 23-18 39-40 39S10 100 10 77C10 47 34 27 50 4Z"/>
<path stroke-width="1.2" d="M50 18C62 36 79 52 79 77c0 17-13 29-29 29S21 94 21 77C21 52 38 36 50 18Z"/>
<path stroke-width="1.6" d="M50 104C38 99 31 90 33 80c1-6 8-8 10-3 1 4-3 6-5 4"/>
<path stroke-width="1.6" d="M50 104c12-5 19-14 17-24-1-6-8-8-10-3-1 4 3 6 5 4"/>
<path stroke-width="1.4" d="M50 44c-6 7-6 14 0 20 6-6 6-13 0-20Z"/>
</g>
<circle cx="50" cy="72" r="2.6" fill="#b68a4a"/><circle cx="50" cy="94" r="1.6" fill="#b68a4a"/>
<circle cx="40" cy="62" r="1.4" fill="#b68a4a"/><circle cx="60" cy="62" r="1.4" fill="#b68a4a"/>
</symbol><symbol id="divider" viewBox="0 0 160 20">
<path d="M6 10h56M98 10h56" stroke="#b68a4a" stroke-width="1" stroke-linecap="round" fill="none"/>
<g transform="translate(80 10)"><path d="M0-8 8 0 0 8-8 0Z" fill="none" stroke="#b68a4a" stroke-width="1.4"/><circle r="2.4" fill="#6d1331"/></g>
</symbol></defs></svg>

{{-- ================= SAMPUL ================= --}}
<section class="cover" id="cover" aria-label="Sampul undangan">
    <div class="cover-bg" @if ($coverPhoto) style="background-image:url('{{ $coverPhoto }}')" @endif></div>
    <div class="cover-shade"></div>
    <div class="cover-inner">
        <div class="cover-top">
            <h1 class="cover-names">{{ $couple[0]['nick'] }} <span>&amp;</span> {{ $couple[1]['nick'] }}</h1>
            <p class="cover-date">{{ $first['date_label'] }}</p>
        </div>
        @if (! $coverPhoto)
            <svg class="cover-emblem" viewBox="0 0 100 120" aria-hidden="true"><use href="#emblem"/></svg>
        @endif
        <div class="cover-bottom">
            <div class="cover-guest">
                <small>Kepada Yth.</small>
                <strong>{{ $guest }}</strong>
            </div>
            <button type="button" class="btn" id="openBtn">Buka Undangan</button>
            <p class="cover-sorry">Mohon maaf apabila terdapat kesalahan dalam penulisan nama atau gelar.</p>
        </div>
    </div>
</section>

@if (! empty($inv['music_yt']))
    <div class="yt-wrap" id="yt" data-id="{{ $inv['music_yt']['id'] }}" data-start="{{ (int) $inv['music_yt']['start'] }}" aria-hidden="true"><div id="ytPlayer"></div></div>
@elseif (! empty($inv['music']))
    <audio id="bgm" src="{{ $inv['music'] }}" loop preload="none"></audio>
@endif
@if (! empty($inv['music_yt']) || ! empty($inv['music']))
    <button type="button" class="music" id="musicBtn" aria-label="Putar atau jeda musik" hidden>
        <svg viewBox="0 0 24 24" aria-hidden="true">{!! $icons['music'] !!}</svg>
    </button>
@endif
<button type="button" class="fab" id="scrollBtn" aria-label="Gulir otomatis" hidden>
    <svg viewBox="0 0 24 24" aria-hidden="true">{!! $icons['down'] !!}</svg>
</button>

<div class="page" id="page">

    {{-- ================= PEMBUKA ================= --}}
    <section class="intro" id="home">
        <svg class="garland g-top" viewBox="0 0 480 130" aria-hidden="true"><use href="#garland"/></svg>
        <div class="frame arch reveal">
            <p class="script">The Wedding of</p>
            <h2 class="names">{{ $couple[0]['nick'] }}<i>&amp;</i>{{ $couple[1]['nick'] }}</h2>
            <p class="date-line">{{ $introDate }}</p>
        </div>
        <svg class="garland g-bottom" viewBox="0 0 480 130" aria-hidden="true"><use href="#garland"/></svg>
    </section>

    {{-- ================= KALIMAT PEMBUKA ================= --}}
    <section class="quote" id="pembuka">
        <svg class="emblem reveal" viewBox="0 0 100 120" aria-hidden="true"><use href="#emblem"/></svg>
        <h2 class="initials reveal">{{ $initials }}</h2>
        <p class="opening reveal">{{ $inv['opening'] }}</p>
        @if (! empty($inv['verse']))
            <blockquote class="verse reveal">
                &ldquo;{{ $inv['verse']['text'] }}&rdquo;
                @if (! empty($inv['verse']['source']))
                    <cite>{{ $inv['verse']['source'] }}</cite>
                @endif
            </blockquote>
        @endif
    </section>

    {{-- ================= MEMPELAI ================= --}}
    <section class="couple" id="mempelai">
        <div class="frame arch2 reveal">
            <h2 class="h-caps">Bride<br>&amp; Groom</h2>
            <p class="lead">Dengan penuh rasa syukur, kami memperkenalkan kedua mempelai:</p>

            @foreach ($couple as $i => $p)
                <article class="person">
                    <div class="arch-photo">
                        @if (! empty($p['photo']))
                            <img src="{{ $p['photo'] }}" alt="{{ $p['full_name'] }}" loading="lazy">
                        @else
                            <div class="ph"><span class="initial">{{ mb_strtoupper(mb_substr($p['nick'], 0, 1)) }}</span></div>
                        @endif
                    </div>
                    <h3 class="p-nick">{{ $p['nick'] }}</h3>
                    <p class="p-name">{{ $p['full_name'] }}</p>
                    <p class="p-parents">{{ $p['parents'] }}</p>
                    @if (! empty($p['instagram']))
                        <a class="ig" href="https://instagram.com/{{ $p['instagram'] }}" rel="noopener" target="_blank">@@{{ $p['instagram'] }}</a>
                    @endif
                </article>
                @if ($i === 0)
                    <p class="amp" aria-hidden="true">&amp;</p>
                @endif
            @endforeach
        </div>
    </section>

    {{-- ================= SAVE THE DATE ================= --}}
    <section class="date-sec" id="acara">
        <svg class="garland g-top" viewBox="0 0 480 130" aria-hidden="true"><use href="#garland"/></svg>
        <h2 class="h-caps reveal">Save<br>The Date</h2>

        <div class="count reveal" id="count" data-target="{{ $inv['countdown'] }}">
            <div><b data-unit="d">00</b><span>Hari</span></div>
            <div><b data-unit="h">00</b><span>Jam</span></div>
            <div><b data-unit="m">00</b><span>Menit</span></div>
            <div><b data-unit="s">00</b><span>Detik</span></div>
        </div>
        <p class="count-done" id="countDone" hidden>Hari bahagia telah tiba.</p>

        <p class="lead reveal">Dengan memohon rahmat dan ridho Tuhan Yang Maha Esa, kami mengundang Bapak/Ibu/Saudara/i untuk menghadiri acara pernikahan kami pada:</p>
        <p class="center reveal">
            <a class="btn btn-sm" href="{{ $calendarUrl($first) }}" target="_blank" rel="noopener">
                <svg viewBox="0 0 24 24" aria-hidden="true">{!! $icons['cal'] !!}</svg>Simpan ke Kalender
            </a>
        </p>

        <div class="frame soft panel reveal">
            @foreach ($events as $ei => $e)
                <article class="event">
                    <h3 class="h-caps small">{{ $e['name'] }}</h3>
                    <p class="ev-date">{{ $e['date_label'] }}</p>
                    <p class="ev-time">{{ $e['time_label'] }}</p>
                    <svg class="pin" viewBox="0 0 24 24" aria-hidden="true">{!! $icons['pin'] !!}</svg>
                    <p class="ev-place">{{ $e['place'] }}</p>
                    <p class="ev-addr">{{ $e['address'] }}</p>
                    <a class="btn btn-sm" href="{{ $mapsLink($e) }}" target="_blank" rel="noopener">Google Maps</a>
                </article>
                @if ($ei < count($events) - 1)
                    <hr class="rule">
                @endif
            @endforeach
        </div>

        <div class="map reveal">
            <iframe title="Peta lokasi acara" src="{{ $mapsEmbed($first) }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
        </div>
    </section>

    {{-- ================= KISAH ================= --}}
    @if (! empty($inv['story']))
    <section class="story" id="kisah">
        <div class="frame arch2 reveal">
            <svg class="emblem small" viewBox="0 0 100 120" aria-hidden="true"><use href="#emblem"/></svg>
            <p class="kicker">Our Love Story</p>
            <h2 class="h-caps small">{{ $couple[0]['nick'] }} &amp; {{ $couple[1]['nick'] }}</h2>
            <ol class="timeline">
                @foreach ($inv['story'] as $s)
                    <li>
                        <h3>{{ $s['title'] }}</h3>
                        <span class="when">{{ $s['when'] }}</span>
                        <p>{{ $s['text'] }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>
    @endif

    {{-- ================= GALERI ================= --}}
    <section class="gallery-sec" id="galeri">
        <h2 class="h-caps reveal">Our<br>Gallery</h2>
        @php $wideFirst = count($inv['gallery']) % 2 === 1; @endphp
        <div class="gallery">
            @foreach ($inv['gallery'] as $gi => $g)
                @if (! empty($g['src']))
                    <figure class="reveal {{ ($gi === 0 && $wideFirst) ? 'wide' : '' }}" data-full="{{ $g['src'] }}" tabindex="0" role="button" aria-label="Perbesar {{ $g['alt'] }}">
                        <img src="{{ $g['src'] }}" alt="{{ $g['alt'] }}" loading="lazy">
                    </figure>
                @else
                    <figure class="reveal {{ ($gi === 0 && $wideFirst) ? 'wide' : '' }}"><div class="ph"><svg viewBox="0 0 24 24" aria-hidden="true">{!! $icons['image'] !!}</svg></div></figure>
                @endif
            @endforeach
        </div>
    </section>

    {{-- ================= KADO ================= --}}
    @if (! empty($inv['gifts']) || ! empty($inv['gift_address']))
    <section class="gift-sec" id="kado">
        <h2 class="h-caps reveal">Wedding<br>Gift</h2>
        <p class="lead reveal">Kehadiran dan doa restu Anda adalah hadiah terbaik. Namun bila ingin memberi tanda kasih, Anda dapat menggunakan salah satu cara berikut.</p>

        @foreach ($inv['gifts'] as $g)
            <article class="bank reveal">
                <p class="bank-name">{{ $g['bank'] }}</p>
                <span class="chip" aria-hidden="true"></span>
                <p class="bank-number">{{ $g['number'] }}</p>
                <p class="bank-holder">{{ $g['holder'] }}</p>
                <button type="button" class="btn btn-sm" data-copy="{{ $g['number'] }}">
                    <svg viewBox="0 0 24 24" aria-hidden="true">{!! $icons['copy'] !!}</svg>Salin Nomor
                </button>
            </article>
        @endforeach

        @if (! empty($inv['gift_address']))
            <article class="bank addr reveal">
                <svg class="gift-ico" viewBox="0 0 24 24" aria-hidden="true">{!! $icons['gift'] !!}</svg>
                <p class="bank-name">Kirim Kado</p>
                <p class="bank-addr">{{ $inv['gift_address'] }}</p>
                <button type="button" class="btn btn-sm" data-copy="{{ $inv['gift_address'] }}">
                    <svg viewBox="0 0 24 24" aria-hidden="true">{!! $icons['copy'] !!}</svg>Salin Alamat
                </button>
            </article>
        @endif
    </section>
    @endif

    {{-- ================= RSVP ================= --}}
    <section class="rsvp-sec" id="rsvp">
        <svg class="corner l" viewBox="0 0 170 190" aria-hidden="true"><use href="#corner"/></svg>
        <svg class="corner r" viewBox="0 0 170 190" aria-hidden="true"><use href="#corner"/></svg>
        <svg class="emblem reveal" viewBox="0 0 100 120" aria-hidden="true"><use href="#emblem"/></svg>
        <h2 class="h-caps reveal">RSVP<br>&amp; Wishes</h2>
        <p class="lead reveal">Kami mempersilakan Bapak/Ibu/Saudara/i menyampaikan ucapan, doa, dan konfirmasi kehadiran sebelum {{ $inv['rsvp_deadline'] }}.</p>

        <form class="rsvp reveal" id="rsvpForm" method="POST"
              action="{{ $inv['rsvp_url'] ?? '#' }}" @if (empty($inv['rsvp_url'])) data-demo="1" @endif novalidate>
            @if (! empty($inv['rsvp_url']))
                @csrf
            @endif
            <label for="rsvpName">Nama</label>
            <input id="rsvpName" name="name" type="text" maxlength="100" value="{{ $guest }}" required autocomplete="name">

            <fieldset>
                <legend>Konfirmasi kehadiran</legend>
                <label class="opt"><input type="radio" name="attendance" value="hadir" checked> Hadir</label>
                <label class="opt"><input type="radio" name="attendance" value="tidak"> Tidak hadir</label>
            </fieldset>

            <label for="rsvpGuests">Jumlah tamu</label>
            <select id="rsvpGuests" name="guests">
                <option value="1">1 orang</option>
                <option value="2">2 orang</option>
                <option value="3">3 orang</option>
                <option value="4">4 orang</option>
                <option value="5">5 orang</option>
            </select>

            <label for="rsvpMsg">Ucapan dan doa</label>
            <textarea id="rsvpMsg" name="message" rows="4" maxlength="500" placeholder="Tulis ucapan untuk kedua mempelai"></textarea>

            {{-- Kolom jebakan untuk bot: manusia tidak melihatnya, jadi harus tetap kosong --}}
            <input class="hp" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">

            <button class="btn" type="submit">Kirim</button>
            <p class="form-note" id="rsvpNote" role="status" hidden></p>
        </form>

        <div class="wishes" id="wishes">
            <h3>Ucapan dari Tamu</h3>
            @foreach ($inv['wishes'] as $w)
                <article class="wish">
                    <strong>{{ $w['name'] }}</strong>
                    <span>{{ $w['time'] }}</span>
                    <p>{{ $w['message'] }}</p>
                </article>
            @endforeach
        </div>
    </section>

    {{-- ================= PENUTUP ================= --}}
    <section class="closing" id="penutup">
        <svg class="garland g-top" viewBox="0 0 480 130" aria-hidden="true"><use href="#garland"/></svg>
        <svg class="emblem reveal" viewBox="0 0 100 120" aria-hidden="true"><use href="#emblem"/></svg>
        <p class="closing-text reveal">{{ $inv['closing'] }}</p>
        <p class="kicker reveal">Kami yang berbahagia,</p>
        <p class="script closing-names reveal">{{ $couple[0]['nick'] }} &amp; {{ $couple[1]['nick'] }}</p>
        <footer class="foot">
            <p>Dibuat dengan <a href="{{ url('/') }}">{{ $inv['brand'] }}</a></p>
        </footer>
    </section>
</div>

<div class="toast" id="toast" role="status" aria-live="polite" hidden></div>

<div class="lightbox" id="lightbox" hidden>
    <button type="button" class="lightbox-close" aria-label="Tutup">&times;</button>
    <img alt="" src="">
</div>

<script src="{{ asset('templates/invitation.js') }}?v={{ filemtime(public_path('templates/invitation.js')) }}" defer></script>
</body>
</html>
