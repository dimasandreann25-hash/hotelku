/* =====================================================================
   HOTELKU KARYAWAN - interaksi front-end
   Konfigurasi dari PHP tersedia di window.KY
   ===================================================================== */
(function () {
    'use strict';

    var CFG = window.KY || {};
    var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function $(s, r) { return (r || document).querySelector(s); }
    function $$(s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); }
    function store(k, v) { try { if (v === undefined) return localStorage.getItem(k); localStorage.setItem(k, v); } catch (e) { return null; } }

    var ICON = {
        moon: '<svg class="ky-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20 14.5A8 8 0 0 1 9.5 4a8 8 0 1 0 10.5 10.5Z"/></svg>',
        sun: '<svg class="ky-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M2 12h2m16 0h2M5 5l1.5 1.5M17.5 17.5 19 19M5 19l1.5-1.5M17.5 6.5 19 5"/></svg>',
        up: '<svg class="ky-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m6 15 6-6 6 6"/></svg>'
    };

    /* ------------------------------ Tema -------------------------------- */
    function isDark() { return document.documentElement.getAttribute('data-theme') === 'dark'; }
    function setDark(on) {
        if (on) document.documentElement.setAttribute('data-theme', 'dark'); else document.documentElement.removeAttribute('data-theme');
        var b = $('#kyThemeBtn'); if (b) b.innerHTML = on ? ICON.sun : ICON.moon;
    }

    /* --------------------- Sidebar, jam, notifikasi --------------------- */
    function initShell() {
        setDark(isDark());
        var tb = $('#kyThemeBtn');
        if (tb) tb.addEventListener('click', function () { setDark(!isDark()); store('hotelku_ky_theme', isDark() ? 'dark' : 'light'); });

        var side = $('#kySidebar'), scrim = $('#kyScrim'), toggle = $('#kyMenuToggle');
        function setSide(open) {
            if (!side) return;
            side.classList.toggle('is-open', open);
            if (scrim) scrim.classList.toggle('is-visible', open);
            if (toggle) toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        }
        if (toggle) toggle.addEventListener('click', function () { setSide(!side.classList.contains('is-open')); });
        if (scrim) scrim.addEventListener('click', function () { setSide(false); });

        var clock = $('#kyClock');
        if (clock) {
            var tick = function () {
                var d = new Date(), p = function (n) { return (n < 10 ? '0' : '') + n; };
                clock.textContent = p(d.getHours()) + ':' + p(d.getMinutes()) + ':' + p(d.getSeconds());
            };
            tick(); setInterval(tick, 1000);
        }

        var bellBtn = $('#kyBellBtn'), bellMenu = $('#kyBellMenu');
        if (bellBtn && bellMenu) {
            bellBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                var open = !bellMenu.classList.contains('open');
                bellMenu.classList.toggle('open', open);
                bellBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
            });
            bellMenu.addEventListener('click', function (e) { e.stopPropagation(); });
            document.addEventListener('click', function () { bellMenu.classList.remove('open'); bellBtn.setAttribute('aria-expanded', 'false'); });
        }


        $$('.ky-alert.ok').forEach(function (al) {
            setTimeout(function () {
                al.style.transition = 'opacity .5s ease, transform .5s ease';
                al.style.opacity = '0'; al.style.transform = 'translateY(-8px)';
                setTimeout(function () { al.style.display = 'none'; }, 520);
            }, 9000);
        });

        /* cegah kirim ganda */
        $$('form').forEach(function (f) {
            f.addEventListener('submit', function (e) {
                if (e.defaultPrevented || f.__terkirim) return;
                setTimeout(function () {
                    if (f.checkValidity && !f.checkValidity()) return;
                    f.__terkirim = true;
                    $$('button[type="submit"]', f).forEach(function (b) { b.disabled = true; b.style.opacity = .6; });
                }, 0);
            });
        });
        window.addEventListener('pageshow', function (e) {
            if (e.persisted) $$('form').forEach(function (f) { f.__terkirim = false; $$('button[type="submit"]', f).forEach(function (b) { b.disabled = false; b.style.opacity = ''; }); });
        });
    }

    function initScrollUI() {
        var bar = $('.ky-progress');
        var b = document.createElement('button');
        b.type = 'button'; b.className = 'ky-top'; b.setAttribute('aria-label', 'Kembali ke atas'); b.innerHTML = ICON.up;
        document.body.appendChild(b);
        b.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' }); });
        function onScroll() {
            var h = document.documentElement, max = h.scrollHeight - h.clientHeight;
            if (bar) bar.style.width = (max > 0 ? Math.min(100, window.scrollY / max * 100) : 0) + '%';
            b.classList.toggle('show', window.scrollY > 420);
        }
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    }

    function initRipple() {
        document.addEventListener('click', function (e) {
            var btn = e.target.closest('.ky-btn');
            if (!btn || reduceMotion) return;
            var r = btn.getBoundingClientRect(), size = Math.max(r.width, r.height);
            var s = document.createElement('span');
            s.className = 'ky-ripple';
            s.style.width = s.style.height = size + 'px';
            s.style.left = (e.clientX - r.left - size / 2) + 'px';
            s.style.top = (e.clientY - r.top - size / 2) + 'px';
            btn.appendChild(s);
            setTimeout(function () { if (s.parentNode) s.parentNode.removeChild(s); }, 700);
        });
    }

    function initCountUp() {
        if (reduceMotion) return;
        $$('[data-count]').forEach(function (el) {
            var raw = el.textContent.trim();
            if (!/^\d{1,3}(\.\d{3})*$|^\d+$/.test(raw)) return;
            var target = parseInt(raw.replace(/\./g, ''), 10);
            if (!isFinite(target) || target <= 0) return;
            var start = null, dur = 900;
            function step(ts) {
                if (start === null) start = ts;
                var p = Math.min((ts - start) / dur, 1), eased = 1 - Math.pow(1 - p, 3);
                el.textContent = Math.round(target * eased).toLocaleString('id-ID');
                if (p < 1) requestAnimationFrame(step); else el.textContent = raw;
            }
            requestAnimationFrame(step);
        });
    }

    function initReveal() {
        var items = $$('.ky-reveal');
        if (reduceMotion || !('IntersectionObserver' in window)) { items.forEach(function (i) { i.classList.add('in'); }); return; }
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (en) { if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); } });
        }, { threshold: .08 });
        items.forEach(function (el, i) { el.style.transitionDelay = (i % 4) * 90 + 'ms'; io.observe(el); });
    }

    /* ------------------------------ Modal ------------------------------- */
    var openEl = null;
    function openModal(el) {
        el.classList.add('open');
        openEl = el;
        document.body.style.overflow = 'hidden';
        setTimeout(function () {
            var f = $('input:not([type=hidden]):not([type=radio]):not([type=checkbox]), select, textarea', el);
            if (f && f.offsetParent !== null) f.focus();
        }, 60);
    }
    function closeModal() {
        if (!openEl) return;
        openEl.classList.remove('open');
        openEl = null;
        document.body.style.overflow = '';
    }

    function syncInspect(modal) {
        var adaBuruk = false;
        $$('[data-item]', modal).forEach(function (it) {
            var v = $('input[type=radio]:checked', it);
            var buruk = !!v && v.value !== 'Baik';
            it.classList.toggle('bad', buruk);
            var d = $('input[name^="desk"]', it);
            if (d) d.required = buruk;
            if (buruk) adaBuruk = true;
        });
        var w = $('#pkPeringatan', modal);
        if (w) w.style.display = adaBuruk ? '' : 'none';
    }

    function openFromButton(btn) {
        var modal = document.getElementById(btn.getAttribute('data-modal-open'));
        if (!modal) return;
        $$('form', modal).forEach(function (f) { f.reset(); });

        var data = btn.dataset;
        Object.keys(data).forEach(function (k) {
            if (k === 'modalOpen') return;
            $$('[data-f="' + k + '"]', modal).forEach(function (n) { n.textContent = data[k]; });
            $$('[data-v="' + k + '"]', modal).forEach(function (n) { n.value = data[k]; });
        });

        /* pemeriksaan kamar: mode manual */
        if (modal.id === 'mdPeriksa') {
            var manual = !!data.manual;
            var box = $('[data-manual-only]', modal), sel = $('#pkPilihKamar', modal);
            if (box) box.style.display = manual ? '' : 'none';
            if (manual && sel) {
                var apply = function () {
                    var opt = sel.options[sel.selectedIndex];
                    $('[data-v="id_kamar"]', modal).value = sel.value;
                    $('[data-v="id_reservasi"]', modal).value = '';
                    $('[data-f="nomor"]', modal).textContent = opt ? opt.textContent.split('•')[0].replace('Kamar', '').trim() : '—';
                    $('[data-f="tamu"]', modal).textContent = 'Pemeriksaan manual';
                };
                sel.onchange = apply;
                apply();
            }
            syncInspect(modal);
        }

        /* pembersihan: kerusakan terbuka membatasi status akhir */
        if (modal.id === 'mdBersih') {
            var rusak = parseInt(data.rusak || '0', 10) > 0;
            var tersedia = $('input[name="status_akhir"][value="Tersedia"]', modal);
            var perawatan = $('input[name="status_akhir"][value="Perawatan"]', modal);
            if (tersedia) tersedia.disabled = rusak;
            if (rusak && perawatan) perawatan.checked = true;
            var info = $('[data-rusak-info]', modal);
            if (info) info.style.display = rusak ? '' : 'none';
        }
        openModal(modal);
    }

    function initModals() {
        document.addEventListener('click', function (e) {
            var t;
            if ((t = e.target.closest('[data-modal-open]'))) { e.preventDefault(); openFromButton(t); return; }
            if ((t = e.target.closest('[data-tutup]'))) { e.preventDefault(); closeModal(); return; }
            if ((t = e.target.closest('[data-check-all]'))) {
                e.preventDefault();
                var modal = t.closest('.ky-modal-ov');
                if (modal) $$('[data-checklist] input[type=checkbox]', modal).forEach(function (c) { c.checked = true; });
                return;
            }
            if (e.target.classList && e.target.classList.contains('ky-modal-ov')) closeModal();
        });
        document.addEventListener('change', function (e) {
            var it = e.target.closest && e.target.closest('[data-item]');
            if (it) syncInspect(it.closest('.ky-modal-ov'));
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') { closeModal(); var bm = $('#kyBellMenu'); if (bm) bm.classList.remove('open'); }
        });
    }

    /* ------------------ Pratinjau tampilan di halaman profil ------------------ */
    function initProfil() {
        var form = $('#formTampilan');
        if (!form) return;
        var avatar = $('#idAvatar');

        $$('input[name="aksen"]', form).forEach(function (r) {
            r.addEventListener('change', function () { document.body.setAttribute('data-accent', r.value); });
        });
        $$('input[name="motif"]', form).forEach(function (r) {
            r.addEventListener('change', function () { document.body.setAttribute('data-motif', r.value); });
        });
        $$('input[name="tema"]', form).forEach(function (r) {
            r.addEventListener('change', function () { setDark(r.value === 'gelap'); });
        });
        $$('input[name="avatar_emblem"]', form).forEach(function (r) {
            r.addEventListener('change', function () {
                if (!avatar || avatar.style.backgroundImage) return;
                avatar.className = avatar.className.replace(/\bemb-\w+\b/g, '').trim() + ' emb-' + r.value;
            });
        });
        form.addEventListener('submit', function () {
            var t = $('input[name="tema"]:checked', form);
            if (t) store('hotelku_ky_theme', t.value === 'gelap' ? 'dark' : 'light');
        });
    }

    function initShortcuts() {
        document.addEventListener('keydown', function (e) {
            if (e.ctrlKey || e.metaKey || e.altKey) return;
            var el = document.activeElement, tag = el ? el.tagName : '';
            if (/INPUT|TEXTAREA|SELECT/.test(tag) || (el && el.isContentEditable)) return;
            if (e.key === '/') { var s = $('input[type="search"]'); if (s) { e.preventDefault(); s.focus(); s.select(); } }
        });
    }

    function boot() {
        initShell();
        initScrollUI();
        initRipple();
        initCountUp();
        initReveal();
        initModals();
        initProfil();
        initShortcuts();
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', boot); else boot();
})();
