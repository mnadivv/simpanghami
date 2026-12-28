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
@if (session('error'))
    <div role="alert">{{ session('error') }}</div>
@endif
<form method="post" action="{{ route($register ? 'register' : 'login') }}">
    @csrf
    @if (! $register && request()->filled('redirect'))
        <input type="hidden" name="redirect" value="{{ request('redirect') }}">
    @endif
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
@if (! $register)
    <div class="auth-divider"><span>atau</span></div>
    <a class="google-btn" href="{{ route('auth.google.redirect') }}">
        <svg viewBox="0 0 48 48" aria-hidden="true"><path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/><path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/><path fill="#FBBC05" d="M10.53 28.59A14.5 14.5 0 0 1 9.78 24c0-1.6.2-3.14.56-4.59l-7.97-6.19A23.94 23.94 0 0 0 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/><path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.97 6.19C6.51 42.62 14.62 48 24 48z"/></svg>
        Masuk dengan Google
    </a>
@endif
<div class="switch">
    @if ($register)
        Sudah punya akun? <a href="{{ route('login') }}">Masuk</a>
    @else
        Belum punya akun? <a href="{{ route('register') }}">Daftar</a>
    @endif
</div>
</div><div class="companion"><img src="{{ asset('simpanghami/hero.svg') }}" alt=""><h2>Pahami sebelum memilih.</h2><p>Mulai dengan kasus kampus yang dekat dengan keseharianmu, lalu lihat perkembanganmu.</p><a class="learn" href="{{ url('/') }}#misi">Coba simulasi mini ↗</a></div></div>
@endsection
