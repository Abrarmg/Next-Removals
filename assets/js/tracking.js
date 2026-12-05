/**
 * Sitewide tracking + sticky mobile bar (loaded on every page, deferred).
 *
 * - Remembers the session's landing URL, referrer and utm_* / gclid / fbclid
 *   parameters (sessionStorage, no personal data) for the quote form.
 * - phone_click and whatsapp_click dataLayer events on every tel: / wa.me link.
 *   If GA4 is loaded directly by the theme (inc/analytics.php) the same events
 *   go to gtag().
 * - Hides the sticky mobile bar while the quote form or a cookie banner is open.
 *
 * Exposes window.nrTracking = { track, readAttribution, PARAMS } for
 * assets/js/quote-form.js.
 */
(function () {
    'use strict';

    /* ------------------------------------------------------------------ */
    /* Attribution: first landing page of the session                      */
    /* ------------------------------------------------------------------ */
    var ATTR_KEY = 'nr_attribution';
    var PARAMS = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'gclid', 'fbclid'];

    function readAttribution() {
        try { return JSON.parse(sessionStorage.getItem(ATTR_KEY) || 'null'); } catch (e) { return null; }
    }
    (function captureAttribution() {
        var stored = readAttribution();
        var query = new URLSearchParams(window.location.search);
        var fresh = {};
        var hasParams = false;
        PARAMS.forEach(function (p) {
            var v = query.get(p);
            if (v) { fresh[p] = v.slice(0, 200); hasParams = true; }
        });
        // Keep the first landing of the session, but let a new campaign click (new params) replace it.
        if (!stored || hasParams) {
            fresh.landing_url = window.location.href.slice(0, 1000);
            fresh.referrer = (document.referrer || '').slice(0, 500);
            try { sessionStorage.setItem(ATTR_KEY, JSON.stringify(fresh)); } catch (e) { /* storage blocked */ }
        }
    })();

    /* ------------------------------------------------------------------ */
    /* Analytics                                                            */
    /* ------------------------------------------------------------------ */
    window.dataLayer = window.dataLayer || [];
    /** Push to dataLayer (GTM) and, if the theme loaded GA4 directly, to gtag. Calls done() once sent. */
    function track(name, params, done) {
        var called = false;
        var finish = function () { if (!called) { called = true; if (done) { done(); } } };
        var data = Object.assign({ event: name }, params);
        if (done) {
            data.eventCallback = finish;   // GTM
            data.eventTimeout = 1500;
        }
        window.dataLayer.push(data);
        if (window.nrGa4Direct && typeof window.gtag === 'function') {
            window.gtag('event', name, Object.assign({}, params, done ? { event_callback: finish, event_timeout: 1500 } : {}));
        }
        if (done) { setTimeout(finish, 1600); }  // never block the redirect
    }

    /* ------------------------------------------------------------------ */
    /* Click tracking: every tel: and WhatsApp link, sitewide              */
    /* ------------------------------------------------------------------ */
    // One delegated listener, so links added later (menus, partials) are covered too.
    var WHATSAPP = /^https?:\/\/(wa\.me|api\.whatsapp\.com|wa\.link)\//i;
    function clickLocation(el) {
        if (el.closest('.nr-mobile-bar')) { return 'mobile_bar'; }
        if (el.closest('header')) { return 'header'; }
        if (el.closest('footer')) { return 'footer'; }
        if (el.closest('#get-quote')) { return 'quote_form'; }
        if (el.closest('.nr-related-links')) { return 'related_links'; }
        if (el.closest('main')) { return 'body'; }
        return 'floating';   // e.g. the fixed WhatsApp bubble
    }
    document.addEventListener('click', function (e) {
        var link = e.target.closest && e.target.closest('a[href]');
        if (!link) { return; }
        var href = link.getAttribute('href') || '';
        var name = href.indexOf('tel:') === 0 ? 'phone_click' : (WHATSAPP.test(href) ? 'whatsapp_click' : '');
        if (!name) { return; }
        track(name, {
            link_url: href.split('?')[0],      // drop prefilled WhatsApp text
            link_text: (link.textContent || link.getAttribute('aria-label') || '').replace(/\s+/g, ' ').trim().slice(0, 100),
            click_location: clickLocation(link),
            page_location: window.location.href
        });
    }, true);   // capture phase: runs even if another handler stops propagation

    /* ------------------------------------------------------------------ */
    /* Sticky mobile bar: hide while the quote form or a cookie banner is  */
    /* on screen. Space stays reserved, so hiding never shifts the layout. */
    /* ------------------------------------------------------------------ */
    (function mobileBar() {
        var bar = document.querySelector('.nr-mobile-bar');
        if (!bar) { return; }
        var formVisible = false;
        var cookieVisible = false;
        function update() {
            bar.classList.toggle('is-hidden', formVisible || cookieVisible);
        }

        var quote = document.getElementById('get-quote');
        if (quote && 'IntersectionObserver' in window) {
            new IntersectionObserver(function (entries) {
                formVisible = entries[0].isIntersecting;
                update();
            }, { threshold: 0.15 }).observe(quote);
        }

        // Common cookie banners (Complianz, CookieYes, Cookiebot, CookieLawInfo, Borlabs,
        // iubenda, Moove GDPR, Termly, OneTrust) plus anything marked data-nr-cookie-banner.
        var COOKIE = '#cmplz-cookiebanner-container .cmplz-cookiebanner, .cky-consent-container, #CybotCookiebotDialog, ' +
            '#cookie-law-info-bar, #BorlabsCookieBox, #iubenda-cs-banner, #moove_gdpr_cookie_info_bar, ' +
            '#termly-code-snippet-support, #onetrust-banner-sdk, [data-nr-cookie-banner]';
        function checkCookie() {
            var open = false;
            document.querySelectorAll(COOKIE).forEach(function (el) {
                var r = el.getBoundingClientRect();
                var cs = window.getComputedStyle(el);
                if (r.height > 0 && r.width > 0 && cs.display !== 'none' && cs.visibility !== 'hidden' && parseFloat(cs.opacity) > 0) {
                    open = true;
                }
            });
            if (open !== cookieVisible) { cookieVisible = open; update(); }
        }
        checkCookie();
        var timer;
        new MutationObserver(function () {
            clearTimeout(timer);
            timer = setTimeout(checkCookie, 150);
        }).observe(document.body, { childList: true, subtree: true, attributes: true, attributeFilter: ['class', 'style', 'hidden'] });
        window.addEventListener('resize', checkCookie);
    })();

    window.nrTracking = { track: track, readAttribution: readAttribution, PARAMS: PARAMS };
})();
