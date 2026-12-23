@extends('simpanghami.frame')
@section('title', 'Pahami sebelum memilih')
@section('pageclass', 'landing-page')
@section('content')
<div class="wrap hero">
<div>
<span class="badge"><i></i> Simulasi literasi digital</span>
<h1>Pahami <br>sebelum<br><em>memilih.<svg viewBox="0 0 330 23" aria-hidden="true"><path d="M4 18 Q135 -5 322 10 Q324 11 310 13 Q152 9 8 22Z" fill="#abd94b"/></svg></em></h1>
<p>Pesan beasiswa, tawaran magang, hingga pengumuman kampus. Latih caramu membaca situasi sebelum mengambil keputusan.</p>
<div class="actions"><a href="{{ route('game-simulasi') }}" class="pill large">Game Simulasi <span aria-hidden="true">↗</span></a><button class="pill large" data-play="0">Coba simulasi <span>→</span></button><a href="{{ auth()->check() ? route('dashboard') : route('register') }}" class="learn">{{ auth()->check() ? 'Masuk ke dasbor' : 'Mulai belajar' }} ↗</a></div>
<div class="hero-proof"><span>✓ Kasus kehidupan kampus</span><span>✓ Belajar sesuai ritmemu</span></div>
</div>
<button class="figure" type="button" aria-label="Buka simulasi Beasiswa Impian bersama maskot Simpanghami" data-play="0"><img src="{{ asset('simpanghami/hero.svg') }}" alt="" width="620" height="540"><span>Klik aku untuk mulai!</span></button>
</div>
<section id="misi" class="wrap block">
<div class="sectionhead"><div><small>Simulasi mini</small><h2>Pilih tantanganmu.</h2></div><p>Tanpa login • Hasil tidak disimpan</p></div>
<div class="cards">
<button class="card mint" data-play="0">
<svg viewBox="0 0 290 150" aria-hidden="true">
<circle cx="145" cy="88" r="70" fill="#ffffff66"/>
<g transform="rotate(-10 145 80)"><rect x="81" y="44" width="128" height="91" rx="13" fill="#0d7160"/><path d="M84 131l59-46 63 46" fill="#24a987"/><path d="M82 53l63 46 63-46" fill="#51cb9c"/><path d="M113 55h65v15q-32 24-65 0" fill="#083839"/><path d="M77 47l68-25 68 25-68 25" fill="#134f4c"/><path d="M144 46l50 6v31" fill="none" stroke="#fcce53" stroke-width="4"/><circle cx="194" cy="85" r="6" fill="#ffcc59"/></g>
<path d="M65 64v22M54 75h22M226 90v16M218 98h16" stroke="#208c67" stroke-width="4" stroke-linecap="round"/></svg>
<div><small>01 &nbsp; VERIFIKASI SUMBER</small><h3>Beasiswa Impian</h3><p>Konfirmasi dalam 15 menit. Apa langkah pertamamu?</p><b>Mulai simulasi ↗</b></div></button>
<button class="card peach" data-play="1">
<svg viewBox="0 0 290 150" aria-hidden="true">
<circle cx="145" cy="88" r="70" fill="#ffffff66"/>
<g transform="rotate(9 145 80)"><rect x="119" y="24" width="52" height="34" rx="10" fill="none" stroke="#743e29" stroke-width="10"/><rect x="73" y="43" width="144" height="88" rx="18" fill="#cb592d"/><rect x="73" y="41" width="144" height="51" rx="14" fill="#ff894a"/><rect x="132" y="79" width="26" height="21" rx="6" fill="#ffdf81"/></g>
<circle cx="202" cy="101" r="24" fill="#fff9e6"/><path d="M192 100l8 8 14-16" stroke="#087962" stroke-width="6" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
<path d="M57 54v22M46 65h22M229 32v16M221 40h16" stroke="#dc7138" stroke-width="4" stroke-linecap="round"/></svg>
<div><small>02 &nbsp; PRIVASI DATA</small><h3>Magang Idaman</h3><p>Perekrut meminta foto identitas sebelum wawancara. Perlukah dikirim?</p><b>Mulai simulasi ↗</b></div></button>
<button class="card lavender" data-play="2">
<svg viewBox="0 0 290 150" aria-hidden="true">
<circle cx="145" cy="88" r="70" fill="#ffffff66"/>
<g transform="rotate(-15 145 80)"><rect x="101" y="77" width="26" height="52" rx="10" fill="#39386a"/><rect x="72" y="46" width="94" height="50" rx="19" fill="#7767d6"/><path d="M128 46l72-25v100l-72-25" fill="#a28cf8"/><ellipse cx="200" cy="71" rx="18" ry="51" fill="#4d438d"/><ellipse cx="200" cy="71" rx="10" ry="33" fill="#29264e"/><path d="M230 49l12-10M232 71h18M230 93l12 10" stroke="#7063d2" stroke-width="6" stroke-linecap="round"/></g>
<path d="M74 34v22M63 45h22M222 108v16M214 116h16" stroke="#7063d2" stroke-width="4" stroke-linecap="round"/></svg>
<div><small>03 &nbsp; EVALUASI INFORMASI</small><h3>Pesan dari Kampus</h3><p>Jadwal ujian katanya berubah. Bagikan sekarang atau periksa dulu?</p><b>Mulai simulasi ↗</b></div></button>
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
@endsection
