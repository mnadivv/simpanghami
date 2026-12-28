(function (global) {
    'use strict';

    const mount = (root, options) => {
        options = options || {};
        const cases = Array.isArray(options.cases) ? options.cases : [];
        const scores = options.scores && typeof options.scores === 'object' ? { ...options.scores } : {};
        const completed = new Set((options.completed || []).map((id) => String(id)));
        const authenticated = Boolean(options.authenticated);
        const loginUrl = options.loginUrl || '';
        const scrollToTop = options.scroll !== false;
        const mini = Boolean(options.mini);
        const app = root;
        if (!app) return null;
        if (mini) root.classList.add('is-mini');

        let current = null;
        let currentIndex = 0;
        let finished = false;
        let selectedVerdict = null;
        let submitting = false;
        let chatLocked = false;

        const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (character) => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;',
    }[character]));

    const bestScore = (id) => Math.max(0, Number(scores[id] || 0));

    const findOption = (options, value) => {
        const input = String(value ?? '').trim();
        return options.find((option) => {
            try {
                return new RegExp(option.pattern, 'i').test(input);
            } catch (error) {
                return false;
            }
        }) || null;
    };

    const findSource = (sources, value) => {
        const input = String(value ?? '').trim();
        return sources.find((source) => {
            try {
                return new RegExp(source.pattern, 'i').test(input);
            } catch (error) {
                return false;
            }
        }) || null;
    };

    const zoomDialog = () => {
        let dialog = document.getElementById('zoom-dialog');
        if (dialog) return dialog;

        dialog = document.createElement('dialog');
        dialog.id = 'zoom-dialog';
        dialog.className = 'zoom-dialog';
        dialog.innerHTML = '<button class="zoom-close" type="button" aria-label="Tutup perbesar gambar">×</button><img alt="">';
        document.body.appendChild(dialog);
        dialog.querySelector('.zoom-close').addEventListener('click', () => dialog.close());
        dialog.addEventListener('click', (event) => {
            if (event.target === dialog) dialog.close();
        });
        return dialog;
    };

    const renderHome = () => {
        current = null;
        finished = false;
        app.innerHTML = `
            <section class="detective-cases-wrap">
                <div class="detective-section-head">
                    <div>
                        <p class="detective-kicker">Berkas kasus</p>
                        <h2>Pilih kasus untuk diselidiki.</h2>
                    </div>
                    <p>${cases.filter((item) => completed.has(String(item.id))).length} dari ${cases.length} selesai</p>
                </div>
                <div class="detective-cases">
                    ${cases.map((item, index) => `
                        <article class="case-folder">
                            <span class="case-index">Kasus ${String(index + 1).padStart(2, '0')}</span>
                            <h3>${escapeHtml(item.title)}</h3>
                            <p class="case-meta">${item.sources.length} sumber</p>
                            ${bestScore(item.id) ? `<p class="case-score">Skor terbaik: ${bestScore(item.id)}/100</p>` : ''}
                            <button class="btn" type="button" data-start="${item.id}">Selidiki <span aria-hidden="true">↗</span></button>
                        </article>
                    `).join('')}
                </div>
            </section>
        `;

        app.querySelectorAll('[data-start]').forEach((button) => {
            button.addEventListener('click', () => startCase(button.dataset.start));
        });
    };

    const startCase = (id) => {
        const next = cases.find((item) => Number(item.id) === Number(id));
        if (!next) return;

        current = next;
        currentIndex = cases.indexOf(next);
        finished = false;
        selectedVerdict = null;
        submitting = false;
        chatLocked = false;
        renderCase();
        if (scrollToTop) window.scrollTo({ top: 0, behavior: 'smooth' });
    };

    const startRandomCase = (excludeId = current ? current.id : null) => {
        const pool = cases.filter((item) => String(item.id) !== String(excludeId));
        const source = pool.length ? pool : cases;
        const next = source[Math.floor(Math.random() * source.length)];
        if (next) startCase(next.id);
    };

    const renderCase = () => {
        const tool = current.tools[0];
        const chat = current.chat;
        const caseNumber = String(currentIndex + 1).padStart(2, '0');

        app.innerHTML = `
            <div class="detective-case-screen">
                <button class="btn ghost back" type="button" data-back>${mini ? '↻ Soal lain' : '← Pilih kasus'}</button>

                <div class="desk">
                    <aside class="case-file" aria-labelledby="case-title">
                        <div class="case-file-head">
                            <span class="case-index">Kasus ${caseNumber}</span>
                            <span class="mini-label">Kasus fiktif</span>
                        </div>
                        <h2 id="case-title">${escapeHtml(current.title)}</h2>
                        <div class="message-bubble">${escapeHtml(current.message)}</div>
                        <button class="case-image" type="button" data-zoom aria-label="Perbesar gambar kasus">
                            <img src="${escapeHtml(current.image_url)}" alt="">
                        </button>
                        <p class="hint">Ketuk gambar untuk memperbesar.</p>
                        <div class="case-meta">
                            <span>${current.sources.length} sumber</span>
                            <span>${current.tools.length} alat</span>
                            <span>${chat ? 1 : 0} kontak</span>
                        </div>
                    </aside>

                    <section class="investigation" aria-label="Meja investigasi">
                        <div class="desk-tabs" role="tablist" aria-label="Alat bukti">
                            <button class="tab is-active" type="button" role="tab" aria-selected="true" data-tab="web">Web</button>
                            <button class="tab" type="button" role="tab" aria-selected="false" data-tab="alat">${mini ? 'Alat · ' : ''}${escapeHtml(tool?.name || 'Alat')}</button>
                            <button class="tab" type="button" role="tab" aria-selected="false" data-tab="chat">${mini ? 'Chat · ' : ''}${escapeHtml(chat?.contact || 'Chat')}</button>
                        </div>

                        <div class="tab-panel" data-panel="web" role="tabpanel">
                            <label for="web-query">Cari di web</label>
                            <div class="inline-form">
                                <input id="web-query" type="search" placeholder="Kata kunci atau nama yang kamu lihat">
                                <button class="btn" type="button" data-web-search>Cari</button>
                            </div>
                            <div id="web-results" class="results" aria-live="polite"></div>
                        </div>

                        <div class="tab-panel" data-panel="alat" role="tabpanel" hidden>
                            <label for="tool-input">${escapeHtml(tool?.prompt || 'Alat')}</label>
                            <div class="inline-form">
                                <input id="tool-input" type="${tool?.type || 'text'}" placeholder="${escapeHtml(tool?.prompt || 'Tulis sesuatu')}">
                                <button class="btn" type="button" data-tool-check>Periksa</button>
                            </div>
                            <div id="tool-result" class="tool-result" aria-live="polite"></div>
                        </div>

                        <div class="tab-panel" data-panel="chat" role="tabpanel" hidden>
                            <div class="chat-contact">${escapeHtml(chat?.contact || 'Kontak')}</div>
                            <div id="chat-log" class="chat-log" aria-live="polite"></div>
                            <div class="inline-form">
                                <input id="chat-input" type="text" placeholder="Tulis pertanyaanmu">
                                <button class="btn" type="button" data-chat-send>Kirim</button>
                            </div>
                        </div>
                    </section>
                </div>

                <section class="verdict-box">
                    <h3>Putusanmu</h3>
                    <p class="verdict-question">${escapeHtml(current.question)}</p>
                    <fieldset class="verdict-options">
                        <legend>Pilih satu putusan</legend>
                        <label class="verdict-card"><input type="radio" name="verdict" value="fact"><span>Fakta</span></label>
                        <label class="verdict-card"><input type="radio" name="verdict" value="hoax"><span>Hoaks</span></label>
                    </fieldset>
                    <fieldset class="finding-field">
                        <legend>Bukti atau temuanmu</legend>
                        <p class="finding-hint">Pilih satu bukti atau temuanmu.</p>
                        <div class="finding-options">
                            ${current.finding_options.map((option) => `
                                <label class="finding-option">
                                    <input type="radio" name="finding" value="${escapeHtml(option.value)}">
                                    <span class="finding-option-text">${escapeHtml(option.label)}</span>
                                </label>
                            `).join('')}
                        </div>
                    </fieldset>
                    <div class="verdict-actions">
                        <button class="btn primary" type="button" data-submit>Simpan putusan</button>
                        <button class="btn ghost" type="button" data-back2>${mini ? '↻ Soal lain' : '← Kasus lain'}</button>
                    </div>
                    <p id="detective-status" class="detective-status" role="status"></p>
                    <div id="detective-result" class="result" aria-live="polite"></div>
                </section>
            </div>
        `;

        bindCaseEvents();
    };

    const bindCaseEvents = () => {
        app.querySelectorAll('[data-back], [data-back2]').forEach((button) => {
            button.addEventListener('click', () => {
                if (mini) startRandomCase(current ? current.id : null);
                else renderHome();
            });
        });

        app.querySelectorAll('[data-tab]').forEach((button) => {
            button.addEventListener('click', () => {
                const name = button.dataset.tab;
                app.querySelectorAll('[data-tab]').forEach((item) => {
                    const active = item === button;
                    item.classList.toggle('is-active', active);
                    item.setAttribute('aria-selected', active ? 'true' : 'false');
                });
                app.querySelectorAll('[data-panel]').forEach((panel) => {
                    panel.hidden = panel.dataset.panel !== name;
                });
                app.querySelector(`[data-panel="${name}"] input`)?.focus();
            });
        });

        app.querySelector('[data-zoom]')?.addEventListener('click', () => {
            const dialog = zoomDialog();
            dialog.querySelector('img').src = current.image_url;
            dialog.showModal();
        });

        app.querySelector('[data-web-search]')?.addEventListener('click', searchWeb);
        app.querySelector('[data-tool-check]')?.addEventListener('click', checkTool);
        app.querySelector('[data-chat-send]')?.addEventListener('click', sendChat);
        app.querySelector('[data-submit]')?.addEventListener('click', submitVerdict);

        app.querySelector('#web-query')?.addEventListener('keydown', (event) => {
            if (event.key === 'Enter') {
                event.preventDefault();
                searchWeb();
            }
        });

        app.querySelector('#tool-input')?.addEventListener('keydown', (event) => {
            if (event.key === 'Enter') {
                event.preventDefault();
                checkTool();
            }
        });

        app.querySelector('#chat-input')?.addEventListener('keydown', (event) => {
            if (event.key === 'Enter') {
                event.preventDefault();
                sendChat();
            }
        });

        app.querySelectorAll('input[name="finding"]').forEach((radio) => {
            radio.addEventListener('change', () => {
                app.querySelector('#detective-status').textContent = '';
            });
        });
    };

    const searchWeb = () => {
        const input = app.querySelector('#web-query');
        const results = app.querySelector('#web-results');
        if (!input || !results) return;

        const query = input.value.trim();
        if (!query) {
            results.innerHTML = '<p class="empty-result">Tulis kata kunci dulu.</p>';
            return;
        }

        const match = findSource(current.sources, query);
        if (!match) {
            results.innerHTML = '<p class="empty-result">Tidak ada hasil. Coba tulisan atau nama yang kamu lihat.</p>';
            return;
        }

        results.innerHTML = `
            <article class="search-result">
                <p class="source-name">${escapeHtml(match.title)}</p>
                <p>${escapeHtml(match.body).replace(/\n/g, '<br>')}</p>
            </article>
        `;
        results.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    };

    const checkTool = () => {
        const input = app.querySelector('#tool-input');
        const result = app.querySelector('#tool-result');
        if (!input || !result) return;

        const tool = current.tools[0];
        if (!tool) {
            result.textContent = 'Alat untuk kasus ini tidak tersedia.';
            return;
        }

        const value = input.value.trim();
        if (!value) {
            result.textContent = 'Isi dulu.';
            return;
        }

        const option = findOption(tool.options, value);
        result.textContent = option ? option.result : 'Data tidak ditemukan.';
    };

    const appendChat = (text, sender) => {
        const log = app.querySelector('#chat-log');
        if (!log) return;

        const message = document.createElement('p');
        message.className = sender === 'me' ? 'chat-me' : 'chat-them';
        message.textContent = text;
        log.appendChild(message);
        log.scrollTop = log.scrollHeight;
    };

    const sendChat = () => {
        const input = app.querySelector('#chat-input');
        if (!input || !current.chat) return;

        const text = input.value.trim();
        if (!text) return;

        appendChat(text, 'me');
        input.value = '';
        if (chatLocked) return;

        chatLocked = true;
        window.setTimeout(() => {
            const reply = findOption(current.chat.replies, text);
            appendChat(reply ? reply.answer : 'Maaf, maksudnya soal apa?', 'them');
            chatLocked = false;
        }, 650);
    };

    const renderResult = (score, verdictCorrect, findingCorrect, data, findingLabel) => {
        const result = app.querySelector('#detective-result');
        if (!result) return;

        const stamp = score === 100 ? 'TERPECAHKAN' : score >= 50 ? 'BELUM TUNTAS' : 'KELIRU';
        const stampClass = score === 100 ? 'perfect' : score >= 50 ? 'partial' : 'wrong';
        const verdictLabel = selectedVerdict === 'fact' ? 'Fakta' : 'Hoaks';
        const answerLabel = current.correct_verdict === 'fact' ? 'Fakta' : 'Hoaks';
        const savedNote = data?.saved
            ? 'Tersimpan di akun Anda.'
            : data?.error
                ? 'Skor ditampilkan, tetapi belum tersimpan.'
                : 'Skor tidak disimpan karena Anda belum masuk.';
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
        const loginAction = '/login';
        const returnUrl = location.pathname + location.search;
        const loginLink = authenticated || !loginUrl ? '' : ' <a href="' + escapeHtml(loginUrl) + '">Masuk</a> untuk menyimpan ke akun.';

        const loginPrompt = !authenticated && loginUrl ? `
            <div class="login-prompt" id="detective-login-prompt" hidden>
                <p class="login-prompt-copy">Skor dan putusanmu hanya tersimpan kalau kamu masuk.</p>
                <form method="post" action="/login">
                    <input type="hidden" name="_csrf" value="${escapeHtml(csrfToken)}">
                    <input type="hidden" name="redirect" value="${escapeHtml(returnUrl)}">
                    <input type="hidden" name="email" value="">
                    <input type="hidden" name="password" value="">
                    <button class="btn primary" type="submit">Masuk dan simpan skor</button>
                </form>
            </div>
        ` : '';

        result.innerHTML = `
            <div class="result-card ${stampClass}">
                <div class="result-kicker">Game Detektif</div>
                <div class="stamp ${stampClass}">${stamp}</div>
                <h4>Skor ${score} dari 100</h4>
                <p>Putusanmu: <b>${verdictLabel}</b> · Jawaban benar: <b>${answerLabel}</b></p>
                <p>Temuanmu: <b>${escapeHtml(findingLabel)}</b> · ${findingCorrect ? 'Benar' : 'Salah'}</p>
                <p class="result-explanation">${escapeHtml(current.explanation)}</p>
                <p class="save-note">${savedNote}${loginLink}</p>
                ${loginPrompt}
                <div class="verdict-actions">
                    <button class="btn" type="button" data-retry>Ulangi</button>
                    <button class="btn ghost" type="button" data-other-cases>Kasus lain</button>
                </div>
            </div>
        `;

        result.querySelector('[data-retry]')?.addEventListener('click', () => startCase(current.id));
        result.querySelector('[data-other-cases]')?.addEventListener('click', () => {
            if (mini) startRandomCase(current ? current.id : null);
            else renderHome();
        });

        if (!authenticated) {
            const prompt = app.querySelector('#detective-login-prompt');
            if (prompt) {
                prompt.hidden = false;
                prompt.querySelector('a')?.focus?.({ preventScroll: true });
            }
        }

        result.scrollIntoView({ behavior: 'smooth', block: 'center' });
    };

    const submitVerdict = () => {
        if (finished || submitting) return;

        const selected = app.querySelector('input[name="verdict"]:checked');
        const finding = app.querySelector('input[name="finding"]:checked');
        const status = app.querySelector('#detective-status');

        if (!selected) {
            status.textContent = 'Pilih putusan Fakta atau Hoaks dulu.';
            return;
        }

        if (!finding) {
            status.textContent = 'Pilih bukti/temuanmu dulu.';
            return;
        }

        status.textContent = '';
        selectedVerdict = selected.value;
        const findingValue = finding.value;
        const selectedOption = current.finding_options.find((option) => option.value === findingValue);
        const findingLabel = selectedOption ? selectedOption.label : findingValue;
        const verdictCorrect = selectedVerdict === current.correct_verdict;
        const findingCorrect = new RegExp(current.finding_pattern, 'i').test(findingValue);
        let score = (verdictCorrect ? 50 : 0) + (findingCorrect ? 50 : 0);

        finished = true;
        submitting = true;

        const finish = (payload) => {
            if (authenticated) {
                completed.add(String(current.id));
                if (payload && payload.best_score !== null && payload.best_score !== undefined) {
                    scores[current.id] = Math.max(bestScore(current.id), Number(payload.best_score));
                }
            }
            if (payload && typeof payload.score === 'number') score = payload.score;
            const finalScore = payload && typeof payload.score === 'number' ? payload.score : score;
            const finalFindingCorrect = payload && typeof payload.finding_correct === 'boolean' ? payload.finding_correct : findingCorrect;
            renderResult(finalScore, verdictCorrect, finalFindingCorrect, payload, findingLabel);
        };

        if (!authenticated) {
            finish({ saved: false });
            return;
        }

        const token = document.querySelector('meta[name="csrf-token"]')?.content;

        fetch(`/game-simulasi/${current.id}/result`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': token || '',
            },
            body: JSON.stringify({ verdict: selectedVerdict, finding: findingValue }),
        })
            .then((response) => {
                if (!response.ok) throw new Error('Gagal menyimpan');
                return response.json();
            })
            .then((data) => {
                submitting = false;
                finish(data);
            })
            .catch(() => {
                submitting = false;
                finish({ saved: false, error: true });
            });
    };

    if (mini) startRandomCase(null);
    else renderHome();
    return { renderHome };
    };

    const bootstrap = () => {
        const app = document.getElementById('detective-app');
        if (!app) return;
        const dataElement = document.getElementById('detective-data');
        const scoresElement = document.getElementById('detective-scores');
        const completedElement = document.getElementById('detective-completed');
        if (!dataElement || !scoresElement || !completedElement) return;
        try {
            mount(app, {
                cases: JSON.parse(dataElement.textContent) || [],
                scores: JSON.parse(scoresElement.textContent) || {},
                completed: JSON.parse(completedElement.textContent) || [],
                authenticated: app.dataset.auth === '1',
                loginUrl: app.dataset.loginUrl || '',
            });
        } catch (error) {
            app.innerHTML = '<p class="detective-error">Data simulasi tidak dapat dimuat.</p>';
        }
    };

    global.SimpanghamiDetective = { mount };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', bootstrap);
    } else {
        bootstrap();
    }
})(window);
