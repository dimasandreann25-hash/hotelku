/* Pembungkus tabel otomatis agar selalu bisa digulir horizontal di komponennya sendiri. */
(function () {
    'use strict';
    function scrolls(el) {
        var o = getComputedStyle(el).overflowX;
        return o === 'auto' || o === 'scroll';
    }
    function wrap(table) {
        if (table.closest('.hk-tw') || table.hasAttribute('data-no-wrap')) { return; }
        var p = table.parentElement, depth = 0;
        while (p && p !== document.body && depth < 4) {
            if (scrolls(p)) { return; }
            p = p.parentElement; depth++;
        }
        var w = document.createElement('div');
        w.className = 'hk-tw';
        w.setAttribute('tabindex', '0');
        w.setAttribute('role', 'region');
        w.setAttribute('aria-label', 'Tabel data, geser untuk melihat kolom lain');
        table.parentNode.insertBefore(w, table);
        w.appendChild(table);
    }
    function run(root) { (root || document).querySelectorAll('table').forEach(wrap); }
    if (document.readyState === 'loading') { document.addEventListener('DOMContentLoaded', function () { run(); }); }
    else { run(); }
    if ('MutationObserver' in window) {
        var t;
        new MutationObserver(function () { clearTimeout(t); t = setTimeout(run, 120); })
            .observe(document.documentElement, { childList: true, subtree: true });
    }
})();
