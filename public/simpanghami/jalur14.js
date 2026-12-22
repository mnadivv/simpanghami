(() => {
    const nav = document.querySelector('[data-jump14]');
    if (!nav || nav.childElementCount) return;
    const lab = nav.closest('.lab');
    if (!lab) return;
    const headings = [...lab.querySelectorAll('h2')];
    const heading = re => headings.find(h => re.test(h.textContent.trim()));
    const items = [
        ['Misi', lab.querySelector('#misi-belajar') || heading(/^ruang latihan/i) || lab.querySelector('.cards')],
        ['Perkembangan', lab.querySelector('details.sh09')],
        ['Tantangan', lab.querySelector('details.sh10')],
        ['Riwayat', lab.querySelector('#riwayat') || heading(/^riwayat latihan/i)]
    ];
    const links = [];
    function reveal(target, link, animate = true) {
        const panel = target.tagName === 'DETAILS';
        if (panel) target.open = true;
        const focus = panel ? target.querySelector('summary') || target : target;
        if (!focus.hasAttribute('tabindex') && focus.tagName !== 'SUMMARY') focus.tabIndex = -1;
        focus.focus({preventScroll:true});
        const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        target.scrollIntoView({block:'start',behavior:animate && !reduce ? 'smooth' : 'instant'});
        links.forEach(a => a.removeAttribute('aria-current'));
        link.setAttribute('aria-current','location');
    }
    for (const [label, target] of items) {
        if (!target) continue;
        target.id ||= 'sh14-'+label.toLowerCase();
        target.classList.add('sh14-target');
        const link = document.createElement('a');
        link.href = '#'+target.id;
        link.textContent = label;
        link.addEventListener('click', e => {
            if(e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) return;
            e.preventDefault();
            history.replaceState(history.state,'',link.hash);
            reveal(target,link);
        });
        links.push(link);
        nav.appendChild(link);
    }
    nav.hidden = links.length === 0;
    const chosen = links.find(a=>a.hash===location.hash);
    if (chosen) reveal(document.getElementById(chosen.hash.slice(1)),chosen,false);
})();
