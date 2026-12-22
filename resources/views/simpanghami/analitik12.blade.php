<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Analitik pembelajaran · SIMPANGHAMI</title>
<link rel="stylesheet" href="{{ asset('simpanghami/analitik12.css') }}">
<link rel="stylesheet" href="{{ asset('simpanghami/admin-studio.css') }}">
<link rel="stylesheet" href="{{ asset('simpanghami/nav-interaktif.css') }}">
<script defer src="{{ asset('simpanghami/nav-interaktif.js') }}?v=motion1"></script>
<link rel="stylesheet" href="{{ asset('simpanghami/motion.css') }}">
<script defer src="{{ asset('simpanghami/motion.js') }}"></script>
</head>
<body id="atas" class="sh-admin-page">
@php
    $fmt = static fn ($v) => number_format((float) $v, 1, ',', '.');
    $periods = [7 => '7 hari', 30 => '30 hari', 0 => 'Semua waktu'];
@endphp
@include('simpanghami.partials.navigation', ['shAdminPage' => true])
<main id="main-content" tabindex="-1">
<section class="hero">
    <small>RUANG ADMIN &nbsp; / &nbsp; {{ $now->format('d.m.Y · H:i') }} WIB</small>
    <h1>Analitik pembelajaran</h1>
    <p>{{ $active }} dari {{ $students }} mahasiswa menyelesaikan setidaknya satu simulasi dalam periode ini.</p>
    <nav aria-label="Rentang waktu">
        @foreach ($periods as $num => $label)
            <a href="{{ route('admin.analitik12', ['hari' => $num]) }}" @if($days === $num) aria-current="page" @endif>{{ $label }}</a>
        @endforeach
        <button type="button" onclick="window.print()">Cetak / PDF ↗</button>
    </nav>
</section>
<div class="metrics">
    <article>Mahasiswa terdaftar<strong>{{ $students }}</strong><p>Seluruh akun mahasiswa</p></article>
    <article>Peserta simulasi<strong>{{ $active }}</strong><p>{{ $students ? $fmt(100 * $active / $students).'%' : '—' }} dari seluruh mahasiswa</p></article>
    <article>Simulasi selesai<strong>{{ $missions->sum('attempts') }}</strong><p>Termasuk percobaan ulang</p></article>
</div>
<div class="split">
<section>
    <small>ASESMEN</small>
    <h2>Perubahan skor</h2>
    @if (!$paired)
        <p>Struktur tabel asesmen belum dikenali. Periksa panduan Tahap 12.</p>
    @elseif (!$paired->n)
        <p>Belum ditemukan pasangan pre-test dan post-test yang lengkap untuk periode ini.</p>
    @else
        @foreach (['Pre-test' => $paired->pre_score, 'Post-test' => $paired->post_score] as $name => $v)
            <label>{{ $name }} <b>{{ $fmt($v) }}/100</b>
            <progress max="100" value="{{ $v }}"></progress></label>
        @endforeach
        <p class="tip"><b>{{ $paired->delta > 0 ? '+' : '' }}{{ $fmt($paired->delta) }} poin</b> rata-rata. Skor {{ $paired->improved }} dari {{ $paired->n }} mahasiswa meningkat.</p>
        <p>Hanya pasangan lengkap, berdasarkan tanggal post-test. Perubahan ini belum membuktikan hubungan sebab akibat.</p>
    @endif
</section>
<section>
    <small>TANTANGAN 60 DETIK</small>
    <h2>Ketepatan keputusan</h2>
    @if (!$challenge)
        <p>Pasang migrasi Tahap 11 untuk mengaktifkan ringkasan tantangan.</p>
    @elseif (!$challenge->attempts)
        <p>Belum ada hasil yang disimpan peserta dalam periode ini.</p>
    @else
        <strong>{{ $fmt($challenge->average_score) }} / 6</strong>
        <p>Rata-rata jawaban tepat dari {{ $challenge->attempts }} percobaan tersimpan oleh {{ $challenge->participants }} mahasiswa.</p>
        <p class="tip"><b>{{ $challenge->errors }} dari {{ 3 * $challenge->attempts }}</b> keputusan awal keliru meski peserta merasa yakin.</p>
        <p>Setiap percobaan berisi tiga keputusan awal dan tiga pertanyaan lanjutan.</p>
    @endif
</section>
</div>
<section>
    <small>SIMULASI</small>
    <h2>Misi yang perlu ditinjau</h2>
    @if ($missions->isEmpty())
        <p>Belum ada simulasi selesai dalam periode ini.</p>
    @else
        <p>Urut dari rata-rata skor terendah. Perhatikan jumlah peserta dan percobaan ulang sebelum mengevaluasi kesulitan misi.</p>
        @foreach ($missions as $m)
        <details>
            <summary>{{ $m->title }} <b>{{ $m->average_score === null ? 'Belum dinilai' : $fmt($m->average_score).'/100' }}</b></summary>
            <p>{{ $m->participants }} peserta unik · {{ $m->attempts }} percobaan selesai · {{ $m->attempts - $m->participants }} percobaan tambahan dalam periode ini.</p>
        </details>
        @endforeach
    @endif
</section>
<footer>SIMPANGHAMI · {{ $periods[$days] }} · {{ $now->format('d/m/Y H:i') }} WIB</footer>
</main>
@include('simpanghami.partials.footer')
</body>
</html>
