@extends('simpanghami.frame')
@section('title', 'Pahami sebelum memilih')
@section('pageclass', 'landing-page')
@section('content')
<div class="wrap hero">
<div>
<span class="badge"><i></i> Simulasi literasi digital</span>
<h1>Pahami <br>sebelum<br><em>memilih.<svg viewBox="0 0 330 23" aria-hidden="true"><path d="M4 18 Q135 -5 322 10 Q324 11 310 13 Q152 9 8 22Z" fill="#abd94b"/></svg></em></h1>
<p>Pesan beasiswa, tawaran magang, hingga pengumuman kampus. Latih caramu membaca situasi sebelum mengambil keputusan.</p>
<div class="actions"><a href="#misi" class="pill large" data-tour="hero-cta">Coba simulasi <span aria-hidden="true">↓</span></a><a href="{{ auth()->check() ? route('dashboard') : route('register') }}" class="learn">{{ auth()->check() ? 'Masuk ke dasbor' : 'Mulai belajar' }} ↗</a></div>
<div class="hero-proof"><span>✓ Kasus kehidupan kampus</span><span>✓ Belajar sesuai ritmemu</span></div>
</div>
<div class="figure"><img src="{{ asset('simpanghami/hero.svg') }}" alt="" width="620" height="540"><span>Coba simulasi di bawah</span></div>
</div>
<section id="misi" class="wrap block">
<div class="sectionhead"><div><small>Simulasi mini</small><h2>Pilih tantanganmu.</h2></div><p>Tanpa login • Simulasi mini tidak disimpan</p></div>
<div class="cards cards-4">
<button class="card lavender" data-play="mix" data-tour="story-card">
<img src="{{ asset('simpanghami/card-cerita.svg') }}" alt="" width="480" height="236">
<div><small>01 &nbsp; SIMULASI CERITA</small><h3>Pilih Keputusanmu</h3><p>Baca situasinya, pilih langkahmu, dan lihat bagaimana keputusanmu mengubah alur cerita.</p><b>Mulai simulasi ↗</b></div></button>
<button class="card card-game" type="button" data-detective-game data-tour="detective-card">
<img src="{{ asset('simpanghami/case-detektif.svg') }}" alt="" width="1176" height="864">
<div><small>02 &nbsp; GAME DETEKTIF · 7 KASUS</small><h3>Coba Jadi Detektif</h3><p>Periksa pesan, cari bukti, pakai alat, dan tanyakan ke kontak. Lalu putuskan: fakta atau hoaks?</p><b>Coba sekarang ↗</b></div>
</button>
</div>
<noscript>Aktifkan JavaScript untuk membuka simulasi mini.</noscript>
</section>
<section class="wrap literacy-strip" aria-label="Kompetensi pembelajaran">
<div><small>Yang akan kamu latih</small><h2>Lima keterampilan digital.</h2></div>
<ul><li>Verifikasi sumber</li><li>Identifikasi manipulasi</li><li>Perlindungan data pribadi</li><li>Evaluasi informasi</li><li>Pengambilan keputusan</li></ul>
</section>
<section id="cara" class="wrap block guide">
<small>Cara belajar</small><h2>Satu pilihan, cerita berbeda.</h2>
<div class="cards">
<div><b>01</b><h3>Tentukan tindakan</h3><p>Pilih responsmu. Setiap keputusan membuka kelanjutan cerita yang berbeda.</p></div>
<div><b>02</b><h3>Temukan bukti</h3><p>Bandingkan informasi yang muncul dan tandai bukti terkuat untuk mendukung keputusanmu.</p></div>
<div><b>03</b><h3>Uji keyakinan</h3><p>Nilai seberapa yakin kamu. Baca ulasannya, lalu coba jalur lain untuk membandingkan hasil.</p></div>
</div>
</section>
<section id="faq" class="wrap block faq">
<div><small>FAQ</small><h2>Masih penasaran?</h2></div>
<div>
<details><summary>Apakah kasusnya nyata?</summary><p>Semua pesan dan organisasi dalam simulasi ini fiktif. Kamu cukup memilih opsi yang tersedia, tanpa mengirim data pribadi.</p></details>
<details><summary>Bagaimana skor dihitung?</summary><p>Tindakan yang tepat dan bukti yang relevan masing-masing bernilai satu poin. Keyakinan membantu refleksi dan tidak mengubah skor.</p></details>
<details><summary>Apakah hasilnya masuk ke dasbor?</summary><p>Simulasi mini di halaman ini bisa dicoba siapa saja. Jawaban tidak disimpan dan tidak memengaruhi nilai akunmu.</p></details>
</div>
</section>
<section class="wrap enrollment"><div><small>Belajar lebih dalam</small><h2>Kenali caramu mengambil keputusan.</h2><p>Mulai pre-test, selesaikan misi, lalu bandingkan hasil pembelajaranmu.</p></div><a class="pill bright" href="{{ auth()->check() ? route('dashboard') : route('register') }}">Mulai perjalanan →</a></section>
<dialog id="demo" aria-labelledby="case"><div class="dialoghead"><small id="case"></small><button class="close" aria-label="Tutup simulasi">×</button></div><div class="meter"><div></div></div><div id="content"></div></dialog>
<dialog id="detective-dialog" aria-labelledby="detective-dialog-title">
    <div class="dialoghead">
        <small id="detective-dialog-title">Game Detektif</small>
        <button class="close" aria-label="Tutup game detektif">×</button>
    </div>
    <div id="detective-mount" class="detective-app detective-mount"></div>
</dialog>
@push('head')
    <link rel="stylesheet" href="{{ asset('simpanghami/detective/detective.css') }}?v=20261225q">
@endpush
@push('scripts')
    <script src="{{ asset('simpanghami/detective/detective.js') }}?v=20261226f1" defer></script>
    <script src="{{ asset('simpanghami/detective/detective-modal.js') }}?v=20261225h" defer></script>
@endpush
@endsection
