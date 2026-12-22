/**
 * Global animations — works on every page
 * Location: assets/js/animations.js
 */

(function () {
    'use strict';

    function initReveal() {
        var els = document.querySelectorAll('.reveal');
        if (!els.length) return;

        if ('IntersectionObserver' in window) {
            var obs = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        obs.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });

            els.forEach(function (el) { obs.observe(el); });
        } else {
            els.forEach(function (el) { el.classList.add('is-visible'); });
        }
    }

    function initLetters() {
        var headings = document.querySelectorAll('[data-letter-reveal]');
        if (!headings.length) return;

        headings.forEach(function (h) {
            if (h.dataset.lettersDone === '1') return;
            h.dataset.lettersDone = '1';

            var originalHTML = h.innerHTML;
            var tmp = document.createElement('div');
            tmp.innerHTML = originalHTML;

            var frag = document.createDocumentFragment();
            var idx = 0;

            function walk(node, target) {
                if (node.nodeType === 3) {
                    var text = node.textContent;
                    for (var i = 0; i < text.length; i++) {
                        var ch = text[i];
                        if (ch === ' ' || ch === '\n' || ch === '\t') {
                            target.appendChild(document.createTextNode(ch === ' ' ? ' ' : ch));
                        } else {
                            var span = document.createElement('span');
                            span.className = 'letter-reveal';
                            span.textContent = ch;
                            span.style.animationDelay = (idx * 0.03) + 's';
                            target.appendChild(span);
                            idx++;
                        }
                    }
                } else if (node.nodeType === 1) {
                    var clone = node.cloneNode(false);
                    target.appendChild(clone);
                    var children = Array.prototype.slice.call(node.childNodes);
                    children.forEach(function (child) {
                        walk(child, clone);
                    });
                }
            }

            Array.prototype.slice.call(tmp.childNodes).forEach(function (n) {
                walk(n, frag);
            });

            h.innerHTML = '';
            h.appendChild(frag);
        });
    }

    function autoTagHeroHeadings() {
        document.querySelectorAll('.page-hero h1:not([data-letter-reveal])').forEach(function (h) {
            h.setAttribute('data-letter-reveal', '');
        });
    }

    function autoTagReveal() {
        document.querySelectorAll('.section-header:not(.reveal)').forEach(function (el) {
            el.classList.add('reveal');
        });
        document.querySelectorAll(
            '.service-card:not(.reveal), .service-full-card:not(.reveal), ' +
            '.why-card:not(.reveal), .value-card:not(.reveal), ' +
            '.blog-card:not(.reveal), .portfolio-card:not(.reveal), ' +
            '.process-step:not(.reveal), .pricing-card:not(.reveal)'
        ).forEach(function (el) {
            el.classList.add('reveal');
        });
    }

    function run() {
        autoTagHeroHeadings();
        autoTagReveal();
        initReveal();
        initLetters();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', run);
    } else {
        run();
    }
})();