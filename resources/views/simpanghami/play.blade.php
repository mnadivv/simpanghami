@extends('simpanghami.frame')
@section('title', $attempt->mission->title)
@section('pageclass', 'practice-page')
@section('content')
<div class="wrap practice-shell" data-reading>
    <div class="practice-top">
        <a class="back-link" href="{{ route('mahasiswa.dashboard') }}">← Ruang belajar</a>
        <div class="reading-tools"><button type="button" data-large-text hidden aria-pressed="false" title="Perbesar teks">Aa+</button><button type="button" data-focus-mode hidden aria-pressed="false">Mode fokus</button></div>
    </div>
    <section class="practice-header">
        <div><p class="eyebrow">{{ $attempt->mission->competency->name }} · Simulasi fiktif</p><h1>{{ $attempt->mission->title }}</h1></div>
        <div class="question-count"><strong>0{{ $rows->count()+1 }}</strong><span>/ 2 keputusan</span></div>
        <div class="steps-progress" aria-label="{{ $rows->count() }} dari 2 keputusan tersimpan">
            @foreach(range(1,2) as $step)<span class="{{ $step <= $rows->count() ? 'complete' : ($step === $rows->count()+1 ? 'current' : '') }}"></span>@endforeach
        </div>
        <p class="save-note">✓ {{ $rows->count() }} keputusan tersimpan</p>
    </section>
    @if ($errors->any())<p role="alert">{{ $errors->first() }}</p>@endif
    <div class="practice-grid scenario-grid">
        <aside class="scenario-context" aria-label="Situasi">
            <section class="case-paper">
                <div class="case-top"><span class="case-person" aria-hidden="true">↗</span><div><b>Situasi {{ $rows->count()+1 }}</b><small>Kasus fiktif kehidupan kampus</small></div></div>
                @if ($rows->isNotEmpty() && $rows->last()->choice?->consequence)
                <div class="consequence"><b>Dampak keputusan sebelumnya</b><p>{{ $rows->last()->choice->consequence }}</p></div>
                @endif
                <h2>{{ $node->title }}</h2>
                <p class="case-content">{{ $node->content }}</p>
                <div class="case-tip">Perhatikan sumber informasi, konteks, serta risiko sebelum memilih.</div>
            </section>
            <section class="study-note"><b>Tiga hal yang dinilai</b><ol><li>Tindakan yang kamu pilih</li><li>Bukti yang mendukung tindakan</li><li>Keyakinan untuk refleksi</li></ol><p>Keyakinan tidak menambah atau mengurangi skor.</p></section>
        </aside>
        <form class="quiz-card interactive-form" data-answer method="post" action="{{ route('misi.answer',$attempt->id) }}">
            @csrf
            <input type="hidden" name="node" value="{{ $node->id }}">
            <fieldset>
                <legend><span class="question-label">Tindakan</span>Apa yang akan kamu lakukan?</legend>
                @foreach ($node->choices->sortBy('id') as $choice)
                    <label class="select-option"><input type="radio" required name="choice" value="{{ $choice->id }}" @checked(old('node') == $node->id && old('choice') == $choice->id)><span class="option-letter" aria-hidden="true">{{ chr(64+$loop->iteration) }}</span><span class="option-text">{{ $choice->choice_text }}</span><span class="selected-mark" aria-hidden="true">✓</span></label>
                @endforeach
            </fieldset>
            <fieldset>
                <legend><span class="question-label">Bukti</span>Informasi mana yang paling relevan?</legend>
                @foreach ($node->evidences->sortBy('id') as $proof)
                    <label class="select-option evidence-option"><input type="radio" required name="evidence" value="{{ $proof->id }}" @checked(old('node') == $node->id && old('evidence') == $proof->id)><span class="option-letter" aria-hidden="true">{{ $loop->iteration }}</span><span class="option-text">{{ $proof->evidence_text }}</span><span class="selected-mark" aria-hidden="true">✓</span></label>
                @endforeach
            </fieldset>
            <fieldset>
                <legend><span class="question-label">Refleksi</span>Seberapa yakin kamu?</legend>
                <div class="confidence-grid">
                    @foreach(range(1,5) as $number)
                        <label><input type="radio" required name="confidence" value="{{ $number }}" @checked(old('node') == $node->id && old('confidence') == $number)><span>{{ $number }}</span><small>{{ ['Sangat ragu','Ragu','Cukup yakin','Yakin','Sangat yakin'][$number-1] }}</small></label>
                    @endforeach
                </div>
                <p class="choose-label">Pilih tingkat keyakinan dengan jujur. Ini membantu memahami cara berpikirmu.</p>
            </fieldset>
            <div class="answer-footer"><span data-answer-status role="status">Lengkapi tiga bagian.</span><button type="submit" class="primary-btn">{{ $rows->isEmpty() ? 'Simpan dan lanjut' : 'Simpan dan lihat hasil' }} <span>→</span></button></div>
        </form>
    </div>
</div>
@endsection
