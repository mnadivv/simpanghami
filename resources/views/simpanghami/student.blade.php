@extends('simpanghami.frame')
@section('title', 'Ruang latihan')
@section('content')
<link rel="stylesheet" href="{{ asset('simpanghami/misi.css') }}">
<div class="wrap lab">
<div class="flex"><small>DASBOR MAHASISWA</small><form method="post" action="{{ route('logout') }}">@csrf<button class="bare">Keluar ↗</button></form></div>
@if (session('notice'))
<p role="status" class="hint">{{ session('notice') }}</p>
@endif
<section class="banner">
<div><h1>Halo, {{ $user->name }}!</h1><p>{{ $done }} dari {{ $missions->count() }} misi aktif selesai</p>
<progress value="{{ $done }}" max="{{ max(1, $missions->count()) }}" aria-label="Misi selesai"></progress>
@if ($state['phase'] === 'pre')
<h3>01 · Kenali kemampuan awalmu</h3>
<p>Jawab 10 soal singkat untuk membuka latihan. Jawaban tersimpan setiap kali kamu lanjut.</p>
<a class="pill" style="background:#d2f971;color:#083f39;margin-top:18px" href="{{ route('asesmen.show','pre') }}">{{ $state['pre'] ? 'Lanjutkan' : 'Mulai' }} pre-test →</a>
@elseif ($state['phase'] === 'post')
<h3>03 · Saatnya mencoba kasus baru</h3>
<p>Seluruh misi selesai. Jawab 10 soal untuk membandingkan hasilmu dengan skor awal {{ (float) $state['pre']->score }}/100.</p>
<a class="pill" style="background:#d2f971;color:#083f39;margin-top:18px" href="{{ route('asesmen.show','post') }}">{{ $state['post'] ? 'Lanjutkan' : 'Mulai' }} post-test →</a>
@elseif ($state['phase'] === 'report')
<h3>Perkembanganmu</h3>
<p>Pre-test {{ (float) $state['pre']->score }}/100 · Post-test {{ (float) $state['post']->score }}/100</p>
<a class="pill" style="background:#d2f971;color:#083f39;margin-top:18px" href="{{ route('asesmen.report') }}">Buka laporan →</a>
@else
<h3>02 · Selesaikan semua misi aktif</h3><p>Pre-test {{ (float) $state['pre']->score }}/100 · Post-test terbuka setelah semua misi selesai.</p>
@endif
@if ($next && in_array($state['phase'], ['train','report']))
<h3>Rekomendasi · {{ $next->mission->title }}</h3><p>{{ $next->reason }}</p>
<form action="{{ route('misi.start', $next->mission_id) }}" method="post">@csrf<button>Latihan rekomendasi →</button></form>
@elseif ($state['phase'] === 'train' && $missions->isNotEmpty())
<p>{{ $done === $missions->count() ? 'Buka riwayat untuk membandingkan hasilmu.' : 'Pilih satu kasus untuk memulai latihan.' }}</p>
@endif
</div><img src="{{ asset('simpanghami/hero.svg') }}" alt="">
</section>
<h2>Ruang latihan</h2><p>Kasus fiktif · Kemajuan tersimpan setelah setiap keputusan.</p>
<div class="cards">
@forelse ($missions as $mission)
<article class="tile">
<small>0{{ $loop->iteration }} &nbsp; / &nbsp; {{ strtoupper($mission->difficulty) }}</small>
<h3>{{ $mission->title }}</h3><p>{{ $mission->description }}</p>
<b>{{ $mission->competency->name }}</b>
@if ($state['phase'] === 'pre')
<p>Terbuka setelah pre-test.</p>
@else
<form method="post" action="{{ route('misi.start', $mission->id) }}">@csrf<button>{{ $ongoing->has($mission->id) ? 'Lanjutkan' : ($finishedIds->contains($mission->id) ? 'Selesai · Ulangi' : 'Mulai latihan') }} →</button></form>
@endif
</article>
@empty
<p>Belum ada misi aktif.</p>
@endforelse
</div>
<h2>Riwayat latihan</h2>
@forelse ($history as $item)
<a class="attempt flex" href="{{ route('misi.show', $item->id) }}">
<span><b>{{ $item->mission->title }}</b><br>Percobaan #{{ $item->id }} · {{ $item->completed_at->format('d/m/Y') }}</span>
<strong>{{ (float) $item->score }}/100 ↗</strong></a>
@empty
<p>Hasil pertama akan muncul setelah kamu menyelesaikan satu misi.</p>
@endforelse
<div class="flex">
@if ($history->previousPageUrl())
<a href="{{ $history->previousPageUrl() }}">← Terbaru</a>
@endif
@if ($history->nextPageUrl())
<a href="{{ $history->nextPageUrl() }}">Lebih lama →</a>
@endif
</div>
</div>
@endsection
