@php
    $shRole = auth()->user()?->role;
    $shAdmin = $shRole === 'admin';
    $shStudent = auth()->check() && !$shAdmin;
    $shHome = request()->is('/');
    $shStudentHome = request()->routeIs('mahasiswa.dashboard');
    $shPublic = $shHome || !auth()->check();
    $shStudentArea = $shStudent && !$shPublic;
    $shAdminArea = $shAdmin && !$shPublic;
    $shBrandHref = $shPublic ? url('/') : ($shAdmin ? route('admin.dashboard') : route('mahasiswa.dashboard'));
    $shBrandLabel = $shPublic ? 'Beranda' : ($shAdmin ? 'Dasbor admin' : 'Ruang belajar');
    $shLinks = [];
    $shContextHref = null;
    $shContextLabel = null;
    $shContextNote = null;
    $shGameSimulasiHref = null;
    if ($shPublic) {
        $shLinks = [
            ['Beranda', url('/').'#atas', $shHome, 'atas'],
            ['Simulasi mini', url('/').'#misi', false, 'misi'],
            ['Cara belajar', url('/').'#cara', false, 'cara'],
            ['FAQ', url('/').'#faq', false, 'faq'],
        ];
        if (auth()->check()) {
            $shContextHref = $shAdmin ? route('admin.dashboard') : route('mahasiswa.dashboard');
            $shContextLabel = $shAdmin ? 'Dasbor admin' : 'Ruang belajar';
        }
    } elseif ($shAdminArea) {
        $shLinks[] = ['Dasbor admin', route('admin.dashboard'), request()->routeIs('admin.dashboard'), null];
        if (\Illuminate\Support\Facades\Route::has('admin.analitik12')) {
            $shLinks[] = ['Analitik', route('admin.analitik12'), request()->routeIs('admin.analitik12'), null];
        }
        if (\Illuminate\Support\Facades\Route::has('konten13.index')) {
            $shLinks[] = ['Studio konten', route('konten13.index'), request()->routeIs('konten13.*'), null];
        }
        $shContextHref = url('/');
        $shContextLabel = 'Lihat situs';
    } elseif ($shStudentArea) {
        $shDashboardHref = $shStudentHome ? request()->fullUrl() : route('mahasiswa.dashboard');
        $shLinks = [
            ['Ringkasan', $shDashboardHref.'#atas', $shStudentHome || request()->routeIs('asesmen.*'), $shStudentHome ? 'atas' : null],
            ['Misi belajar', $shDashboardHref.'#misi-belajar', request()->routeIs('misi.*'), 'misi-belajar'],
            ['Riwayat', $shDashboardHref.'#riwayat', false, 'riwayat'],
        ];
        $shContextHref = url('/').'#misi';
        $shContextLabel = 'Demo simulasi';
        $shContextNote = 'Skor tidak disimpan';
        $shGameSimulasiHref = route('game-simulasi');
    }
@endphp
<a class="skip-link sh-skip" href="#main-content">Lewati ke konten</a>
<header class="sh-site-header">
    <div class="wrap bar sh-header-inner">
        <a href="{{ $shBrandHref }}" class="logo sh-brand" aria-label="SIMPANGHAMI — {{ $shBrandLabel }}">
            <img width="39" height="39" src="{{ asset('simpanghami/logo.svg') }}" alt="">
            <span>SIMPANGHAMI</span>
        </a>
        <nav id="nav" aria-label="{{ $shStudentArea ? 'Navigasi ruang belajar' : ($shAdminArea ? 'Navigasi admin' : 'Navigasi situs publik') }}">
            @foreach ($shLinks as [$label, $href, $current, $section])
                <a href="{{ $href }}" @if($current) aria-current="page" @endif @if($section) data-section="{{ $section }}" @endif>{{ $label }}</a>
            @endforeach
            @guest
                <a class="sh-mobile-account" href="{{ route('login') }}" @if(request()->routeIs('login')) aria-current="page" @endif>Masuk</a>
                <a class="sh-mobile-account" href="{{ route('register') }}" @if(request()->routeIs('register')) aria-current="page" @endif>Daftar</a>
            @endguest
            @if ($shGameSimulasiHref)
                <a class="sh-mobile-context" href="{{ $shGameSimulasiHref }}">
                    <span class="sh-context-copy">Game Simulasi</span>
                    <span class="sh-context-arrow" aria-hidden="true">↗</span>
                </a>
            @endif
            @if ($shContextHref)
                <a class="sh-mobile-context" href="{{ $shContextHref }}">
                    <span class="sh-context-copy">{{ $shContextLabel }} @if($shContextNote)<small>{{ $shContextNote }}</small>@endif</span>
                    <span class="sh-context-arrow" aria-hidden="true">↗</span>
                </a>
            @endif
        </nav>
        <div class="actions sh-header-actions">
            @auth
                @if ($shGameSimulasiHref)
                    <a class="sh-header-context sh-context-secondary" href="{{ $shGameSimulasiHref }}">
                        <span class="sh-context-copy">Game Simulasi</span>
                        <span class="sh-context-arrow" aria-hidden="true">↗</span>
                    </a>
                @endif
                @if ($shContextHref)
                    <a class="sh-header-context {{ $shPublic ? 'pill sh-header-cta sh-context-primary' : 'sh-context-secondary' }}" href="{{ $shContextHref }}">
                        <span class="sh-context-copy">{{ $shContextLabel }} @if($shContextNote)<small>{{ $shContextNote }}</small>@endif</span>
                        <span class="sh-context-arrow" aria-hidden="true">↗</span>
                    </a>
                @endif
            @else
                <a class="signin sh-header-signin" href="{{ route('login') }}" @if(request()->routeIs('login')) aria-current="page" @endif>Masuk</a>
                <a class="pill sh-header-cta sh-register" href="{{ route('register') }}" @if(request()->routeIs('register')) aria-current="page" @endif>Daftar <span aria-hidden="true">↗</span></a>
            @endauth
            <button id="menu" type="button" aria-controls="nav" aria-expanded="false" aria-label="Buka menu navigasi" hidden>
                <span class="sh-menu-lines" aria-hidden="true"><i></i><i></i><i></i></span>
            </button>
        </div>
    </div>
</header>
