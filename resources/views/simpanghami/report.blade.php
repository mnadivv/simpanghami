@extends('simpanghami.frame')
@section('title', 'Laporan belajar')
@section('content')
<link rel="stylesheet" href="{{ asset('simpanghami/misi.css') }}">
<link rel="stylesheet" href="{{ asset('simpanghami/asesmen.css') }}">
<div class="wrap lab narrow assessment">
<div class="flex"><a href="{{ route('mahasiswa.dashboard') }}">← Dasbor</a><button type="button" onclick="window.print()">Cetak / PDF ↗</button></div>
<section class="story">
<small>SIMPANGHAMI · LAPORAN BELAJAR</small>
<h1>{{ auth()->user()->name }}</h1>
<div class="scores">
<div>Pre-test<strong>{{ (int) $pre->score }}</strong></div>
<div>Post-test<strong>{{ (int) $post->score }}</strong></div>
<div>Selisih<strong>{{ $post->score > $pre->score ? '+' : '' }}{{ $post->score - $pre->score }}</strong></div>
</div>
<p>Skala 0–100 · Setiap jawaban benar bernilai 10 poin.</p>
</section>
@if ($early)
<p class="hint">Ada latihan yang dimulai sebelum pre-test selesai. Hasil awal ini mungkin sudah dipengaruhi pengalaman bermain.</p>
@endif
<h2>Hasil per kompetensi</h2>
<p>Angka menunjukkan jumlah jawaban benar dari dua soal per kompetensi. Selisih skor menggambarkan hasil dua paket latihan dan belum membuktikan perubahan kemampuan di dunia nyata.</p>
@foreach ($skills as $name => $counts)
<article class="tile review">
<h3>{{ $name }}</h3>
@foreach (['pre' => 'Pre-test', 'post' => 'Post-test'] as $key => $label)
<div class="skill {{ $key }}"><span>{{ $label }}</span><progress value="{{ $counts[$key] }}" max="2" aria-label="{{ $label }} {{ $name }}"></progress><strong>{{ $counts[$key] }}/2</strong></div>
@endforeach
</article>
@endforeach
<h2>Pembahasan</h2>
@foreach ($reviews as $type => $answers)
<h3>{{ $type === 'pre' ? 'Pre-test' : 'Post-test' }}</h3>
@foreach ($answers as $answer)
<details>
<summary>{{ $loop->iteration }}. {{ $answer->question->competency->name }} · {{ $answer->is_correct ? 'Tepat' : 'Tinjau lagi' }}</summary>
<p>{{ $answer->question->question_text }}</p>
<p><b>Jawabanmu</b> — {{ $answer->questionOption->option_text }}</p>
@if (!$answer->is_correct)
<p><b>Jawaban tepat</b> — {{ $answer->question->questionOptions->firstWhere('is_correct', true)?->option_text }}</p>
@endif
<p class="hint">{{ $answer->question->explanation }}</p>
</details>
@endforeach
@endforeach
</div>
@endsection
