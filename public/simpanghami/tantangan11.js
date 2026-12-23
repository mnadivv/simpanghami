(() => {
    const root = document.querySelector('[data-sh10]');
    if (!root || root.childElementCount) return;
    const cases = [
        {
            title: 'Kelas besok pindah?',
            source: 'Grup angkatan · Pesan diteruskan',
            msg: '“Semua kuliah besok dipindah ke Gedung C.” Di foto surat, bagian tanggal terpotong. Ada tanda tangan dekan.',
            options: ['Teruskan ke kelas dengan catatan “belum pasti”.', 'Cek tanggal dan ruang di portal akademik, lalu konfirmasi ke dosen.', 'Abaikan saja karena fotonya terpotong.'],
            best: 1,
            outcomes: ['Dua teman telanjur mengganti rute sebelum membaca catatanmu.', 'Dosen menjelaskan bahwa hanya kelas sore yang pindah. Kamu bisa membagikan jadwal yang tepat.', 'Kamu melewatkan perubahan ruang untuk kelas sore.'],
            test: 'Portal ternyata sedang dalam pemeliharaan. Bukti mana yang kamu prioritaskan?',
            clues: ['Pesan terbaru dosen pengampu yang menyebut kelas, ruang, dan tanggal.', 'Foto surat yang sama dari tiga grup berbeda.'],
            clue: 0, why: 'Tiga salinan bisa berasal dari satu sumber. Cocokkan kelas dan tanggal dengan pihak yang mengatur jadwal.',
            habit: 'Cek sumber, tanggal, dan cakupan pengumuman.'
        },
        {
            title: 'Siapa yang bisa melihat?',
            source: 'Panitia acara · Obrolan internal',
            msg: '“Kirim daftar peserta ke grup umum, ya. Biar semua bisa cek nama.” File itu juga memuat nomor HP dan alamat rumah.',
            options: ['Kirim berkas asli dan minta peserta merahasiakannya.', 'Sembunyikan kolom pribadi lalu bagikan berkas yang sama.', 'Buat salinan berisi kode peserta saja dan batasi akses ke peserta.'],
            best: 2,
            outcomes: ['Berkas sudah diunduh orang di luar kepanitiaan.', 'Penerima bisa membuka kembali kolom tersembunyi pada salinan unduhan.', 'Peserta mencocokkan kode tanpa melihat alamat dan nomor HP orang lain.'],
            test: 'Seorang peserta lupa kodenya. Bagaimana kamu membantunya?',
            clues: ['Kirim tabel nama dan kode ke grup.', 'Verifikasi identitas secara pribadi lalu kirim hanya kodenya.'],
            clue: 1, why: 'Setiap peserta hanya memerlukan datanya sendiri. Batasi isi salinan dan siapa yang bisa membukanya.',
            habit: 'Bagikan data seperlunya kepada penerima yang tepat.'
        },
        {
            title: 'Angka yang meyakinkan',
            source: 'Draf presentasi · Tugas kelompok',
            msg: '“90% mahasiswa kampus kita memilih kelas daring.” Temanmu mendapat angka itu dari jajak pendapat yang diisi 20 anggota satu klub.',
            options: ['Tulis bahwa 18 dari 20 responden klub memilih kelas daring.', 'Gunakan judul awal karena angka 90% sudah benar.', 'Ganti menjadi “hampir semua mahasiswa” agar lebih sederhana.'],
            best: 0,
            outcomes: ['Pembaca bisa menilai hasil sesuai kelompok yang menjawab.', 'Audiens mengira survei ini mewakili seluruh kampus.', 'Menghapus angka tetap membuat klaim terlalu luas.'],
            test: 'Ada 200 respons tambahan dari klub yang sama. Apakah hasilnya otomatis mewakili kampus?',
            clues: ['Ya, karena jumlah respons sudah lebih dari 100.', 'Belum, karena asal responden masih terbatas.'],
            clue: 1, why: 'Banyaknya respons dan keterwakilan kelompok adalah dua hal berbeda. Jelaskan cara memilih responden.',
            habit: 'Sesuaikan luas kesimpulan dengan bukti yang tersedia.'
        }
    ];
    let index = 0;
    const results = [];
    function add(tag, text, cls = '') {
        const el = document.createElement(tag);
        el.textContent = text;
        el.className = cls;
        root.appendChild(el);
        return el;
    }
    function button(text, action, primary = false) {
        const el = add('button', text, primary ? 'sh10-go' : '');
        el.type = 'button';
        el.addEventListener('click', action, { once: true });
    }
    function page(title) {
        root.replaceChildren();
        add('small', index < cases.length ? 'KASUS ' + (index + 1) + ' / ' + cases.length : 'REFLEKSI');
        const bar = add('progress', '', 'sh-challenge-progress');
        bar.max = cases.length;
        bar.value = index;
        bar.setAttribute('aria-label', index + ' dari ' + cases.length + ' kasus selesai');
        const heading = add('h3', title);
        heading.tabIndex = -1;
        heading.focus();
    }
    function start() {
        index = 0;
        results.length = 0;
        showCase();
    }
    function showCase() {
        const c = cases[index];
        page(c.title);
        add('p', c.source);
        add('blockquote', c.msg);
        add('p', 'Apa yang kamu lakukan?');
        c.options.forEach((text, i) => button(text, () => confidence(c, i)));
    }
    function confidence(c, i) {
        page('Seberapa yakin kamu?');
        add('blockquote', c.options[i]);
        button('Yakin dengan pilihanku', () => feedback(c, i, true));
        button('Masih ragu', () => feedback(c, i, false));
    }
    function feedback(c, i, sure) {
        const ok = i === c.best;
        page(ok ? 'Keputusan tepat' : 'Ada yang terlewat');
        add('blockquote', c.outcomes[i]);
        if (ok && sure) {
            add('p', 'Sekarang coba saat situasinya berubah.');
        } else {
            add('p', sure ? 'Kamu tadi yakin. Perhatikan petunjuk yang terlewat.' : 'Gunakan petunjuk ini untuk menimbang langkah berikutnya.');
            add('p', c.habit, 'sh10-tip');
        }
        if (!ok) add('p', 'Langkah yang lebih tepat — ' + c.options[c.best]);
        add('p', c.test);
        c.clues.forEach((text, j) => button(text, () => {
            const follow = j === c.clue;
            results.push({ok, sure, follow, answer: {choice:i, follow:j, sure}});
            page(follow ? 'Alasanmu kuat' : 'Periksa lagi buktinya');
            add('p', c.clues[c.clue], 'sh10-tip');
            add('p', c.why);
            button(index + 1 === cases.length ? 'Lihat refleksi →' : 'Kasus berikutnya →', () => {
                index++;
                if (index < cases.length) showCase();
                else finish();
            }, true);
        }));
    }
    const history = document.querySelector('[data-sh11]');
    function renderHistory(rows) {
        history.replaceChildren();
        function line(tag, text) {
            const el = document.createElement(tag);
            el.textContent = text;
            history.appendChild(el);
        }
        line('h3', 'Riwayat tantangan');
        if (!rows.length) {
            line('p', 'Selesaikan tiga kasus lalu pilih Simpan hasil untuk mencatat percobaan pertama.');
            return;
        }
        if (rows.length > 1) {
            const total = r => r.initial + r.follow;
            const delta = total(rows[0]) - total(rows[1]);
            line('p', delta === 0 ? 'Jumlah jawaban tepat sama dengan percobaan sebelumnya.'
                : 'Dibanding percobaan sebelumnya, jumlah jawaban tepat ' +
                  (delta > 0 ? 'naik ' : 'turun ') + Math.abs(delta) + ' dari 6 pertanyaan.');
        }
        line('p', 'Maksimal lima hasil terakhir, diurutkan dari yang terbaru.');
        rows.forEach(r => {
            line('strong', r.when + ' WIB · ' + (r.initial + r.follow) + '/6 tepat');
            line('p', 'Keputusan awal ' + r.initial + '/3 · Lanjutan ' + r.follow +
                '/3 · Yakin tetapi keliru ' + r.errors + ' kali');
        });
    }
    if (history) renderHistory(JSON.parse(history.dataset.history));

    function offerSave() {
        if (!history) return;
        const status = add('p', 'Simpan ringkasan skor dan jumlah keputusan keliru saat yakin ke akunmu.');
        status.setAttribute('role', 'status');
        const save = add('button', 'Simpan hasil');
        save.type = 'button';
        let submission;
        save.addEventListener('click', async () => {
            if (save.disabled) return;
            const again = root.lastElementChild;
            save.disabled = again.disabled = true;
            status.textContent = 'Menyimpan hasil…';
            const ctrl = new AbortController();
            const timeout = setTimeout(() => ctrl.abort(), 15000);
            try {
                if (!submission) {
                    const bytes = crypto.getRandomValues(new Uint8Array(16));
                    bytes[6] = (bytes[6] & 15) | 64;
                    bytes[8] = (bytes[8] & 63) | 128;
                    const hex = Array.from(bytes, n => n.toString(16).padStart(2, '0')).join('');
                    submission = [hex.slice(0,8),hex.slice(8,12),hex.slice(12,16),hex.slice(16,20),hex.slice(20)].join('-');
                }
                const res = await fetch(history.dataset.url, {
                    method: 'POST', signal: ctrl.signal, credentials: 'same-origin',
                    headers: {'Content-Type':'application/json','Accept':'application/json',
                        'X-CSRF-TOKEN':history.dataset.token},
                    body: JSON.stringify({submission, answers:results.map(r => r.answer)})
                });
                if (!res.ok) {
                    const messages = {401:'Masuk lagi untuk menyimpan.',419:'Sesi kedaluwarsa. Muat ulang halaman dan ulangi latihan.',
                        403:'Hanya akun mahasiswa yang dapat menyimpan.',429:'Tunggu satu menit lalu coba lagi.',
                        422:'Jawaban tidak lengkap. Ulangi tantangan.'};
                    status.textContent = messages[res.status] || 'Penyimpanan belum terkonfirmasi. Coba lagi.';
                    save.disabled = false;
                    return;
                }
                renderHistory((await res.json()).rows);
                save.textContent = 'Tersimpan ✓';
                status.textContent = 'Hasil tercatat di riwayat tantanganmu.';
            } catch {
                status.textContent = 'Belum ada konfirmasi. Periksa koneksi dan coba simpan lagi.';
                save.disabled = false;
            } finally {
                clearTimeout(timeout);
                again.disabled = false;
            }
        });
    }
    function finish() {
        page('Apa yang perlu kamu latih?');
        const correct = results.filter(r => r.ok).length;
        const confidentErrors = results.filter(r => r.sure && !r.ok).length;
        add('p', correct + ' dari 3 keputusan awal tepat. ' + results.filter(r => r.follow).length + ' dari 3 pertanyaan lanjutan terjawab benar.');
        if (confidentErrors) add('p', 'Kamu yakin saat mengambil ' + confidentErrors + ' keputusan yang kurang tepat. Coba sebutkan satu bukti sebelum memilih.', 'sh10-tip');
        const review = results.map((r,i) => ({...r, i})).filter(r => !r.ok || !r.follow)
            .sort((a,b) => Number(b.sure && !b.ok) - Number(a.sure && !a.ok));
        if (!review.length) add('p', 'Keenam jawaban tepat. Coba jelaskan alasanmu kepada teman tanpa melihat pilihan jawaban.', 'sh10-tip');
        for (const r of review) {
            add('strong', cases[r.i].title);
            add('p', cases[r.i].habit);
        }
        offerSave();
        button('Ulangi tantangan ↻', start, true);
    }
    button('Mulai tantangan →', start, true);
})();
