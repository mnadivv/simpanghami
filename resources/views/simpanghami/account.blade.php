@extends('simpanghami.frame')
@section('title', $register ? 'Daftar' : 'Masuk')
@section('pageclass', 'account-page')
@section('content')
<div class="wrap account"><div class="panel">
<small>LITERASI DIGITAL</small>
<h1>{{ $register ? 'Buat akun mahasiswa' : 'Selamat datang' }}</h1>
<p>{{ $register ? 'Daftar untuk menyimpan perkembangan belajarmu.' : 'Masuk untuk membuka dasbor kamu.' }}</p>
@if ($errors->any())
    <div role="alert">{{ $errors->first() }}</div>
@endif
<form method="post" action="{{ route($register ? 'register' : 'login') }}">
    @csrf
    @if ($register)
        <label for="name">Nama lengkap</label>
        <input required id="name" name="name" autocomplete="name" maxlength="100" value="{{ old('name') }}">
    @endif
    <label for="email">Email</label>
    <input required type="email" id="email" autocomplete="email" name="email" value="{{ old('email') }}" maxlength="255">
    <label for="password">Kata sandi</label>
    <div class="password-field"><input required type="password" name="password" id="password" autocomplete="{{ $register ? 'new-password' : 'current-password' }}" placeholder="{{ $register ? 'Minimal 12 karakter' : 'Masukkan kata sandi' }}"><button type="button" class="password-toggle" data-toggle-password aria-controls="password" aria-pressed="false" hidden>Tampilkan</button></div>
    @if ($register)
        <label for="confirmation">Ulangi kata sandi</label>
        <input required type="password" name="password_confirmation" autocomplete="new-password" id="confirmation">
    @endif
    <button type="submit">{{ $register ? 'Buat akun' : 'Masuk' }} →</button>
</form>
<div class="switch">
    @if ($register)
        Sudah punya akun? <a href="{{ route('login') }}">Masuk</a>
    @else
        Belum punya akun? <a href="{{ route('register') }}">Daftar</a>
    @endif
</div>
</div><div class="companion"><img src="{{ asset('simpanghami/hero.svg') }}" alt=""><h2>Pahami sebelum memilih.</h2><p>Mulai dengan kasus kampus yang dekat dengan keseharianmu, lalu lihat perkembanganmu.</p><a class="learn" href="{{ url('/') }}#misi">Coba simulasi mini ↗</a></div></div>
@endsection
