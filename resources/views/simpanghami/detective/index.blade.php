@extends('simpanghami.frame')

@section('title', 'Game Simulasi Digital')

@section('pageclass', 'detective-page')

@push('head')
    <link rel="stylesheet" href="{{ asset('simpanghami/detective/detective.css') }}">
@endpush

@section('content')
    <div class="wrap detective-shell">
        <section class="detective-intro">
            <p class="detective-eyebrow">Simulasi kasus fiktif</p>
            <h1>Game Simulasi Digital</h1>
            <p class="detective-lead">Periksa pesan, cari bukti di web, pakai alat, dan tanyakan ke kontak. Lalu putuskan: ini fakta atau hoaks?</p>
            <p class="detective-hint">Tujuh kasus fiktif. Ketuk gambar untuk memperbesar.</p>
        </section>

        <div id="detective-app" class="detective-app" data-auth="{{ auth()->check() ? '1' : '0' }}" data-login-url="{{ route('login') }}"></div>

        <script type="application/json" id="detective-data">@json($cases)</script>
        <script type="application/json" id="detective-scores">@json($scores)</script>
        <script type="application/json" id="detective-completed">@json($completed)</script>

        <noscript>
            <p class="detective-noscript">Aktifkan JavaScript untuk bermain simulasi ini.</p>
        </noscript>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('simpanghami/detective/detective.js') }}" defer></script>
@endpush