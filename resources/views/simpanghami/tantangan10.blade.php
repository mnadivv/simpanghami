@php
    $ready11 = auth()->check() && auth()->user()->role === 'mahasiswa'
        && \Illuminate\Support\Facades\Route::has('tantangan11.store')
        && \Illuminate\Support\Facades\Schema::hasTable('tantangan_attempts');
@endphp
<link rel="stylesheet" href="{{ asset('simpanghami/tantangan10.css') }}">
<details class="sh10">
    <summary>Tantangan 60 Detik <span>Latihan opsional</span></summary>
    <div class="sh10-main">
        <p>Tiga situasi kampus, sekitar satu menit per kasus. Tidak ada batas waktu. Latihan ini tidak memengaruhi nilai misi.</p>
        <div data-sh10></div>
        @if ($ready11)
            <section data-sh11 data-url="{{ route('tantangan11.store', [], false) }}"
                     data-token="{{ csrf_token() }}"
                     data-history="{{ json_encode(\App\Models\TantanganAttempt::recentFor(auth()->user())) }}">
            </section>
        @else
            <p>Mode sementara. Penyimpanan riwayat belum tersedia untuk akun ini.</p>
        @endif
        <noscript>Aktifkan JavaScript untuk memulai latihan ini.</noscript>
    </div>
</details>
<script defer src="{{ asset('simpanghami/tantangan11.js') }}"></script>
