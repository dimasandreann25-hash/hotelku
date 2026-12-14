/* =====================================================================
   HOTELKU RESEPSIONIS - interaksi front-end
   Konfigurasi dari PHP tersedia di window.RS
   ===================================================================== */
(function () {
    'use strict';

    var CFG = window.RS || {};
    var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function $(s, r) { return (r || document).querySelector(s); }
    function $$(s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); }
    function esc(t) { var d = document.createElement('div'); d.textContent = t == null ? '' : String(t); return d.innerHTML; }
    function rp(n) { return 'Rp ' + Math.round(Number(n) || 0).toLocaleString('id-ID'); }
    function store(k, v) { try { if (v === undefined) return localStorage.getItem(k); localStorage.setItem(k, v); } catch (e) { return null; } }

    var ICON = {
        moon: '<svg class="rs-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20 14.5A8 8 0 0 1 9.5 4a8 8 0 1 0 10.5 10.5Z"/></svg>',
        sun: '<svg class="rs-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M2 12h2m16 0h2M5 5l1.5 1.5M17.5 17.5 19 19M5 19l1.5-1.5M17.5 6.5 19 5"/></svg>',
        up: '<svg class="rs-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m6 15 6-6 6 6"/></svg>'
    };

    /* ------------------------------ Toast ------------------------------ */
    function toast(msg) {
        var wrap = $('#rsToasts');
        if (!wrap) return;
        var t = document.createElement('div');
        t.className = 'rs-toast';
        t.textContent = msg;
        wrap.appendChild(t);
        setTimeout(function () {
            t.classList.add('out');
            setTimeout(function () { if (t.parentNode) t.parentNode.removeChild(t); }, 320);
        }, 3200);
    }

    /* ------------------------------ Tema -------------------------------- */
    function isDark() { return document.documentElement.getAttribute('data-theme') === 'dark'; }
    function applyThemeIcon() { var b = $('#rsThemeBtn'); if (b) b.innerHTML = isDark() ? ICON.sun : ICON.moon; }
    function toggleTheme() {
        if (isDark()) document.documentElement.removeAttribute('data-theme'); else document.documentElement.setAttribute('data-theme', 'dark');
        store('hotelku_rs_theme', isDark() ? 'dark' : 'light');
        applyThemeIcon();
    }

    /* --------------------- Sidebar, jam, notifikasi --------------------- */
    function initShell() {
        applyThemeIcon();
        var tb = $('#rsThemeBtn'); if (tb) tb.addEventListener('click', toggleTheme);

        var side = $('#rsSidebar'), scrim = $('#rsScrim'), toggle = $('#rsMenuToggle');
        function setSide(open) {
            if (!side) return;
            side.classList.toggle('is-open', open);
            if (scrim) scrim.classList.toggle('is-visible', open);
            if (toggle) toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        }
        if (toggle) toggle.addEventListener('click', function () { setSide(!side.classList.contains('is-open')); });
        if (scrim) scrim.addEventListener('click', function () { setSide(false); });

        var clock = $('#rsClock');
        if (clock) {
            var tick = function () {
                var d = new Date(), p = function (n) { return (n < 10 ? '0' : '') + n; };
                clock.textContent = p(d.getHours()) + ':' + p(d.getMinutes()) + ':' + p(d.getSeconds());
            };
            tick(); setInterval(tick, 1000);
        }

        var bellBtn = $('#rsBellBtn'), bellMenu = $('#rsBellMenu');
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

        $$('[data-cetak]').forEach(function (b) { b.addEventListener('click', function () { window.print(); }); });

        /* auto sembunyikan alert sukses */
        $$('.rs-alert.ok').forEach(function (al) {
            setTimeout(function () {
                al.style.transition = 'opacity .5s ease, transform .5s ease';
                al.style.opacity = '0'; al.style.transform = 'translateY(-8px)';
                setTimeout(function () { al.style.display = 'none'; }, 520);
            }, 9000);
        });
    }

    /* -------------------- Progress scroll, tombol atas ------------------ */
    function initScrollUI() {
        var bar = $('.rs-progress');
        var b = document.createElement('button');
        b.type = 'button'; b.className = 'rs-top'; b.setAttribute('aria-label', 'Kembali ke atas'); b.innerHTML = ICON.up;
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
            var btn = e.target.closest('.rs-btn');
            if (!btn || reduceMotion) return;
            var r = btn.getBoundingClientRect(), size = Math.max(r.width, r.height);
            var s = document.createElement('span');
            s.className = 'rs-ripple';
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
        var items = $$('.rs-reveal');
        if (reduceMotion || !('IntersectionObserver' in window)) { items.forEach(function (i) { i.classList.add('in'); }); return; }
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (en) { if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); } });
        }, { threshold: .08 });
        items.forEach(function (el, i) { el.style.transitionDelay = (i % 4) * 90 + 'ms'; io.observe(el); });
    }

    /* ------------------------------ Modal ------------------------------- */
    var openModalEl = null;
    function openModal(el) {
        el.classList.add('open');
        openModalEl = el;
        document.body.style.overflow = 'hidden';
        setTimeout(function () { var f = $('input:not([type=hidden]):not([type=radio]), select, textarea', el); if (f) f.focus(); }, 60);
    }
    function closeModal() {
        if (!openModalEl) return;
        openModalEl.classList.remove('open');
        openModalEl = null;
        document.body.style.overflow = '';
    }

    function fillFields(root, d) {
        $$('[data-f]', root).forEach(function (n) {
            var k = n.getAttribute('data-f');
            if (k === 'statusBayar') n.textContent = d.bayarOk ? 'Terverifikasi (' + rp(d.terbayar) + ')' : 'Belum terverifikasi';
            else if (d[k] !== undefined) n.textContent = d[k];
        });
        $$('[data-f-input="id"]', root).forEach(function (n) { n.value = d.id; });
    }

    /* Wizard generik: panel .rs-pane, indikator .rs-steps, tombol prev/next/selesai */
    function Wizard(form, opts) {
        var panes = $$('.rs-pane', form), steps = $$('[data-steps] li', form);
        var prev = $('[data-prev]', form), next = $('[data-next]', form), done = $('[data-selesai]', form);
        var cur = 0;
        function show(i) {
            cur = i;
            panes.forEach(function (p, idx) { p.classList.toggle('active', idx === i); });
            steps.forEach(function (s, idx) { s.classList.toggle('active', idx === i); s.classList.toggle('done', idx < i); });
            prev.style.display = i > 0 ? '' : 'none';
            next.style.display = i < panes.length - 1 ? '' : 'none';
            done.style.display = i === panes.length - 1 ? '' : 'none';
            if (opts.onShow) opts.onShow(i);
            var body = $('.rs-modal-body', form); if (body) body.scrollTop = 0;
        }
        function validPane(i) {
            var fields = $$('input, select, textarea', panes[i]);
            for (var k = 0; k < fields.length; k++) {
                if (fields[k].offsetParent === null && fields[k].type !== 'hidden') continue;
                if (!fields[k].checkValidity()) { HKModal.invalid(fields[k]); return false; }
            }
            return opts.validate ? opts.validate(i) : true;
        }
        next.addEventListener('click', function () { if (validPane(cur)) show(cur + 1); });
        prev.addEventListener('click', function () { if (cur > 0) show(cur - 1); });
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            for (var i = 0; i < panes.length; i++) {
                if (!validPane(i)) { show(i); return; }
            }
            HKModal.confirm(opts.konfirmasi || {}).then(function (ok) {
                if (ok) { HKModal.submit(form); }
            });
        });
        return { show: show };
    }

    /* =================== Halaman reservasi =================== */
    function initReservasi() {
        var DATA = CFG.reservasi || {};
        var modCi = $('#modalCheckin'), modCo = $('#modalCheckout');
        var drawer = $('#drawer'), drawerOv = $('#drawerOv');
        if (!modCi || !modCo) return;

        var current = null;

        /* ---- Check-in ---- */
        var formCi = $('#formCheckin'), formTolak = $('#formTolak');
        var wizCi = Wizard(formCi, {
            konfirmasi: { type: 'confirm', title: 'Selesaikan check-in?', message: 'Identitas tamu dan serah kunci akan dicatat, lalu reservasi berstatus Check-in. Pastikan semua data sudah benar.', confirmText: 'Ya, Check-in' },
            validate: function (i) {
                if (i === 0 && current && !current.bayarOk) { toast('Pembayaran belum terverifikasi. Check-in belum dapat dilanjutkan.'); return false; }
                return true;
            }
        });
        function showCheckinForm(show) {
            formCi.style.display = show ? '' : 'none';
            formTolak.style.display = show ? 'none' : '';
        }
        $$('[data-buka-tolak]', modCi).forEach(function (b) { b.addEventListener('click', function () { showCheckinForm(false); }); });
        $$('[data-batal-tolak]', modCi).forEach(function (b) { b.addEventListener('click', function () { showCheckinForm(true); }); });

        function bukaCheckin(id) {
            var d = DATA[id]; if (!d) return;
            current = d;
            formCi.reset(); formTolak.reset();
            showCheckinForm(true);
            fillFields(modCi, d);
            $$('[data-f-show="bayarBelum"]', modCi).forEach(function (n) { n.style.display = d.bayarOk ? 'none' : ''; });
            wizCi.show(0);
            closeDrawer();
            openModal(modCi);
        }

        /* ---- Check-out ---- */
        var formCo = $('#formCheckout');
        var inBiaya = $('#coBiayaLain', formCo), inKet = $('#coKet', formCo), selMetode = $('#coMetode', formCo);
        var payBox = $('[data-pay-box]', formCo);

        function hitung() {
            var d = current; if (!d) return null;
            var layanan = Number(d.layananBelum) || 0;
            var lain = Math.max(0, Number(inBiaya.value) || 0);
            var denda = Number(d.dendaBelum) || 0;
            var dasar = layanan + lain;
            var pajak = Math.round(dasar * (Number(CFG.pajak) || 0) / 100);
            var svc = Math.round(dasar * (Number(CFG.service) || 0) / 100);
            var tambahan = dasar + pajak + svc + denda;
            var awal = Number(d.invoice.total_tagihan) || 0;
            return { layanan: layanan, lain: lain, denda: denda, pajak: pajak, svc: svc, tambahan: tambahan, awal: awal, akhir: awal + tambahan };
        }

        function renderBill() {
            var h = hitung(); if (!h) return;
            var rows = '';
            rows += '<tr class="sep"><td colspan="2">Tagihan sebelumnya</td></tr>';
            rows += '<tr><td class="item">Invoice reservasi<small>Kamar, layanan saat pemesanan</small></td><td>' + rp(h.awal) + '</td></tr>';
            rows += '<tr class="sep"><td colspan="2">Biaya tambahan</td></tr>';
            rows += '<tr><td class="item">Layanan tambahan belum ditagih</td><td>' + rp(h.layanan) + '</td></tr>';
            if (h.lain > 0) rows += '<tr><td class="item">Biaya lain<small>' + esc(inKet.value || '-') + '</small></td><td>' + rp(h.lain) + '</td></tr>';
            if (h.denda > 0) rows += '<tr><td class="item">Denda kerusakan kamar<small>Dicatat karyawan saat pemeriksaan kamar</small></td><td>' + rp(h.denda) + '</td></tr>';
            if (h.pajak > 0) rows += '<tr><td class="item">Pajak (' + (Number(CFG.pajak) || 0) + '%)</td><td>' + rp(h.pajak) + '</td></tr>';
            if (h.svc > 0) rows += '<tr><td class="item">Biaya service (' + (Number(CFG.service) || 0) + '%)</td><td>' + rp(h.svc) + '</td></tr>';
            rows += '<tr class="sub"><td>Total biaya tambahan</td><td>' + rp(h.tambahan) + '</td></tr>';
            $('[data-f-bill]', formCo).innerHTML = rows;
            $$('[data-f="totalAkhir"]', formCo).forEach(function (n) { n.textContent = rp(h.akhir); });
            $$('[data-f="totalTambahan"]', formCo).forEach(function (n) { n.textContent = rp(h.tambahan); });

            var ada = h.tambahan > 0;
            payBox.classList.toggle('open', ada);
            selMetode.required = ada;
            $('[data-f="infoTagih"]', formCo).textContent = ada
                ? 'Ada biaya tambahan ' + rp(h.tambahan) + ' yang perlu ditagih sebelum tamu meninggalkan hotel.'
                : 'Tidak ada biaya tambahan. Invoice sudah final dan check-out dapat diselesaikan.';
        }

        function renderLayanan(d) {
            var tb = $('[data-f-layanan]', formCo), html = '';
            if (!d.layanan.length && !(d.denda && d.denda.length)) {
                html = '<tr><td colspan="4" style="text-align:center;color:var(--muted);padding:20px">Tidak ada layanan tambahan yang dicatat.</td></tr>';
            } else {
                d.layanan.forEach(function (l) {
                    var belum = l.status === 'Belum Ditagih';
                    html += '<tr><td><strong style="color:var(--ink)">' + esc(l.nama) + '</strong></td><td>' + l.jumlah + '</td><td class="num">' + rp(l.subtotal) + '</td>' +
                        '<td><span class="rs-status ' + (belum ? 'st-wait' : 'st-in') + '">' + (belum ? 'Akan ditagih' : 'Sudah ditagih') + '</span></td></tr>';
                });
            }
            (d.denda || []).forEach(function (k) {
                var belum = k.status === 'Belum Ditagih';
                html += '<tr><td><strong style="color:var(--ink)">Denda: ' + esc(k.item) + '</strong></td><td>1</td><td class="num">' + rp(k.subtotal) + '</td>' +
                    '<td><span class="rs-status ' + (belum ? 'st-wait' : 'st-in') + '">' + (belum ? 'Akan ditagih' : 'Sudah ditagih') + '</span></td></tr>';
            });
            tb.innerHTML = html;
        }

        var wizCo = Wizard(formCo, {
            konfirmasi: { type: 'confirm', title: 'Selesaikan check-out?', message: 'Tagihan akhir akan dihitung dan invoice diperbarui. Pastikan biaya dan penagihan sudah benar.', confirmText: 'Ya, Check-out' },
            onShow: function (i) { if (i >= 1) renderBill(); },
            validate: function (i) {
                if (i === 0) {
                    var lain = Number(inBiaya.value) || 0;
                    if (lain > 0 && !inKet.value.trim()) { inKet.focus(); toast('Isi keterangan untuk biaya lain.'); return false; }
                }
                return true;
            }
        });

        function bukaCheckout(id) {
            var d = DATA[id]; if (!d) return;
            current = d;
            formCo.reset();
            fillFields(modCo, d);
            renderLayanan(d);
            $$('[data-f-show="terlambat"]', modCo).forEach(function (n) { n.style.display = d.terlambat ? '' : 'none'; });
            payBox.classList.remove('open');
            selMetode.required = false;
            wizCo.show(0);
            closeDrawer();
            openModal(modCo);
        }
        [inBiaya, inKet].forEach(function (i) { i.addEventListener('input', renderBill); });

        /* ---- Drawer detail ---- */
        function kv(label, value) { return '<div class="rs-kv"><span>' + esc(label) + '</span><div>' + (value === '' || value == null ? '—' : value) + '</div></div>'; }

        function bukaDrawer(id) {
            var d = DATA[id]; if (!d) return;
            $('[data-d="kode"]', drawer).textContent = d.kode;
            var h = '';
            h += kv('Tamu', esc(d.nama));
            h += kv('Kontak', esc(d.email) + '<br>' + esc(d.telepon));
            h += kv('Kamar', esc(d.tipe) + ' • ' + esc(d.kamar));
            h += kv('Menginap', esc(d.masuk) + ' – ' + esc(d.keluar) + ' (' + d.malam + ' malam)');
            h += kv('Status', esc(d.status));
            h += kv('Pembayaran', d.bayarOk ? 'Terverifikasi • ' + rp(d.terbayar) + (d.metode ? ' • ' + esc(d.metode) : '') : 'Belum terverifikasi');
            h += kv('Invoice', 'Kamar ' + rp(d.invoice.total_kamar) + '<br>Layanan ' + rp(d.invoice.total_service) + '<br><b>Total ' + rp(d.invoice.total_tagihan) + '</b>');
            if (d.layanan.length) {
                h += kv('Layanan tambahan', d.layanan.map(function (l) { return esc(l.nama) + ' ×' + l.jumlah + ' — ' + rp(l.subtotal) + ' (' + esc(l.status) + ')'; }).join('<br>'));
            }
            if (d.checkin) {
                h += kv('Riwayat check-in', esc(d.checkin.jenis) + ' ' + esc(d.checkin.nomor) + '<br>' + d.checkin.kunci + ' kunci diserahkan<br>oleh ' + esc(d.checkin.petugas || '—') + ', ' + esc(d.checkin.waktu));
            }
            if (d.penolakan && d.penolakan.length) {
                h += kv('Penolakan check-in', d.penolakan.map(function (p) { return esc(p.alasan) + '<br><small style="color:var(--muted)">' + esc(p.petugas || '—') + ', ' + esc(p.waktu) + '</small>'; }).join('<br>'));
            }
            $('[data-d-body]', drawer).innerHTML = h;

            var f = '';
            if (d.status === 'Dikonfirmasi') f += '<button type="button" class="rs-btn rs-btn-ok" data-checkin="' + d.id + '">Check-in</button>';
            if (d.status === 'Check-in') {
                f += '<a class="rs-btn" href="layanan.php?res=' + d.id + '">Catat layanan</a>';
                f += '<button type="button" class="rs-btn rs-btn-primary" data-checkout="' + d.id + '">Check-out</button>';
            }
            if (/selesai/i.test(d.status)) f += '<a class="rs-btn rs-btn-primary" href="invoice.php?id=' + d.id + '">Lihat invoice</a>';
            $('[data-d-foot]', drawer).innerHTML = f;

            drawer.classList.add('open'); drawerOv.classList.add('open'); drawer.setAttribute('aria-hidden', 'false');
        }
        function closeDrawer() {
            drawer.classList.remove('open'); drawerOv.classList.remove('open'); drawer.setAttribute('aria-hidden', 'true');
        }
        window.__rsCloseDrawer = closeDrawer;
        drawerOv.addEventListener('click', closeDrawer);
        $$('[data-drawer-tutup]', drawer).forEach(function (b) { b.addEventListener('click', closeDrawer); });

        /* ---- Delegasi klik ---- */
        document.addEventListener('click', function (e) {
            var t;
            if ((t = e.target.closest('[data-checkin]'))) { e.preventDefault(); bukaCheckin(t.getAttribute('data-checkin')); return; }
            if ((t = e.target.closest('[data-checkout]'))) { e.preventDefault(); bukaCheckout(t.getAttribute('data-checkout')); return; }
            if ((t = e.target.closest('[data-detail]'))) { e.preventDefault(); bukaDrawer(t.getAttribute('data-detail')); return; }
            if ((t = e.target.closest('[data-tutup]'))) { e.preventDefault(); closeModal(); return; }
            if (e.target.classList && e.target.classList.contains('rs-modal-ov')) { closeModal(); return; }
            var row = e.target.closest('tr.rs-row');
            if (row && !e.target.closest('a, button, input, select, form')) bukaDrawer(row.getAttribute('data-id'));
        });

        /* buka otomatis bila ?aksi=checkin&id=.. */
        var qs = new URLSearchParams(location.search);
        if (qs.get('buka') && DATA[qs.get('buka')]) {
            var dd = DATA[qs.get('buka')];
            if (dd.status === 'Dikonfirmasi') bukaCheckin(dd.id); else if (dd.status === 'Check-in') bukaCheckout(dd.id);
        }
    }

    /* =================== Halaman layanan =================== */
    function initLayanan() {
        var form = $('#formLayanan');
        if (!form) return;
        var qty = $('#svcJumlah', form), total = $('#svcTotal', form);
        function hit() {
            var r = $('input[name="id_service"]:checked', form);
            var harga = r ? Number(r.getAttribute('data-harga')) || 0 : 0;
            var n = Math.max(1, Math.min(50, parseInt(qty.value, 10) || 1));
            total.textContent = rp(harga * n);
        }
        $$('input[name="id_service"]', form).forEach(function (r) { r.addEventListener('change', hit); });
        qty.addEventListener('input', hit);
        $$('[data-step]', form).forEach(function (b) {
            b.addEventListener('click', function () {
                var n = (parseInt(qty.value, 10) || 1) + parseInt(b.getAttribute('data-step'), 10);
                qty.value = Math.max(1, Math.min(50, n));
                hit();
            });
        });
        hit();
    }

    /* ------------------------- Pintasan keyboard ------------------------ */
    function initShortcuts() {
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') { closeModal(); if (window.__rsCloseDrawer) window.__rsCloseDrawer(); var bm = $('#rsBellMenu'); if (bm) bm.classList.remove('open'); return; }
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
        initShortcuts();
        if (CFG.halaman === 'reservasi') initReservasi();
        if (CFG.halaman === 'layanan') initLayanan();
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', boot); else boot();
})();
