import urllib.parse, html, json, sys
from playwright.sync_api import sync_playwright
ROOT='/home/claude/s2/hotel_reservasi'
e=lambda v: html.escape(str(v),quote=True)   # setara htmlspecialchars(ENT_QUOTES)
nama='Suite "Bali" & <Spa>'
detail=[['Kapasitas','4 tamu'],['Harga / malam','Rp1.300.000'],['Kamar terkait',0],['Reservasi terkait',2],['Favorit pelanggan',3]]
page=f'''<!doctype html><html><head><meta charset=utf-8><link rel=stylesheet href="/css/hotelku-modal.css"></head><body>
<div id="hk-flash" hidden data-type="success" data-title="Tipe kamar dihapus" data-message="{e('Tipe kamar “'+nama+'” berhasil dihapus. 3 daftar favorit pelanggan yang terkait ikut dihapus.')}"></div>
<form method="POST" action="/admin/tipe_kamar.php" data-hk-delete data-hk-entity="Tipe kamar" data-hk-name="{e(nama)}" data-hk-details="{e(json.dumps(detail,ensure_ascii=False))}" data-hk-impact="{e('Tipe ini masih dipakai oleh kamar atau riwayat reservasi, sehingga sistem akan menolak penghapusan.')}">
<input type="hidden" name="_csrf" value="{e('a'*64)}"><input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id_tipe_kamar" value="9">
<button id="b" type="submit">Hapus</button></form>
<script src="/js/hotelku-modal.js"></script></body></html>'''
posts=[]; res=[]
def ok(n,c,x=''): res.append(c); print(('PASS ' if c else 'FAIL ')+n+('' if c else ' '+str(x)))
with sync_playwright() as pw:
    b=pw.chromium.launch(); c=b.new_context(viewport={'width':900,'height':800})
    def h(r):
        q=r.request; p=urllib.parse.urlparse(q.url).path
        if q.method=='POST': posts.append((p,urllib.parse.parse_qs(q.post_data or ''))); return r.fulfill(body='<body>OK</body>',content_type='text/html')
        if p=='/t.html': return r.fulfill(body=page,content_type='text/html')
        ct='text/css' if p.endswith('.css') else 'application/javascript'; return r.fulfill(path=ROOT+p,content_type=ct)
    c.route('http://hk.test/**',h); pg=c.new_page(); errs=[]; pg.on('pageerror',lambda x:errs.append(str(x)))
    pg.goto('http://hk.test/t.html'); pg.wait_for_selector('.hk-dialog')
    ok('Flash: judul dari server', pg.inner_text('.hk-title')=='Tipe kamar dihapus')
    ok('Flash: pesan dengan “ ” & karakter khusus tampil apa adanya', 'Suite "Bali" & <Spa>' in pg.inner_text('.hk-msg') and '\\u201c' not in pg.inner_text('.hk-msg'), pg.inner_text('.hk-msg'))
    pg.click('.hk-btn'); pg.wait_for_selector('.hk-dialog',state='detached')
    pg.click('#b'); pg.wait_for_selector('.hk-dialog')
    ok('Hapus langkah 1: nama berkarakter khusus utuh', 'Suite "Bali" & <Spa>' in pg.inner_text('.hk-details'), pg.inner_text('.hk-details'))
    ok('Hapus langkah 1: 5 baris rincian (angka 0 ikut tampil)', pg.locator('.hk-details .hk-row').count()==6 and 'Kamar terkait\n0' in pg.inner_text('.hk-details').replace('\t','\n'), pg.inner_text('.hk-details'))
    ok('Hapus: dampak dari server tampil', 'menolak penghapusan' in pg.inner_text('.hk-note'))
    ok('Tidak ada elemen hasil injeksi', pg.locator('.hk-dialog spa').count()==0)
    pg.click('.hk-btn-primary'); pg.wait_for_function("document.querySelector('.hk-title').textContent.indexOf('terakhir')>-1"); pg.wait_for_timeout(1000); pg.click('.hk-btn-danger')
    pg.wait_for_function("document.body.innerText.indexOf('OK')>-1",timeout=5000); pg.wait_for_timeout(200)
    d=posts[0][1] if posts else {}
    ok('POST ke tipe_kamar.php: aksi, id, csrf, konfirmasi_hapus=2', len(posts)==1 and d.get('aksi')==['hapus'] and d.get('id_tipe_kamar')==['9'] and d.get('_csrf')==['a'*64] and d.get('konfirmasi_hapus')==['2'], d)
    ok('Tidak ada galat JS', not errs, errs)
    b.close()
print('HASIL', sum(res),'lulus',len(res)-sum(res),'gagal'); sys.exit(0 if all(res) else 1)
