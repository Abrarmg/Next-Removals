/**
 * Homepage hero: scroll-linked frame sequence (partials/hero-sequence.php).
 *
 * - Scroll progress through the tall wrapper (0 → 1) picks a frame, drawn on a
 *   canvas inside the sticky stage. Captions ("beats") and the progress bar
 *   follow the scroll position.
 * - The first frame is an <img> in the markup (the LCP element), so the hero
 *   needs nothing from this script to paint.
 * - Nothing heavy happens on page load: the canvas is created and frames are
 *   requested only when the visitor first scrolls, touches, clicks or presses a
 *   key. A coarse pass (every 8th frame) loads first, then the gaps. Until a
 *   frame arrives the nearest loaded one is drawn; until any is ready the
 *   poster stays visible.
 * - Phones (< 768px wide) use the 600px set. Save-Data or 2G: no frames at all.
 * - Landscape: cover. Portrait phones: fitted to the width at top: 4%, the same
 *   as the poster's CSS, so the hand-over doesn't jump.
 * - prefers-reduced-motion: no scrubbing (CSS also drops the pinning).
 */
(function () {
    'use strict';

    var root = document.querySelector('.nr-seq');
    if (!root) { return; }

    var stage = root.querySelector('.nr-seq__stage');
    var canvas = root.querySelector('.nr-seq__canvas');
    var beats = Array.prototype.slice.call(root.querySelectorAll('.nr-seq__beat'));
    var bar = root.querySelector('.nr-seq__progress span');
    var header = document.querySelector('.site-header-custom');

    var COUNT = parseInt(root.dataset.frames, 10) || 0;
    var LENGTH = parseFloat(root.dataset.scrollLength || '2.5');
    var BG = '#0b1120';
    var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var conn = navigator.connection || {};
    var lite = !!conn.saveData || /(^|-)2g$/.test(conn.effectiveType || '');
    var PATH = window.innerWidth < 768 ? root.dataset.pathSm : root.dataset.pathLg;
    var INTERACTIONS = ['scroll', 'pointerdown', 'keydown', 'touchstart', 'wheel'];

    root.style.setProperty('--nr-seq-length', LENGTH);

    var ctx = null;                 // created on first interaction
    var active = false;
    var frames = new Array(COUNT);
    var current = -1, target = 0, ticking = false, forceNext = false;
    var cssW = 0, cssH = 0;
    var seqTop = parseFloat(getComputedStyle(root).getPropertyValue('--nr-seq-top')) || 0;   // CSS default

    function src(i) { return PATH.replace('NNN', String(i + 1).padStart(3, '0')); }

    /* ---------------- layout ---------------- */
    function headerOffset() {
        var h = header ? Math.round(header.getBoundingClientRect().height) : 0;
        if (h !== seqTop) {
            seqTop = h;
            root.style.setProperty('--nr-seq-top', h + 'px');
        }
    }

    function sizeCanvas() {
        if (!ctx) { return; }
        var dpr = Math.min(window.devicePixelRatio || 1, 2);
        var w = stage.clientWidth, h = stage.clientHeight;
        if (w === cssW && h === cssH) { return; }
        cssW = w; cssH = h;
        canvas.width = Math.round(w * dpr);
        canvas.height = Math.round(h * dpr);
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        ctx.imageSmoothingEnabled = true;
        current = -1;
        request(true);
    }

    function onResize() {
        headerOffset();
        sizeCanvas();
        request(false);
    }

    /* ---------------- drawing ---------------- */
    function draw(i) {
        var img = frames[i];
        if (!ctx || !img || !cssW) { return; }
        var iw = img.naturalWidth, ih = img.naturalHeight;
        var portrait = cssW / cssH < 0.8;
        var scale = portrait ? cssW / iw : Math.max(cssW / iw, cssH / ih);
        var w = iw * scale, h = ih * scale;
        var x = (cssW - w) / 2;
        var y = portrait ? cssH * 0.04 : (cssH - h) / 2;
        ctx.fillStyle = BG;
        ctx.fillRect(0, 0, cssW, cssH);
        ctx.drawImage(img, x, y, w, h);
        current = i;
        if (!root.classList.contains('is-ready')) { root.classList.add('is-ready'); }
    }

    function nearestLoaded(i) {
        if (frames[i]) { return i; }
        for (var d = 1; d < COUNT; d++) {
            if (i - d >= 0 && frames[i - d]) { return i - d; }
            if (i + d < COUNT && frames[i + d]) { return i + d; }
        }
        return -1;
    }

    /* ---------------- scroll ---------------- */
    function progress() {
        var total = root.offsetHeight - stage.offsetHeight;
        if (total <= 0) { return 0; }
        var top = root.getBoundingClientRect().top - seqTop;
        return Math.min(1, Math.max(0, -top / total));
    }

    function update(force) {
        ticking = false;
        var p = reduced ? 0 : progress();
        target = Math.round(p * (COUNT - 1));
        if (active) {
            var show = nearestLoaded(target);
            if (show !== -1 && (show !== current || force)) { draw(show); }
        }
        if (bar) { bar.style.transform = 'scaleX(' + p.toFixed(4) + ')'; }
        root.classList.toggle('is-scrolled', p > 0.01);
        beats.forEach(function (b, n) {
            var on = p >= parseFloat(b.dataset.from) && p < parseFloat(b.dataset.to);
            b.classList.toggle('is-active', reduced ? n === 0 : on);
        });
    }

    function request(force) {
        if (force) { forceNext = true; }
        if (ticking) { return; }
        ticking = true;
        requestAnimationFrame(function () { var f = forceNext; forceNext = false; update(f); });
    }

    /* ---------------- loading ---------------- */
    function loadFrame(i) {
        if (frames[i] || i < 0 || i >= COUNT) { return Promise.resolve(); }
        return new Promise(function (resolve) {
            var img = new Image();
            img.decoding = 'async';
            img.onload = function () {
                var ready = img.decode ? img.decode().catch(function () {}) : Promise.resolve();
                ready.then(function () {
                    frames[i] = img;
                    var best = nearestLoaded(target);
                    if (best === i) { request(true); }
                    resolve();
                });
            };
            img.onerror = function () { resolve(); };
            img.src = src(i);
        });
    }

    function queue(list, concurrency) {
        var next = 0;
        function worker() {
            if (next >= list.length) { return Promise.resolve(); }
            return loadFrame(list[next++]).then(worker);
        }
        var w = [];
        for (var k = 0; k < concurrency; k++) { w.push(worker()); }
        return Promise.all(w);
    }

    var coarse = [], rest = [];
    for (var i = 0; i < COUNT; i++) { (i % 8 === 0 || i === COUNT - 1 ? coarse : rest).push(i); }
    rest.sort(function (a, b) { var r = function (n) { return n % 4 === 0 ? 0 : n % 2 === 0 ? 1 : 2; }; return r(a) - r(b) || a - b; });

    function activate() {
        if (active) { return; }
        active = true;
        INTERACTIONS.forEach(function (ev) { window.removeEventListener(ev, activate, true); });
        ctx = canvas.getContext('2d', { alpha: false });
        sizeCanvas();
        // Frames near the current scroll position first, then coarse → fine.
        var near = [];
        for (var d = -4; d <= 4; d++) { near.push(Math.min(COUNT - 1, Math.max(0, target + d))); }
        queue(near.concat(coarse), 4).then(function () { return queue(rest, 4); });
    }

    /* ---------------- init ---------------- */
    window.addEventListener('scroll', function () { request(false); }, { passive: true });
    window.addEventListener('resize', onResize);
    if ('ResizeObserver' in window) { new ResizeObserver(onResize).observe(stage); }

    headerOffset();
    update(true);

    if (!reduced && !lite && COUNT) {
        if (window.scrollY > 0) {
            // Reloaded part-way down the page.
            activate();
        } else {
            INTERACTIONS.forEach(function (ev) { window.addEventListener(ev, activate, { passive: true, capture: true }); });
        }
    }
})();
