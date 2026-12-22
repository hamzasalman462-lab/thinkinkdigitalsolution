/* =========================================================
   FORETHINK AGENCY — main.js
   Location: assets/js/main.js
   Mobile menu, theme toggle, hide-on-scroll navbar,
   scroll reveal, hero letter reveal
   ========================================================= */
(function () {
    'use strict';
    if (window.__ftMainInit) return;
    window.__ftMainInit = true;

    function ready(fn) {
        if (document.readyState !== 'loading') fn();
        else document.addEventListener('DOMContentLoaded', fn);
    }

    ready(function () {
        var navbar = document.getElementById('siteNavbar');
        var menu   = document.getElementById('navMain');
        var toggle = document.getElementById('mobileToggle');

        /* ---------- MOBILE MENU ---------- */
        function setMenu(open) {
            if (!menu || !toggle) return;
            menu.classList.toggle('open', open);
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            var icon = toggle.querySelector('i');
            if (icon) icon.className = open ? 'bi bi-x-lg' : 'bi bi-list';
        }

        if (menu && toggle) {
            toggle.setAttribute('aria-expanded', 'false');
            toggle.setAttribute('aria-controls', 'navMain');

            toggle.addEventListener('click', function (e) {
                e.stopPropagation();
                setMenu(!menu.classList.contains('open'));
            });

            // Close when a link is tapped
            menu.addEventListener('click', function (e) {
                if (e.target.closest('a')) setMenu(false);
            });

            // Close on outside tap
            document.addEventListener('click', function (e) {
                if (menu.classList.contains('open') && !e.target.closest('#navPill')) {
                    setMenu(false);
                }
            });

            // Close on Escape
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') setMenu(false);
            });

            // Reset when resizing up to desktop
            window.addEventListener('resize', function () {
                if (window.innerWidth > 768) setMenu(false);
            });
        }

        /* ---------- THEME TOGGLE ---------- */
        var themeBtn  = document.getElementById('themeToggle');
        var themeIcon = document.getElementById('themeIcon');
        function applyIcon() {
            if (!themeIcon) return;
            var mode = document.documentElement.getAttribute('data-theme');
            themeIcon.className = mode === 'light' ? 'bi bi-sun-fill' : 'bi bi-moon-stars-fill';
        }
        applyIcon();
        if (themeBtn) {
            themeBtn.addEventListener('click', function () {
                var cur  = document.documentElement.getAttribute('data-theme') === 'light' ? 'light' : 'dark';
                var next = cur === 'light' ? 'dark' : 'light';
                document.documentElement.setAttribute('data-theme', next);
                try { localStorage.setItem('ft-theme', next); } catch (e) {}
                applyIcon();
            });
        }

        /* ---------- HIDE NAVBAR ON SCROLL DOWN ---------- */
        if (navbar) {
            var lastY = window.pageYOffset, ticking = false;
            window.addEventListener('scroll', function () {
                if (ticking) return;
                ticking = true;
                window.requestAnimationFrame(function () {
                    var y = window.pageYOffset;
                    var menuOpen = menu && menu.classList.contains('open');
                    if (!menuOpen && y > lastY && y > 160) navbar.classList.add('nav-hidden');
                    else if (y < lastY || y < 100)         navbar.classList.remove('nav-hidden');
                    lastY = y;
                    ticking = false;
                });
            }, { passive: true });
        }

        /* ---------- HERO LETTER REVEAL ---------- */
        document.querySelectorAll('[data-letter-reveal]').forEach(function (el) {
            if (el.querySelector('.letter-reveal')) return; // already split
            // Per-letter animation is heavy: skip on phones and for reduced-motion users
            if (window.matchMedia('(max-width: 768px)').matches ||
                window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
            var delay = 0;
            function split(node) {
                Array.prototype.slice.call(node.childNodes).forEach(function (child) {
                    if (child.nodeType === 3) {
                        var frag = document.createDocumentFragment();
                        child.textContent.split(/(\s+)/).forEach(function (part) {
                            if (!part) return;
                            if (/^\s+$/.test(part)) {
                                frag.appendChild(document.createTextNode(' '));
                                return;
                            }
                            var word = document.createElement('span');
                            word.style.display = 'inline-block';
                            word.style.whiteSpace = 'nowrap';
                            part.split('').forEach(function (ch) {
                                var s = document.createElement('span');
                                s.className = 'letter-reveal';
                                s.textContent = ch;
                                s.style.animationDelay = (0.15 + delay * 0.03) + 's';
                                delay++;
                                word.appendChild(s);
                            });
                            frag.appendChild(word);
                        });
                        node.replaceChild(frag, child);
                    } else if (child.nodeType === 1) {
                        split(child);
                    }
                });
            }
            split(el);
        });

        /* ---------- SCROLL REVEAL ---------- */
        var items = document.querySelectorAll('.reveal');
        if (!items.length) return;
        if (!('IntersectionObserver' in window)) {
            items.forEach(function (i) { i.classList.add('is-visible'); });
            return;
        }
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (en) {
                if (en.isIntersecting) {
                    en.target.classList.add('is-visible');
                    io.unobserve(en.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
        items.forEach(function (i) { io.observe(i); });
    });
})();