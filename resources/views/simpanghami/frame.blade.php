<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield('title') · SIMPANGHAMI</title>
<meta name="theme-color" content="#f8faf4">
<link rel="icon" href="{{ asset('simpanghami/logo.svg') }}">
<link rel="stylesheet" href="{{ asset('simpanghami/site.css') }}">
<script defer src="{{ asset('simpanghami/site.js') }}"></script>
</head>
<body id="atas">
<header>
 <div class="wrap bar">
 <a href="{{ url('/') }}" class="logo"><img width="39" height="39" src="{{ asset('simpanghami/logo.svg') }}" alt="">SIMPANGHAMI</a>
 <nav id="nav"><a href="{{ url('/') }}#atas">Beranda</a><a href="{{ url('/') }}#misi">Simulasi</a><a href="{{ url('/') }}#cara">Cara belajar</a><a href="{{ url('/') }}#faq">FAQ</a></nav>
 <div class="actions">
 @auth
 <a class="pill" href="{{ route('dashboard') }}">Dasbor <span>↗</span></a>
 @else
 <a class="signin" href="{{ route('login') }}">Masuk</a>
 <a class="pill" href="{{ route('register') }}">Daftar <span>↗</span></a>
 @endauth
 <button id="menu" aria-controls="nav" aria-expanded="false" aria-label="Menu navigasi"><svg width="22" height="22" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M2 7h20M2 16h20"/></svg></button>
 </div>
 </div>
</header>
<main>@yield('content')</main>
<footer><div class="wrap bar"><strong>SIMPANGHAMI</strong><span>Latihan literasi digital untuk mahasiswa</span><a href="#atas">Kembali ke atas ↑</a></div></footer>
@include('simpanghami.partials.cursor')
</body>
</html>
