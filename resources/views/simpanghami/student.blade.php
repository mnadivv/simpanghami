@extends('simpanghami.frame')
@section('title', 'Ruang belajar')
@section('pageclass', 'learning-home')
@section('content')
<link rel="stylesheet" href="{{ asset('simpanghami/misi.css') }}">
@php
    $phase = $state['phase'];
    $steps = [
        ['pre', 'Kenali kemampuan', 'Pre-test'],
        ['train', 'Belajar lewat kasus', 'Simulasi'],
        ['post', 'Uji pemahaman', 'Post-test'],
        ['report', 'Lihat hasil', 'Refleksi'],
    ];
    $current = array_search($phase, array_column($steps, 0), true);
    $percent = $missions->count() ? round(100 * $done / $missions->count()) : 0;
@endphp
<div class="wrap lab studio-home">
    <div class="workspace-head">
        <div><p class="eyebrow">Ruang belajar pribadi</p><h1>Hai, {{ $user->name }}!</h1><p>Setiap keputusan adalah kesempatan untuk belajar.</p></div>
        <form method="post" action="{{ route('logout') }}">@csrf<button class="text-btn" type="submit">Keluar ↗</button></form>
    </div>
    @if (session('notice'))<p role="status" class="notice-studio">{{ session('notice') }}</p>@endif
    <section class="learn-hero">
        <div>
            <span class="light-label">Lanjutkan perjalananmu</span>
            @if ($phase === 'pre')
                <h2>Mulai dari kemampuanmu hari ini.</h2>
                <p>Jawab 10 soal singkat untuk mengenali cara kamu menilai informasi digital. Tidak ada batas waktu.</p>
                <a class="pill bright" href="{{ route('asesmen.show','pre') }}">{{ $state['pre'] ? 'Lanjutkan' : 'Mulai' }} pre-test <span>→</span></a>
            @elseif ($phase === 'train')
                <h2>Latih nalarmu, satu pilihan setiap kali.</h2>
                <p>Pre-test {{ (float)$state['pre']->score }}/100. Selesaikan misi untuk membuka post-test.</p>
                @if ($next)
                <div class="recommend-box"><b>Direkomendasikan · {{ $next->mission->title }}</b><p>{{ $next->reason }}</p><form method="post" action="{{ route('misi.start', $next->mission_id) }}">@csrf<button class="bright">Mulai rekomendasi →</button></form></div>
                @else
                <a class="pill bright" href="#misi-belajar">Jelajahi misi <span>→</span></a>
                @endif
            @elseif ($phase === 'post')
                <h2>Waktunya menguji pemahaman baru.</h2>
                <p>Semua misi aktif selesai. Bandingkan kemampuanmu dengan skor awal {{ (float)$state['pre']->score }}/100.</p>
                <a class="pill bright" href="{{ route('asesmen.show','post') }}">{{ $state['post'] ? 'Lanjutkan' : 'Mulai' }} post-test <span>→</span></a>
            @else
                <h2>Rayakan proses belajarmu.</h2>
                <p>Pre-test {{ (float)$state['pre']->score }}/100 · Post-test {{ (float)$state['post']->score }}/100. Temukan hal yang sudah kuat dan yang perlu dilatih lagi.</p>
                <a class="pill bright" href="{{ route('asesmen.report') }}">Buka laporan <span>→</span></a>
            @endif
        </div>
        <div class="learn-visual"><img src="{{ asset('simpanghami/hero.svg') }}" alt="" width="620" height="540"><div class="hero-progress"><div><b>Progres misi</b><strong>{{ $percent }}%</strong></div><progress max="{{ max(1,$missions->count()) }}" value="{{ $done }}" aria-label="Misi selesai"></progress><span>{{ $done }} dari {{ $missions->count() }} misi selesai</span></div></div>
    </section>
    <section class="journey" aria-label="Tahapan pembelajaran">
        @foreach ($steps as $i => [$key,$label,$sub])
            <div class="journey-step {{ $i < $current ? 'is-done' : ($i === $current ? 'is-current' : '') }}" @if($i === $current) aria-current="step" @endif>
                <span class="step-symbol">{{ $i < $current ? '✓' : $i+1 }}</span><div><b>{{ $sub }}</b><small>{{ $label }}</small></div>
            </div>
        @endforeach
    </section>
    <div class="learning-stats">
        <div><small>Skor awal</small><strong>{{ $state['pre']?->completed_at ? (float)$state['pre']->score : '—' }}<span>/100</span></strong></div>
        <div><small>Misi selesai</small><strong>{{ $done }}<span>/{{ $missions->count() }}</span></strong></div>
        <div><small>Skor akhir</small><strong>{{ $state['post']?->completed_at ? (float)$state['post']->score : '—' }}<span>/100</span></strong></div>
    </div>
    @include('simpanghami.jalur14', ['area14'=>'student'])
    <section id="misi-belajar" class="section-studio">
        <div class="section-title"><div><h2>Ruang latihan</h2><p>Temukan bukti, pilih tindakan, dan jelajahi konsekuensinya.</p></div><span class="soft-label">{{ $missions->count() }} misi aktif</span></div>
        <div class="cards mission-grid">
        @forelse ($missions as $mission)
            @php
                $finished = $finishedIds->contains($mission->id);
                $running = $ongoing->has($mission->id);
                $art = match($mission->competency->name) {
                    'Verifikasi sumber' => 'beasiswa',
                    'Perlindungan data pribadi' => 'magang',
                    default => 'kampus',
                };
            @endphp
            <article class="mission-card tone-{{ $art }}">
                <div class="mission-cover"><img src="{{ asset('simpanghami/case-'.$art.'.svg') }}" width="290" height="150" alt=""><span class="mission-status">{{ $phase === 'pre' ? 'Terkunci' : ($running ? 'Sedang berjalan' : ($finished ? 'Selesai' : 'Siap dimainkan')) }}</span></div>
                <div class="mission-body">
                    <small>{{ $mission->competency->name }} · {{ ucfirst($mission->difficulty) }}</small>
                    <h3>{{ $mission->title }}</h3><p>{{ $mission->description }}</p>
                    @if ($phase === 'pre')
                        <span class="locked-note">Selesaikan pre-test terlebih dahulu.</span>
                    @else
                        <form method="post" action="{{ route('misi.start',$mission->id) }}">@csrf<button type="submit">{{ $running ? 'Lanjutkan' : ($finished ? 'Latihan ulang' : 'Mulai misi') }} <span>→</span></button></form>
                    @endif
                </div>
            </article>
        @empty
            <p>Belum ada misi aktif.</p>
        @endforelse
        </div>
    </section>
    @if ($phase === 'report' && $next)
        <section class="next-practice"><div><small>Latihan berikutnya</small><h3>{{ $next->mission->title }}</h3><p>{{ $next->reason }}</p></div><form method="post" action="{{ route('misi.start',$next->mission_id) }}">@csrf<button>Latihan →</button></form></section>
    @endif
    @if ($phase !== 'pre' && $missions->isNotEmpty())
        @include('simpanghami.jejak09')
    @endif
    <section id="riwayat" class="section-studio history-panel">
        <div class="section-title"><div><h2>Riwayat latihan</h2><p>Buka ulasan untuk melihat alasan di balik skor.</p></div></div>
        @forelse ($history as $item)
            <a class="history-row" href="{{ route('misi.show',$item->id) }}">
                <span class="history-icon" aria-hidden="true">✓</span>
                <span class="history-name"><b>{{ $item->mission->title }}</b><small>Percobaan #{{ $item->id }} · {{ $item->completed_at->format('d/m/Y') }}</small></span>
                <span class="history-score"><b>{{ (float)$item->score }}</b>/100 <span>↗</span></span>
            </a>
        @empty
            <div class="empty-state"><strong>Perjalananmu baru dimulai.</strong><p>Ulasan latihan akan muncul setelah kamu menyelesaikan satu misi.</p></div>
        @endforelse
        <nav class="page-links" aria-label="Halaman riwayat">
            @if (method_exists($history,'previousPageUrl') && $history->previousPageUrl())<a href="{{ $history->previousPageUrl() }}#riwayat">← Terbaru</a>@endif
            @if (method_exists($history,'nextPageUrl') && $history->nextPageUrl())<a href="{{ $history->nextPageUrl() }}#riwayat">Lebih lama →</a>@endif
        </nav>
    </section>
</div>
@endsection
