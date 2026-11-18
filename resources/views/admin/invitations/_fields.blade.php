@php
    /*
     * Isi form undangan yang dipakai bersama oleh dashboard admin dan halaman "Coba buat undangan".
     * Variabel: $invitation, $templates, $builder (true = halaman publik: template terkunci,
     * alamat dibuat otomatis, tanpa unggah MP3/video).
     */
    $builder = $builder ?? false;
    $d = ($invitation->data ?? []) + [
        'names_short' => $invitation->names_short,
        'code'        => $invitation->code,
        'template_id' => $invitation->template_id,
    ];
    $v = fn ($k) => old($k, data_get($d, $k, ''));
    $selTemplate = (int) $v('template_id');
@endphp

<div class="fstep" data-step="1" data-label="Umum">
    <h2 class="sub">Informasi umum</h2>
    <div class="field">
        <label for="template_id">{{ $builder ? 'Tema visual (template)' : 'Template' }}</label>
        <select id="template_id" name="template_id" required>
            <option value="">Pilih template</option>
            @foreach ($templates as $t)
                <option value="{{ $t->id }}" {{ $selTemplate === $t->id ? 'selected' : '' }}>{{ $t->name }}</option>
            @endforeach
        </select>
        @unless ($builder)
            <small>Hanya template yang punya Alamat demo.</small>
        @else
            <small>Ganti tema kapan saja, pratinjau di sebelah kanan ikut berubah.</small>
        @endunless
    </div>
    @unless ($builder)
    <div class="field">
        <label for="code">Alamat undangan</label>
        <input id="code" type="text" name="code" value="{{ $v('code') }}" maxlength="60" placeholder="contoh: andi-sinta" required>
        <small>Huruf kecil, angka, strip. Hasilnya: {{ url('/u') }}/andi-sinta</small>
    </div>
    @endunless
    <div class="field">
        <label for="names_short">Nama singkat</label>
        <input id="names_short" type="text" name="names_short" value="{{ $v('names_short') }}" maxlength="80" placeholder="contoh: Andi & Sinta" required>
    </div>
    <div class="field">
        <label for="opening">Kalimat pembuka</label>
        <textarea id="opening" name="opening" rows="3" maxlength="600" required>{{ $v('opening') }}</textarea>
    </div>
    <div class="field">
        <label for="verse_text">Kutipan / ayat (boleh kosong)</label>
        <textarea id="verse_text" name="verse_text" rows="2" maxlength="400">{{ $v('verse.text') }}</textarea>
    </div>
    <div class="field">
        <label for="verse_source">Sumber kutipan (boleh kosong)</label>
        <input id="verse_source" type="text" name="verse_source" value="{{ $v('verse.source') }}" maxlength="100">
    </div>
</div>

<div class="fstep" data-step="2" data-label="Mempelai">
    @foreach ([0 => 'Mempelai Pria', 1 => 'Mempelai Wanita'] as $i => $judul)
        <h2 class="sub">{{ $judul }}</h2>
        <div class="field">
            <label>Nama lengkap</label>
            <input type="text" name="couple[{{ $i }}][full_name]" value="{{ $v("couple.$i.full_name") }}" maxlength="100" required>
        </div>
        <div class="grid2">
            <div class="field">
                <label>Nama panggilan</label>
                <input type="text" name="couple[{{ $i }}][nick]" value="{{ $v("couple.$i.nick") }}" maxlength="40" required>
            </div>
            <div class="field">
                <label>Instagram (nama atau tautan)</label>
                <input type="text" name="couple[{{ $i }}][instagram]" value="{{ $v("couple.$i.instagram") }}" maxlength="120" placeholder="raka.contoh atau https://instagram.com/raka.contoh">
            </div>
        </div>
        <div class="field">
            <label>Orang tua</label>
            <input type="text" name="couple[{{ $i }}][parents]" value="{{ $v("couple.$i.parents") }}" maxlength="200" placeholder="Putra pertama dari Bapak ... & Ibu ...">
        </div>
    @endforeach
</div>

