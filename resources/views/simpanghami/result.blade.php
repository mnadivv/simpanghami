@extends('simpanghami.frame')
@section('title', 'Ulasan latihan')
@section('content')
<link rel="stylesheet" href="{{ asset('simpanghami/misi.css') }}">
<div class="wrap lab narrow">
<div class="flex"><a href="{{ route('mahasiswa.dashboard') }}">← Dasbor</a><small>PERCOBAAN #{{ $attempt->id }}</small></div>
<div class="story"><small>{{ $attempt->mission->title }} · SELESAI</small>
<h1>Skor {{ (float) $attempt->score }}/100</h1>
<p>Tindakan tepat dan bukti relevan masing-masing bernilai satu poin. Setiap keputusan dapat menghasilkan dua poin.</p></div>
<h2>Jejak keputusan</h2>
@foreach ($rows as $row)
<article class="tile review">
<small>LANGKAH 0{{ $row->step_number }} · KEYAKINAN {{ $row->confidence_level }}/5</small>
<h3>{{ $row->scenario->title }}</h3>
<details><summary>Baca kembali situasi</summary><p>{{ $row->scenario->content }}</p></details>
<b>Tindakan · {{ $row->action_score ? 'Tepat' : 'Perlu ditinjau' }}</b>
<p>{{ $row->choice->choice_text }}</p>
<b>Bukti · {{ $row->evidence_score ? 'Relevan' : 'Kurang relevan' }}</b>
<p>{{ $row->evidence->evidence_text }}</p>
<div class="hint">{{ $row->evidence->explanation }}
@if ($row->confidence_level >= 4 && (!$row->action_score || !$row->evidence_score))
Kamu cukup yakin saat memilih. Informasi apa yang terlewat?
@endif
</div>
</article>
@endforeach
@if ($next)
<h3>Rekomendasi saat ini · {{ $next->mission->title }}</h3><p>{{ $next->reason }}</p>
<form action="{{ route('misi.start', $next->mission_id) }}" method="post">@csrf<button>Latihan rekomendasi →</button></form>
@endif
@if ($attempt->mission->is_active && (!$next || $next->mission_id != $attempt->mission_id))
<form method="post" action="{{ route('misi.start', $attempt->mission_id) }}">@csrf<button class="again">Coba lagi atau lanjutkan sesi aktif ↗</button></form>
@endif
</div>
@endsection
