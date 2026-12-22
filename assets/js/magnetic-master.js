/**
 * Magnetic Snap Effect for Footer Links & Buttons
 * Location: assets/js/magnetic-master.js
 *
 * Uses the `translate` and `scale` properties, so it never overwrites
 * an element's own CSS `transform`.
 */
(function () {
    'use strict';

    // Safe if the file is ever included twice
    if (window.__ftMagneticLoaded) return;
    window.__ftMagneticLoaded = true;

    if (window.matchMedia('(hover: none)').matches) return;
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    if (window.matchMedia('(max-width: 768px)').matches) return;

    // Target ONLY footer links, socials, and buttons
    var SELECTORS = '[data-magnetic], .footer-links a, .social-links a, .btn-ft, .whatsapp-float, .nav-pill-cta';

    // --- CONFIGURATION (lower = calmer) ---
    var STRENGTH = 0.2;        // how much of the cursor offset the element follows
    var MAX_PULL = 6;          // furthest it can move, in px
    var SCALE_SNAP = 1.02;     // hover size
    var SNAP_SPEED = 0.2;
    var RELEASE_SPEED = 0.14;

    // Keeps colour/shadow fades while stopping CSS from delaying the movement
    var HOVER_EASE = 'color 0.25s ease, background-color 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease, opacity 0.25s ease';

    function clamp(v) {
        return Math.max(-MAX_PULL, Math.min(MAX_PULL, v));
    }

    function startLoop(state) {
        if (state.raf) return;
        state.raf = requestAnimationFrame(function () { tick(state); });
    }

    function tick(state) {
        var el = state.el;
        state.raf = null;

        var tx = 0, ty = 0, ts = 1;

        if (state.isLocked) {
            var rect = el.getBoundingClientRect();
            // Subtract the current offset to get the element's resting centre
            var centerX = rect.left + rect.width / 2 - state.cx;
            var centerY = rect.top + rect.height / 2 - state.cy;
            tx = clamp((state.mx - centerX) * STRENGTH);
            ty = clamp((state.my - centerY) * STRENGTH);
            ts = SCALE_SNAP;
        }

        var speed = state.isLocked ? SNAP_SPEED : RELEASE_SPEED;
        state.cx += (tx - state.cx) * speed;
        state.cy += (ty - state.cy) * speed;
        state.scale += (ts - state.scale) * speed;

        var settled = Math.abs(tx - state.cx) + Math.abs(ty - state.cy) < 0.05 &&
                      Math.abs(ts - state.scale) < 0.001;

        if (settled && !state.isLocked) {
            state.cx = state.cy = 0;
            state.scale = 1;
            el.style.translate = '';
            el.style.scale = '';
            el.style.transition = state.oldTransition;
            el.classList.remove('is-locked');
            return;
        }

        el.style.translate = state.cx.toFixed(2) + 'px ' + state.cy.toFixed(2) + 'px';
        el.style.scale = state.scale.toFixed(3);

        // Stop looping once settled; mousemove restarts it
        if (!settled) startLoop(state);
    }

    function register(el) {
        if (el.__magReady) return;
        el.__magReady = true;
        if (el.getAttribute('data-magnetic') === '0') return;

        // Ignore buttons inside pricing, hero floating cards and legal contact cards
        if (el.closest('.mini-pricing-card, .pricing-card, .hero-visual-card, .alive-contact-card, .alive-contact-grid')) {
            return;
        }

        el.classList.add('mag-target');
        var state = { el: el, isLocked: false, cx: 0, cy: 0, mx: 0, my: 0, scale: 1, raf: null, oldTransition: '' };

        function track(e) {
            state.mx = e.clientX;
            state.my = e.clientY;
            if (state.isLocked) startLoop(state);
        }

        el.addEventListener('mouseenter', function (e) {
            if (!el.classList.contains('is-locked')) {
                state.oldTransition = el.style.transition;
            }
            state.isLocked = true;
            el.classList.add('is-locked');
            el.style.transition = HOVER_EASE;
            track(e);
        });

        el.addEventListener('mousemove', track, { passive: true });

        el.addEventListener('mouseleave', function () {
            state.isLocked = false;
            startLoop(state);
        });
    }

    function boot() {
        if (document.body.getAttribute('data-anim') === 'off') return;
        document.querySelectorAll(SELECTORS).forEach(register);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }
})();