<div class="fstep" data-step="3" data-label="Acara">
    @foreach ([0 => 'Acara 1 (wajib)', 1 => 'Acara 2 (boleh kosong)'] as $i => $judul)
        <h2 class="sub">{{ $judul }}</h2>
        <div class="field">
            <label>Nama acara</label>
            <input type="text" name="events[{{ $i }}][name]" value="{{ $v("events.$i.name") }}" maxlength="60" placeholder="{{ $i === 0 ? 'Akad Nikah' : 'Resepsi' }}" {{ $i === 0 ? 'required' : '' }}>
        </div>
        <div class="grid2">
            <div class="field">
                <label>Mulai</label>
                <input type="datetime-local" name="events[{{ $i }}][start]" value="{{ $v("events.$i.start") }}" {{ $i === 0 ? 'required' : '' }}>
            </div>
            <div class="field">
                <label>Selesai</label>
                <input type="datetime-local" name="events[{{ $i }}][end]" value="{{ $v("events.$i.end") }}">
            </div>
        </div>
        <div class="field">
            <label>Nama tempat</label>
            <input type="text" name="events[{{ $i }}][place]" value="{{ $v("events.$i.place") }}" maxlength="100" {{ $i === 0 ? 'required' : '' }}>
        </div>
        <div class="field">
            <label>Alamat</label>
            <input type="text" name="events[{{ $i }}][address]" value="{{ $v("events.$i.address") }}" maxlength="200" {{ $i === 0 ? 'required' : '' }}>
        </div>
        <div class="field">
            <label>Lokasi untuk peta (boleh kosong)</label>
            <input type="text" name="events[{{ $i }}][maps_query]" value="{{ $v("events.$i.maps_query") }}" maxlength="150" placeholder="Kalau kosong, dipakai nama tempat + alamat">
        </div>
    @endforeach
</div>

<div class="fstep" data-step="4" data-label="Hadiah">
<h2 class="sub">Kado digital (boleh kosong)</h2>
<p class="muted" style="margin-bottom:12px">Isi nama bank/dompet digital, nomor, dan nama pemilik sekaligus. Baris yang tidak lengkap tidak diterima.</p>
@foreach (range(0, 2) as $i)
    <div class="card-sec">
        <div class="grid2">
            <div class="field">
                <label>Bank / dompet digital</label>
                <input type="text" name="gifts[{{ $i }}][bank]" value="{{ $v("gifts.$i.bank") }}" maxlength="40" placeholder="BCA">
            </div>
            <div class="field">
                <label>Nomor</label>
                <input type="text" name="gifts[{{ $i }}][number]" value="{{ $v("gifts.$i.number") }}" maxlength="40" placeholder="1234567890">
            </div>
        </div>
        <div class="field">
            <label>Atas nama</label>
            <input type="text" name="gifts[{{ $i }}][holder]" value="{{ $v("gifts.$i.holder") }}" maxlength="80">
        </div>
    </div>
@endforeach

    <div class="field">
        <label for="gift_address">Alamat kirim kado (boleh kosong)</label>
        <input id="gift_address" type="text" name="gift_address" value="{{ $v('gift_address') }}" maxlength="200">
    </div>
</div>

<div class="fstep" data-step="5" data-label="Cerita">
<h2 class="sub">Kisah cinta (boleh kosong)</h2>
@foreach (range(0, 3) as $i)
    <div class="card-sec">
        <div class="grid2">
            <div class="field">
                <label>Tahun / waktu</label>
                <input type="text" name="story[{{ $i }}][when]" value="{{ $v("story.$i.when") }}" maxlength="20" placeholder="2019">
            </div>
            <div class="field">
                <label>Judul</label>
                <input type="text" name="story[{{ $i }}][title]" value="{{ $v("story.$i.title") }}" maxlength="60" placeholder="Pertemuan Pertama">
            </div>
        </div>
        <div class="field">
            <label>Cerita</label>
            <textarea name="story[{{ $i }}][text]" rows="2" maxlength="400">{{ $v("story.$i.text") }}</textarea>
        </div>
    </div>
@endforeach
</div>

<div class="fstep" data-step="6" data-label="Galeri">
<h2 class="sub">Foto</h2>
<p class="muted" style="margin-bottom:14px">JPG, PNG, atau WEBP, maksimal 4 MB per foto. Foto dikecilkan otomatis dan data lokasinya dihapus.</p>

