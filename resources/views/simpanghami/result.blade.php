@extends('simpanghami.frame')
@section('title', 'Ulasan latihan')
@section('pageclass', 'practice-page')
@section('content')
<div class="wrap outcome-shell">
    <a class="back-link" href="{{ route('mahasiswa.dashboard') }}">← Ruang belajar</a>
    <section class="outcome-hero">
        <div><p class="light-label">Misi selesai · {{ $attempt->mission->title }}</p><h1>Setiap pilihan mengajarkan sesuatu.</h1><p>Skor dihitung dari ketepatan tindakan dan relevansi bukti. Keyakinan membantu kamu berefleksi.</p><a class="pill bright" href="{{ route('mahasiswa.dashboard') }}">Kembali ke ruang belajar →</a></div>
        <div class="score-ring" style="--score:{{ max(0,min(100,(float)$attempt->score)) }}%"><div><strong>{{ (float)$attempt->score }}</strong><span>/100 poin</span></div></div>
    </section>
    <div class="learning-stats">
        <div><small>Tindakan tepat</small><strong>{{ $rows->sum('action_score') }}<span>/{{ $rows->count() }}</span></strong></div>
        <div><small>Bukti relevan</small><strong>{{ $rows->sum('evidence_score') }}<span>/{{ $rows->count() }}</span></strong></div>
        <div><small>Rata-rata keyakinan</small><strong>{{ number_format((float)$rows->avg('confidence_level'),1,',','.') }}<span>/5</span></strong></div>
    </div>
    <section class="section-studio">
        <div class="section-title"><div><h2>Jejak keputusanmu</h2><p>Bandingkan pilihanmu dengan pembahasan.</p></div></div>
        @foreach ($rows as $row)
            <article class="review-card">
                <div class="review-heading"><span class="step-symbol">{{ $row->step_number }}</span><div><small>Keyakinan {{ $row->confidence_level }}/5</small><h3>{{ $row->scenario->title }}</h3></div></div>
                <details><summary>Baca kembali situasi</summary><p>{{ $row->scenario->content }}</p></details>
                <div class="review-split">
                    <div><span class="result-tag {{ $row->action_score ? 'positive' : 'reflect' }}">{{ $row->action_score ? '✓ Tindakan tepat' : 'Tindakan perlu ditinjau' }}</span><p>{{ $row->choice->choice_text }}</p><b>Konsekuensi</b><p>{{ $row->choice->consequence }}</p></div>
                    <div><span class="result-tag {{ $row->evidence_score ? 'positive' : 'reflect' }}">{{ $row->evidence_score ? '✓ Bukti relevan' : 'Bukti kurang relevan' }}</span><p>{{ $row->evidence->evidence_text }}</p><b>Pembahasan</b><p>{{ $row->evidence->explanation }}</p></div>
                </div>
                @if ($row->confidence_level >= 4 && (!$row->action_score || !$row->evidence_score))
                    <p class="study-note">Kamu cukup yakin saat memilih. Informasi apa yang bisa kamu periksa lebih dahulu?</p>
                @endif
            </article>
        @endforeach
    </section>
    @if ($next)
        <section class="next-practice"><div><small>Rekomendasi saat ini</small><h3>{{ $next->mission->title }}</h3><p>{{ $next->reason }}</p></div><form method="post" action="{{ route('misi.start',$next->mission_id) }}">@csrf<button>Latihan rekomendasi →</button></form></section>
    @endif
    @if ($attempt->mission->is_active && (!$next || $next->mission_id != $attempt->mission_id))
        <form method="post" action="{{ route('misi.start',$attempt->mission_id) }}">@csrf<button class="secondary-btn">Coba lagi atau lanjutkan sesi aktif ↗</button></form>
    @endif
</div>
@endsection
