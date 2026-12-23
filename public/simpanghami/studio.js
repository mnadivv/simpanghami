(() => {
    'use strict';
    // All preferences are visual and local to this browser. No answers are stored here.
    const reading = document.querySelector('[data-reading]');
    if (reading) {
        const prefs = [
            ['[data-large-text]', 'large-reading', 'sh-reader-large'],
            ['[data-focus-mode]', 'focus-reading', 'sh-reader-focus'],
        ];
        prefs.forEach(([selector, cls, key]) => {
            const btn = reading.querySelector(selector);
            if (!btn) return;
            btn.hidden = false;
            const apply = active => {
                reading.classList.toggle(cls, active);
                btn.setAttribute('aria-pressed', String(active));
            };
            let active = false;
            try { active = localStorage.getItem(key) === '1'; } catch {}
            apply(active);
            btn.addEventListener('click', () => {
                active = !active;
                apply(active);
                try { localStorage.setItem(key, active ? '1' : '0'); } catch {}
            });
        });
    }

    document.querySelectorAll('form[data-answer]').forEach(form => {
        const radios = [...form.querySelectorAll('input[type="radio"][required]')];
        const names = [...new Set(radios.map(r => r.name))];
        const note = form.querySelector('[data-answer-status]');
        const button = form.querySelector('button[type="submit"]');
        const update = () => {
            const filled = names.filter(name => radios.some(r => r.name === name && r.checked)).length;
            if (note) note.textContent = filled === names.length ? '✓ Siap disimpan' : names.length === 1 ? 'Pilih satu jawaban.' : filled + ' dari ' + names.length + ' bagian terisi';
            form.classList.toggle('ready-to-submit', filled === names.length);
        };
        form.addEventListener('change', update);
        update();
        form.addEventListener('submit', e => {
            // Native radio validation runs before this event; retain server validation.
            if (!form.checkValidity()) return;
            if (form.dataset.sending) { e.preventDefault(); return; }
            form.dataset.sending = '1';
            if (note) note.textContent = 'Menyimpan jawaban…';
            if (button) button.disabled = true;
        });
        window.addEventListener('pageshow', () => {
            delete form.dataset.sending;
            if (button) button.disabled = false;
            update();
        });
    });

    document.querySelectorAll('[data-toggle-password]').forEach(btn => {
        const field = document.getElementById(btn.getAttribute('aria-controls'));
        if (!field) return;
        btn.hidden = false;
        btn.addEventListener('click', () => {
            const visible = field.type === 'password';
            field.type = visible ? 'text' : 'password';
            btn.textContent = visible ? 'Sembunyikan' : 'Tampilkan';
            btn.setAttribute('aria-pressed', String(visible));
        });
    });

    const review = document.querySelector('[data-review-filter]');
    if (review) {
        const controls = review.querySelector('.review-controls');
        const mistakes = review.querySelector('[data-mistakes]');
        const expand = review.querySelector('[data-expand]');
        const questions = [...review.querySelectorAll('[data-correct]')];
        const empty = review.querySelector('[data-review-empty]');
        controls.hidden = false;
        function syncExpand() {
            expand.textContent = questions.some(q => !q.hidden && !q.open) ? 'Buka semua' : 'Tutup semua';
        }
        mistakes.addEventListener('click', () => {
            const active = mistakes.getAttribute('aria-pressed') !== 'true';
            mistakes.setAttribute('aria-pressed', String(active));
            questions.forEach(q => q.hidden = active && q.dataset.correct === 'yes');
            empty.hidden = questions.some(q => !q.hidden);
            syncExpand();
        });
        expand.addEventListener('click', () => {
            const open = questions.some(q => !q.hidden && !q.open);
            questions.filter(q => !q.hidden).forEach(q => q.open = open);
            syncExpand();
        });
        questions.forEach(q => q.addEventListener('toggle', syncExpand));
    }
})();
