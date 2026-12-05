/**
 * Quote form (partials/quote-form.php). Enqueued by the partial itself, so it
 * only loads on pages that show the form. Needs assets/js/tracking.js.
 *
 * - Two steps with inline validation (mirrors inc/quote.php).
 * - POSTs JSON to /wp-json/nr/v1/quote with a fresh nonce + honeypot.
 * - dataLayer events form_start (first field focus) and generate_lead
 *   (success), with property_size and service.
 */
(function () {
    'use strict';

    var nrT = window.nrTracking || {};
    var track = nrT.track || function () {};
    var readAttribution = nrT.readAttribution || function () { return null; };
    var PARAMS = nrT.PARAMS || ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'gclid', 'fbclid'];

    /* ------------------------------------------------------------------ */
    /* Form                                                                 */
    /* ------------------------------------------------------------------ */
    var form = document.getElementById('quote-form');
    if (!form) { return; }

    var steps = form.querySelectorAll('.nr-qf-step');
    var submitBtn = form.querySelector('.nr-qf-submit');
    var submitLabel = submitBtn.querySelector('.nr-qf-label');
    var formError = form.querySelector('.nr-qf-form-error');
    var dateInput = form.querySelector('#nr-qf-move_date');
    var flexible = form.querySelector('#nr-qf-date_flexible');
    var nonce = '';
    var started = false;

    var STEP_FIELDS = {
        1: ['from_postcode', 'to_postcode', 'move_date', 'property_size', 'service'],
        2: ['name', 'phone', 'email', 'preferred_contact', 'notes']
    };

    function value(name) {
        var el = form.elements[name];
        if (!el) { return ''; }
        if (el instanceof RadioNodeList) { return el.value || ''; }
        return (el.value || '').trim();
    }

    function fetchNonce() {
        return fetch(form.dataset.nonceEndpoint, { credentials: 'same-origin', cache: 'no-store' })
            .then(function (r) { return r.json(); })
            .then(function (j) { nonce = j.nonce || ''; return nonce; })
            .catch(function () { return ''; });
    }

    // form_start: first focus on any field (once per page view). Also fetch a fresh nonce.
    form.addEventListener('focusin', function (e) {
        if (started || !e.target.matches('input, select, textarea') || e.target.name === 'company_website') { return; }
        started = true;
        track('form_start', { form_id: 'quote_form', form_name: 'Quote form', page_location: window.location.href });
        fetchNonce();
    });

    // "My date is flexible" disables the date picker.
    flexible.addEventListener('change', function () {
        dateInput.disabled = flexible.checked;
        if (flexible.checked) { dateInput.value = ''; setError('move_date', ''); }
    });

    /* Validation (same rules as inc/quote.php) ------------------------- */
    var POSTCODE = /^[A-Z]{1,2}\d[A-Z\d]?(\s*\d[A-Z]{2})?$/i;
    function ukPhone(raw) {
        var d = raw.replace(/[^\d+]/g, '');
        if (d.indexOf('+44') === 0) { d = '0' + d.slice(3); }
        else if (d.indexOf('0044') === 0) { d = '0' + d.slice(4); }
        else if (d.indexOf('44') === 0 && d.length === 12) { d = '0' + d.slice(2); }
        if (!/^0[12378]\d{8,9}$/.test(d)) { return false; }
        if (d.indexOf('07') === 0 && d.length !== 11) { return false; }
        return true;
    }
    function today() {
        var t = new Date();
        return t.getFullYear() + '-' + String(t.getMonth() + 1).padStart(2, '0') + '-' + String(t.getDate()).padStart(2, '0');
    }
    var RULES = {
        from_postcode: function (v) { return !v ? 'Enter the postcode you are moving from.' : (POSTCODE.test(v) ? '' : 'Enter a valid UK postcode, e.g. M1 1AD.'); },
        to_postcode: function (v) { return !v ? 'Enter the postcode you are moving to.' : (POSTCODE.test(v) ? '' : 'Enter a valid UK postcode, e.g. SK4 3AQ.'); },
        move_date: function (v) {
            if (flexible.checked) { return ''; }
            if (!v) { return 'Choose a move date, or tick "My date is flexible".'; }
            return v < today() ? 'The move date can\'t be in the past.' : '';
        },
        property_size: function (v) { return v ? '' : 'Choose the property size.'; },
        service: function (v) { return v ? '' : 'Choose a service.'; },
        name: function (v) { return v.length >= 2 ? '' : 'Enter your name.'; },
        phone: function (v) { return !v ? 'Enter your phone number.' : (ukPhone(v) ? '' : 'Enter a valid UK phone number, e.g. 07700 900123.'); },
        email: function (v) { return !v ? 'Enter your email address.' : (/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v) ? '' : 'Enter a valid email address.'); },
        preferred_contact: function (v) { return v ? '' : 'Choose how you would like us to contact you.'; },
        notes: function (v) { return v.length > 2000 ? 'Please keep notes under 2,000 characters.' : ''; }
    };

    function setError(name, message) {
        var slot = form.querySelector('#nr-qf-' + name + '-error');
        var control = form.querySelector('#nr-qf-' + name);
        if (slot) {
            slot.textContent = message;
            slot.classList.toggle('hidden', !message);
        }
        if (control) { control.setAttribute('aria-invalid', message ? 'true' : 'false'); }
    }

    /** Validate a step; show errors; return the first invalid field name or ''. */
    function validateStep(step) {
        var first = '';
        STEP_FIELDS[step].forEach(function (name) {
            var msg = RULES[name](value(name));
            setError(name, msg);
            if (msg && !first) { first = name; }
        });
        return first;
    }

    // Clear a field's error as soon as it becomes valid.
    form.addEventListener('input', function (e) {
        var name = e.target.name;
        if (RULES[name] && e.target.getAttribute('aria-invalid') === 'true' && !RULES[name](value(name))) { setError(name, ''); }
    });
    form.addEventListener('change', function (e) {
        var name = e.target.name;
        if (RULES[name] && !RULES[name](value(name))) { setError(name, ''); }
    });

    function focusField(name) {
        var el = form.querySelector('#nr-qf-' + name) || form.querySelector('[name="' + name + '"]');
        if (el) { el.focus(); }
    }

    function showStep(n) {
        steps.forEach(function (s) { s.classList.toggle('hidden', s.dataset.step !== String(n)); });
        var dot2 = document.querySelector('#get-quote .nr-qf-dot-2');
        if (dot2) { dot2.classList.toggle('is-active', n === 2); }
    }

    form.querySelector('.nr-qf-next').addEventListener('click', function () {
        var bad = validateStep(1);
        if (bad) { focusField(bad); return; }
        showStep(2);
        focusField('name');
    });
    form.querySelector('.nr-qf-back').addEventListener('click', function () {
        showStep(1);
        focusField('from_postcode');
    });

    function setLoading(on) {
        submitBtn.disabled = on;
        submitLabel.textContent = on ? 'Sending...' : 'Get My Fixed Price';
    }
    function showFormError(msg) {
        formError.textContent = msg;
        formError.classList.toggle('hidden', !msg);
    }

    function payload() {
        var attr = readAttribution() || {};
        var data = {
            nonce: nonce,
            company_website: value('company_website'),
            from_postcode: value('from_postcode'),
            to_postcode: value('to_postcode'),
            move_date: flexible.checked ? '' : value('move_date'),
            date_flexible: flexible.checked ? '1' : '',
            property_size: value('property_size'),
            service: value('service'),
            name: value('name'),
            phone: value('phone'),
            email: value('email'),
            preferred_contact: value('preferred_contact'),
            notes: value('notes'),
            page_url: window.location.href,
            landing_url: attr.landing_url || window.location.href,
            referrer: attr.referrer || document.referrer || ''
        };
        PARAMS.forEach(function (p) { data[p] = attr[p] || ''; });
        return data;
    }

    function send(retried) {
        return fetch(form.dataset.endpoint, {
            method: 'POST',
            credentials: 'same-origin',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload())
        }).then(function (r) {
            return r.json().catch(function () { return {}; }).then(function (j) { return { status: r.status, body: j }; });
        }).then(function (res) {
            // Expired nonce (e.g. tab left open): get a new one and retry once.
            if (res.status === 403 && res.body.code === 'bad_nonce' && !retried) {
                return fetchNonce().then(function () { return send(true); });
            }
            return res;
        });
    }

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        showFormError('');
        var bad1 = validateStep(1);
        if (bad1) { showStep(1); focusField(bad1); return; }
        var bad2 = validateStep(2);
        if (bad2) { focusField(bad2); return; }

        setLoading(true);
        (nonce ? Promise.resolve(nonce) : fetchNonce()).then(function () { return send(false); }).then(function (res) {
            if (res.status === 200 && res.body.ok) {
                var redirect = res.body.redirect || form.dataset.thankYou;
                track('generate_lead', {
                    form_id: 'quote_form',
                    property_size: value('property_size'),
                    service: value('service')
                }, function () { window.location.href = redirect; });
                return;
            }
            setLoading(false);
            if (res.status === 422 && res.body.errors) {
                var first = '';
                Object.keys(res.body.errors).forEach(function (name) {
                    setError(name, res.body.errors[name]);
                    if (!first) { first = name; }
                });
                if (STEP_FIELDS[1].indexOf(first) !== -1) { showStep(1); }
                focusField(first);
                return;
            }
            showFormError(res.body.message || ('Sorry, something went wrong. Please call us on ' + form.dataset.phone + '.'));
        }).catch(function () {
            setLoading(false);
            showFormError('No connection. Please check your internet and try again, or call us on ' + form.dataset.phone + '.');
        });
    });
})();
