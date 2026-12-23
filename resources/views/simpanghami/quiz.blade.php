@extends('simpanghami.frame')
@section('title', $type === 'pre' ? 'Pre-test' : 'Post-test')
@section('pageclass', 'practice-page')
@section('content')
<div class="wrap practice-shell" data-reading>
    <div class="practice-top">
        <a class="back-link" href="{{ route('mahasiswa.dashboard') }}">← Ruang belajar</a>
        <div class="reading-tools"><button type="button" data-large-text hidden aria-pressed="false" title="Perbesar teks">Aa+</button><button type="button" data-focus-mode hidden aria-pressed="false">Mode fokus</button></div>
    </div>
    <section class="practice-header">
        <div><p class="eyebrow">{{ $type === 'pre' ? 'Pre-test · Sebelum latihan' : 'Post-test · Sesudah latihan' }}</p><h1>{{ $type === 'pre' ? 'Mulai mengenali kemampuanmu' : 'Uji pemahamanmu' }}</h1></div>
        <div class="question-count"><strong>{{ str_pad($done+1,2,'0',STR_PAD_LEFT) }}</strong><span>/ 10 soal</span></div>
        <div class="steps-progress" aria-label="{{ $done }} dari 10 jawaban tersimpan">
            @foreach(range(1,10) as $step)
                <span class="{{ $step <= $done ? 'complete' : ($step === $done+1 ? 'current' : '') }}"></span>
            @endforeach
        </div>
        <p class="save-note">✓ {{ $done }} jawaban tersimpan · Kamu bisa kembali kapan saja.</p>
    </section>
    <div class="practice-grid">
        <div>
            @if ($errors->any())<p role="alert">{{ $errors->first() }}</p>@endif
            <form class="quiz-card interactive-form" data-answer method="post" action="{{ route('asesmen.save',$type) }}">
                @csrf
                <input type="hidden" name="question" value="{{ $question->id }}">
                <fieldset>
                    <legend><span class="question-label">Soal {{ $done+1 }}</span>{{ $question->question_text }}</legend>
                    <p class="choose-label">Pilih satu jawaban yang menurutmu paling tepat.</p>
                    @foreach ($question->questionOptions->sortBy('id') as $option)
                        <label class="select-option">
                            <input type="radio" required name="option" value="{{ $option->id }}" @checked(old('question') == $question->id && old('option') == $option->id)>
                            <span class="option-letter" aria-hidden="true">{{ chr(64+$loop->iteration) }}</span><span class="option-text">{{ $option->option_text }}</span><span class="selected-mark" aria-hidden="true">✓</span>
                        </label>
                    @endforeach
                </fieldset>
                <div class="answer-footer"><span data-answer-status role="status">Pilih satu jawaban.</span><button class="primary-btn" type="submit">{{ $done === 9 ? 'Simpan dan selesai' : 'Simpan dan lanjut' }} <span>→</span></button></div>
            </form>
        </div>
        <aside class="study-aside">
            <div class="study-card"><img src="{{ asset('simpanghami/hero.svg') }}" width="620" height="540" alt=""><h3>Belajar dengan tenang.</h3><p>Tidak ada batas waktu. Baca situasi dengan cermat dan pertimbangkan setiap pilihan.</p></div>
            <div class="study-note"><b>Sebelum lanjut</b><p>Jawaban yang dikirim tidak dapat diubah. Pembahasan tersedia setelah post-test.</p></div>
        </aside>
    </div>
</div>
@endsection
