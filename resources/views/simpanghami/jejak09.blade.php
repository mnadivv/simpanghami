@php
    $jejak = app(\App\Services\JejakMisi::class)->ringkas($user, $missions);
    $totalJejak = array_sum(array_column($jejak, 'count'));
@endphp
<link rel="stylesheet" href="{{ asset('simpanghami/jejak09.css') }}">
<details class="sh09">
    <summary>Jejak perkembangan <span>{{ $totalJejak }} percobaan selesai</span></summary>
    <div class="sh09-body">
        @if (!$totalJejak)
            <p>Selesaikan misi pertamamu untuk melihat skor. Ulangi misi yang sama untuk membandingkan hasilnya.</p>
        @else
            <p>Skor simulasi dari seluruh riwayat misi aktif. Setiap misi dinilai dari 0 sampai 100.</p>
            <div class="sh09-chart" hidden>
                <svg viewBox="0 0 300 300" aria-hidden="true"></svg>
                <div>
                    <h3>Peta skor per misi</h3>
                    <p>Nomor di grafik mengikuti urutan misi di bawah. Makin jauh dari pusat, makin tinggi skormu.</p>
                    <label><input type="checkbox" checked> <i></i> Pertama</label>
                    <label><input type="checkbox" checked> <i></i> Terbaru</label>
                </div>
            </div>
            <p class="sh09-note">Grafik radar terbuka setelah kamu menyelesaikan semua misi aktif, dengan minimal tiga misi.</p>
            @foreach ($jejak as $row)
                <div class="sh09-row" data-first="{{ $row['first'] }}" data-last="{{ $row['last'] }}">
                    <b>{{ $loop->iteration }} · {{ $row['title'] }}</b>
                    @if ($row['count'])
                        <p>{{ $row['count'] }} kali selesai · Tertinggi {{ $row['best'] }}/100</p>
                        @foreach (['first' => 'Pertama', 'last' => 'Terbaru'] as $key => $label)
                            <div class="sh09-bar">
                                {{ $label }}
                                <meter min="0" max="100" value="{{ $row[$key] }}" aria-label="{{ $label }}"></meter>
                                <strong>{{ $row[$key] }}</strong>
                            </div>
                        @endforeach
                        @php
                            $delta = round($row['last'] - $row['first'], 2);
                        @endphp
                        @if ($row['count'] === 1)
                            <p>Ulangi misi untuk melihat perubahan skor.</p>
                        @elseif ($delta > 0)
                            <p>Naik {{ $delta }} poin. Coba ingat bukti apa yang mengubah keputusanmu.</p>
                        @elseif ($delta < 0)
                            <p>Turun {{ abs($delta) }} poin. Buka kedua percobaan di riwayat dan bandingkan alasanmu.</p>
                        @else
                            <p>Skor tetap. Bandingkan pilihanmu di riwayat untuk melihat apakah caramu mengambil keputusan berubah.</p>
                        @endif
                    @else
                        <p>Belum ada percobaan yang selesai.</p>
                    @endif
                </div>
            @endforeach
            <script defer src="{{ asset('simpanghami/jejak09.js') }}"></script>
        @endif
    </div>
</details>
@include('simpanghami.tantangan10')
