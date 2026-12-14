/* =====================================================================
   HOTELKU ADMIN - FITUR TAMBAHAN (front-end saja, tanpa ubah logika PHP)
   ===================================================================== */
(function () {
    'use strict';

    var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var page = (location.pathname.split('/').pop() || '').toLowerCase();

    function $(s, r) { return (r || document).querySelector(s); }
    function $$(s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); }
    function esc(t) { var d = document.createElement('div'); d.textContent = t == null ? '' : String(t); return d.innerHTML; }
    function store(k, v) {
        try { if (v === undefined) return window.localStorage.getItem(k); window.localStorage.setItem(k, v); } catch (e) { return null; }
    }
    function isTyping() {
        var el = document.activeElement; if (!el) return false;
        return /INPUT|TEXTAREA|SELECT/.test(el.tagName) || el.isContentEditable;
    }

    /* ------------------------------ Toast ------------------------------ */
    var toastWrap;
    function toast(message, icon) {
        if (!toastWrap) {
            toastWrap = document.createElement('div');
            toastWrap.className = 'bt-toast-wrap';
            toastWrap.setAttribute('aria-live', 'polite');
            document.body.appendChild(toastWrap);
        }
        var t = document.createElement('div');
        t.className = 'bt-toast';
        t.innerHTML = '<i class="bi ' + (icon || 'bi-check-circle-fill') + '"></i><span></span>';
        $('span', t).textContent = message;
        toastWrap.appendChild(t);
        setTimeout(function () {
            t.classList.add('out');
            setTimeout(function () { if (t.parentNode) t.parentNode.removeChild(t); }, 320);
        }, 3200);
    }

    /* ------------------------------ Tema -------------------------------- */
    function currentTheme() { return document.documentElement.getAttribute('data-theme') === 'dark' ? 'dark' : 'light'; }
    function setTheme(mode, silent) {
        if (mode === 'dark') document.documentElement.setAttribute('data-theme', 'dark');
        else document.documentElement.removeAttribute('data-theme');
        store('hotelku_theme', mode);
        var b = $('#btThemeBtn i');
        if (b) b.className = 'bi ' + (mode === 'dark' ? 'bi-sun-fill' : 'bi-moon-stars-fill');
        document.dispatchEvent(new CustomEvent('bt-theme', { detail: mode }));
        if (!silent) toast(mode === 'dark' ? 'Mode gelap aktif' : 'Mode terang aktif', mode === 'dark' ? 'bi-moon-stars-fill' : 'bi-sun-fill');
    }
    function toggleTheme() { setTheme(currentTheme() === 'dark' ? 'light' : 'dark'); }

    /* ------------------------ Eyebrow & jam ---------------------------- */
    function initEyebrow() {
        var h = $('.topbar h2');
        if (!h || $('.bt-eyebrow', h.parentNode)) return;
        var e = document.createElement('div');
        e.className = 'bt-eyebrow';
        e.textContent = 'Hotelku \u00B7 Panel Admin';
        h.parentNode.insertBefore(e, h);
    }

    function initClock() {
        var badge = $('.topbar .date-badge');
        if (!badge) return;
        var c = document.createElement('span');
        c.className = 'bt-clock';
        badge.appendChild(c);
        function tick() {
            var d = new Date(), p = function (n) { return (n < 10 ? '0' : '') + n; };
            c.textContent = p(d.getHours()) + ':' + p(d.getMinutes()) + ':' + p(d.getSeconds());
        }
        tick();
        setInterval(tick, 1000);
    }

    /* -------------------------- Sidebar ciut --------------------------- */
    function toggleSidebar() {
        var on = document.body.classList.toggle('sidebar-collapsed');
        store('hotelku_sidebar', on ? 'collapsed' : 'open');
    }
    function initSidebar() {
        var sb = $('.sidebar');
        if (!sb) return;
        if (store('hotelku_sidebar') === 'collapsed') document.body.classList.add('sidebar-collapsed');
        var btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'sidebar-collapse-btn';
        btn.setAttribute('aria-label', 'Ciutkan atau perluas menu');
        btn.innerHTML = '<i class="bi bi-layout-sidebar-inset"></i> <span>Ciutkan menu</span>';
        var bottom = $('.sidebar-bottom', sb);
        if (bottom) bottom.insertBefore(btn, bottom.firstChild); else sb.appendChild(btn);
        btn.addEventListener('click', toggleSidebar);
        $$('.nav-link', sb).forEach(function (a) { var s = $('span', a); if (s && !a.title) a.title = s.textContent.trim(); });

        /* transisi halus antar halaman */
        $$('.nav-link', sb).forEach(function (a) {
            var href = a.getAttribute('href') || '';
            if (!/^[a-z_]+\.php$/i.test(href)) return;
            a.addEventListener('click', function (e) {
                if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey || reduceMotion) return;
                if (href.toLowerCase() === page) return;
                e.preventDefault();
                document.body.classList.add('bt-leaving');
                setTimeout(function () { location.href = href; }, 170);
            });
        });
    }

    /* ------------------- Menu topbar: tema, lonceng, profil ------------- */
    var closeMenus = function () {};
    var openNotif = function () {};

    function initTopbarMenus() {
        var right = $('.topbar .topbar-right');
        var profile = $('.topbar .admin-profile');
        if (!right || !profile) return;

        var nameEl = $('.admin-profile-name', profile), roleEl = $('.admin-profile-role', profile);
        var name = nameEl ? nameEl.textContent.trim() : 'Administrator';
        var role = roleEl ? roleEl.textContent.trim() : 'Administrator';

        /* profil */
        var pWrap = document.createElement('div');
        pWrap.className = 'bt-menu-wrap';
        profile.parentNode.insertBefore(pWrap, profile);
        pWrap.appendChild(profile);
        profile.setAttribute('role', 'button');
        profile.setAttribute('tabindex', '0');
        profile.setAttribute('aria-haspopup', 'true');
        profile.setAttribute('aria-expanded', 'false');
        var chev = document.createElement('i');
        chev.className = 'bi bi-chevron-down bt-profile-chevron';
        profile.appendChild(chev);

        var pMenu = document.createElement('div');
        pMenu.className = 'bt-dropdown';
        pMenu.innerHTML =
            '<div class="bt-profile-card"><div class="bt-av"><i class="bi bi-person-fill"></i></div><div><b>' + esc(name) + '</b><small>' + esc(role) + '</small></div></div>' +
            '<div class="bt-menu-list">' +
            '<a href="pengaturan.php"><i class="bi bi-person-gear"></i> Profil &amp; Pengaturan</a>' +
            '<a href="pengaturan.php#keamanan"><i class="bi bi-shield-lock"></i> Keamanan Akun</a>' +
            '<a href="laporan.php"><i class="bi bi-bar-chart-line"></i> Lihat Laporan</a>' +
            '<a href="#" data-act="theme"><i class="bi bi-circle-half"></i> Ganti Tema Terang / Gelap</a>' +
            '<a href="#" data-act="palette"><i class="bi bi-command"></i> Pencarian Cepat <span class="bt-kbd bt-k" style="margin-left:auto">Ctrl K</span></a>' +
            '<hr><a class="danger" href="../auth/logout.php" data-logout><i class="bi bi-box-arrow-right"></i> Keluar dari Akun</a></div>';
        pWrap.appendChild(pMenu);

        $('[data-logout]', pMenu).addEventListener('click', function (e) {
            if (window.HKModal) {
                e.preventDefault();
                var tujuan = this.href;
                HKModal.confirm({ type: 'warning', title: 'Keluar dari akun?', message: 'Sesi admin Anda akan diakhiri. Anda perlu masuk kembali untuk melanjutkan.', confirmText: 'Ya, Keluar' })
                    .then(function (ok) { if (ok) location.href = tujuan; });
                return;
            }
        });
        $('[data-act="theme"]', pMenu).addEventListener('click', function (e) { e.preventDefault(); toggleTheme(); });
        $('[data-act="palette"]', pMenu).addEventListener('click', function (e) { e.preventDefault(); closeMenus(); openPalette(); });

        /* tombol tema */
        var tBtn = document.createElement('button');
        tBtn.type = 'button';
        tBtn.id = 'btThemeBtn';
        tBtn.className = 'bt-iconbtn';
        tBtn.setAttribute('aria-label', 'Ganti tema terang atau gelap');
        tBtn.innerHTML = '<i class="bi ' + (currentTheme() === 'dark' ? 'bi-sun-fill' : 'bi-moon-stars-fill') + '"></i>';
        tBtn.addEventListener('click', toggleTheme);

        /* tombol pencarian cepat */
        var sBtn = document.createElement('button');
        sBtn.type = 'button';
        sBtn.className = 'bt-iconbtn';
        sBtn.setAttribute('aria-label', 'Pencarian cepat (Ctrl K)');
        sBtn.innerHTML = '<i class="bi bi-search"></i>';
        sBtn.addEventListener('click', function (e) { e.stopPropagation(); closeMenus(); openPalette(); });

        /* lonceng */
        var nWrap = document.createElement('div');
        nWrap.className = 'bt-menu-wrap';
        nWrap.innerHTML =
            '<button type="button" class="bt-iconbtn" aria-label="Notifikasi" aria-haspopup="true" aria-expanded="false"><i class="bi bi-bell-fill"></i><span class="bt-badge">0</span></button>' +
            '<div class="bt-dropdown" role="menu"><div class="bt-dd-head"><strong>Notifikasi</strong><button type="button" class="bt-dd-link" data-read>Tandai sudah dibaca</button></div>' +
            '<div class="bt-notif-list"><div class="bt-notif-empty"><i class="bi bi-hourglass-split"></i>Memuat...</div></div>' +
            '<a class="bt-dd-link" href="notifikasi.php" style="display:block;text-align:center;padding:10px 12px;border-top:1px solid var(--border,#EDE2C2)">Lihat semua notifikasi</a></div>';

        pWrap.parentNode.insertBefore(nWrap, pWrap);
        nWrap.parentNode.insertBefore(tBtn, nWrap);
        tBtn.parentNode.insertBefore(sBtn, tBtn);

        var bell = $('.bt-iconbtn', nWrap), badge = $('.bt-badge', nWrap), nMenu = $('.bt-dropdown', nWrap);
        var list = $('.bt-notif-list', nWrap), readBtn = $('[data-read]', nWrap);
        var current = { total: 0, sig: '' };

        closeMenus = function () {
            nMenu.classList.remove('open'); bell.setAttribute('aria-expanded', 'false');
            pMenu.classList.remove('open'); profile.setAttribute('aria-expanded', 'false');
        };
        function toggle(menu, trigger, other, otherTrigger) {
            var willOpen = !menu.classList.contains('open');
            other.classList.remove('open'); otherTrigger.setAttribute('aria-expanded', 'false');
            menu.classList.toggle('open', willOpen);
            trigger.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
        }
        openNotif = function () { toggle(nMenu, bell, pMenu, profile); };

        bell.addEventListener('click', function (e) { e.stopPropagation(); toggle(nMenu, bell, pMenu, profile); });
        profile.addEventListener('click', function (e) { e.stopPropagation(); toggle(pMenu, profile, nMenu, bell); });
        profile.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); toggle(pMenu, profile, nMenu, bell); }
        });
        [nMenu, pMenu].forEach(function (m) { m.addEventListener('click', function (e) { e.stopPropagation(); }); });
        document.addEventListener('click', closeMenus);

        function updateBadge() {
            var unread = store('hotelku_notif_seen') !== current.sig && current.total > 0;
            badge.textContent = current.total > 99 ? '99+' : current.total;
            badge.classList.toggle('show', unread);
            return unread;
        }
        function render(data) {
            var items = (data && data.items) || [];
            current.total = (data && data.total) || 0;
            current.sig = items.map(function (i) { return i.title; }).join('|') + '#' + current.total;
            if (!items.length) {
                list.innerHTML = '<div class="bt-notif-empty"><i class="bi bi-check2-circle"></i>Semua beres, tidak ada notifikasi baru.</div>';
            } else {
                var icons = { bayar: 'bi-cash-coin', reservasi: 'bi-calendar-check', checkin: 'bi-door-open' };
                list.innerHTML = items.map(function (i) {
                    return '<a class="bt-notif-item" href="' + esc(i.href) + '"><span class="bt-notif-ico ' + esc(i.type) + '"><i class="bi ' + (icons[i.type] || 'bi-bell') + '"></i></span>' +
                        '<span><b>' + esc(i.title) + '</b><small>' + esc(i.desc) + '</small></span></a>';
                }).join('');
            }
            if (updateBadge() && !reduceMotion) { bell.classList.remove('ring'); void bell.offsetWidth; bell.classList.add('ring'); }
        }
        function load() {
            fetch('notif.php', { credentials: 'same-origin', cache: 'no-store' })
                .then(function (r) { if (!r.ok) throw new Error('x'); return r.json(); })
                .then(render)
                .catch(function () { list.innerHTML = '<div class="bt-notif-empty"><i class="bi bi-wifi-off"></i>Notifikasi belum bisa dimuat.</div>'; });
        }
        readBtn.addEventListener('click', function () {
            store('hotelku_notif_seen', current.sig); updateBadge();
            toast('Semua notifikasi ditandai sudah dibaca', 'bi-check2-all');
        });
        load();
        setInterval(load, 60000);
    }

    /* --------------------------- Nilai sort/CSV ------------------------- */
    function cellText(td) { return (td ? td.textContent : '').replace(/\s+/g, ' ').trim(); }
    function sortValue(txt) {
        var t = txt.trim();
        if (t === '' || t === '-') return { n: Number.NEGATIVE_INFINITY, s: '' };
        var iso = t.match(/^(\d{4})-(\d{2})-(\d{2})/);
        if (iso) return { n: Date.UTC(+iso[1], +iso[2] - 1, +iso[3]), s: t };
        var dmy = t.match(/^(\d{1,2})[\/-](\d{1,2})[\/-](\d{4})/);
        if (dmy) return { n: Date.UTC(+dmy[3], +dmy[2] - 1, +dmy[1]), s: t };
        var num = t.replace(/^(Rp\.?\s*)/i, '').replace(/\./g, '').replace(',', '.');
        if (/^-?\d+(\.\d+)?$/.test(num)) return { n: parseFloat(num), s: t };
        return { n: null, s: t.toLowerCase() };
    }
    function isEmptyRow(tr) { var c = tr.children; return c.length === 1 && (c[0].getAttribute('colspan') || 0) >= 2; }
    function csvEscape(v) { return '"' + String(v).replace(/"/g, '""') + '"'; }

    /* --------------------------- Drawer detail -------------------------- */
    var drawer, drawerOv;
    function ensureDrawer() {
        if (drawer) return;
        drawerOv = document.createElement('div');
        drawerOv.className = 'bt-drawer-ov';
        drawer = document.createElement('aside');
        drawer.className = 'bt-drawer';
        drawer.setAttribute('aria-hidden', 'true');
        drawer.innerHTML =
            '<div class="bt-drawer-head"><small>Detail Data</small><h4></h4><button type="button" class="bt-drawer-x" aria-label="Tutup"><i class="bi bi-x-lg"></i></button></div>' +
            '<div class="bt-drawer-body"></div>' +
            '<div class="bt-drawer-foot"><button type="button" class="bt-btn" data-copy><i class="bi bi-clipboard"></i> Salin</button><button type="button" class="bt-btn" data-close>Tutup</button></div>';
        document.body.appendChild(drawerOv);
        document.body.appendChild(drawer);
        drawerOv.addEventListener('click', closeDrawer);
        $('.bt-drawer-x', drawer).addEventListener('click', closeDrawer);
        $('[data-close]', drawer).addEventListener('click', closeDrawer);
        $('[data-copy]', drawer).addEventListener('click', function () {
            var txt = $$('.bt-kv', drawer).map(function (k) { return $('span', k).textContent + ': ' + $('div', k).textContent; }).join('\n');
            var done = function () { toast('Detail disalin ke clipboard', 'bi-clipboard-check'); };
            if (navigator.clipboard && navigator.clipboard.writeText) navigator.clipboard.writeText(txt).then(done, done); else done();
        });
    }
    function closeDrawer() {
        if (!drawer) return;
        drawer.classList.remove('open'); drawerOv.classList.remove('open'); drawer.setAttribute('aria-hidden', 'true');
    }
    function openDrawer(headers, tr, skip) {
        ensureDrawer();
        var cells = $$(':scope > td', tr);
        var title = cellText(cells[0]) || 'Detail';
        $('h4', drawer).textContent = title.length > 40 ? title.slice(0, 40) + '\u2026' : title;
        var html = '';
        headers.forEach(function (th, i) {
            if (skip(th)) return;
            var v = cellText(cells[i]);
            html += '<div class="bt-kv"><span>' + esc(th.textContent.trim()) + '</span><div>' + (v ? esc(v) : '\u2014') + '</div></div>';
        });
        $('.bt-drawer-body', drawer).innerHTML = html;
        drawer.classList.add('open'); drawerOv.classList.add('open'); drawer.setAttribute('aria-hidden', 'false');
    }

    /* ---------------------------- Tabel pintar -------------------------- */
    function enhanceTable(table, index) {
        var thead = table.tHead, tbody = table.tBodies[0];
        if (!thead || !tbody) return;
        var headers = $$('th', thead.rows[0]);
        if (!headers.length) return;
        var rows = function () { return $$(':scope > tr', tbody).filter(function (tr) { return !isEmptyRow(tr) && !tr.classList.contains('bt-nomatch'); }); };
        var dataRows = rows();
        if (dataRows.length < 2) return;
        var isAction = function (th) { return /^(aksi|action|opsi)$/i.test(th.textContent.trim()); };

        headers.forEach(function (th, ci) {
            if (isAction(th) || th.textContent.trim() === '') return;
            th.classList.add('sortable');
            th.setAttribute('tabindex', '0');
            var run = function () {
                var dir = th.classList.contains('asc') ? 'desc' : 'asc';
                headers.forEach(function (h) { h.classList.remove('asc', 'desc'); });
                th.classList.add(dir);
                var list = rows();
                list.sort(function (a, b) {
                    var x = sortValue(cellText(a.children[ci])), y = sortValue(cellText(b.children[ci])), r;
                    if (x.n !== null && y.n !== null) r = x.n - y.n; else r = x.s.localeCompare(y.s, 'id', { numeric: true });
                    return dir === 'asc' ? r : -r;
                });
                var nm = $('.bt-nomatch', tbody);
                list.forEach(function (tr) { tbody.insertBefore(tr, nm || null); });
            };
            th.addEventListener('click', run);
            th.addEventListener('keydown', function (e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); run(); } });
        });

        /* detail baris dengan klik ganda */
        tbody.addEventListener('dblclick', function (e) {
            var tr = e.target.closest('tr');
            if (!tr || !tbody.contains(tr) || isEmptyRow(tr) || tr.classList.contains('bt-nomatch')) return;
            if (e.target.closest('a, button, input, select, textarea, form')) return;
            window.getSelection && window.getSelection().removeAllRanges();
            $$('.bt-active-row', tbody).forEach(function (r) { r.classList.remove('bt-active-row'); });
            tr.classList.add('bt-active-row');
            openDrawer(headers, tr, isAction);
        });

        if (dataRows.length < 4) return;

        var wrap = table.closest('.table-responsive') || table;
        var bar = document.createElement('div');
        bar.className = 'bt-toolbar';
        var search = document.createElement('label');
        search.className = 'bt-search';
        search.innerHTML = '<i class="bi bi-funnel-fill"></i><input type="search" placeholder="Saring cepat di halaman ini..." aria-label="Saring baris tabel">';
        var input = $('input', search);
        var count = document.createElement('span');
        count.className = 'bt-count';

        var densBtn = document.createElement('button');
        densBtn.type = 'button'; densBtn.className = 'bt-btn'; densBtn.innerHTML = '<i class="bi bi-distribute-vertical"></i> Ringkas';

        var colWrap = document.createElement('div');
        colWrap.style.position = 'relative';
        var colBtn = document.createElement('button');
        colBtn.type = 'button'; colBtn.className = 'bt-btn'; colBtn.innerHTML = '<i class="bi bi-layout-three-columns"></i> Kolom';
        var colPop = document.createElement('div');
        colPop.className = 'bt-pop';
        headers.forEach(function (th, i) {
            if (th.textContent.trim() === '') return;
            var l = document.createElement('label');
            var cb = document.createElement('input');
            cb.type = 'checkbox'; cb.checked = true;
            cb.addEventListener('change', function () {
                $$('tr', table).forEach(function (tr) {
                    if (isEmptyRow(tr) || tr.classList.contains('bt-nomatch')) return;
                    var c = tr.children[i]; if (c) c.style.display = cb.checked ? '' : 'none';
                });
            });
            l.appendChild(cb); l.appendChild(document.createTextNode(' ' + th.textContent.trim()));
            colPop.appendChild(l);
        });
        colWrap.appendChild(colBtn); colWrap.appendChild(colPop);
        colBtn.addEventListener('click', function (e) { e.stopPropagation(); colPop.classList.toggle('open'); colBtn.classList.toggle('on', colPop.classList.contains('open')); });
        colPop.addEventListener('click', function (e) { e.stopPropagation(); });
        document.addEventListener('click', function () { colPop.classList.remove('open'); colBtn.classList.remove('on'); });

        var csvBtn = document.createElement('button');
        csvBtn.type = 'button'; csvBtn.className = 'bt-btn'; csvBtn.innerHTML = '<i class="bi bi-filetype-csv"></i> CSV';
        var printBtn = document.createElement('button');
        printBtn.type = 'button'; printBtn.className = 'bt-btn'; printBtn.innerHTML = '<i class="bi bi-printer"></i> Cetak';
        var hint = document.createElement('span');
        hint.className = 'bt-hint';
        hint.innerHTML = 'Klik ganda baris untuk <kbd>detail</kbd>';

        [search, count, densBtn, colWrap, csvBtn, printBtn, hint].forEach(function (n) { bar.appendChild(n); });
        wrap.parentNode.insertBefore(bar, wrap);

        if (store('hotelku_density') === 'compact') { table.classList.add('bt-compact'); densBtn.classList.add('on'); }
        densBtn.addEventListener('click', function () {
            var on = table.classList.toggle('bt-compact');
            densBtn.classList.toggle('on', on);
            store('hotelku_density', on ? 'compact' : 'normal');
        });

        var noMatch = document.createElement('tr');
        noMatch.className = 'bt-nomatch';
        noMatch.style.display = 'none';
        noMatch.innerHTML = '<td colspan="' + headers.length + '">Tidak ada baris yang cocok dengan penyaringan.</td>';
        tbody.appendChild(noMatch);

        function updateCount(v, t) { count.textContent = v === t ? t + ' baris' : v + ' dari ' + t + ' baris'; }
        updateCount(dataRows.length, dataRows.length);

        input.addEventListener('input', function () {
            var q = input.value.trim().toLowerCase(), list = rows(), shown = 0;
            list.forEach(function (tr) {
                var ok = q === '' || tr.textContent.toLowerCase().indexOf(q) !== -1;
                tr.style.display = ok ? '' : 'none';
                if (ok) shown++;
            });
            noMatch.style.display = shown === 0 ? '' : 'none';
            updateCount(shown, list.length);
        });

        csvBtn.addEventListener('click', function () {
            var use = [];
            headers.forEach(function (th, i) {
                var hidden = rows()[0] && rows()[0].children[i] && rows()[0].children[i].style.display === 'none';
                if (!isAction(th) && !hidden) use.push(i);
            });
            var lines = [use.map(function (i) { return csvEscape(headers[i].textContent.trim()); }).join(',')], n = 0;
            rows().forEach(function (tr) {
                if (tr.style.display === 'none') return;
                lines.push(use.map(function (i) { return csvEscape(cellText(tr.children[i])); }).join(','));
                n++;
            });
            var blob = new Blob(['\ufeff' + lines.join('\r\n')], { type: 'text/csv;charset=utf-8;' });
            var a = document.createElement('a');
            a.href = URL.createObjectURL(blob);
            a.download = 'hotelku-' + (page.replace('.php', '') || 'data') + '-' + (index + 1) + '.csv';
            document.body.appendChild(a); a.click();
            setTimeout(function () { URL.revokeObjectURL(a.href); a.remove(); }, 500);
            toast('Berhasil mengekspor ' + n + ' baris ke CSV', 'bi-filetype-csv');
        });
        printBtn.addEventListener('click', function () { window.print(); });
    }
    function initTables() { $$('.content-card .table').forEach(enhanceTable); }

    /* ---------------------------- Alert sukses -------------------------- */
    function initAlerts() {
        $$('.alert.alert-success').forEach(function (al) {
            setTimeout(function () {
                al.style.transition = 'opacity .5s ease, transform .5s ease';
                al.style.opacity = '0'; al.style.transform = 'translateY(-8px)';
                setTimeout(function () { al.style.display = 'none'; }, 520);
            }, 7000);
        });
    }

    /* ------------------------ Foto profil admin ------------------------- */
    function initFotoProfil() {
        $$('.topbar .admin-avatar').forEach(function (box) {
            if (box.querySelector('img')) return;
            var img = new Image();
            img.alt = '';
            img.style.cssText = 'width:100%;height:100%;object-fit:cover;border-radius:inherit;display:block';
            img.onload = function () { box.textContent = ''; box.style.overflow = 'hidden'; box.appendChild(img); };
            img.src = '../foto_profil.php';
        });
    }

    /* -------------- Tombol atas, progress scroll, ripple, dll ----------- */
    function initScrollUI() {
        var bar = document.createElement('div');
        bar.className = 'bt-progress';
        document.body.appendChild(bar);
        var b = document.createElement('button');
        b.type = 'button'; b.className = 'bt-top'; b.setAttribute('aria-label', 'Kembali ke atas');
        b.innerHTML = '<i class="bi bi-chevron-up"></i>';
        document.body.appendChild(b);
        b.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' }); });
        var onScroll = function () {
            var h = document.documentElement, max = h.scrollHeight - h.clientHeight;
            bar.style.width = (max > 0 ? Math.min(100, window.scrollY / max * 100) : 0) + '%';
            b.classList.toggle('show', window.scrollY > 420);
        };
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    }

    function initRipple() {
        document.addEventListener('click', function (e) {
            var btn = e.target.closest('.btn-yellow, .btn-primary, .bt-btn');
            if (!btn || reduceMotion) return;
            var r = btn.getBoundingClientRect(), size = Math.max(r.width, r.height);
            var s = document.createElement('span');
            s.className = 'bt-ripple';
            s.style.width = s.style.height = size + 'px';
            s.style.left = (e.clientX - r.left - size / 2) + 'px';
            s.style.top = (e.clientY - r.top - size / 2) + 'px';
            if (getComputedStyle(btn).position === 'static') btn.style.position = 'relative';
            btn.style.overflow = 'hidden';
            btn.appendChild(s);
            setTimeout(function () { if (s.parentNode) s.parentNode.removeChild(s); }, 700);
        });
    }

    function initCountUp() {
        if (reduceMotion) return;
        $$('.stat-number').forEach(function (el) {
            var raw = el.textContent.trim();
            var m = raw.match(/^(Rp\s*)?(\d{1,3}(?:\.\d{3})*|\d+)$/);
            if (!m) return;
            var prefix = m[1] || '', target = parseInt(m[2].replace(/\./g, ''), 10);
            if (!isFinite(target) || target <= 0) return;
            var start = null, dur = 1000;
            function step(ts) {
                if (start === null) start = ts;
                var p = Math.min((ts - start) / dur, 1), eased = 1 - Math.pow(1 - p, 3);
                el.textContent = prefix + Math.round(target * eased).toLocaleString('id-ID');
                if (p < 1) requestAnimationFrame(step); else el.textContent = raw;
            }
            requestAnimationFrame(step);
        });
    }

    function initReveal() {
        if (reduceMotion || !('IntersectionObserver' in window)) return;
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (en) { if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); } });
        }, { threshold: .08 });
        $$('.stat-card').forEach(function (el, i) {
            el.classList.add('bt-reveal');
            el.style.transitionDelay = (i % 4) * 90 + 'ms';
            io.observe(el);
        });
    }

    /* ----------------------- Command palette (Ctrl+K) ------------------- */
    var pal, palInput, palList, palItems = [], palSel = 0;

    var PAGES = [
        ['dashboard.php', 'Dashboard', 'bi-grid-1x2-fill', 'g d'],
        ['kamar.php', 'Data Kamar', 'bi-door-closed-fill', 'g k'],
        ['tipe_kamar.php', 'Tipe Kamar', 'bi-grid-fill', 'g t'],
        ['pelanggan.php', 'Pelanggan', 'bi-people-fill', 'g p'],
        ['reservasi.php', 'Reservasi', 'bi-calendar-check-fill', 'g r'],
        ['pembayaran.php', 'Pembayaran', 'bi-credit-card-fill', 'g b'],
        ['layanan.php', 'Layanan Hotel', 'bi-bell', 'g l'],
        ['karyawan.php', 'Data Karyawan', 'bi-person-badge-fill', 'g w'],
        ['laporan.php', 'Laporan', 'bi-bar-chart-fill', 'g a'],
        ['pengaturan.php', 'Pengaturan', 'bi-gear-fill', 'g s']
    ];

    function buildItems(q) {
        var items = [];
        PAGES.forEach(function (p) {
            items.push({ g: 'Halaman', icon: p[2], label: p[1], hint: p[3], key: p[1] + ' ' + p[0], run: function () { location.href = p[0]; } });
        });
        items.push({ g: 'Aksi', icon: 'bi-circle-half', label: 'Ganti tema terang / gelap', hint: '', key: 'tema gelap terang dark mode', run: toggleTheme });
        items.push({ g: 'Aksi', icon: 'bi-layout-sidebar-inset', label: 'Ciutkan / perluas menu samping', hint: '', key: 'sidebar menu ciutkan', run: toggleSidebar });
        items.push({ g: 'Aksi', icon: 'bi-bell-fill', label: 'Buka notifikasi', hint: '', key: 'notifikasi lonceng', run: function () { closeMenus(); openNotif(); } });
        items.push({ g: 'Aksi', icon: 'bi-printer', label: 'Cetak halaman ini', hint: '', key: 'cetak print', run: function () { window.print(); } });
        items.push({ g: 'Aksi', icon: 'bi-keyboard', label: 'Daftar pintasan keyboard', hint: '?', key: 'pintasan keyboard shortcut bantuan', run: openSheet });
        var form = $('[id^="form-"]');
        if (form) items.push({ g: 'Aksi', icon: 'bi-plus-circle', label: 'Ke formulir tambah data', hint: '', key: 'tambah baru form', run: function () { form.scrollIntoView({ behavior: 'smooth', block: 'start' }); var f = $('input, select, textarea', form); if (f) setTimeout(function () { f.focus(); }, 400); } });
        items.push({ g: 'Aksi', icon: 'bi-box-arrow-right', label: 'Keluar dari akun', hint: '', key: 'keluar logout', run: function () { if (window.HKModal) { HKModal.confirm({ type: 'warning', title: 'Keluar dari akun?', message: 'Sesi admin Anda akan diakhiri. Anda perlu masuk kembali untuk melanjutkan.', confirmText: 'Ya, Keluar' }).then(function (ok) { if (ok) location.href = '../auth/logout.php'; }); } } });

        var filt = $('.bt-search input');
        if (q && filt) items.unshift({ g: 'Halaman ini', icon: 'bi-funnel-fill', label: 'Saring tabel: \u201C' + q + '\u201D', hint: '', key: q, always: true, run: function () { filt.value = q; filt.dispatchEvent(new Event('input')); filt.scrollIntoView({ behavior: 'smooth', block: 'center' }); } });

        if (!q) return items;
        var terms = q.toLowerCase().split(/\s+/);
        return items.filter(function (it) {
            if (it.always) return true;
            var k = it.key.toLowerCase();
            return terms.every(function (t) { return k.indexOf(t) !== -1; });
        });
    }

    function renderPalette() {
        palItems = buildItems(palInput.value.trim());
        if (palSel >= palItems.length) palSel = 0;
        if (!palItems.length) { palList.innerHTML = '<div class="bt-pal-empty">Tidak ada hasil. Coba kata lain.</div>'; return; }
        var html = '', lastG = '';
        palItems.forEach(function (it, i) {
            if (it.g !== lastG) { html += '<div class="bt-pal-group">' + esc(it.g) + '</div>'; lastG = it.g; }
            html += '<div class="bt-pal-item' + (i === palSel ? ' sel' : '') + '" data-i="' + i + '"><i class="bi ' + it.icon + '"></i><span>' + esc(it.label) + '</span>' + (it.hint ? '<small>' + esc(it.hint) + '</small>' : '') + '</div>';
        });
        palList.innerHTML = html;
        var sel = $('.sel', palList); if (sel && sel.scrollIntoView) sel.scrollIntoView({ block: 'nearest' });
    }
    function closePalette() { if (pal) { pal.classList.remove('open'); if (palInput) palInput.blur(); } }
    function runSel() { var it = palItems[palSel]; if (!it) return; closePalette(); it.run(); }
    function openPalette() {
        if (!pal) {
            pal = document.createElement('div');
            pal.className = 'bt-overlay';
            pal.innerHTML = '<div class="bt-palette" role="dialog" aria-label="Pencarian cepat"><div class="bt-pal-input"><i class="bi bi-search"></i><input type="text" placeholder="Cari halaman atau aksi..." autocomplete="off" spellcheck="false"><span class="bt-k bt-kbd">Esc</span></div><div class="bt-pal-list"></div>' +
                '<div class="bt-pal-foot"><span><kbd class="bt-k">\u2191</kbd> <kbd class="bt-k">\u2193</kbd> pilih</span><span><kbd class="bt-k">Enter</kbd> buka</span><span><kbd class="bt-k">Esc</kbd> tutup</span></div></div>';
            document.body.appendChild(pal);
            palInput = $('input', pal); palList = $('.bt-pal-list', pal);
            pal.addEventListener('mousedown', function (e) { if (e.target === pal) closePalette(); });
            palInput.addEventListener('input', function () { palSel = 0; renderPalette(); });
            palInput.addEventListener('keydown', function (e) {
                if (e.key === 'ArrowDown') { e.preventDefault(); palSel = (palSel + 1) % Math.max(palItems.length, 1); renderPalette(); }
                else if (e.key === 'ArrowUp') { e.preventDefault(); palSel = (palSel - 1 + palItems.length) % Math.max(palItems.length, 1); renderPalette(); }
                else if (e.key === 'Enter') { e.preventDefault(); runSel(); }
            });
            palList.addEventListener('click', function (e) { var el = e.target.closest('.bt-pal-item'); if (el) { palSel = +el.getAttribute('data-i'); runSel(); } });
            palList.addEventListener('mousemove', function (e) {
                var el = e.target.closest('.bt-pal-item');
                if (el && +el.getAttribute('data-i') !== palSel) { palSel = +el.getAttribute('data-i'); $$('.bt-pal-item', palList).forEach(function (n) { n.classList.toggle('sel', n === el); }); }
            });
        }
        palInput.value = ''; palSel = 0; pal.classList.add('open'); renderPalette();
        setTimeout(function () { palInput.focus(); }, 30);
    }

    /* ------------------------ Lembar pintasan --------------------------- */
    var sheet;
    function openSheet() {
        if (!sheet) {
            sheet = document.createElement('div');
            sheet.className = 'bt-overlay';
            var rows = [['Pencarian cepat', 'Ctrl / \u2318 + K'], ['Fokus ke kolom cari', '/'], ['Ganti tema terang / gelap', 'T'], ['Ciutkan menu samping', '['],
                ['Buka notifikasi', 'N'], ['Pergi ke halaman', 'G lalu D K T P R B L W A S'], ['Detail baris tabel', 'Klik ganda baris'], ['Tutup panel apa pun', 'Esc'], ['Bantuan ini', '?']];
            sheet.innerHTML = '<div class="bt-sheet" role="dialog" aria-label="Pintasan keyboard"><h3>Pintasan Keyboard</h3><p>Bekerja lebih cepat tanpa menyentuh mouse.</p>' +
                rows.map(function (r) { return '<div class="row-k"><span>' + esc(r[0]) + '</span><kbd class="bt-k">' + esc(r[1]) + '</kbd></div>'; }).join('') + '</div>';
            document.body.appendChild(sheet);
            sheet.addEventListener('mousedown', function (e) { if (e.target === sheet) sheet.classList.remove('open'); });
        }
        sheet.classList.add('open');
    }

    var gPending = false, gTimer;
    function initShortcuts() {
        document.addEventListener('keydown', function (e) {
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') { e.preventDefault(); closeMenus(); (pal && pal.classList.contains('open')) ? closePalette() : openPalette(); return; }
            if (e.key === 'Escape') { closePalette(); if (sheet) sheet.classList.remove('open'); closeDrawer(); closeMenus(); return; }
            if (e.ctrlKey || e.metaKey || e.altKey || isTyping()) return;
            if (pal && pal.classList.contains('open')) return;
            var k = e.key;
            if (gPending) {
                gPending = false; clearTimeout(gTimer);
                var map = { d: 0, k: 1, t: 2, p: 3, r: 4, b: 5, l: 6, w: 7, a: 8, s: 9 }, i = map[k.toLowerCase()];
                if (i !== undefined) { e.preventDefault(); location.href = PAGES[i][0]; }
                return;
            }
            if (k === '/') { var t = $('input[name="cari"], input[name="q"]') || $('.bt-search input'); if (t) { e.preventDefault(); t.focus(); t.select(); } }
            else if (k === '?') { e.preventDefault(); openSheet(); }
            else if (k.toLowerCase() === 't') toggleTheme();
            else if (k === '[') toggleSidebar();
            else if (k.toLowerCase() === 'n') { closeMenus(); openNotif(); }
            else if (k.toLowerCase() === 'g') { gPending = true; gTimer = setTimeout(function () { gPending = false; }, 1200); }
        });
    }

    /* ----------------------- Analitik dashboard ------------------------- */
    function loadChartLib(cb) {
        if (window.Chart) return cb();
        var s = document.createElement('script');
        s.src = 'https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js';
        s.onload = cb;
        s.onerror = function () { var b = $('#btAnalytics'); if (b) b.style.display = 'none'; };
        document.head.appendChild(s);
    }

    function initAnalytics() {
        if (page !== 'dashboard.php') return;
        var main = $('main.main-content') || $('.main-content');
        var firstCard = $('.content-card', main);
        if (!main || !firstCard) return;
        var anchor = firstCard;
        while (anchor.parentNode && anchor.parentNode !== main) anchor = anchor.parentNode;

        var box = document.createElement('section');
        box.id = 'btAnalytics';
        box.className = 'bt-analytics';
        box.innerHTML =
            '<div class="content-card"><h5 class="content-title">Tren 6 Bulan Terakhir</h5><p class="content-description">Jumlah reservasi dan pendapatan terverifikasi.</p><div class="bt-chart-box"><div class="bt-skel"></div></div></div>' +
            '<div class="content-card"><h5 class="content-title">Status Kamar</h5><p class="content-description">Komposisi kamar saat ini.</p><div class="bt-chart-box" style="height:190px"><div class="bt-skel"></div></div><div class="bt-legend" data-legend="kamar"></div></div>' +
            '<div class="content-card"><h5 class="content-title">Status Reservasi</h5><p class="content-description">Seluruh reservasi tercatat.</p><div class="bt-chart-box" style="height:190px"><div class="bt-skel"></div></div><div class="bt-legend" data-legend="reservasi"></div></div>';
        main.insertBefore(box, anchor);

        var boxes = $$('.bt-chart-box', box);
        var charts = [], data = null;

        function colors() {
            var dark = currentTheme() === 'dark';
            return { text: dark ? '#CDBF98' : '#6A5C3A', grid: dark ? 'rgba(255,235,170,.08)' : 'rgba(138,100,9,.10)', bar: dark ? '#D9B04A' : '#C79A1E', line: dark ? '#F1DFA6' : '#6B4D07' };
        }
        var kamarCol = { tersedia: '#C79A1E', terisi: '#6B4D07', perbaikan: '#C9B88A' };
        var resCol = { 'menunggu pembayaran': '#E2B94C', dikonfirmasi: '#23865B', selesai: '#5B7BD0', ditolak: '#C84E4E' };
        var fallback = ['#C79A1E', '#8A6409', '#E6CF8B', '#A9845A', '#D8B65A'];
        function colFor(map, label, i) { return map[String(label).toLowerCase()] || fallback[i % fallback.length]; }
        var rp = function (n) { return 'Rp ' + Math.round(n).toLocaleString('id-ID'); };

        function draw() {
            if (!data || !window.Chart) return;
            charts.forEach(function (c) { c.destroy(); }); charts = [];
            var c = colors();
            Chart.defaults.font.family = "'Inter', system-ui, sans-serif";
            Chart.defaults.color = c.text;

            boxes[0].innerHTML = '<canvas></canvas>';
            if (data.tren && data.tren.length) {
                charts.push(new Chart($('canvas', boxes[0]), {
                    data: {
                        labels: data.tren.map(function (t) { return t.bulan; }),
                        datasets: [
                            { type: 'bar', label: 'Reservasi', data: data.tren.map(function (t) { return t.reservasi; }), backgroundColor: c.bar, borderRadius: 8, maxBarThickness: 34, yAxisID: 'y' },
                            { type: 'line', label: 'Pendapatan', data: data.tren.map(function (t) { return t.pendapatan; }), borderColor: c.line, backgroundColor: c.line, tension: .4, pointRadius: 4, pointHoverRadius: 6, borderWidth: 2.5, yAxisID: 'y1' }
                        ]
                    },
                    options: {
                        responsive: true, maintainAspectRatio: false, interaction: { mode: 'index', intersect: false },
                        plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8 } },
                            tooltip: { callbacks: { label: function (ctx) { return ctx.dataset.label + ': ' + (ctx.dataset.yAxisID === 'y1' ? rp(ctx.parsed.y) : ctx.parsed.y); } } } },
                        scales: {
                            x: { grid: { display: false } },
                            y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: c.grid } },
                            y1: { beginAtZero: true, position: 'right', grid: { display: false }, ticks: { callback: function (v) { return v >= 1e6 ? (v / 1e6) + ' jt' : v; } } }
                        }
                    }
                }));
            } else { boxes[0].innerHTML = '<div class="bt-notif-empty">Belum ada data untuk ditampilkan.</div>'; }

            [['kamar', 1, kamarCol], ['reservasi', 2, resCol]].forEach(function (cfg) {
                var arr = data[cfg[0]] || [], el = boxes[cfg[1]], lg = $('[data-legend="' + cfg[0] + '"]', box);
                if (!arr.length) { el.innerHTML = '<div class="bt-notif-empty">Belum ada data.</div>'; lg.innerHTML = ''; return; }
                el.innerHTML = '<canvas></canvas>';
                var cols = arr.map(function (a, i) { return colFor(cfg[2], a.label, i); });
                charts.push(new Chart($('canvas', el), {
                    type: 'doughnut',
                    data: { labels: arr.map(function (a) { return a.label; }), datasets: [{ data: arr.map(function (a) { return a.jumlah; }), backgroundColor: cols, borderWidth: 3, borderColor: currentTheme() === 'dark' ? '#211B0F' : '#FFFEFA', hoverOffset: 8 }] },
                    options: { responsive: true, maintainAspectRatio: false, cutout: '68%', plugins: { legend: { display: false } } }
                }));
                lg.innerHTML = arr.map(function (a, i) { return '<span><i style="background:' + cols[i] + '"></i>' + esc(a.label) + ' (' + a.jumlah + ')</span>'; }).join('');
            });
        }

        fetch('stats.php', { credentials: 'same-origin', cache: 'no-store' })
            .then(function (r) { if (!r.ok) throw new Error('x'); return r.json(); })
            .then(function (d) { data = d; loadChartLib(draw); })
            .catch(function () { box.style.display = 'none'; });
        document.addEventListener('bt-theme', draw);
    }

    function boot() {
        setTheme(currentTheme(), true);
        initEyebrow();
        initClock();
        initSidebar();
        initTopbarMenus();
        initTables();
        initFotoProfil();
        initAlerts();
        initScrollUI();
        initRipple();
        initCountUp();
        initReveal();
        initShortcuts();
        initAnalytics();
    }

    window.BatikUI = { toast: toast, openPalette: openPalette, toggleTheme: toggleTheme };
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', boot); else boot();
})();