@foreach ([0 => 'Foto mempelai pria', 1 => 'Foto mempelai wanita'] as $i => $label)
    @php $cur = data_get($invitation->data, "couple.$i.photo"); @endphp
    <div class="field">
        <label>{{ $label }}</label>
        @if ($cur)
            <div class="thumb-row">
                <img class="thumb" src="{{ asset($cur) }}" alt="">
                <label class="check"><input type="checkbox" name="remove_photo[]" value="{{ $i }}"> Hapus foto ini</label>
            </div>
        @endif
        <input type="file" name="photo[{{ $i }}]" accept="image/jpeg,image/png,image/webp">
    </div>
@endforeach

<div class="field">
    <label>Galeri (maksimal 8 foto)</label>
    @php $gal = data_get($invitation->data, 'gallery', []); @endphp
    @if (count($gal))
        <div class="thumbs">
            @foreach ($gal as $gi => $g)
                <label class="thumb-box">
                    <img class="thumb" src="{{ asset($g['path']) }}" alt="">
                    <span><input type="checkbox" name="remove_gallery[]" value="{{ $gi }}"> Hapus</span>
                </label>
            @endforeach
        </div>
    @endif
    <input type="file" name="gallery[]" accept="image/jpeg,image/png,image/webp" multiple>
    <small>Boleh pilih beberapa foto sekaligus. Foto baru ditambahkan setelah foto yang sudah ada.</small>
</div>

<h2 class="sub">Musik latar (boleh kosong)</h2>
@php
    $yt      = data_get($invitation->data, 'music_yt');
    $ytSec   = (int) data_get($yt, 'start', 0);
    $ytStart = $ytSec > 0 ? sprintf('%d:%02d', intdiv($ytSec, 60), $ytSec % 60) : '';
    $lagu    = data_get($invitation->data, 'music');
@endphp

<div class="field">
    <label for="music_youtube">Tautan YouTube</label>
    <input id="music_youtube" type="text" name="music_youtube" value="{{ old('music_youtube', data_get($yt, 'url', '')) }}" maxlength="200" placeholder="https://www.youtube.com/watch?v=...">
</div>
<div class="field">
    <label for="music_start">Mulai dari menit (menit:detik)</label>
    <input id="music_start" type="text" name="music_start" value="{{ old('music_start', $ytStart) }}" maxlength="8" placeholder="contoh: 1:30" style="max-width:160px">
    <small>Kosongkan untuk mulai dari awal. Lagu akan diulang dari menit ini.</small>
</div>

@unless ($builder)
<div class="field">
    <label>Atau unggah MP3 (dipakai jika tautan YouTube kosong)</label>
    @if ($lagu)
        <audio controls preload="none" src="{{ asset($lagu) }}" style="width:100%;margin-bottom:8px"></audio>
        <label class="check"><input type="checkbox" name="remove_music" value="1"> Hapus musik MP3 ini</label>
    @endif
    <input type="file" name="music" accept="audio/mpeg,.mp3">
    <small>Format MP3, maksimal 8 MB.</small>
</div>
@endunless
@unless ($builder)
<h2 class="sub">Video latar (khusus template Hening, boleh kosong)</h2>
@php $vid = data_get($invitation->data, 'video'); @endphp
<div class="field">
    <label>Video latar</label>
    @if ($vid)
        <video controls muted preload="none" src="{{ asset($vid) }}" style="width:100%;max-width:320px;border-radius:10px;margin-bottom:8px"></video>
        <label class="check"><input type="checkbox" name="remove_video" value="1"> Hapus video ini</label>
    @endif
    <input type="file" name="video" accept="video/mp4,video/webm,.mp4,.webm">
    <small>Format MP4 atau WebM, maksimal 20 MB, sebaiknya 10 sampai 20 detik tanpa suara. Jika diisi, video menggantikan foto latar.</small>
</div>
@endunless
</div>

<div class="fstep" data-step="7" data-label="Selesai">
    <h2 class="sub">Konfirmasi dan penutup</h2>
    <div class="field">
        <label for="rsvp_deadline">Batas konfirmasi kehadiran (boleh kosong)</label>
        <input id="rsvp_deadline" type="text" name="rsvp_deadline" value="{{ $v('rsvp_deadline') }}" maxlength="40" placeholder="Kosong = 7 hari sebelum acara">
    </div>
    <div class="field">
        <label for="closing">Kalimat penutup</label>
        <textarea id="closing" name="closing" rows="3" maxlength="600" required>{{ $v('closing') }}</textarea>
    </div>
</div>