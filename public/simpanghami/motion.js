(() => {
    'use strict';
    const main = document.getElementById('main-content');
    if (!main) return;
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)');
    const direct = new Set(['atas', 'misi', 'cara', 'faq', 'misi-belajar', 'riwayat']);
    const anchored = new Set([...direct, 'sh14-perkembangan', 'sh14-tantangan', 'sh14-misi', 'sh14-riwayat']);

    function targetFor(hash) {
        let id;
        try { id = decodeURIComponent(hash.replace(/^#/, '')); }
        catch { return null; }
        if (!anchored.has(id)) return null;
        return document.getElementById(id);
    }

    // Reveal visible content once, without hiding off-screen content or disabling controls.
    let revealObserver;
    if (!reduced.matches && 'IntersectionObserver' in window) {
        revealObserver = new IntersectionObserver(entries => {
            for (const entry of entries) {
                if (!entry.isIntersecting) continue;
                if (!reduced.matches) entry.target.classList.add('sh-in-view');
                revealObserver.unobserve(entry.target);
            }
        }, { threshold: .08 });
        main.querySelectorAll([
            '.landing-page .card', '.landing-page .literacy-strip', '.landing-page .guide .cards > div',
            '.landing-page .enrollment', '.learning-home .journey', '.learning-home .learning-stats',
            '.learning-home .mission-card', '.learning-home .history-panel', '.admin-home .admin-link',
            '.sh-admin-page .metrics > article'
        ].join(',')).forEach(el => revealObserver.observe(el));
    }

    // Only animate the destination heading after it reaches the viewport.
    let arrivalObserver = null;
    function announceArrival(hash) {
        arrivalObserver?.disconnect();
        arrivalObserver = null;
        const target = targetFor(hash);
        if (reduced.matches || !target) return;
        const heading = target.id === 'atas' ? main.querySelector('h1,h2')
            : target.matches('h1,h2,summary') ? target
            : target.querySelector('h1,h2,summary') || target;
        if (!heading) return;
        function pulse() {
            if (reduced.matches) return;
            heading.classList.remove('sh-arrived');
            // Restart the short animation when the same menu item is clicked again.
            void heading.offsetWidth;
            heading.classList.add('sh-arrived');
        }
        if (!('IntersectionObserver' in window)) { pulse(); return; }
        const headerHeight = Math.ceil(document.querySelector('.sh-site-header')?.getBoundingClientRect().height || 0);
        const observer = new IntersectionObserver(entries => {
            if (arrivalObserver !== observer || !entries.some(entry => entry.isIntersecting)) return;
            pulse();
            observer.disconnect();
            arrivalObserver = null;
        }, { threshold: 0, rootMargin: '-' + Math.min(headerHeight, 120) + 'px 0px 0px 0px' });
        arrivalObserver = observer;
        observer.observe(heading);
    }

    window.addEventListener('hashchange', () => announceArrival(window.location.hash));
    document.addEventListener('click', event => {
        if (event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
        const a = event.target.closest('a[href]');
        if (!a || (event.defaultPrevented && !a.closest('[data-jump14]'))) return;
        if (a.hasAttribute('download') || (a.target && a.target !== '_self')) return;
        const url = new URL(a.href, window.location.href);
        if (url.origin !== window.location.origin || url.pathname !== window.location.pathname || url.search !== window.location.search) return;
        // Native anchor navigation emits hashchange; repeated clicks and the
        // existing dashboard shortcut use the same hash, so animate here.
        if (url.hash && url.hash === window.location.hash) announceArrival(url.hash);
    });

    // A cross-page link such as /#misi must land on the demo section even
    // if fonts or images shift the document during loading. Never override
    // scroll restoration or a user who has already interacted.
    const initialHash = window.location.hash;
    const navigationType = window.performance?.getEntriesByType?.('navigation')?.[0]?.type;
    let interacted = false;
    const cancel = () => { interacted = true; };
    const events = ['pointerdown', 'wheel', 'touchstart', 'keydown'];
    for (const event of events) window.addEventListener(event, cancel, { capture: true, passive: true, once: true });
    function alignInitial() {
        for (const event of events) window.removeEventListener(event, cancel, true);
        if (interacted || initialHash !== window.location.hash || (navigationType && navigationType !== 'navigate')) return;
        const target = targetFor(initialHash);
        if (!target || !direct.has(target.id)) return;
        if (target.id === 'atas') window.scrollTo({ top: 0, behavior: 'instant' });
        else target.scrollIntoView({ block: 'start', behavior: 'instant' });
        announceArrival(initialHash);
    }
    if (initialHash && (!navigationType || navigationType === 'navigate')) {
        if (document.readyState === 'complete') requestAnimationFrame(alignInitial);
        else window.addEventListener('load', () => requestAnimationFrame(alignInitial), { once: true });
    } else {
        for (const event of events) window.removeEventListener(event, cancel, true);
    }
    reduced.addEventListener?.('change', event => {
        if (event.matches) {
            revealObserver?.disconnect();
            arrivalObserver?.disconnect();
            arrivalObserver = null;
        }
    });
})();
