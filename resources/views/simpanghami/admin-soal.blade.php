<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Tambah soal · SIMPANGHAMI</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset('simpanghami/logo.svg') }}">
    <link rel="stylesheet" href="{{ asset('simpanghami/konten13.css') }}">
    <link rel="stylesheet" href="{{ asset('simpanghami/admin-studio.css') }}">
    <link rel="stylesheet" href="{{ asset('simpanghami/studio.css') }}">
    <link rel="stylesheet" href="{{ asset('simpanghami/nav-interaktif.css') }}">
    <link rel="stylesheet" href="{{ asset('simpanghami/motion.css') }}">
    <link rel="stylesheet" href="{{ asset('simpanghami/admin-buat.css') }}">
    <script defer src="{{ asset('simpanghami/nav-interaktif.js') }}?v=motion1"></script>
    <script defer src="{{ asset('simpanghami/motion.js') }}"></script>
    <script defer src="{{ asset('simpanghami/admin-buat.js') }}"></script>
</head>
<body id="atas" class="sh-admin-page">
    @include('simpanghami.partials.navigation', ['shAdminPage' => true])

    <main id="main-content" tabindex="-1">
        <section class="hero">
            <small>RUANG ADMIN &nbsp; / &nbsp; TAMBAH SOAL</small>
            <h1>Tambah soal</h1>
            <p>Buat kuis cerita baru atau kasus game detektif. Isi inti soal, kunci jawaban, dan bukti pendukungnya; struktur jalur sudah disiapkan.</p>
            <p><a class="text-btn" href="{{ route('admin.dashboard') }}">← Dasbor admin</a></p>
        </section>

        @if (session('admin_soal_created'))
            @php
                $created = session('admin_soal_created');
                $createdMessage = $created['type'] === 'misi' ? 'menjadi kuis cerita baru.' : 'menjadi kasus game detektif baru.';
                $createdLink = $created['type'] === 'misi' ? 'studio' : 'game';
            @endphp
            <div class="created-banner" role="status">
                <div>
                    <b>Berhasil.</b> {{ $created['title'] }} {{ $createdMessage }}
                </div>
                <a class="pill bright" href="{{ $created['url'] }}">Lihat {{ $createdLink }} →</a>
            </div>
        @endif

        @if ($errors->any())
            <div class="warn" role="alert">
                <strong>Belum bisa disimpan.</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="post" action="{{ route('admin.soal.store', ['jenis' => $jenis]) }}">
            @csrf
            <input type="hidden" name="jenis" value="{{ $jenis }}">

            <nav class="tabs" aria-label="Jenis soal">
                <a href="{{ route('admin.soal.create', ['jenis' => 'misi']) }}" class="{{ $jenis === 'misi' ? 'is-active' : '' }}" @if ($jenis === 'misi') aria-current="page" @endif>Kuis cerita</a>
                <a href="{{ route('admin.soal.create', ['jenis' => 'detektif']) }}" class="{{ $jenis === 'detektif' ? 'is-active' : '' }}" @if ($jenis === 'detektif') aria-current="page" @endif>Game detektif</a>
            </nav>

            @if ($jenis === 'misi')
                <section class="panel" aria-labelledby="misi-heading">
                    <div class="panel-head">
                        <div>
                            <h2 id="misi-heading">Kuis cerita</h2>
                            <p>Simulasi cerita dengan jalur benar dan jalur koreksi. Setiap langkah memakai 2 tindakan dan 2 bukti.</p>
                        </div>
                        <span class="soft-label">3 langkah + akhir</span>
                    </div>

                    <div class="grid two">
                        <label>Judul misi
                            <input name="title" required maxlength="120" value="{{ old('title') }}" placeholder="Contoh: Janji di Grup">
                        </label>
                        <label>Ringkasan misi
                            <textarea name="description" required rows="3" maxlength="1000" placeholder="Apa yang akan dibicarakan peserta?">{{ old('description') }}</textarea>
                        </label>
                        <label>Kompetensi
                            <select name="competency_id" required>
                                <option value="">Pilih kompetensi</option>
                                @foreach ($competencies as $competency)
                                    <option value="{{ $competency->id }}" @selected((string) old('competency_id') === (string) $competency->id)>{{ $competency->name }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label>Kesulitan
                            <select name="difficulty" required>
                                @foreach (['mudah' => 'Mudah', 'sedang' => 'Sedang', 'sulit' => 'Sulit'] as $value => $label)
                                    <option value="{{ $value }}" @selected(old('difficulty', 'sedang') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label class="check wide"><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" @checked(filter_var(old('is_active', 1), FILTER_VALIDATE_BOOLEAN))> Tampilkan ke mahasiswa setelah pre-test</label>
                    </div>

                    <p class="form-note">Struktur ini mengikuti misi yang sudah ada: langkah 1 menuju jalur benar (langkah 2) atau jalur koreksi (langkah 3); langkah 2 dan 3 berujung di akhir. Tindakan benar pada langkah 1 wajib menuju langkah 2, sedangkan tindakan salah menuju langkah 3.</p>

                    @foreach ($steps as $index => $step)
                        <fieldset class="step-card">
                            <legend>Langkah {{ $index + 1 }} · {{ ['Mulai', 'Jalur benar', 'Jalur koreksi'][$index] }}</legend>
                            <div class="grid two">
                                <label>Judul langkah
                                    <input name="steps[{{ $index }}][title]" required maxlength="120" value="{{ $step['title'] ?? '' }}">
                                </label>
                                <label>Pembahasan langkah
                                    <input name="steps[{{ $index }}][why]" required maxlength="2000" value="{{ $step['why'] ?? '' }}" placeholder="Mengapa pilihan ini tepat atau perlu ditinjau">
                                </label>
                                <label class="wide">Narasi langkah
                                    <textarea name="steps[{{ $index }}][content]" required rows="4" maxlength="5000">{{ $step['content'] ?? '' }}</textarea>
                                </label>
                            </div>

                            <h3>Tindakan</h3>
                            <div class="rows">
                                @foreach ($step['actions'] as $actionIndex => $action)
                                    <div class="row">
                                        <label>Tindakan {{ $actionIndex + 1 }}
                                            <textarea name="steps[{{ $index }}][actions][{{ $actionIndex }}][text]" required rows="2" maxlength="500">{{ $action['text'] ?? '' }}</textarea>
                                        </label>
                                        <label class="check"><input type="hidden" name="steps[{{ $index }}][actions][{{ $actionIndex }}][correct]" value="0"><input type="checkbox" name="steps[{{ $index }}][actions][{{ $actionIndex }}][correct]" value="1" @checked((string) ($action['correct'] ?? 0) === '1')> Tindakan tepat</label>
                                        <label>Menuju
                                            <select name="steps[{{ $index }}][actions][{{ $actionIndex }}][target]" required>
                                                @if ($index === 0)
                                                    <option value="next" @selected(($action['target'] ?? '') === 'next')>Langkah 2 · jalur benar</option>
                                                    <option value="retry" @selected(($action['target'] ?? '') === 'retry')>Langkah 3 · jalur koreksi</option>
                                                @else
                                                    <option value="end" @selected(($action['target'] ?? '') === 'end')>Akhir cerita</option>
                                                @endif
                                            </select>
                                        </label>
                                        <label>Umpan balik
                                            <input name="steps[{{ $index }}][actions][{{ $actionIndex }}][feedback]" required maxlength="500" value="{{ $action['feedback'] ?? '' }}" placeholder="Dampak keputusan ini">
                                        </label>
                                    </div>
                                @endforeach
                            </div>

                            <h3>Bukti</h3>
                            <div class="rows">
                                @foreach ($step['evidences'] as $evidenceIndex => $evidence)
                                    <div class="row">
                                        <label>Bukti {{ $evidenceIndex + 1 }}
                                            <input name="steps[{{ $index }}][evidences][{{ $evidenceIndex }}][text]" required maxlength="500" value="{{ $evidence['text'] ?? '' }}">
                                        </label>
                                        <label class="check"><input type="hidden" name="steps[{{ $index }}][evidences][{{ $evidenceIndex }}][correct]" value="0"><input type="checkbox" name="steps[{{ $index }}][evidences][{{ $evidenceIndex }}][correct]" value="1" @checked((string) ($evidence['correct'] ?? 0) === '1')> Bukti tepat</label>
                                    </div>
                                @endforeach
                            </div>
                        </fieldset>
                    @endforeach

                    <fieldset class="step-card">
                        <legend>Akhir cerita</legend>
                        <div class="grid two">
                            <label>Judul akhir
                                <input name="ending[title]" required maxlength="120" value="{{ old('ending.title') }}">
                            </label>
                            <label class="wide">Narasi akhir
                                <textarea name="ending[content]" required rows="3" maxlength="5000">{{ old('ending.content') }}</textarea>
                            </label>
                        </div>
                    </fieldset>
                </section>
            @else
                <section class="panel" aria-labelledby="detektif-heading">
                    <div class="panel-head">
                        <div>
                            <h2 id="detektif-heading">Game detektif</h2>
                            <p>Kasus baru dengan pesan, sumber, alat, kontak, dan temuan. Pastikan pola temuan cocok dengan tepat satu opsi.</p>
                        </div>
                        <span class="soft-label">1 kasus</span>
                    </div>

                    <div class="grid two">
                        <label>Judul kasus
                            <input name="title" required maxlength="120" value="{{ old('title') }}" placeholder="Contoh: Dokumen Palsu">
                        </label>
                        <label>Slug
                            <input name="slug" id="slug" maxlength="120" value="{{ old('slug') }}" placeholder="Otomatis dari judul">
                            <small>Kosongkan untuk membuat dari judul.</small>
                        </label>
                        <label>Pesan pembuka
                            <textarea name="message" required rows="3" maxlength="2000">{{ old('message') }}</textarea>
                        </label>
                        <label>Gambar kasus
                            <select name="image" required>
                                @foreach ($images as $path => $label)
                                    <option value="{{ $path }}" @selected(old('image', 'detective/berita.svg') === $path)>{{ $label }} · {{ $path }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label>Putusan benar
                            <select name="correct_verdict" required>
                                <option value="hoax" @selected(old('correct_verdict', 'hoax') === 'hoax')>Hoaks</option>
                                <option value="fact" @selected(old('correct_verdict') === 'fact')>Fakta</option>
                            </select>
                        </label>
                        <label>Soal akhir
                            <input name="question" required maxlength="500" value="{{ old('question') }}" placeholder="Contoh: Tahun berapa foto itu diambil?">
                        </label>
                        <label>Pola temuan (regex)
                            <input name="finding_pattern" required maxlength="500" value="{{ old('finding_pattern') }}" placeholder="Contoh: ^2021$">
                            <small>Tepat satu nilai temuan harus cocok dengan pola ini.</small>
                        </label>
                        <label>Urutan kasus
                            <input name="sort_order" type="number" min="0" max="65535" value="{{ old('sort_order', '') }}" placeholder="Kosong = otomatis">
                        </label>
                        <label class="check wide"><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" @checked(filter_var(old('is_active', 1), FILTER_VALIDATE_BOOLEAN))> Kasus aktif dan tampil di game</label>
                    </div>

                    <label>Pembahasan
                        <textarea name="explanation" required rows="3" maxlength="2000">{{ old('explanation') }}</textarea>
                    </label>

                    <h3>Temuan</h3>
                    <p class="form-note">Nilai adalah yang dikirim saat memilih temuan; label adalah teks yang dilihat pemain. Pola temuan harus cocok dengan tepat satu nilai.</p>
                    <div class="rows" data-rows="finding">
                        @foreach ($findingOptions as $index => $option)
                            <div class="row">
                                <label>Nilai <input name="finding_options[{{ $index }}][value]" required maxlength="200" value="{{ $option['value'] ?? '' }}"></label>
                                <label>Label <input name="finding_options[{{ $index }}][label]" required maxlength="200" value="{{ $option['label'] ?? '' }}"></label>
                            </div>
                        @endforeach
                    </div>
                    <button type="button" class="secondary-btn" data-add="finding">Tambah temuan</button>

                    <h3>Sumber web</h3>
                    <p class="form-note">Pola adalah regex yang dicocokkan dengan kata kunci yang diketik pengguna. Minimal satu sumber.</p>
                    <div class="rows" data-rows="sources">
                        @foreach ($sources as $index => $source)
                            <div class="row">
                                <label>Judul <input name="sources[{{ $index }}][title]" required maxlength="200" value="{{ $source['title'] ?? '' }}"></label>
                                <label>Pola <input name="sources[{{ $index }}][pattern]" required maxlength="500" value="{{ $source['pattern'] ?? '' }}" placeholder="Contoh: banjir|rektorat"></label>
                                <label>Isi <textarea name="sources[{{ $index }}][body]" required rows="3" maxlength="2000">{{ $source['body'] ?? '' }}</textarea></label>
                            </div>
                        @endforeach
                    </div>
                    <button type="button" class="secondary-btn" data-add="sources">Tambah sumber</button>

                    <h3>Alat</h3>
                    <div class="grid two">
                        <label>Nama alat <input name="tool[name]" required maxlength="120" value="{{ old('tool.name') }}"></label>
                        <label>Prompt alat <input name="tool[prompt]" required maxlength="200" value="{{ old('tool.prompt') }}" placeholder="Contoh: Ketik tahun foto"></label>
                        <label>Jenis input
                            <select name="tool[input_type]" required>
                                <option value="text" @selected(old('tool.input_type', 'text') === 'text')>Teks</option>
                                <option value="date" @selected(old('tool.input_type') === 'date')>Tanggal</option>
                            </select>
                        </label>
                    </div>
                    <div class="rows" data-rows="tool_options">
                        @foreach ($toolOptions as $index => $option)
                            <div class="row">
                                <label>Pola <input name="tool_options[{{ $index }}][pattern]" required maxlength="500" value="{{ $option['pattern'] ?? '' }}"></label>
                                <label>Hasil <input name="tool_options[{{ $index }}][result]" required maxlength="1000" value="{{ $option['result'] ?? '' }}"></label>
                                <label class="check"><input type="hidden" name="tool_options[{{ $index }}][fallback]" value="0"><input type="checkbox" name="tool_options[{{ $index }}][fallback]" value="1" @checked((string) ($option['fallback'] ?? 0) === '1')> Fallback</label>
                            </div>
                        @endforeach
                    </div>
                    <button type="button" class="secondary-btn" data-add="tool_options">Tambah opsi alat</button>

                    <h3>Kontak</h3>
                    <label class="short-label">Nama kontak <input name="chat[contact]" required maxlength="120" value="{{ old('chat.contact') }}"></label>
                    <div class="rows" data-rows="chat_replies">
                        @foreach ($chatReplies as $index => $reply)
                            <div class="row">
                                <label>Pola <input name="chat_replies[{{ $index }}][pattern]" required maxlength="500" value="{{ $reply['pattern'] ?? '' }}"></label>
                                <label>Jawaban <input name="chat_replies[{{ $index }}][answer]" required maxlength="1000" value="{{ $reply['answer'] ?? '' }}"></label>
                                <label class="check"><input type="hidden" name="chat_replies[{{ $index }}][fallback]" value="0"><input type="checkbox" name="chat_replies[{{ $index }}][fallback]" value="1" @checked((string) ($reply['fallback'] ?? 0) === '1')> Fallback</label>
                            </div>
                        @endforeach
                    </div>
                    <button type="button" class="secondary-btn" data-add="chat_replies">Tambah balasan</button>

                    <p class="form-note">Baris terakhir alat dan kontak wajib Fallback. Pola harus regex valid; gunakan pola sederhana seperti <code>banjir|genang</code> atau <code>^2021$</code>.</p>
                </section>
            @endif

            <div class="form-actions">
                <button class="primary-btn" type="submit">{{ $jenis === 'misi' ? 'Simpan kuis cerita' : 'Simpan kasus game detektif' }} <span>→</span></button>
                <a class="text-btn" href="{{ route('admin.dashboard') }}">Batal</a>
            </div>
        </form>
    </main>

    @include('simpanghami.partials.footer')

    <template data-template="finding">
        <div class="row">
            <label>Nilai <input name="finding_options[__i__][value]" required maxlength="200" value=""></label>
            <label>Label <input name="finding_options[__i__][label]" required maxlength="200" value=""></label>
        </div>
    </template>
    <template data-template="sources">
        <div class="row">
            <label>Judul <input name="sources[__i__][title]" required maxlength="200" value=""></label>
            <label>Pola <input name="sources[__i__][pattern]" required maxlength="500" value=""></label>
            <label>Isi <textarea name="sources[__i__][body]" required rows="3" maxlength="2000"></textarea></label>
        </div>
    </template>
    <template data-template="tool_options">
        <div class="row">
            <label>Pola <input name="tool_options[__i__][pattern]" required maxlength="500" value=""></label>
            <label>Hasil <input name="tool_options[__i__][result]" required maxlength="1000" value=""></label>
            <label class="check"><input type="hidden" name="tool_options[__i__][fallback]" value="0"><input type="checkbox" name="tool_options[__i__][fallback]" value="1" checked> Fallback</label>
        </div>
    </template>
    <template data-template="chat_replies">
        <div class="row">
            <label>Pola <input name="chat_replies[__i__][pattern]" required maxlength="500" value=""></label>
            <label>Jawaban <input name="chat_replies[__i__][answer]" required maxlength="1000" value=""></label>
            <label class="check"><input type="hidden" name="chat_replies[__i__][fallback]" value="0"><input type="checkbox" name="chat_replies[__i__][fallback]" value="1" checked> Fallback</label>
        </div>
    </template>
</body>
</html>