<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield('title') · SIMPANGHAMI</title>
<meta name="theme-color" content="#f8faf4">
<link rel="icon" href="{{ asset('simpanghami/logo.svg') }}">
<link rel="stylesheet" href="{{ asset('simpanghami/site.css') }}">
<link rel="stylesheet" href="{{ asset('simpanghami/studio.css') }}">
<script defer src="{{ asset('simpanghami/site.js') }}?v=nav1"></script>
<script defer src="{{ asset('simpanghami/studio.js') }}"></script>
<link rel="stylesheet" href="{{ asset('simpanghami/nav-interaktif.css') }}">
<script defer src="{{ asset('simpanghami/nav-interaktif.js') }}?v=motion1"></script>
<link rel="stylesheet" href="{{ asset('simpanghami/motion.css') }}">
<script defer src="{{ asset('simpanghami/motion.js') }}"></script>
</head>
<body id="atas" class="@yield('pageclass')">
    @include('simpanghami.partials.navigation')
    <main id="main-content" tabindex="-1">@yield('content')</main>
    @include('simpanghami.partials.footer')
    @include('simpanghami.partials.cursor')
</body>
</body>
</html>
