@extends('simpanghami.frame')
@section('title', $attempt->mission->title)
@section('content')
<link rel="stylesheet" href="{{ asset('simpanghami/misi.css') }}">
<div class="wrap lab narrow">
<div class="flex"><a href="{{ route('mahasiswa.dashboard') }}">← Dasbor</a><small>KEPUTUSAN {{ $rows->count()+1 }} / 2</small></div>
<section class="story"><small>{{ $attempt->mission->title }} · SIMULASI FIKTIF</small>
<h1>{{ $node->title }}</h1><p>{{ $node->content }}</p></section>
@if ($errors->any())
<p role="alert">{{ $errors->first() }}</p>
@endif
<form class="answer" method="post" action="{{ route('misi.answer', $attempt->id) }}">
@csrf
<input type="hidden" name="node" value="{{ $node->id }}">
<fieldset><legend>01 &nbsp; Apa tindakanmu?</legend>
@foreach ($node->choices->sortBy('id') as $choice)
<label><input type="radio" required name="choice" value="{{ $choice->id }}">{{ $choice->choice_text }}</label>
@endforeach
</fieldset>
<fieldset><legend>02 &nbsp; Bukti mana yang paling relevan?</legend>
@foreach ($node->evidences->sortBy('id') as $proof)
<label><input type="radio" required name="evidence" value="{{ $proof->id }}">{{ $proof->evidence_text }}</label>
@endforeach
</fieldset>
<fieldset><legend>03 &nbsp; Seberapa yakin kamu?</legend>
<div class="scale">
@foreach (range(1,5) as $number)
<label><input required type="radio" name="confidence" value="{{ $number }}">{{ $number }}</label>
@endforeach
</div><div class="flex"><span>Sangat ragu</span><span>Sangat yakin</span></div>
<p>Keyakinan tidak memengaruhi skor.</p>
</fieldset>
<button>{{ $rows->isEmpty() ? 'Simpan dan lanjutkan' : 'Simpan dan lihat hasil' }} →</button>
</form>
</div>
@endsection
