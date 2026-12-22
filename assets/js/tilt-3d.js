/**
 * Pure 3D Tilt Effect for ALL Boxes (v4, calmer)
 * Location: assets/js/tilt-3d.js
 *
 *  - Event delegation: boxes added after page load tilt too.
 *  - Inline styles use !important while hovering, then are removed, so your
 *    own CSS hover and scroll-reveal effects work again afterwards.
 *  - Nested boxes never tilt (outermost box wins) and buttons inside tilting
 *    cards stay steady.
 */
(function () {
    'use strict';

    // Safe if the file is ever included twice
    if (window.__ftTiltLoaded) return;
    window.__ftTiltLoaded = true;

    if (window.matchMedia('(hover: none)').matches) return;
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    if (window.matchMedia('(max-width: 768px)').matches) return;

    var SELECTORS = [
        // Home Page
        '.service-card', '.why-card', '.process-step', '.portfolio-card', '.hero-visual-card',

        // Services Page & Detail
        '.service-full-card', '.detail-block', '.premium-service-card', '.pdb-card',

        // Portfolio Page & Detail
        '.portfolio-item', '.premium-portfolio-item', '.project-gallery-item', '.project-nav-link',

        // Blog Page
        '.blog-card', '.premium-blog-card', '.premium-featured-post',

        // Pricing Page
        '.mini-pricing-card', '.pricing-card', '.pricing-info-card', '.premium-plan-group',

        // About Page
        '.bento-card', '.timeline-content', '.mv-card', '.value-card', '.story-card', '.stat-item',

        // Contact & Book a Call
        '.tilt-box', '.premium-contact-card', '.premium-feature-card',

        // Privacy & Terms
        '.alive-block', '.alive-contact-card',

        // Admin Panel
        '.admin-card', '.admin-stat-card', '.admin-user'
    ].join(',');

    // Cards whose inner buttons/links must stay steady while the card tilts
    var STEADY = '.pricing-card, .mini-pricing-card, .alive-block';

    // --- CONFIGURATION ---
    var MAX_TILT = 6;          // the edge of a card tilts by half of this (3deg)
    var RESET_MS = 450;        // slightly longer than the ease-out below
    var FADES = 'border-color 0.3s ease, box-shadow 0.3s ease, opacity 0.3s ease';
    var EASE = 'transform 0.4s cubic-bezier(0.2, 0.8, 0.2, 1), ' + FADES;
    var FOLLOW = 'transform 0.12s ease-out, ' + FADES;
    var REST = 'perspective(1000px) rotateX(0deg) rotateY(0deg)';
    var PROPS = ['transition', 'transform', 'transform-style', 'will-change'];

    // Buttons/links inside steady cards don't move on hover (prevents hover flicker)
    var css = document.createElement('style');
    css.id = 'ft-tilt-steady';
    css.textContent =
        '.pricing-card a, .pricing-card button, .mini-pricing-card a, .mini-pricing-card button,' +
        '.alive-block a, .alive-block button { transform: none !important; translate: none !important; }' +
        '.pricing-card, .mini-pricing-card { transform-style: flat !important; }';
    document.head.appendChild(css);

    function set(el, prop, value) {
        el.style.setProperty(prop, value, 'important');
    }

    // Outermost tilt box for a node (so nested boxes never tilt on their own)
    function findBox(node) {
        if (!node || !node.closest) return null;
        var box = node.closest(SELECTORS);
        if (!box) return null;
        var parent = box.parentElement && box.parentElement.closest(SELECTORS);
        while (parent) {
            box = parent;
            parent = box.parentElement && box.parentElement.closest(SELECTORS);
        }
        return box;
    }

    var active = null, raf = null, px = 0, py = 0;

    function enter(el) {
        if (el.__tiltTimer) {
            // Re-entered before the reset finished: keep the saved originals
            clearTimeout(el.__tiltTimer);
            el.__tiltTimer = null;
        } else {
            el.__tiltSaved = PROPS.map(function (p) {
                return [p, el.style.getPropertyValue(p), el.style.getPropertyPriority(p)];
            });
        }
        if (!el.matches(STEADY)) set(el, 'transform-style', 'preserve-3d');
        set(el, 'will-change', 'transform');
        set(el, 'transition', FOLLOW);
    }

    function restore(el) {
        el.__tiltTimer = null;
        el.__tiltSaved.forEach(function (s) {
            if (s[1]) el.style.setProperty(s[0], s[1], s[2]);
            else el.style.removeProperty(s[0]);
        });
    }

    function leave(el) {
        if (raf) { cancelAnimationFrame(raf); raf = null; }
        set(el, 'transition', EASE);
        set(el, 'transform', REST);
        el.__tiltTimer = setTimeout(function () { restore(el); }, RESET_MS);
    }

    function apply() {
        raf = null;
        var el = active;
        if (!el) return;
        var rect = el.getBoundingClientRect();
        var w = el.offsetWidth || rect.width;
        var h = el.offsetHeight || rect.height;
        if (!w || !h) return;

        // Center of a rotated box stays put, so use it with the un-rotated size
        var cx = rect.left + rect.width / 2;
        var cy = rect.top + rect.height / 2;

        var x = Math.max(-0.5, Math.min(0.5, (px - cx) / w));
        var y = Math.max(-0.5, Math.min(0.5, (py - cy) / h));

        set(el, 'transform',
            'perspective(1000px) rotateX(' + (-y * MAX_TILT).toFixed(2) +
            'deg) rotateY(' + (x * MAX_TILT).toFixed(2) + 'deg)');
    }

    document.addEventListener('mouseover', function (e) {
        if (document.body.getAttribute('data-anim') === 'off') return;
        var box = findBox(e.target);
        if (box === active) return;
        if (active) leave(active);
        active = box;
        if (active) enter(active);
    }, { passive: true });

    document.addEventListener('mousemove', function (e) {
        if (!active) return;
        px = e.clientX;
        py = e.clientY;
        if (!raf) raf = requestAnimationFrame(apply);
    }, { passive: true });

    // Pointer left the browser window
    document.documentElement.addEventListener('mouseleave', function () {
        if (active) { leave(active); active = null; }
    });
})();