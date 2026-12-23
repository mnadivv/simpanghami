<footer class="sh-site-footer" aria-label="Informasi SIMPANGHAMI">
    <div class="wrap sh-footer-inner">
        <div class="sh-footer-brand">
            <a class="logo sh-brand" href="{{ url('/') }}">
                <img width="42" height="42" src="{{ asset('simpanghami/logo.svg') }}" alt="">
                <span>SIMPANGHAMI</span>
            </a>
            <p>Ruang belajar literasi digital untuk mahasiswa. Latih cara berpikir, periksa bukti, pahami sebelum memilih.</p>
        </div>
        <nav class="sh-footer-nav" aria-label="Navigasi footer">
            <div class="sh-footer-group">
                <h2>Jelajahi</h2>
                <a href="{{ url('/') }}">Beranda <span aria-hidden="true">↗</span></a>
                <a href="{{ url('/') }}#misi">Demo simulasi <span aria-hidden="true">↗</span></a>
                <a href="{{ url('/') }}#cara">Cara belajar <span aria-hidden="true">↗</span></a>
                <a href="{{ url('/') }}#faq">FAQ <span aria-hidden="true">↗</span></a>
            </div>
            <div class="sh-footer-group">
                <h2>{{ auth()->user()?->role === 'admin' ? 'Ruang admin' : 'Ruang belajar' }}</h2>
                @if (auth()->user()?->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}">Dasbor admin <span aria-hidden="true">↗</span></a>
                    @if (\Illuminate\Support\Facades\Route::has('admin.analitik12'))
                        <a href="{{ route('admin.analitik12') }}">Analitik <span aria-hidden="true">↗</span></a>
                    @endif
                    @if (\Illuminate\Support\Facades\Route::has('konten13.index'))
                        <a href="{{ route('konten13.index') }}">Studio konten <span aria-hidden="true">↗</span></a>
                    @endif
                @elseif (auth()->check())
                    <a href="{{ route('mahasiswa.dashboard') }}">Dasbor mahasiswa <span aria-hidden="true">↗</span></a>
                    <a href="{{ route('mahasiswa.dashboard') }}#misi-belajar">Misi belajar <span aria-hidden="true">↗</span></a>
                    <a href="{{ route('mahasiswa.dashboard') }}#riwayat">Riwayat <span aria-hidden="true">↗</span></a>
                @else
                    <a href="{{ route('login') }}">Masuk <span aria-hidden="true">↗</span></a>
                    <a href="{{ route('register') }}">Daftar akun <span aria-hidden="true">↗</span></a>
                @endif
            </div>
        </nav>
        <div class="sh-footer-game">
            <div class="sh-footer-game-icon" aria-hidden="true">🕵️</div>
            <div class="sh-footer-game-copy">
                <p class="sh-footer-game-kicker">Game simulasi</p>
                <h3>Coba jadi detektif hoaks</h3>
                <p>Pilih bukti, alat, dan chat, lalu tentukan fakta atau hoaks.</p>
            </div>
            <a class="sh-footer-game-cta" href="{{ route('game-simulasi') }}">Mainkan Game Simulasi <span aria-hidden="true">↗</span></a>
        </div>
        <div class="sh-footer-bottom">
            <p>© {{ now()->year }} SIMPANGHAMI · Pendidikan &amp; literasi</p>
            <a href="#atas" class="sh-back-top">Kembali ke atas <span aria-hidden="true">↑</span></a>
        </div>
    </div>
</footer>