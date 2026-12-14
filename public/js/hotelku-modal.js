/* =====================================================================
   HOTELKU — SISTEM POP-UP (hotelku-modal.js)
   Pengganti alert()/confirm()/prompt(). Tanpa dependensi (Bootstrap tidak wajib).
   Semua teks dimasukkan lewat textContent, jadi aman dari XSS.

   API:  HKModal.success / error / warning / info (pesan, judul)  -> Promise
         HKModal.confirm({...})        -> Promise<boolean>
         HKModal.confirmDelete({...})  -> Promise<boolean>   (dua langkah)
         HKModal.form({...})           -> Promise<object|null>
         HKModal.loading(teks)         -> { update(teks), close() }
   Atribut otomatis:
         <form data-hk-delete data-hk-entity data-hk-name data-hk-details='[["Label","Nilai"]]' data-hk-impact>
         <form|a data-hk-confirm data-hk-title data-hk-message data-hk-type data-hk-confirm-text>
         <form data-hk-loading data-hk-loading-text>
         <div id="hk-flash" data-type data-title data-message hidden>   (pesan dari server)
   ===================================================================== */
(function (w, d) {
    'use strict';
    if (w.HKModal) { return; }

    var SVG = {
        success: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>',
        error: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>',
        warning: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 4v10"/><path d="M12 19.2v.1"/></svg>',
        danger: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 12a2 2 0 002 2h6a2 2 0 002-2l1-12M9 7V4h6v3"/></svg>',
        info: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 11v6"/><path d="M12 7.2v.1"/></svg>',
        confirm: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9.2 9a3 3 0 115 2c-.9.8-2.2 1.3-2.2 3"/><path d="M12 18v.1"/></svg>',
        form: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20h4L19 9l-4-4L4 16v4z"/><path d="M13.5 6.5l4 4"/></svg>'
    };

    var uid = 0;
    var lockCount = 0;
    var chain = Promise.resolve();

    function el(tag, cls, text) {
        var n = d.createElement(tag);
        if (cls) { n.className = cls; }
        if (text !== undefined && text !== null) { n.textContent = String(text); }
        return n;
    }

    function lockScroll() { if (lockCount++ === 0) { d.documentElement.classList.add('hkm-lock'); } }
    function unlockScroll() { if (--lockCount <= 0) { lockCount = 0; d.documentElement.classList.remove('hkm-lock'); } }

    function enqueue(fn) {
        var p = chain.then(fn);
        chain = p.then(function () {}, function () {});
        return p;
    }

    /* ---------------------------------------------------------------
       Inti: tampilkan satu dialog, selesaikan Promise saat ditutup.
       cfg: type, title, message, details, note, noteTone, body, wide,
            buttons[{text,value,variant,focus,delay,before}], dismissible, dismissValue
       --------------------------------------------------------------- */
    function show(cfg) {
        return new Promise(function (resolve) {
            var type = cfg.type || 'info';
            var prevFocus = d.activeElement;
            var id = 'hk-' + (++uid);
            var overlay = el('div', 'hkm-overlay');
            var dlg = el('div', 'hkm-dialog hkm-type-' + type + (cfg.wide ? ' hkm-wide' : ''));
            dlg.setAttribute('role', type === 'error' ? 'alertdialog' : 'dialog');
            dlg.setAttribute('aria-modal', 'true');
            dlg.setAttribute('aria-labelledby', id + '-t');
            if (cfg.message) { dlg.setAttribute('aria-describedby', id + '-m'); }
            dlg.tabIndex = -1;

            dlg.appendChild(el('div', 'hkm-bar'));
            var dismissible = cfg.dismissible !== false;
            var closed = false;
            var busy = false;
            var buttons = [];

            function close(value) {
                if (closed) { return; }
                closed = true;
                d.removeEventListener('keydown', onKey, true);
                overlay.classList.add('hkm-leave');
                setTimeout(function () {
                    if (overlay.parentNode) { overlay.parentNode.removeChild(overlay); }
                    unlockScroll();
                    if (prevFocus && typeof prevFocus.focus === 'function' && d.contains(prevFocus)) {
                        try { prevFocus.focus(); } catch (e) { /* abaikan */ }
                    }
                    resolve(value);
                }, 170);
            }

            if (dismissible) {
                var x = el('button', 'hkm-x', '\u00d7');
                x.type = 'button';
                x.setAttribute('aria-label', 'Tutup');
                x.addEventListener('click', function () { if (!busy) { busy = true; close(cfg.dismissValue); } });
                dlg.appendChild(x);
            }

            var icon = el('div', 'hkm-icon');
            icon.innerHTML = SVG[type] || SVG.info; // konstanta internal, bukan input pengguna
            dlg.appendChild(icon);

            var title = el('h2', 'hkm-title', cfg.title || '');
            title.id = id + '-t';
            dlg.appendChild(title);

            if (cfg.message) {
                var msg = el('p', 'hkm-msg', cfg.message);
                msg.id = id + '-m';
                dlg.appendChild(msg);
            }

            if (cfg.details && cfg.details.length) {
                var dl = el('dl', 'hkm-details');
                cfg.details.forEach(function (row, i) {
                    var r = el('div', 'hkm-row' + (i === 0 ? ' hkm-key' : ''));
                    r.appendChild(el('dt', '', row[0]));
                    r.appendChild(el('dd', '', row[1]));
                    dl.appendChild(r);
                });
                dlg.appendChild(dl);
            }

            if (cfg.note) {
                var note = el('div', 'hkm-note');
                note.textContent = cfg.note;
                dlg.appendChild(note);
            }

            if (cfg.body) { dlg.appendChild(cfg.body); }

            var actions = el('div', 'hkm-actions');
            (cfg.buttons || [{ text: 'OK', value: true, variant: 'primary' }]).forEach(function (b) {
                var btn = el('button', 'hkm-btn hkm-btn-' + (b.variant || 'primary'), b.text);
                btn.type = 'button';
                if (b.delay) {
                    btn.disabled = true;
                    setTimeout(function () { if (!busy && !closed) { btn.disabled = false; } }, b.delay);
                }
                btn.addEventListener('click', function () {
                    if (busy || closed || btn.disabled) { return; }   // cegah klik ganda
                    if (typeof b.before === 'function' && b.before() === false) { return; }
                    busy = true;
                    buttons.forEach(function (o) { o.el.disabled = true; });
                    close(b.value);
                });
                buttons.push({ el: btn, cfg: b });
                actions.appendChild(btn);
            });
            dlg.appendChild(actions);

            overlay.appendChild(dlg);
            overlay.addEventListener('mousedown', function (e) {
                if (e.target === overlay && dismissible && !busy) { busy = true; close(cfg.dismissValue); }
            });

            function focusables() {
                return Array.prototype.slice.call(dlg.querySelectorAll('button:not(:disabled), input, select, textarea, [href]'))
                    .filter(function (n) { return n.offsetParent !== null; });
            }
            function onKey(e) {
                if (e.key === 'Escape' && dismissible && !busy) {
                    e.preventDefault(); e.stopPropagation(); busy = true; close(cfg.dismissValue);
                } else if (e.key === 'Tab') {
                    var f = focusables();
                    if (!f.length) { e.preventDefault(); return; }
                    var first = f[0], last = f[f.length - 1];
                    if (e.shiftKey && (d.activeElement === first || d.activeElement === dlg)) { e.preventDefault(); last.focus(); }
                    else if (!e.shiftKey && d.activeElement === last) { e.preventDefault(); first.focus(); }
                }
            }
            d.addEventListener('keydown', onKey, true);

            lockScroll();
            // Di dalam modal Bootstrap yang sedang terbuka, pop-up dipasang di dalamnya agar fokus keyboard tidak direbut penjebak fokus Bootstrap.
            (d.querySelector('.modal.show') || d.body).appendChild(overlay);

            var target = null;
            buttons.forEach(function (o) { if (o.cfg.focus && !target) { target = o.el; } });
            if (cfg.focusSelector) { target = dlg.querySelector(cfg.focusSelector) || target; }
            if (!target) { target = buttons.length ? buttons[buttons.length - 1].el : dlg; }
            setTimeout(function () { try { target.focus(); } catch (e) { /* abaikan */ } }, 30);
        });
    }

    function open(cfg) { return enqueue(function () { return show(cfg); }); }

    /* ---------------- pesan sederhana ---------------- */
    function notice(type, defTitle) {
        return function (message, title, extra) {
            var cfg = { type: type, title: title || defTitle, message: message, dismissValue: true,
                        buttons: [{ text: 'Mengerti', value: true, variant: type === 'success' ? 'success' : (type === 'error' ? 'danger' : 'primary'), focus: true }] };
            if (extra) { for (var k in extra) { if (Object.prototype.hasOwnProperty.call(extra, k)) { cfg[k] = extra[k]; } } }
            return open(cfg);
        };
    }

    /* ---------------- konfirmasi biasa ---------------- */
    function confirmDialog(o) {
        o = o || {};
        var type = o.type || 'confirm';
        var variant = (type === 'danger' || type === 'error') ? 'danger' : (type === 'success' ? 'success' : 'primary');
        return open({
            type: type, title: o.title || 'Lanjutkan tindakan ini?', message: o.message, details: o.details, note: o.note,
            dismissValue: false,
            buttons: [
                { text: o.cancelText || 'Batal', value: false, variant: 'ghost', focus: (type === 'danger' || type === 'warning') },
                { text: o.confirmText || 'Ya, Lanjutkan', value: true, variant: variant, focus: !(type === 'danger' || type === 'warning') }
            ]
        });
    }

    /* ---------------- hapus dua langkah ---------------- */
    // o: { entity:'Tipe kamar', name:'Deluxe', details:[[label,nilai]], impact:'teks dampak' }
    function confirmDelete(o) {
        o = o || {};
        var entity = o.entity || 'data';
        var name = o.name || '';
        var rows = [[entity, name || '-']].concat(o.details || []);
        function step1() {
            return open({
                type: 'warning', wide: true,
                title: 'Hapus ' + entity.toLowerCase() + '?',
                message: 'Anda akan menghapus data berikut. Periksa kembali sebelum melanjutkan.',
                details: rows,
                note: o.impact || 'Penghapusan dapat memengaruhi data lain yang terkait dengan data ini.',
                dismissValue: 'cancel',
                buttons: [
                    { text: 'Batal', value: 'cancel', variant: 'ghost', focus: true },
                    { text: 'Lanjutkan', value: 'next', variant: 'primary' }
                ]
            });
        }
        function step2() {
            return open({
                type: 'danger', wide: true,
                title: 'Konfirmasi terakhir',
                message: 'Tindakan ini tidak boleh dilakukan sembarangan. Setelah dihapus, data tidak dapat dikembalikan dari halaman ini.',
                details: rows,
                note: 'Pastikan ini data yang benar: ' + entity + (name ? ' \u201c' + name + '\u201d' : '') + '.',
                dismissValue: 'cancel',
                buttons: [
                    { text: 'Kembali', value: 'back', variant: 'ghost', focus: true },
                    { text: 'Ya, Hapus Data', value: 'delete', variant: 'danger', delay: 800 }
                ]
            });
        }
        function loop() {
            return step1().then(function (r1) {
                if (r1 !== 'next') { return false; }
                return step2().then(function (r2) {
                    if (r2 === 'delete') { return true; }
                    if (r2 === 'back') { return loop(); }
                    return false;
                });
            });
        }
        return loop();
    }

    /* ---------------- form modal ---------------- */
    // o.fields: [{name,label,type,value,required,options:[[v,l]],min,max,step,maxlength,placeholder,hint}]
    function formDialog(o) {
        o = o || {};
        var form = el('form', 'hkm-form');
        form.noValidate = true;
        var refs = [];
        (o.fields || []).forEach(function (f, i) {
            var wrap = el('div', 'hkm-field');
            var fid = 'hk-f' + (++uid) + '-' + i;
            var lab = el('label', '', f.label || f.name);
            lab.setAttribute('for', fid);
            if (f.required) { var star = el('span', 'hkm-req', ' *'); lab.appendChild(star); }
            wrap.appendChild(lab);
            var input;
            if (f.type === 'textarea') { input = el('textarea'); }
            else if (f.type === 'select') {
                input = el('select');
                (f.options || []).forEach(function (op) { var oe = el('option', '', op[1]); oe.value = op[0]; input.appendChild(oe); });
            } else { input = el('input'); input.type = f.type || 'text'; }
            input.id = fid; input.name = f.name;
            ['min', 'max', 'step', 'maxlength', 'placeholder'].forEach(function (a) { if (f[a] !== undefined) { input.setAttribute(a, f[a]); } });
            if (f.value !== undefined && f.value !== null) { input.value = f.value; }
            wrap.appendChild(input);
            if (f.hint) { wrap.appendChild(el('div', 'hkm-hint', f.hint)); }
            var err = el('div', 'hkm-field-error'); wrap.appendChild(err);
            form.appendChild(wrap);
            refs.push({ f: f, input: input, wrap: wrap, err: err });
        });

        function validate() {
            var ok = true, firstBad = null;
            refs.forEach(function (r) {
                var v = String(r.input.value).trim(), msg = '';
                if (r.f.required && v === '') { msg = 'Bagian ini wajib diisi.'; }
                else if (v !== '' && r.f.type === 'number') {
                    var n = Number(v);
                    if (isNaN(n)) { msg = 'Masukkan angka yang valid.'; }
                    else if (r.f.min !== undefined && n < Number(r.f.min)) { msg = 'Nilai minimal ' + r.f.min + '.'; }
                    else if (r.f.max !== undefined && n > Number(r.f.max)) { msg = 'Nilai maksimal ' + r.f.max + '.'; }
                } else if (v !== '' && r.f.maxlength !== undefined && v.length > Number(r.f.maxlength)) { msg = 'Maksimal ' + r.f.maxlength + ' karakter.'; }
                r.wrap.classList.toggle('hkm-invalid', msg !== '');
                r.err.textContent = msg;
                if (msg) { ok = false; if (!firstBad) { firstBad = r.input; } }
            });
            if (firstBad) { firstBad.focus(); }
            return ok;
        }
        function values() {
            var out = {};
            refs.forEach(function (r) { out[r.f.name] = String(r.input.value).trim(); });
            return out;
        }

        var submitting = null;
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            if (submitting) { submitting.click(); }
        });

        var p = open({
            type: 'form', title: o.title || 'Isi data', message: o.message, body: form, wide: true,
            dismissValue: null, focusSelector: 'input, select, textarea',
            buttons: [
                { text: o.cancelText || 'Batal', value: 'cancel', variant: 'ghost' },
                { text: o.submitText || 'Simpan', value: 'ok', variant: 'primary', before: validate }
            ]
        }).then(function (r) { return r === 'ok' ? values() : null; });

        // hubungkan Enter ke tombol simpan setelah dialog muncul
        setTimeout(function () {
            var btns = d.querySelectorAll('.hkm-dialog.hkm-type-form .hkm-btn-primary');
            if (btns.length) { submitting = btns[btns.length - 1]; }
        }, 60);
        return p;
    }

    /* ---------------- loading ---------------- */
    var loadingEl = null, loadingTitle = null;
    function loading(text) {
        if (!loadingEl) {
            var overlay = el('div', 'hkm-overlay hkm-loading');
            var dlg = el('div', 'hkm-dialog hkm-type-info');
            dlg.setAttribute('role', 'status');
            dlg.setAttribute('aria-live', 'polite');
            dlg.appendChild(el('div', 'hkm-bar'));
            dlg.appendChild(el('div', 'hkm-spinner'));
            loadingTitle = el('h2', 'hkm-title', text || 'Memproses…');
            dlg.appendChild(loadingTitle);
            dlg.appendChild(el('p', 'hkm-msg', 'Mohon tunggu, jangan menutup halaman ini.'));
            overlay.appendChild(dlg);
            lockScroll();
            d.body.appendChild(overlay);
            loadingEl = overlay;
        } else if (text) {
            loadingTitle.textContent = text;
        }
        return {
            update: function (t) { if (loadingTitle) { loadingTitle.textContent = t; } },
            close: closeLoading
        };
    }
    function closeLoading() {
        if (!loadingEl) { return; }
        var n = loadingEl;
        loadingEl = null;
        n.classList.add('hkm-leave');
        setTimeout(function () { if (n.parentNode) { n.parentNode.removeChild(n); } unlockScroll(); }, 170);
    }

    /* ---------------- pengikat otomatis ---------------- */
    var lockedForms = [];

    function attrJSON(node, name) {
        try { var v = JSON.parse(node.getAttribute(name) || '[]'); return Array.isArray(v) ? v : []; } catch (e) { return []; }
    }

    function labelOf(ctrl) {
        var l = ctrl.id ? d.querySelector('label[for="' + ctrl.id.replace(/"/g, '') + '"]') : null;
        if (!l && ctrl.closest) { var wrap = ctrl.closest('label'); if (wrap) { l = wrap; } }
        var t = l ? l.textContent.replace(/\s+/g, ' ').trim() : (ctrl.getAttribute('aria-label') || ctrl.getAttribute('placeholder') || ctrl.name || 'isian');
        return t.replace(/\s*\*$/, '');
    }

    function invalidField(ctrl) {
        if (!ctrl) { return; }
        open({
            type: 'warning', title: 'Data belum lengkap',
            message: 'Periksa bagian \u201c' + labelOf(ctrl) + '\u201d. ' + (ctrl.validationMessage || ''),
            dismissValue: true,
            buttons: [{ text: 'Perbaiki', value: true, variant: 'primary', focus: true }]
        }).then(function () { try { ctrl.focus(); } catch (e) { /* abaikan */ } });
    }

    function showInvalid(form) { invalidField(form.querySelector(':invalid')); }

    function setHidden(form, name, value) {
        var h = form.querySelector('input[type="hidden"][name="' + name + '"][data-hk]');
        if (!h) { h = d.createElement('input'); h.type = 'hidden'; h.name = name; h.setAttribute('data-hk', '1'); form.appendChild(h); }
        h.value = value;
    }

    function proceed(form, submitter) {
        if (submitter && submitter.name) { setHidden(form, submitter.name, submitter.value); }
        form.hkBusy = true;
        lockedForms.push(form);
        loading(form.getAttribute('data-hk-loading-text') || 'Memproses…');
        var subs = form.querySelectorAll('button[type="submit"], input[type="submit"]');
        for (var i = 0; i < subs.length; i++) { subs[i].disabled = true; }
        HTMLFormElement.prototype.submit.call(form);   // tidak memicu event submit lagi
    }

    d.addEventListener('submit', function (e) {
        var f = e.target;
        if (!f || f.tagName !== 'FORM') { return; }
        var isDel = f.hasAttribute('data-hk-delete');
        var isConf = f.hasAttribute('data-hk-confirm');
        var isLoad = f.hasAttribute('data-hk-loading');
        if (!isDel && !isConf && !isLoad) { return; }
        e.preventDefault();
        if (f.hkBusy) { return; }
        var submitter = e.submitter || null;
        if (!isDel && !f.checkValidity()) { showInvalid(f); return; }

        if (isDel) {
            f.hkBusy = true;   // blokir klik ganda selama modal terbuka
            confirmDelete({
                entity: f.getAttribute('data-hk-entity') || 'Data',
                name: f.getAttribute('data-hk-name') || '',
                details: attrJSON(f, 'data-hk-details'),
                impact: f.getAttribute('data-hk-impact') || ''
            }).then(function (ok) {
                f.hkBusy = false;
                if (!ok) { return; }
                setHidden(f, 'konfirmasi_hapus', '2');
                proceed(f, submitter);
            });
        } else if (isConf) {
            f.hkBusy = true;
            confirmDialog({
                type: f.getAttribute('data-hk-type') || 'confirm',
                title: f.getAttribute('data-hk-title') || '',
                message: f.getAttribute('data-hk-message') || '',
                confirmText: f.getAttribute('data-hk-confirm-text') || '',
                details: attrJSON(f, 'data-hk-details')
            }).then(function (ok) {
                f.hkBusy = false;
                if (ok) { proceed(f, submitter); }
            });
        } else {
            proceed(f, submitter);
        }
    }, true);

    d.addEventListener('click', function (e) {
        var a = e.target && e.target.closest ? e.target.closest('a[data-hk-confirm]') : null;
        if (!a) { return; }
        e.preventDefault();
        if (a.hkBusy) { return; }
        a.hkBusy = true;
        confirmDialog({
            type: a.getAttribute('data-hk-type') || 'confirm',
            title: a.getAttribute('data-hk-title') || '',
            message: a.getAttribute('data-hk-message') || '',
            confirmText: a.getAttribute('data-hk-confirm-text') || ''
        }).then(function (ok) {
            a.hkBusy = false;
            if (ok) { w.location.href = a.href; }
        });
    }, true);

    // Kembali lewat tombol "back" browser: lepaskan kunci agar halaman bisa dipakai lagi.
    w.addEventListener('pageshow', function (e) {
        if (!e.persisted) { return; }
        closeLoading();
        lockedForms.forEach(function (f) {
            f.hkBusy = false;
            var subs = f.querySelectorAll('button[type="submit"], input[type="submit"]');
            for (var i = 0; i < subs.length; i++) { subs[i].disabled = false; }
        });
        lockedForms = [];
    });

    function flash() {
        var f = d.getElementById('hk-flash');
        if (!f) { return; }
        var type = f.getAttribute('data-type') || 'info';
        if (['success', 'error', 'warning', 'info'].indexOf(type) < 0) { type = 'info'; }
        var m = f.getAttribute('data-message') || '';
        f.parentNode.removeChild(f);
        if (!m) { return; }
        notice(type, type === 'success' ? 'Berhasil' : (type === 'error' ? 'Gagal' : (type === 'warning' ? 'Perhatian' : 'Informasi')))(m, f.getAttribute('data-title') || undefined);
    }
    // Validasi bawaan browser (gelembung kecil) dimatikan pada form ber-atribut data-hk-*;
    // pemeriksaan tetap dilakukan lewat checkValidity() dan ditampilkan sebagai modal.
    function prepForms() {
        var fs = d.querySelectorAll('form[data-hk-loading], form[data-hk-confirm]');
        for (var i = 0; i < fs.length; i++) { fs[i].noValidate = true; }
    }
    function init() { prepForms(); flash(); }
    if (d.readyState === 'loading') { d.addEventListener('DOMContentLoaded', init); } else { init(); }

    w.HKModal = {
        version: '1.0',
        open: open,
        success: notice('success', 'Berhasil'),
        error: notice('error', 'Terjadi kesalahan'),
        warning: notice('warning', 'Perhatian'),
        info: notice('info', 'Informasi'),
        confirm: confirmDialog,
        confirmDelete: confirmDelete,
        form: formDialog,
        submit: proceed,
        invalid: invalidField,
        loading: loading,
        flash: flash
    };
})(window, document);
