(() => {
    'use strict';
    const header = document.querySelector('.sh-site-header');
    const nav = header?.querySelector('#nav');
    const menu = header?.querySelector('#menu');
    if (!header || !nav || !menu) return;

    const mobile = window.matchMedia('(max-width: 940px)');
    function setOpen(open, returnFocus = false) {
        nav.classList.toggle('open', open);
        menu.setAttribute('aria-expanded', String(open));
        menu.setAttribute('aria-label', open ? 'Tutup menu navigasi' : 'Buka menu navigasi');
        if (returnFocus) menu.focus({ preventScroll: true });
    }
    header.setAttribute('data-nav-ready', '');
    menu.hidden = false;
    menu.addEventListener('click', () => setOpen(!nav.classList.contains('open')));
    nav.addEventListener('click', event => {
        if (event.target.closest('a') && mobile.matches) setOpen(false, nav.contains(document.activeElement));
    });
    document.addEventListener('pointerdown', event => {
        if (nav.classList.contains('open') && !header.contains(event.target)) setOpen(false);
    });
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && nav.classList.contains('open')) setOpen(false, true);
    });
    header.addEventListener('focusout', event => {
        if (event.relatedTarget && !header.contains(event.relatedTarget)) setOpen(false);
    });
    mobile.addEventListener('change', () => {
        if (mobile.matches && nav.contains(document.activeElement)) setOpen(false, true);
        else setOpen(false);
    });

    // Route-based page selection remains the fallback. Only track local anchors.
    const links = [...nav.querySelectorAll('a')];
    const initial = links.find(link => link.hasAttribute('aria-current'));
    const tracked = links.flatMap(link => {
        if (!link.dataset.section) return [];
        const url = new URL(link.href, window.location.href);
        if (url.origin !== window.location.origin || url.pathname !== window.location.pathname) return [];
        const target = document.getElementById(link.dataset.section);
        return target ? [{ link, target }] : [];
    });
    function update() {
        header.classList.toggle('is-scrolled', window.scrollY > 12);
        if (!tracked.length) return;
        const cutoff = header.getBoundingClientRect().height + Math.min(140, window.innerHeight * .2);
        let selected = null;
        let closest = -Infinity;
        for (const item of tracked) {
            const top = item.target.getBoundingClientRect().top;
            if (top <= cutoff && top > closest) {
                selected = item.link;
                closest = top;
            }
        }
        const height = document.documentElement?.scrollHeight ?? Infinity;
        const atBottom = window.scrollY > 0 && window.scrollY + window.innerHeight >= height - 4;
        if (atBottom) {
            const visible = tracked
                .map(item => ({ ...item, rect: item.target.getBoundingClientRect() }))
                .filter(item => item.rect.top < window.innerHeight && item.rect.bottom > 0)
                .sort((a, b) => b.rect.top - a.rect.top);
            if (visible[0]) selected = visible[0].link;
        }
        const current = selected || initial;
        for (const link of links) {
            if (link === current) {
                link.setAttribute('aria-current', selected && selected.dataset.section !== 'atas' ? 'location' : 'page');
            } else {
                link.removeAttribute('aria-current');
            }
        }
    }
    let scheduled = false;
    function scheduleUpdate() {
        if (scheduled) return;
        scheduled = true;
        requestAnimationFrame(() => {
            scheduled = false;
            update();
        });
    }
    window.addEventListener('scroll', scheduleUpdate, { passive: true });
    window.addEventListener('resize', scheduleUpdate);
    window.addEventListener('hashchange', scheduleUpdate);
    window.addEventListener('pageshow', scheduleUpdate);
    window.addEventListener('load', scheduleUpdate);
    update();
})();
