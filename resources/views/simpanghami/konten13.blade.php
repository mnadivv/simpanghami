<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Studio konten · SIMPANGHAMI</title>
<link rel="stylesheet" href="{{ asset('simpanghami/konten13.css') }}">
<script defer src="{{ asset('simpanghami/konten13.js') }}"></script>
<link rel="stylesheet" href="{{ asset('simpanghami/admin-studio.css') }}">
<link rel="stylesheet" href="{{ asset('simpanghami/nav-interaktif.css') }}">
<script defer src="{{ asset('simpanghami/nav-interaktif.js') }}?v=motion1"></script>
<link rel="stylesheet" href="{{ asset('simpanghami/motion.css') }}">
<script defer src="{{ asset('simpanghami/motion.js') }}"></script>
</head>
<body id="atas" class="sh-admin-page">
@php
    $names = ['title'=>'Judul','description'=>'Deskripsi','summary'=>'Ringkasan','narrative'=>'Narasi','story'=>'Cerita','content'=>'Isi','scenario_text'=>'Teks skenario','body'=>'Isi','prompt'=>'Pertanyaan','situation'=>'Situasi','context'=>'Konteks','text'=>'Teks','label'=>'Label','choice_text'=>'Teks pilihan','feedback'=>'Umpan balik','consequence'=>'Konsekuensi','explanation'=>'Pembahasan','evidence_text'=>'Teks bukti','question_text'=>'Teks soal','question'=>'Pertanyaan','rationale'=>'Alasan','option_text'=>'Teks opsi','mission_id'=>'Misi','scenario_id'=>'Skenario','question_id'=>'Soal','competency_id'=>'Kompetensi','phase'=>'Tahap','type'=>'Jenis','difficulty'=>'Kesulitan','is_active'=>'Aktif'];
@endphp
@include('simpanghami.partials.navigation', ['shAdminPage' => true])
<main id="main-content" tabindex="-1">
@if (!$ready)
<p class="warn">Mode baca. Jalankan migrasi Tahap 13 untuk mengaktifkan penyimpanan.</p>
@endif
@if (!isset($item))
<section class="hero">
<small>RUANG ADMIN &nbsp; / &nbsp; MATERI LATIHAN</small>
<h1>Studio konten</h1>
<p>Perbaiki teks latihan dan tinjau setiap revisi. Alur cerita dan penilaian tetap terkunci.</p>
</section>
<nav class="tabs" aria-label="Jenis materi">
@foreach ($types as $code => $type)
<a href="{{ route('konten13.index',['jenis'=>$code]) }}" @if ($kind === $code) aria-current="page" @endif>{{ $type[1] }}</a>
@endforeach
</nav>
<section>
<form class="search" action="{{ route('konten13.index') }}" method="get">
<input name="jenis" type="hidden" value="{{ $kind }}">
<input name="q" type="search" maxlength="100" aria-label="Cari teks atau ID" placeholder="Cari teks atau ID…" value="{{ $query }}">
<button>Cari</button>
@if ($query !== '')
<a href="{{ route('konten13.index',['jenis'=>$kind]) }}">Reset</a>
@endif
</form>
@if (!$rows)
<p>Kolom teks belum dikenali pada tabel {{ $meta['table'] }}. Periksa struktur tabel sebelum menyunting.</p>
@else
@forelse ($rows as $row)
<a class="entry" href="{{ route('konten13.edit',[$kind,$row->id]) }}">
<span><small>{{ $meta['label'] }} #{{ $row->id }}
@foreach ($meta['context'] as $key)
@if ($row->$key !== null)
 · {{ $names[$key] }} {{ $row->$key }}
