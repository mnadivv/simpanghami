@extends('simpanghami.frame')
@section('title', $type === 'pre' ? 'Pre-test' : 'Post-test')
@section('content')
<link rel="stylesheet" href="{{ asset('simpanghami/misi.css') }}">
<link rel="stylesheet" href="{{ asset('simpanghami/asesmen.css') }}">
<div class="wrap lab narrow assessment">
<div class="flex"><a href="{{ route('mahasiswa.dashboard') }}">← Kembali ke dasbor</a><small>SOAL {{ $done+1 }} / 10</small></div>
<section class="story">
<small>{{ $type === 'pre' ? 'PRE-TEST · SEBELUM LATIHAN' : 'POST-TEST · SESUDAH LATIHAN' }}</small>
<h1>{{ $type === 'pre' ? 'Temukan titik awalmu.' : 'Uji pemahamanmu.' }}</h1>
<progress max="10" value="{{ $done }}" aria-label="Soal yang sudah dijawab"></progress>
<p>{{ $done }} jawaban tersimpan. Kamu bisa kembali kapan saja.</p>
</section>
@if ($errors->any())
<p role="alert">{{ $errors->first() }}</p>
@endif
<form class="answer" method="post" action="{{ route('asesmen.save', $type) }}">
@csrf
<input type="hidden" name="question" value="{{ $question->id }}">
<fieldset>
<legend>{{ $question->question_text }}</legend>
@foreach ($question->questionOptions->sortBy('id') as $option)
<label><input type="radio" required name="option" value="{{ $option->id }}">{{ $option->option_text }}</label>
@endforeach
</fieldset>
<p>Jawaban yang dikirim tidak dapat diubah. Pembahasan terbuka setelah post-test.</p>
<button type="submit">{{ $done === 9 ? 'Simpan dan selesai' : 'Simpan dan lanjut' }} →</button>
</form>
</div>
@endsection
