@if (request()->is('/'))
    <div class="cursor" popover="manual" aria-hidden="true">
      <div class="cursor-glow"></div>
      <div class="cursor-ring"></div>
      <div class="cursor-dot"></div>
    </div>
    <link rel="stylesheet" href="{{ asset('simpanghami/cursor.css') }}">
    <script defer src="{{ asset('simpanghami/cursor.js') }}?v=20261226d"></script>
@endif