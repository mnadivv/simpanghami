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
    $percent = $activityTotal ? round(100 * $activityDone / $activityTotal) : 0;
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
        <div class="learn-visual"><img src="{{ asset('simpanghami/hero.svg') }}" alt="" width="620" height="540"><div class="hero-progress"><div><b>Progres belajar</b><strong>{{ $percent }}%</strong></div><progress max="{{ max(1,$activityTotal) }}" value="{{ $activityDone }}" aria-label="Aktivitas selesai"></progress><span>{{ $activityDone }} dari {{ $activityTotal }} kegiatan selesai</span></div></div>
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
        <div><small>Aktivitas selesai</small><strong>{{ $activityDone }}<span>/{{ $activityTotal }}</span></strong></div>
        <div><small>Skor akhir</small><strong>{{ $state['post']?->completed_at ? (float)$state['post']->score : '—' }}<span>/100</span></strong></div>
    </div>
    @include('simpanghami.jalur14', ['area14'=>'student'])
    <section id="misi-belajar" class="section-studio">
        <div class="section-title"><div><h2>Ruang latihan</h2><p>Temukan bukti, pilih tindakan, dan jelajahi konsekuensinya.</p></div><span class="soft-label">{{ $missions->count() }} misi aktif</span></div>
        <div class="cards mission-grid mission-grid--combine">
            <article class="mission-card mission-combined">
                <div class="mission-method">
                    <span class="mission-method-label">Skenario pilihan</span>
                </div>
                <div class="mission-combined-head">
                    <div>
                        <small>Tiga skenario</small>
                        <h3>Pilih Tantanganmu</h3>
                        <p>Baca situasinya, pilih langkahmu, dan lihat bagaimana keputusanmu mengubah alur cerita.</p>
                    </div>
                </div>
                <div class="mission-list">
                    @forelse ($missions as $mission)
                        @php
                            $finished = $finishedIds->contains($mission->id);
                            $running = $ongoing->has($mission->id);
                            $art = match($mission->competency->name) {
                                'Verifikasi sumber' => 'beasiswa',
                                'Perlindungan data pribadi' => 'magang',
                                default => 'kampus',
                            };
                            $status = $phase === 'pre' ? 'Terkunci' : ($running ? 'Sedang berjalan' : ($finished ? 'Selesai' : 'Siap dimainkan'));
                            $action = $phase === 'pre' ? null : ($running ? 'Lanjutkan' : ($finished ? 'Latihan ulang' : 'Mulai misi'));
                        @endphp
                        <div class="mission-row tone-{{ $art }}">
                            <div class="mission-row-cover"><img src="{{ asset('simpanghami/case-'.$art.'.svg') }}" width="92" height="64" alt=""></div>
                            <div class="mission-row-body">
                                <small>{{ $mission->competency->name }} · {{ ucfirst($mission->difficulty) }}</small>
                                <h4>{{ $mission->title }}</h4>
                                <p>{{ $mission->description }}</p>
                            </div>
                            <div class="mission-row-action">
                                <span class="mission-status">{{ $status }}</span>
                                @if ($action)
                                    <form method="post" action="{{ route('misi.start',$mission->id) }}">@csrf<button type="submit">{{ $action }} <span>→</span></button></form>
                                @else
                                    <span class="locked-note">Selesaikan pre-test</span>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="mission-list-empty">Belum ada misi aktif.</p>
                    @endforelse
                </div>
            </article>

            <a class="mission-card mission-card-game" href="{{ route('game-simulasi') }}">
                <div class="mission-method mission-method-game">
                    <span class="mission-method-label">Game detektif</span>
                </div>
                <div class="mission-cover">
                    <img src="{{ asset('simpanghami/case-detektif.svg') }}" width="290" height="150" alt="">
                    <span class="mission-status">7 kasus</span>
                </div>
                <div class="mission-body">
                    <small>Game detektif</small>
                    <h3>Coba Jadi Detektif</h3>
                    <p>Periksa pesan, cari bukti, pakai alat, dan tanyakan ke kontak. Lalu putuskan: fakta atau hoaks?</p>
                    <b>Buka game detektif ↗</b>
                </div>
            </a>
        </div>
    </section>
    @if ($phase === 'report' && $next)
        <section class="next-practice"><div><small>Latihan berikutnya</small><h3>{{ $next->mission->title }}</h3><p>{{ $next->reason }}</p></div><form method="post" action="{{ route('misi.start',$next->mission_id) }}">@csrf<button>Latihan →</button></form></section>
    @endif
    @if ($phase !== 'pre' && $missions->isNotEmpty())
        @include('simpanghami.jejak09')
    @endif
    <section id="riwayat" class="section-studio history-panel">
        <div class="section-title"><div><h2>Riwayat latihan</h2><p>Buka ulasan misi, hasil pre-test/post-test, atau buka game detektif untuk melihat detail.</p></div></div>
        @forelse ($history as $item)
            <a class="history-row" href="{{ $item['url'] }}">
                <span class="history-icon" aria-hidden="true">{{ $item['icon'] }}</span>
                <span class="history-name"><b>{{ $item['title'] }}</b><small>{{ $item['meta'] }}</small></span>
                <span class="history-score"><b>{{ $item['score'] }}</b>/100 <span>↗</span></span>
            </a>
        @empty
            <div class="empty-state"><strong>Perjalananmu baru dimulai.</strong><p>Ulasan latihan, hasil pre-test/post-test, dan game detektif akan muncul setelah kamu menyelesaikan satu aktivitas.</p></div>
        @endforelse
        <nav class="page-links" aria-label="Halaman riwayat">
            @if (method_exists($history,'previousPageUrl') && $history->previousPageUrl())<a href="{{ $history->previousPageUrl() }}#riwayat">← Terbaru</a>@endif
            @if (method_exists($history,'nextPageUrl') && $history->nextPageUrl())<a href="{{ $history->nextPageUrl() }}#riwayat">Lebih lama →</a>@endif
        </nav>
    </section>
</div>
@endsection
