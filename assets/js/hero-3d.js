/**
 * Universal 3D Particle Hero Background (v3)
 * Location: assets/js/hero-3d.js
 *
 * A field of dots and lines in 3D. It turns toward the cursor, and dots near
 * the pointer connect to it and are pulled in.
 * Works on every hero. For any other section add:  data-hero-3d
 */
(function () {
    'use strict';

    if (window.matchMedia('(hover: none)').matches) return;
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    if (window.matchMedia('(max-width: 768px)').matches) return;

    // --- CONFIGURATION ---
    var COLOR      = '167, 139, 250';  // particle colour (R, G, B)
    var DENSITY    = 7000;             // px² per dot: lower = more dots
    var MAX_DOTS   = 180;
    var LINK_DIST  = 130;              // px: dots closer than this get a line
    var MOUSE_DIST = 200;              // px: reach of the cursor
    var TURN       = 0.45;             // how far the field turns (radians)
    var DRIFT      = 0.25;             // idle movement speed
    var SMOOTH     = 0.07;             // follow softness

    var HEROES = '.hero, .page-hero, .service-detail-hero, .post-hero, .project-hero, [data-hero-3d]';
    var DEPTH = 300, FOCAL = 800;

    function rand(a, b) { return a + Math.random() * (b - a); }

    function initHero(hero) {
        if (hero.parentElement.closest(HEROES)) return;
        if (getComputedStyle(hero).position === 'static') hero.style.position = 'relative';

        var canvas = document.createElement('canvas');
        canvas.className = 'hero-particles';
        canvas.setAttribute('aria-hidden', 'true');
        hero.appendChild(canvas);
        var ctx = canvas.getContext('2d');

        var w = 0, h = 0, dots = [];
        var mx = 0, my = 0, inside = false;
        var tx = 0, ty = 0, cx = 0, cy = 0, power = 0;
        var visible = true, raf = null;

        function resize() {
            w = hero.clientWidth;
            h = hero.clientHeight;
            var ratio = Math.min(window.devicePixelRatio || 1, 2);
            canvas.width = w * ratio;
            canvas.height = h * ratio;
            ctx.setTransform(ratio, 0, 0, ratio, 0, 0);

            var count = Math.min(MAX_DOTS, Math.round(w * h / DENSITY));
            dots = [];
            for (var i = 0; i < count; i++) {
                dots.push({
                    x: rand(-0.6, 0.6) * w, y: rand(-0.6, 0.6) * h, z: rand(-DEPTH, DEPTH),
                    vx: rand(-DRIFT, DRIFT), vy: rand(-DRIFT, DRIFT),
                    sx: 0, sy: 0, s: 1, a: 0
                });
            }
        }

        function line(x1, y1, x2, y2, alpha) {
            ctx.strokeStyle = 'rgba(' + COLOR + ',' + alpha.toFixed(3) + ')';
            ctx.beginPath();
            ctx.moveTo(x1, y1);
            ctx.lineTo(x2, y2);
            ctx.stroke();
        }

        function draw() {
            raf = null;
            if (!visible) return;

            cx += (tx - cx) * SMOOTH;
            cy += (ty - cy) * SMOOTH;
            power += ((inside ? 1 : 0) - power) * SMOOTH;

            var cosY = Math.cos(cx * TURN), sinY = Math.sin(cx * TURN);
            var cosX = Math.cos(cy * TURN * 0.7), sinX = Math.sin(cy * TURN * 0.7);
            var i, j, p, q, dx, dy, d;

            ctx.clearRect(0, 0, w, h);
            ctx.lineWidth = 1;

            for (i = 0; i < dots.length; i++) {
                p = dots[i];
                p.x += p.vx;
                p.y += p.vy;
                if (Math.abs(p.x) > w * 0.6) p.vx *= -1;
                if (Math.abs(p.y) > h * 0.6) p.vy *= -1;

                // Rotate in 3D, then project to the screen
                var x = p.x * cosY + p.z * sinY;
                var z = p.z * cosY - p.x * sinY;
                var y = p.y * cosX + z * sinX;
                z = z * cosX - p.y * sinX;

                p.s = FOCAL / (FOCAL - Math.min(z, FOCAL * 0.6));
                p.sx = w / 2 + x * p.s;
                p.sy = h / 2 + y * p.s;
                p.a = Math.max(0.15, Math.min(0.9, 0.5 + z / (DEPTH * 2)));

                // Dots near the cursor reach toward it
                dx = mx - p.sx;
                dy = my - p.sy;
                d = Math.sqrt(dx * dx + dy * dy);
                if (power > 0.01 && d < MOUSE_DIST) {
                    var near = (1 - d / MOUSE_DIST) * power;
                    p.sx += dx * near * 0.3;
                    p.sy += dy * near * 0.3;
                    line(p.sx, p.sy, mx, my, near * 0.9);
                }

                ctx.fillStyle = 'rgba(' + COLOR + ',' + p.a.toFixed(3) + ')';
                ctx.beginPath();
                ctx.arc(p.sx, p.sy, 2.3 * p.s, 0, Math.PI * 2);
                ctx.fill();
            }

            for (i = 0; i < dots.length; i++) {
                p = dots[i];
                for (j = i + 1; j < dots.length; j++) {
                    q = dots[j];
                    dx = p.sx - q.sx;
                    dy = p.sy - q.sy;
                    d = dx * dx + dy * dy;
                    if (d < LINK_DIST * LINK_DIST) {
                        line(p.sx, p.sy, q.sx, q.sy,
                            (1 - Math.sqrt(d) / LINK_DIST) * Math.min(p.a, q.a) * 0.85);
                    }
                }
            }
            start();
        }

        function start() {
            if (!raf && visible) raf = requestAnimationFrame(draw);
        }

        function leave() {
            inside = false;
            tx = ty = 0;
        }

        // Listen on the window so a navbar lying over the hero doesn't stop the effect
        window.addEventListener('mousemove', function (e) {
            var r = hero.getBoundingClientRect();
            var x = e.clientX - r.left, y = e.clientY - r.top;
            if (!r.width || !r.height || x < 0 || y < 0 || x > r.width || y > r.height) {
                leave();
                return;
            }
            inside = true;
            mx = x;
            my = y;
            tx = (x / r.width - 0.5) * 2;
            ty = (y / r.height - 0.5) * 2;
        }, { passive: true });

        document.documentElement.addEventListener('mouseleave', leave);
        window.addEventListener('blur', leave);

        resize();
        if (window.ResizeObserver) {
            new ResizeObserver(function () {
                if (hero.clientWidth !== w || hero.clientHeight !== h) resize();
            }).observe(hero);
        }
        // Pause when the hero is scrolled out of view
        if (window.IntersectionObserver) {
            new IntersectionObserver(function (entries) {
                visible = entries[entries.length - 1].isIntersecting;
                start();
            }).observe(hero);
        }
        start();
    }

    function boot() {
        if (document.body.getAttribute('data-anim') === 'off') return;
        document.querySelectorAll(HEROES).forEach(initHero);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }
})();