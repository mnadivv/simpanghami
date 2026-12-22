<link rel="stylesheet" href="{{ asset('simpanghami/jalur14.css') }}">
@if ($area14 === 'student')
    <nav class="sh14" data-jump14 aria-label="Pintasan ruang latihan" hidden></nav>
    <script src="{{ asset('simpanghami/jalur14.js') }}?v=motion1" defer></script>
@elseif (auth()->user()?->role === 'admin')
    <nav class="sh14" aria-label="Pintasan admin">
        @if (\Illuminate\Support\Facades\Route::has('admin.analitik12'))
            <a href="{{ route('admin.analitik12') }}" @if ($area14 === 'analitik12') aria-current="page" @endif>Analitik</a>
        @endif
        @if (\Illuminate\Support\Facades\Route::has('konten13.index'))
            <a href="{{ route('konten13.index') }}" @if ($area14 === 'konten13') aria-current="page" @endif>Studio konten</a>
        @endif
    </nav>
@endif
