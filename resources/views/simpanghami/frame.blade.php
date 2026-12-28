<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield('title') · SIMPANGHAMI</title>
<meta name="theme-color" content="#f8faf4">
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="icon" href="{{ asset('simpanghami/logo.svg') }}">
<link rel="stylesheet" href="{{ asset('simpanghami/site.css') }}?v=20261226i">
<link rel="stylesheet" href="{{ asset('simpanghami/tour.css') }}?v=20261227c">
<link rel="stylesheet" href="{{ asset('simpanghami/studio.css') }}?v=20261228a">
<script defer src="{{ asset('simpanghami/site.js') }}?v=nav1"></script>
<script defer src="{{ asset('simpanghami/studio.js') }}"></script>
<link rel="stylesheet" href="{{ asset('simpanghami/nav-interaktif.css') }}">
<script defer src="{{ asset('simpanghami/nav-interaktif.js') }}?v=motion1"></script>
<link rel="stylesheet" href="{{ asset('simpanghami/motion.css') }}">
<script defer src="{{ asset('simpanghami/motion.js') }}"></script>
@stack('head')
</head>
<body id="atas" class="@yield('pageclass')">
    @include('simpanghami.partials.navigation')
    <main id="main-content" tabindex="-1">@yield('content')</main>
    @include('simpanghami.partials.footer')
    @include('simpanghami.partials.cursor')
    <div id="tour" class="tour-root" hidden>
        <div class="tour-backdrop" aria-hidden="true"></div>
        <div class="tour-ring" aria-hidden="true"></div>
        <div class="tour-card" role="dialog" aria-modal="true" aria-labelledby="tour-title" aria-describedby="tour-text" tabindex="-1">
            <button class="tour-close" type="button" data-tour-skip aria-label="Tutup tutorial">×</button>
            <div class="tour-scroll">
                <p class="tour-kicker" data-tour-kicker></p>
                <h2 id="tour-title" data-tour-title tabindex="-1"></h2>
                <div class="tour-points" data-tour-points hidden></div>
                <p class="tour-text" id="tour-text" data-tour-text></p>
            </div>
            <div class="tour-foot">
                <div class="tour-dots" data-tour-dots aria-hidden="true"></div>
                <div class="tour-actions">
                    <button class="tour-skip" type="button" data-tour-skip data-tour-skip-text>Lewati</button>
                    <button class="pill tour-next" type="button" data-tour-next>Lanjut →</button>
                </div>
            </div>
        </div>
    </div>
    <script defer src="{{ asset('simpanghami/tour.js') }}?v=20261227f"></script>
    @stack('scripts')
</body>
</html>
