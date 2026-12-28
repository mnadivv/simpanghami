(function () {
    const dialog = document.getElementById('detective-dialog');
    const mount = document.getElementById('detective-mount');
    const trigger = document.querySelector('[data-detective-game]');
    if (!dialog || !mount || !trigger || !window.SimpanghamiDetective) return;

    let loaded = false;

    const load = async () => {
        if (loaded) return;
        mount.innerHTML = '<p class="detective-loading">Membuka berkas kasus...</p>';
        try {
            const response = await fetch('/game-simulasi/data', {
                headers: { Accept: 'application/json' },
            });
            if (!response.ok) throw new Error('Gagal memuat data');
            const data = await response.json();
            window.SimpanghamiDetective.mount(mount, {
                cases: data.cases || [],
                scores: data.scores || {},
                completed: data.completed || [],
                authenticated: Boolean(data.authenticated),
                loginUrl: data.login_url || '',
                scroll: false,
                mini: true,
            });
            loaded = true;
        } catch (error) {
            mount.innerHTML = '<p class="detective-error">Data simulasi tidak dapat dimuat. Coba muat ulang halaman.</p>';
        }
    };

    trigger.addEventListener('click', async () => {
        await load();
        if (!dialog.open) dialog.showModal();
    });

    dialog.querySelector('.close').addEventListener('click', () => dialog.close());

    dialog.addEventListener('close', () => {
        loaded = false;
        mount.innerHTML = '';
    });
})();