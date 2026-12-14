/* Salin nomor, pilih metode, dan lightbox QRIS (zoom + scroll). Tanpa dependensi. */
(function () {
    'use strict';

    var toastEl, toastTimer;
    function toast(msg, isErr) {
        if (!toastEl) {
            toastEl = document.createElement('div');
            toastEl.className = 'pm-toast';
            toastEl.setAttribute('role', 'status');
            toastEl.setAttribute('aria-live', 'polite');
            document.body.appendChild(toastEl);
        }
        toastEl.textContent = msg;
        toastEl.classList.toggle('is-err', !!isErr);
        toastEl.classList.add('is-show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(function () { toastEl.classList.remove('is-show'); }, 2200);
    }

    function fallbackCopy(text) {
        var ta = document.createElement('textarea');
        ta.value = text;
        ta.setAttribute('readonly', '');
        ta.style.cssText = 'position:fixed;top:0;left:0;opacity:0';
        document.body.appendChild(ta);
        ta.select();
        var ok = false;
        try { ok = document.execCommand('copy'); } catch (e) { ok = false; }
        document.body.removeChild(ta);
        return ok;
    }

    function copy(btn) {
        var text = btn.getAttribute('data-pm-copy') || '';
        var name = btn.getAttribute('data-pm-name') || 'Nomor';
        function done(ok) {
            if (!ok) { toast('Nomor belum bisa disalin. Salin manual ya.', true); return; }
            toast('Nomor ' + name + ' berhasil disalin');
            var label = btn.querySelector('span');
            btn.classList.add('is-done');
            if (label) { label.textContent = 'Tersalin'; }
            setTimeout(function () { btn.classList.remove('is-done'); if (label) { label.textContent = 'Salin'; } }, 1800);
        }
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(text).then(function () { done(true); }, function () { done(fallbackCopy(text)); });
        } else {
            done(fallbackCopy(text));
        }
    }

    /* ---- Lightbox ---- */
    var lb, lbImg, lbLevel, lbTitle, scale = 1, lastFocus;
    function buildLightbox() {
        lb = document.createElement('div');
        lb.className = 'pm-lb';
        lb.hidden = true;
        lb.setAttribute('role', 'dialog');
        lb.setAttribute('aria-modal', 'true');
        lb.setAttribute('aria-label', 'Gambar QRIS');
        lb.innerHTML =
            '<div class="pm-lb-bar">' +
            '<span class="pm-lb-title"></span>' +
            '<button type="button" class="pm-lb-btn" data-z="out" aria-label="Perkecil">−</button>' +
            '<span class="pm-lb-btn pm-lb-level" style="cursor:default">100%</span>' +
            '<button type="button" class="pm-lb-btn" data-z="in" aria-label="Perbesar">+</button>' +
            '<button type="button" class="pm-lb-btn" data-z="reset" aria-label="Ukuran awal">Reset</button>' +
            '<button type="button" class="pm-lb-btn pm-lb-close" data-z="close" aria-label="Tutup">Tutup ✕</button>' +
            '</div><div class="pm-lb-stage"><img alt="Kode QRIS"></div>';
        document.body.appendChild(lb);
        lbImg = lb.querySelector('img');
        lbLevel = lb.querySelector('.pm-lb-level');
        lbTitle = lb.querySelector('.pm-lb-title');
        lb.addEventListener('click', function (ev) {
            var z = ev.target.closest('[data-z]');
            if (z) {
                var a = z.getAttribute('data-z');
                if (a === 'in') { setScale(scale + 0.25); }
                else if (a === 'out') { setScale(scale - 0.25); }
                else if (a === 'reset') { setScale(1); }
                else { closeLb(); }
            } else if (ev.target === lb || ev.target.classList.contains('pm-lb-stage')) {
                closeLb();
            }
        });
    }
    function baseWidth() { return Math.min(window.innerWidth - 56, 420); }
    function setScale(s) {
        scale = Math.max(0.5, Math.min(4, Math.round(s * 100) / 100));
        lbImg.style.width = Math.round(baseWidth() * scale) + 'px';
        lbLevel.textContent = Math.round(scale * 100) + '%';
    }
    function openLb(src, caption) {
        if (!lb) { buildLightbox(); }
        lastFocus = document.activeElement;
        lbImg.src = src;
        lbTitle.textContent = caption || 'QRIS';
        lb.hidden = false;
        document.documentElement.style.overflow = 'hidden';
        setScale(1);
        lb.querySelector('.pm-lb-close').focus();
    }
    function closeLb() {
        if (!lb || lb.hidden) { return; }
        lb.hidden = true;
        document.documentElement.style.overflow = '';
        if (lastFocus && lastFocus.focus) { lastFocus.focus(); }
    }

    document.addEventListener('click', function (ev) {
        var c = ev.target.closest('[data-pm-copy]');
        if (c) { ev.preventDefault(); ev.stopPropagation(); copy(c); return; }
        var z = ev.target.closest('[data-pm-zoom]');
        if (z) { ev.preventDefault(); openLb(z.getAttribute('data-pm-zoom'), z.getAttribute('data-pm-caption')); }
    });
    document.addEventListener('keydown', function (ev) {
        if (!lb || lb.hidden) { return; }
        if (ev.key === 'Escape') { closeLb(); }
        else if (ev.key === '+' || ev.key === '=') { setScale(scale + 0.25); }
        else if (ev.key === '-') { setScale(scale - 0.25); }
    });
    window.addEventListener('resize', function () { if (lb && !lb.hidden) { setScale(scale); } });

    /* ---- Pilih metode: tampilkan detail yang sesuai ---- */
    function sync(root) {
        var sel = root.querySelector('[data-pm-radio]:checked');
        var empty = root.querySelector('[data-pm-empty]');
        root.querySelectorAll('[data-pm-detail]').forEach(function (d) {
            d.hidden = !sel || d.getAttribute('data-pm-detail') !== sel.value;
        });
        if (empty) { empty.hidden = !!sel; }
    }
    document.querySelectorAll('.pm[data-pm-mode="pilih"]').forEach(function (root) {
        root.addEventListener('change', function () { sync(root); });
        sync(root);
    });
})();
