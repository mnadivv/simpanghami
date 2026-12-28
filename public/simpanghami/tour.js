(function () {
    'use strict';

    const root = document.getElementById('tour');
    if (!root) return;

    // The tour points at the landing page's hero and simulation cards.
    if (!document.querySelector('[data-tour="hero-cta"]')) return;

    const card = root.querySelector('.tour-card');
    const ring = root.querySelector('.tour-ring');
    const title = root.querySelector('[data-tour-title]');
    const text = root.querySelector('[data-tour-text]');
    const kicker = root.querySelector('[data-tour-kicker]');
    const points = root.querySelector('[data-tour-points]');
    const dots = root.querySelector('[data-tour-dots]');
    const nextBtn = root.querySelector('[data-tour-next]');
    const skipText = root.querySelector('[data-tour-skip-text]');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    const storageKey = 'simpanghami.tour.v1';
    const steps = [
        {
            centered: true,
            kicker: 'Informasi',
            title: 'Hai! Selamat datang di SIMPANGHAMI.',
            text: 'Di sini kamu latihan membaca situasi kampus: pesan beasiswa, tawaran magang, dan info ujian. Cari buktinya, bandingkan, lalu putuskan mana yang fakta dan mana yang hoaks.',
            points: ['Baca situasi', 'Cari bukti', 'Putuskan'],
            next: 'Mulai turutan →',
            skip: 'Nanti saja'
        },
        {
            kicker: 'LANGKAH 1 · MASUK',
            title: 'Ini pintu masuknya.',
            text: 'Klik tombol “Coba simulasi” di atas untuk langsung ke bagian simulasi. Di sana kamu bisa memilih tantangan tanpa perlu login.',
            next: 'Lanjut →',
            target: '[data-tour="hero-cta"]'
        },
        {
            kicker: 'LANGKAH 2 · SIMULASI CERITA',
            title: 'Klik kartu ini untuk mulai.',
            text: 'Baca situasinya, pilih langkahmu, dan lihat bagaimana keputusanmu mengubah alur cerita. Klik kartu ini untuk membukanya, atau lanjut ke game detektif.',
            next: 'Lanjut ke game →',
            target: '[data-tour="story-card"]',
            targetAction: 'story'
        },
        {
            kicker: 'LANGKAH 3 · GAME DETEKTIF',
            title: 'Ini game detektifnya.',
            text: 'Tujuh kasus fiktif. Periksa pesan, cari bukti, pakai alat, dan tanyakan ke kontak. Lalu putuskan: fakta atau hoaks?',
            next: 'Buka game detektif →',
            target: '[data-tour="detective-card"]',
            targetAction: 'detective',
            primaryAction: 'detective'
        }
    ];

    let index = 0;
    let active = false;
    let currentTarget = null;
    let lastFocus = null;
    let repositionTimer = 0;
    let scrollIntent = false;
    let scrollTimer = 0;
    let ticking = false;

    function hasSeen() {
        try {
            return sessionStorage.getItem(storageKey) === '1';
        } catch (error) {
            return false;
        }
    }

    function markSeen() {
        try {
            sessionStorage.setItem(storageKey, '1');
        } catch (error) {
            // Storage unavailable: the tour can return on the next page load.
        }
    }

    function clamp(value, min, max) {
        return Math.min(max, Math.max(min, value));
    }

    function buildDots() {
        steps.forEach((step, stepIndex) => {
            const dot = document.createElement('span');
            dot.className = 'tour-dot' + (stepIndex === 0 ? ' is-active' : '');
            dots.appendChild(dot);
        });
    }

    function updateDots() {
        Array.from(dots.children).forEach((dot, dotIndex) => {
            dot.classList.toggle('is-active', dotIndex === index);
        });
        root.setAttribute('aria-label', 'Tutorial ' + (index + 1) + ' dari ' + steps.length);
    }

    function resetHighlight() {
        if (currentTarget) {
            currentTarget.removeEventListener('click', handleTargetClick);
            currentTarget = null;
        }
        ring.style.opacity = '0';
        ring.style.width = '0px';
        ring.style.height = '0px';
        ring.style.top = '-9999px';
        ring.style.left = '-9999px';
    }

    function positionRing(target) {
        const rect = target.getBoundingClientRect();
        const pad = 10;
        const radius = getComputedStyle(target).borderTopLeftRadius;
        ring.style.width = Math.round(rect.width + pad * 2) + 'px';
        ring.style.height = Math.round(rect.height + pad * 2) + 'px';
        ring.style.top = Math.round(rect.top - pad) + 'px';
        ring.style.left = Math.round(rect.left - pad) + 'px';
        ring.style.borderRadius = radius.includes('%') ? radius : String((parseFloat(radius) || 0) + pad) + 'px';
    }

    function ensureVisible(target) {
        const rect = target.getBoundingClientRect();
        const margin = 96;
        if (rect.top >= margin && rect.bottom <= window.innerHeight - margin) return false;

        scrollIntent = true;
        window.clearTimeout(scrollTimer);
        scrollTimer = window.setTimeout(() => {
            scrollIntent = false;
        }, reducedMotion.matches ? 0 : 1000);

        target.scrollIntoView({
            block: 'center',
            behavior: reducedMotion.matches ? 'auto' : 'smooth'
        });
        return true;
    }

    function chooseSide(target) {
        const rect = target.getBoundingClientRect();
        const gap = 16;
        const needHeight = card.offsetHeight + gap;
        const needWidth = card.offsetWidth + gap;
        const space = {
            bottom: window.innerHeight - rect.bottom,
            top: rect.top,
            right: window.innerWidth - rect.right,
            left: rect.left
        };

        if (space.bottom >= needHeight) return 'bottom';
        if (space.top >= needHeight) return 'top';
        if (space.right >= needWidth) return 'right';
        if (space.left >= needWidth) return 'left';
        if (space.bottom >= 220) return 'bottom';
        if (space.top >= 220) return 'top';
        if (space.right >= 320) return 'right';
        return 'left';
    }

    function positionCard(target, side) {
        card.classList.add('is-spotlit');
        const rect = target.getBoundingClientRect();
        const cardWidth = card.offsetWidth;
        const cardHeight = card.offsetHeight;
        const viewportWidth = window.innerWidth;
        const viewportHeight = window.innerHeight;
        const margin = 16;
        const gap = 16;
        let top;
        let left;
        let arrowSide = side;

        if (side === 'bottom' || side === 'top') {
            left = clamp(rect.left + rect.width / 2 - cardWidth / 2, margin, Math.max(margin, viewportWidth - cardWidth - margin));

            if (side === 'bottom') {
                top = rect.bottom + gap;
                if (top + cardHeight > viewportHeight - margin) {
                    arrowSide = 'top';
                    top = rect.top - cardHeight - gap;
                }
            } else {
                top = rect.top - cardHeight - gap;
                if (top < margin) {
                    arrowSide = 'bottom';
                    top = rect.bottom + gap;
                }
            }

            if (top + cardHeight > viewportHeight - margin) top = Math.max(margin, viewportHeight - cardHeight - margin);
            if (top < margin) top = margin;
        } else {
            top = clamp(rect.top + rect.height / 2 - cardHeight / 2, margin, Math.max(margin, viewportHeight - cardHeight - margin));

            if (side === 'right') {
                left = rect.right + gap;
                if (left + cardWidth > viewportWidth - margin) {
                    arrowSide = 'left';
                    left = rect.left - cardWidth - gap;
                }
            } else {
                left = rect.left - cardWidth - gap;
                if (left < margin) {
                    arrowSide = 'right';
                    left = rect.right + gap;
                }
            }

            if (left + cardWidth > viewportWidth - margin) left = Math.max(margin, viewportWidth - cardWidth - margin);
            if (left < margin) left = margin;
        }

        card.style.top = Math.round(top) + 'px';
        card.style.left = Math.round(left) + 'px';
        card.dataset.side = arrowSide;
        card.style.setProperty('--tour-arrow-x', Math.round(clamp(rect.left + rect.width / 2 - left, 26, Math.max(26, cardWidth - 26))) + 'px');
        card.style.setProperty('--tour-arrow-y', Math.round(clamp(rect.top + rect.height / 2 - top, 26, Math.max(26, cardHeight - 26))) + 'px');
    }

    function positionCentered() {
        card.classList.remove('is-spotlit');
        card.style.top = '';
        card.style.left = '';
        card.removeAttribute('data-side');
        ring.style.opacity = '0';
    }

    function showStep(stepIndex) {
        index = Math.max(0, Math.min(steps.length - 1, stepIndex));
        const step = steps[index];

        resetHighlight();
        root.classList.toggle('is-centered', !step.target);

        kicker.textContent = step.kicker || '';
        title.textContent = step.title;
        text.textContent = step.text;
        skipText.textContent = step.skip || 'Lewati';
        nextBtn.textContent = step.next || 'Lanjut →';

        if (step.points && step.points.length) {
            points.hidden = false;
            points.innerHTML = step.points.map((point, pointIndex) =>
                '<span><b>' + String(pointIndex + 1).padStart(2, '0') + '</b>' + point + '</span>'
            ).join('');
        } else {
            points.hidden = true;
            points.innerHTML = '';
        }

        updateDots();

        if (step.target) {
            currentTarget = document.querySelector(step.target);
            if (!currentTarget) {
                // The landing page changed unexpectedly: move on instead of stuck.
                if (index < steps.length - 1) showStep(index + 1);
                else finishTour();
                return;
            }

            ring.style.opacity = '1';
            positionRing(currentTarget);
            const shouldScroll = ensureVisible(currentTarget);
            positionCard(currentTarget, chooseSide(currentTarget));
            currentTarget.addEventListener('click', handleTargetClick);

            if (shouldScroll) {
                window.clearTimeout(repositionTimer);
                repositionTimer = window.setTimeout(() => {
                    if (!active || !currentTarget) return;
                    positionRing(currentTarget);
                    positionCard(currentTarget, chooseSide(currentTarget));
                }, reducedMotion.matches ? 0 : 500);
            }
        } else {
            positionCentered();
        }

        title.focus({ preventScroll: true });
    }

    function openStory() {
        const trigger = document.querySelector('[data-tour="story-card"]');
        if (trigger) trigger.click();
    }

    function openDetective() {
        const trigger = document.querySelector('[data-tour="detective-card"]');
        if (trigger) trigger.click();
    }

    function handleTargetClick() {
        const step = steps[index];
        const action = step.targetAction;

        if (action === 'story' || action === 'detective') {
            // The click's default action opens the matching modal.
            finishTour();
            return;
        }
        showStep(index + 1);
    }

    function primary() {
        const step = steps[index];
        const action = step.primaryAction;

        if (action === 'story') {
            finishTour();
            openStory();
            return;
        }

        if (action === 'detective') {
            finishTour();
            openDetective();
            return;
        }

        if (index < steps.length - 1) showStep(index + 1);
        else finishTour();
    }

    function finishTour() {
        if (!active) return;
        active = false;
        markSeen();
        resetHighlight();
        root.hidden = true;
        document.body.classList.remove('tour-active');

        if (lastFocus && typeof lastFocus.focus === 'function') {
            lastFocus.focus({ preventScroll: true });
        } else {
            const main = document.getElementById('main-content');
            if (main) main.focus({ preventScroll: true });
        }
    }

    function openTour() {
        if (active || !root.hidden) return;
        lastFocus = document.activeElement && document.activeElement !== document.body ? document.activeElement : null;
        root.hidden = false;
        active = true;
        showStep(0);
    }

    card.addEventListener('keydown', (event) => {
        if (event.key !== 'Tab') return;
        const focusable = Array.from(card.querySelectorAll('button,[href],[tabindex]:not([tabindex="-1"])'))
            .filter((element) => !element.hasAttribute('disabled') && element.offsetParent !== null);
        if (!focusable.length) return;

        const first = focusable[0];
        const last = focusable[focusable.length - 1];

        if (event.shiftKey && document.activeElement === first) {
            event.preventDefault();
            last.focus();
        } else if (!event.shiftKey && document.activeElement === last) {
            event.preventDefault();
            first.focus();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (active && event.key === 'Escape') {
            event.preventDefault();
            finishTour();
        }
    });

    nextBtn.addEventListener('click', primary);
    root.querySelectorAll('[data-tour-skip]').forEach((button) => {
        button.addEventListener('click', finishTour);
    });

    function onViewportChange() {
        if (!active) return;
        if (ticking) return;
        ticking = true;
        requestAnimationFrame(() => {
            ticking = false;

            if (!currentTarget) {
                positionCentered();
                return;
            }

            const rect = currentTarget.getBoundingClientRect();

            if (scrollIntent) {
                positionRing(currentTarget);
                positionCard(currentTarget, chooseSide(currentTarget));
                return;
            }

            if (rect.bottom < 0 || rect.top > window.innerHeight) {
                scrollIntent = true;
                window.clearTimeout(scrollTimer);
                scrollTimer = window.setTimeout(() => {
                    scrollIntent = false;
                }, reducedMotion.matches ? 0 : 1000);
                currentTarget.scrollIntoView({
                    block: 'center',
                    behavior: reducedMotion.matches ? 'auto' : 'smooth'
                });
                window.setTimeout(() => {
                    if (!active) return;
                    positionRing(currentTarget);
                    positionCard(currentTarget, chooseSide(currentTarget));
                }, 400);
                return;
            }

            positionRing(currentTarget);
            positionCard(currentTarget, chooseSide(currentTarget));
        });
    }

    window.addEventListener('scroll', onViewportChange, { passive: true });
    window.addEventListener('resize', onViewportChange);

    function boot() {
        buildDots();
        if (hasSeen()) return;

        const start = () => {
            if (hasSeen() || active) return;
            window.setTimeout(openTour, reducedMotion.matches ? 0 : 450);
        };

        if (document.readyState === 'complete') start();
        else window.addEventListener('load', start, { once: true });
    }

    boot();
})();