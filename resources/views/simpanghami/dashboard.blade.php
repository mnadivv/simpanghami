@extends('simpanghami.frame')
@section('title', 'Dasbor')
@section('content')
<div class="wrap account"><div class="panel">
<small>{{ $admin ? 'DASBOR ADMIN' : 'DASBOR MAHASISWA' }}</small>
<h1>Halo, {{ auth()->user()->name }}!</h1>
@if ($admin)
    <p>Ringkasan data platform</p>
    <dl>
        <dt>Mahasiswa</dt><dd>{{ \App\Models\User::where('role', 'mahasiswa')->count() }}</dd>
        <dt>Kompetensi</dt><dd>{{ \App\Models\Competency::count() }}</dd>
        <dt>Misi aktif</dt><dd>{{ \App\Models\Mission::where('is_active', true)->count() }}</dd>
    </dl>
@else
    <p>Ringkasan belajarmu</p>
    <dl>
        <dt>Simulasi selesai</dt><dd>{{ auth()->user()->simulationAttempts()->where('status', 'completed')->count() }}</dd>
        <dt>Asesmen selesai</dt><dd>{{ auth()->user()->assessmentAttempts()->whereNotNull('completed_at')->count() }}</dd>
        <dt>Rekomendasi baru</dt><dd>{{ auth()->user()->recommendations()->where('status', 'pending')->count() }}</dd>
    </dl>
@endif
<form method="post" action="{{ route('logout') }}">
    @csrf
    <button type="submit">Keluar</button>
</form>
</div><div class="companion"><img src="{{ asset('simpanghami/hero.svg') }}" alt=""><h2>Pahami sebelum memilih.</h2><a class="learn" href="{{ url('/') }}#misi">Coba simulasi mini ↗</a></div></div>
@endsection