@endif
@endforeach
</small>
<b>{{ \Illuminate\Support\Str::limit(collect($meta['limits'])->keys()->map(fn($key) => $row->$key)->filter()->implode(' · '), 155) ?: 'Teks kosong' }}</b></span>
<span aria-hidden="true">↗</span>
</a>
@empty
<p>Tidak ada materi yang ditemukan.</p>
@endforelse
<nav>
@if ($rows->previousPageUrl())
<a href="{{ $rows->previousPageUrl() }}">← Sebelumnya</a>
@endif
@if ($rows->nextPageUrl())
<a href="{{ $rows->nextPageUrl() }}">Selanjutnya →</a>
@endif
</nav>
@endif
</section>
@else
<a href="{{ route('konten13.index',['jenis'=>$kind]) }}">← Daftar {{ $meta['label'] }}</a>
<h1>{{ $meta['label'] }} #{{ $item->id }}</h1>
@foreach ($meta['context'] as $key)
@if ($item->$key !== null)
<small>{{ $names[$key] }} {{ $item->$key }} &nbsp; </small>
@endif
@endforeach
@if (session('konten13'))
<p class="warn" role="status">{{ session('konten13') }}</p>
@endif
@if ($errors->any())
<div class="warn" role="alert">
@foreach ($errors->all() as $error)
<p>{{ $error }}</p>
@endforeach
</div>
@endif
<p class="warn">Perubahan langsung terlihat setelah disimpan dan bisa memengaruhi teks di riwayat lama. Pertahankan makna jawaban dan hindari penyuntingan saat tes berlangsung.</p>
<div class="grid">
<section>
<h2>Sunting teks</h2>
<form method="post" action="{{ route('konten13.save',[$kind,$item->id]) }}">
@csrf
<input type="hidden" name="version" value="{{ old('version',$version) }}">
@foreach ($values as $key => $value)
<label for="f-{{ $key }}">{{ $names[$key] }} <small>· {{ $key }}</small></label>
<textarea id="f-{{ $key }}" name="fields[{{ $key }}]" maxlength="{{ $meta['limits'][$key] }}" rows="{{ $key === 'title' ? 2 : 4 }}" data-preview="{{ $key }}" @disabled(!$ready)>{{ old('fields.'.$key,$value) }}</textarea>
@endforeach
@if ($ready)
<label><input type="checkbox" name="confirm" value="1" required> Saya sudah meninjau perubahan.</label>
<button>Simpan revisi</button>
@endif
</form>
</section>
<section class="preview">
<small>PRATINJAU TEKS</small>
@foreach ($values as $key => $value)
<h3>{{ $names[$key] }}</h3>
<p id="out-{{ $key }}">{{ $value }}</p>
@endforeach
<noscript>Aktifkan JavaScript untuk memperbarui pratinjau saat mengetik.</noscript>
</section>
</div>
<section>
<h2>Riwayat revisi</h2>
<p>Lima revisi terbaru. Buka satu revisi untuk melihat teks sebelum dan sesudah perubahan.</p>
@forelse ($revisions as $rev)
<details>
<summary>#{{ $rev->id }} · {{ \Illuminate\Support\Carbon::parse($rev->created_at)->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB · Admin #{{ $rev->editor_id }}</summary>
@php
    $prior = json_decode($rev->before_json, true);
    $later = json_decode($rev->after_json, true);
@endphp
@foreach ($prior as $key => $text)
<h3>{{ $names[$key] ?? $key }}</h3>
<p class="copy">Sebelum · {{ $text }}</p>
@if ($text !== ($later[$key] ?? null))
<p class="copy">Sesudah · {{ $later[$key] ?? '' }}</p>
@endif
@endforeach
<form action="{{ route('konten13.restore',[$kind,$item->id,$rev->id]) }}" method="post">
@csrf
<input type="hidden" name="version" value="{{ $version }}">
<label><input type="checkbox" name="confirm" value="1" required> Kembalikan semua teks ke keadaan sebelum revisi #{{ $rev->id }}.</label>
<button>Pulihkan versi ini</button>
</form>
</details>
@empty
<p>Belum ada revisi yang tersimpan.</p>
@endforelse
</section>
@endif
</main>
@include('simpanghami.partials.footer')
</body>
</html>
