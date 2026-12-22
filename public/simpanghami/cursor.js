(() => {
  'use strict';

  const root = document.querySelector('.cursor');
  if (!root || typeof root.showPopover !== 'function') return;

  const fine = window.matchMedia('(hover: hover) and (pointer: fine)');
  if (!fine.matches) return;

  const reduce = window.matchMedia('(prefers-reduced-motion: reduce)');
  const dot = root.querySelector('.cursor-dot');
  const ring = root.querySelector('.cursor-ring');
  const glow = root.querySelector('.cursor-glow');

  const HOT = 'a, button, summary, input, select, textarea, label, [role="button"], .card, .figure, .pill';
  const PALETTE = [
    { until: 0.12, color: '#7fd4ae' },
    { until: 1, color: '#08765c' }
  ];

  let targetX = window.innerWidth / 2;
  let targetY = window.innerHeight / 2;
  let dotX = targetX;
  let dotY = targetY;
  let ringX = targetX;
  let ringY = targetY;
  let started = false;
  let visible = false;
  let hot = false;
  let lastEl = null;
  let lastFrame = performance.now();

  function parseColor(value) {
    const match = value.match(/rgba?\(([^)]+)\)/);
    if (!match) return null;
    const parts = match[1].split(/[,\s/]+/).filter(Boolean).map(Number);
    if (parts.length < 3) return null;
    return { r: parts[0], g: parts[1], b: parts[2], a: parts.length > 3 ? parts[3] : 1 };
  }

  function luminance(color) {
    const channel = (c) => {
      c /= 255;
      return c <= 0.04045 ? c / 12.92 : Math.pow((c + 0.055) / 1.055, 2.4);
    };
    return 0.2126 * channel(color.r) + 0.7152 * channel(color.g) + 0.0722 * channel(color.b);
  }

  function toRgba(hex, alpha) {
    const value = parseInt(hex.slice(1), 16);
    return `rgba(${(value >> 16) & 255}, ${(value >> 8) & 255}, ${value & 255}, ${alpha})`;
  }

  function applyColor(hex) {
    root.style.setProperty('--cc', hex);
    root.style.setProperty('--cc-soft', toRgba(hex, 0.12));
    root.style.setProperty('--cc-border', toRgba(hex, 0.7));
    root.style.setProperty('--cc-glow', toRgba(hex, 0.16));
  }

  function sample(x, y) {
    const el = document.elementFromPoint(x, y);
    if (el === lastEl) return;
    lastEl = el;
    if (!el) return;

    let bg = null;
    for (let node = el; node && node.nodeType === 1; node = node.parentElement) {
      const color = parseColor(getComputedStyle(node).backgroundColor);
      if (color && color.a > 0.15) {
        bg = color;
        break;
      }
    }
    if (!bg) {
      bg = parseColor(getComputedStyle(document.body).backgroundColor) || { r: 255, g: 255, b: 255, a: 1 };
    }

    const level = luminance(bg);
    const entry = PALETTE.find((item) => level < item.until) || PALETTE[PALETTE.length - 1];
    applyColor(entry.color);
  }

  function move(x, y) {
    if (!started) {
      dotX = ringX = x;
      dotY = ringY = y;
      started = true;
    }
    targetX = x;
    targetY = y;
    sample(x, y);

    const el = document.elementFromPoint(x, y);
    const nextHot = Boolean(el && el.closest(HOT));
    if (nextHot !== hot) {
      hot = nextHot;
      root.classList.toggle('is-hot', hot);
    }
  }

  function frame(now) {
    const dt = Math.min((now - lastFrame) / 1000, 0.1);
    lastFrame = now;
    const ease = (tau) => (reduce.matches ? 1 : 1 - Math.exp(-dt / tau));
    const kDot = ease(0.045);
    const kRing = ease(0.14);
    const kGlow = ease(0.32);
    dotX += (targetX - dotX) * kDot;
    dotY += (targetY - dotY) * kDot;
    ringX += (targetX - ringX) * kRing;
    ringY += (targetY - ringY) * kRing;
    dot.style.transform = `translate3d(${dotX}px, ${dotY}px, 0)`;
    ring.style.transform = `translate3d(${ringX}px, ${ringY}px, 0)`;
    glow.style.transform = `translate3d(${ringX}px, ${ringY}px, 0)`;
    requestAnimationFrame(frame);
  }

  function show(x, y) {
    if (!root.matches(':popover-open')) root.showPopover();
    if (!visible) {
      visible = true;
      root.classList.add('is-visible');
    }
    move(x, y);
  }

  function hide() {
    visible = false;
    root.classList.remove('is-visible');
    root.classList.remove('is-down');
  }

  try {
    root.showPopover();
  } catch (error) {
    return;
  }

  window.addEventListener('pointermove', (event) => {
    if (event.pointerType !== 'mouse' && event.pointerType !== 'pen') return;
    document.body.classList.add('cursor-ready');
    show(event.clientX, event.clientY);
  }, { passive: true });

  window.addEventListener('pointerdown', (event) => {
    if (event.pointerType !== 'mouse' && event.pointerType !== 'pen') return;
    document.body.classList.add('cursor-ready');
    show(event.clientX, event.clientY);
    root.classList.add('is-down');
  });

  window.addEventListener('pointerup', () => root.classList.remove('is-down'));
  window.addEventListener('pointercancel', () => root.classList.remove('is-down'));
  document.addEventListener('pointerout', (event) => {
    if (!event.relatedTarget) hide();
  });
  window.addEventListener('blur', hide);

  const dialog = document.querySelector('dialog');
  if (dialog) {
    dialog.addEventListener('toggle', () => {
      if (dialog.open) {
        if (root.matches(':popover-open')) root.hidePopover();
        root.showPopover();
        sample(targetX, targetY);
      } else if (visible) {
        root.showPopover();
      }
    });
  }

  requestAnimationFrame(frame);
})();