/* Page behaviour: mobile menu, confirm dialogs, live dress search (Fetch + JSON),
   availability toggle (Fetch POST + CSRF header) and live rental price quote. */
(function () {
    'use strict';

    var csrf = function () {
        var m = document.querySelector('meta[name="csrf-token"]');
        return m ? m.content : '';
    };

    function el(tag, attrs, text) {
        var node = document.createElement(tag);
        Object.keys(attrs || {}).forEach(function (k) { node.setAttribute(k, attrs[k]); });
        if (text !== undefined) node.textContent = text;   // textContent => no XSS
        return node;
    }

    function debounce(fn, ms) {
        var t;
        return function () {
            var args = arguments;
            clearTimeout(t);
            t = setTimeout(function () { fn.apply(null, args); }, ms);
        };
    }

    /* ---------- Mobile menu ---------- */
    function initNav() {
        var btn = document.querySelector('[data-nav-toggle]');
        var nav = document.querySelector('[data-nav]');
        if (!btn || !nav) return;
        btn.addEventListener('click', function () {
            var open = nav.classList.toggle('open');
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    }

    /* ---------- Confirm before destructive actions ---------- */
    function initConfirm() {
        document.addEventListener('submit', function (e) {
            var msg = e.target.getAttribute && e.target.getAttribute('data-confirm');
            if (msg && !window.confirm(msg)) e.preventDefault();
        });
    }

    /* ---------- Dress cards (same structure as the PHP view) ---------- */
    function dressCard(d, box) {
        var card = el('article', { 'class': 'card', 'data-dress-id': d.dress_id });
        if (d.image_url) {
            card.appendChild(el('img', { 'class': 'card-img', src: d.image_url, alt: d.name, loading: 'lazy' }));
        } else {
            card.appendChild(el('div', { 'class': 'card-img placeholder' }, 'No photo'));
        }
        card.appendChild(el('h3', {}, d.name));
        card.appendChild(el('p', { 'class': 'muted' }, 'Size ' + d.size + ' \u00b7 ' + d.color));
        if (d.description) card.appendChild(el('p', { 'class': 'desc' }, d.description));

        var price = el('p', { 'class': 'price' }, d.price_label + ' ');
        price.appendChild(el('span', { 'class': 'muted' }, '/ day'));
        card.appendChild(price);

        var badgeP = el('p');
        badgeP.appendChild(el('span', { 'class': 'badge ' + (d.available ? 'badge-ok' : 'badge-off') }, d.available ? 'Available' : 'Unavailable'));
        card.appendChild(badgeP);

        if (d.available && box.dataset.canRent === '1') {
            var actions = el('div', { 'class': 'actions' });
            var sep = box.dataset.rent.indexOf('?') === -1 ? '?' : '&';
            actions.appendChild(el('a', { 'class': 'btn btn-small', href: box.dataset.rent + sep + 'dress_id=' + d.dress_id }, 'Rent this dress'));
            card.appendChild(actions);
        }
        return card;
    }

    /* ---------- Live search ---------- */
    function initLiveSearch() {
        var form = document.querySelector('[data-live-filters]');
        var box = document.getElementById('dress-results');
        var count = document.getElementById('result-count');
        if (!form || !box || !window.fetch) return;

        var run = function () {
            var params = new URLSearchParams();
            ['q', 'size', 'color'].forEach(function (n) {
                if (form.elements[n].value.trim() !== '') params.set(n, form.elements[n].value.trim());
            });
            if (form.elements.available.checked) params.set('available', '1');

            var sep = box.dataset.api.indexOf('?') === -1 ? '?' : '&';
            fetch(box.dataset.api + sep + params.toString(), { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' })
                .then(function (r) { return r.json(); })
                .then(function (data) {
                    if (!data.ok) throw new Error(data.error || 'Search failed');
                    box.textContent = '';
                    data.items.forEach(function (d) { box.appendChild(dressCard(d, box)); });
                    count.textContent = data.count + ' dress(es) found';
                })
                .catch(function () { count.textContent = 'Could not load results. Please try again.'; });
        };

        var debounced = debounce(run, 250);
        form.addEventListener('submit', function (e) { e.preventDefault(); run(); });
        form.elements.q.addEventListener('input', debounced);
        ['size', 'color', 'available'].forEach(function (n) { form.elements[n].addEventListener('change', run); });
    }

    /* ---------- Toggle availability (admin inventory table) ---------- */
    function initToggle() {
        document.addEventListener('click', function (e) {
            var btn = e.target.closest('[data-toggle-dress]');
            var holder = btn && btn.closest('[data-toggle]');
            if (!btn || !holder) return;
            var body = new URLSearchParams({ dress_id: btn.dataset.toggleDress });
            btn.disabled = true;
            fetch(holder.dataset.toggle, {
                method: 'POST',
                headers: { 'X-CSRF-Token': csrf(), 'Accept': 'application/json' },
                body: body,
                credentials: 'same-origin'
            })
                .then(function (r) { return r.json(); })
                .then(function (data) {
                    if (!data.ok) throw new Error(data.error);
                    var row = btn.closest('tr');
                    var badge = row.querySelector('.badge');
                    badge.textContent = data.available ? 'Available' : 'Unavailable';
                    badge.className = 'badge ' + (data.available ? 'badge-ok' : 'badge-off');
                    btn.textContent = data.available ? 'Mark unavailable' : 'Mark available';
                })
                .catch(function () { window.alert('Could not update availability.'); })
                .then(function () { btn.disabled = false; });
        });
    }

    /* ---------- Live price quote on the rental form ---------- */
    function initQuote() {
        var form = document.querySelector('form[data-quote]');
        var out = document.getElementById('quote');
        if (!form || !out || !window.fetch) return;

        var run = function () {
            var dress = form.elements.dress_id.value;
            var start = form.elements.start_date.value;
            var end = form.elements.end_date.value;
            if (!dress || !start || !end) return;
            if (end < start) {
                out.classList.add('bad');
                out.textContent = 'End date cannot be before the start date.';
                return;
            }

            var exclude = form.elements.id ? form.elements.id.value : '';
            var sep = form.dataset.quote.indexOf('?') === -1 ? '?' : '&';
            var qs = new URLSearchParams({ dress_id: dress, start_date: start, end_date: end });
            fetch(form.dataset.quote + sep + qs.toString(), { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' })
                .then(function (r) { return r.json(); })
                .then(function (d) {
                    out.classList.remove('bad');
                    if (!d.ok) {
                        out.classList.add('bad');
                        out.textContent = d.error;
                    } else if (d.booked && !exclude) {
                        out.classList.add('bad');
                        out.textContent = 'This dress is already booked for those dates.';
                    } else {
                        out.textContent = d.days + ' day(s) → total ' + d.total_label;
                    }
                })
                .catch(function () { out.textContent = 'Could not calculate the total.'; });
        };

        ['dress_id', 'start_date', 'end_date'].forEach(function (n) {
            form.elements[n].addEventListener('change', run);
        });
        run();
    }

    document.addEventListener('DOMContentLoaded', function () {
        initNav();
        initConfirm();
        initLiveSearch();
        initToggle();
        initQuote();
    });
})();
