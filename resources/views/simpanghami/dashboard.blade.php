@extends('simpanghami.frame')
@section('title', 'Dasbor')
@section('pageclass', 'admin-home')
@section('content')
@php
    $studentCount = \App\Models\User::where('role','mahasiswa')->count();
    $missionCount = \App\Models\Mission::where('is_active',true)->count();
    $competencyCount = \App\Models\Competency::count();
@endphp
<div class="wrap studio-home admin-studio">
    <div class="workspace-head"><div><p class="eyebrow">Dasbor {{ $admin ? 'admin' : 'mahasiswa' }}</p><h1>Halo, {{ auth()->user()->name }}!</h1><p>Kelola pengalaman belajar dan pantau perkembangan peserta.</p></div><form method="post" action="{{ route('logout') }}">@csrf<button type="submit" class="text-btn">Keluar ↗</button></form></div>
    @if ($admin)
        <section class="learn-hero">
            <div><span class="light-label">Pengelolaan pembelajaran</span><h2>Bangun ruang literasi yang lebih baik.</h2><p>Tinjau hasil latihan dan perbaiki materi berdasarkan kebutuhan mahasiswa.</p>@if(\Illuminate\Support\Facades\Route::has('admin.analitik12'))<a class="pill bright" href="{{ route('admin.analitik12') }}">Buka analitik →</a>@endif</div>
            <div class="learn-visual"><img src="{{ asset('simpanghami/hero.svg') }}" width="620" height="540" alt=""></div>
        </section>
        <div class="learning-stats">
            <div><small>Mahasiswa terdaftar</small><strong>{{ $studentCount }}</strong></div>
            <div><small>Kompetensi</small><strong>{{ $competencyCount }}</strong></div>
            <div><small>Misi aktif</small><strong>{{ $missionCount }}</strong></div>
        </div>
        <section class="section-studio"><div class="section-title"><div><h2>Ruang pengelolaan</h2><p>Pilih fitur sesuai kebutuhanmu.</p></div></div><div class="admin-links">
            <a class="admin-link" href="{{ route('admin.soal.create') }}"><span class="admin-link-icon" aria-hidden="true">＋</span><h3>Tambah soal</h3><p>Buat kuis cerita baru atau kasus game detektif beserta kunci, bukti, dan alat bantuannya.</p><b>Mulai menulis →</b></a>
            @if(\Illuminate\Support\Facades\Route::has('admin.analitik12'))
                <a class="admin-link" href="{{ route('admin.analitik12') }}"><span class="admin-link-icon" aria-hidden="true">↗</span><h3>Analitik pembelajaran</h3><p>Partisipasi, perbandingan pre-test dan post-test, serta ringkasan misi.</p><b>Lihat analitik →</b></a>
            @endif
            @if(\Illuminate\Support\Facades\Route::has('konten13.index'))
                <a class="admin-link" href="{{ route('konten13.index') }}"><span class="admin-link-icon lavender-icon" aria-hidden="true">✎</span><h3>Studio konten</h3><p>Periksa redaksi materi, tinjau pratinjau, dan kelola revisi.</p><b>Buka studio →</b></a>
            @endif
        </div></section>
    @else
        <a class="pill" href="{{ route('mahasiswa.dashboard') }}">Buka ruang belajar →</a>
    @endif
</div>
@endsection
