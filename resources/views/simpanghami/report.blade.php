@extends('simpanghami.frame')
@section('title', 'Laporan belajar')
@section('pageclass', 'practice-page')
@section('content')
<div class="wrap outcome-shell report-shell">
    <div class="practice-top"><a class="back-link" href="{{ route('mahasiswa.dashboard') }}">← Ruang belajar</a><button type="button" class="secondary-btn" onclick="window.print()">Cetak / PDF ↗</button></div>
    <section class="outcome-hero">
        <div><span class="light-label">Laporan belajar · {{ auth()->user()->name }}</span><h1>Kenali perkembangan literasi digitalmu.</h1><p>Bandingkan dua paket asesmen untuk melihat kemampuan yang sudah kuat dan area yang masih bisa dilatih.</p></div>
        <div class="score-ring" style="--score:{{ max(0,min(100,(float)$post->score)) }}%"><div><strong>{{ (int)$post->score }}</strong><span>Skor post-test</span></div></div>
    </section>
    <div class="learning-stats">
        <div><small>Pre-test</small><strong>{{ (int)$pre->score }}<span>/100</span></strong></div>
        <div><small>Post-test</small><strong>{{ (int)$post->score }}<span>/100</span></strong></div>
        <div><small>Selisih skor</small><strong>{{ $post->score > $pre->score ? '+' : '' }}{{ (int)($post->score-$pre->score) }}<span> poin</span></strong></div>
    </div>
    @if ($early)<p class="study-note">Ada latihan yang dimulai sebelum pre-test selesai. Hasil awal mungkin sudah dipengaruhi pengalaman bermain.</p>@endif
    <section class="section-studio skill-section">
        <div class="section-title"><div><h2>Hasil per kompetensi</h2><p>Dua soal per kompetensi dalam setiap asesmen.</p></div><div class="skill-key"><span>Pre-test</span><span>Post-test</span></div></div>
        @foreach ($skills as $name => $counts)
            <article class="skill-row"><b>{{ $name }}</b><div class="skill-bars">@foreach (['pre'=>'Pre-test','post'=>'Post-test'] as $key=>$label)<div class="compare-bar {{ $key }}"><span>{{ $label }}</span><progress max="2" value="{{ $counts[$key] ?? 0 }}" aria-label="{{ $label }} {{ $name }}"></progress><strong>{{ $counts[$key] ?? 0 }}/2</strong></div>@endforeach</div></article>
        @endforeach
        <p class="method-note">Skala 0–100, setiap jawaban tepat bernilai 10 poin. Perbandingan dua paket ini belum membuktikan peningkatan kemampuan di dunia nyata.</p>
    </section>
    <section class="section-studio review-section" data-review-filter>
        <div class="section-title"><div><h2>Pembahasan soal</h2><p>Pelajari kembali alasan jawaban dan temukan pola kesalahan.</p></div><div class="review-controls" hidden><button type="button" class="secondary-btn" aria-pressed="false" data-mistakes>Soal keliru saja</button><button type="button" class="secondary-btn" data-expand>Buka semua</button></div></div>
        @foreach ($reviews as $type => $answers)
            <div class="review-group"><h3>{{ $type === 'pre' ? 'Pre-test' : 'Post-test' }}</h3>
            @foreach ($answers as $answer)
                <details class="review-question" data-correct="{{ $answer->is_correct ? 'yes' : 'no' }}">
                    <summary><span>{{ $loop->iteration }}. {{ $answer->question->competency->name }}</span><span class="result-tag {{ $answer->is_correct ? 'positive' : 'reflect' }}">{{ $answer->is_correct ? 'Tepat' : 'Tinjau lagi' }}</span></summary>
                    <p>{{ $answer->question->question_text }}</p><div class="review-split"><div><b>Jawabanmu</b><p>{{ $answer->questionOption->option_text }}</p></div>@if(!$answer->is_correct)<div><b>Jawaban tepat</b><p>{{ $answer->question->questionOptions->firstWhere('is_correct',true)?->option_text }}</p></div>@endif</div><p class="study-note">{{ $answer->question->explanation }}</p>
                </details>
            @endforeach
            </div>
        @endforeach
        <p data-review-empty hidden>Semua jawaban pada kedua asesmen tepat.</p>
    </section>
</div>
@endsection
