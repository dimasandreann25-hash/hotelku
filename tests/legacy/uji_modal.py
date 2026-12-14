import sys, json, urllib.parse
from playwright.sync_api import sync_playwright
ROOT='/home/claude/s2/hotel_reservasi'
OUT='/home/claude/s2/test'
posts=[]; results=[]
def ok(name,cond,extra=''):
    results.append((name,bool(cond))); print(('PASS ' if cond else 'FAIL ')+name+(' '+str(extra) if extra and not cond else ''))

TEST_HTML='''<!doctype html><html><head><meta charset=utf-8><link rel=stylesheet href="/css/hotelku-modal.css"></head><body>
<a id=lo href="/keluar" data-hk-confirm data-hk-type="warning" data-hk-title="Keluar dari akun?" data-hk-message="Sesi Anda akan diakhiri." data-hk-confirm-text="Ya, Keluar">Keluar</a>
<form id=del method=POST action="/hapus" data-hk-delete data-hk-entity="Tipe kamar" data-hk-name='Deluxe <b>"x"</b>' data-hk-details='[["Kapasitas","2 tamu"],["Kamar terkait","3"]]' data-hk-impact="Ditolak bila masih dipakai.">
  <input type=hidden name=aksi value=hapus><input type=hidden name=_csrf value=TOKEN123><input type=hidden name=id_tipe_kamar value=7>
  <button id=delbtn type=submit>Hapus</button></form>
<form id=sv method=POST action="/simpan" data-hk-loading data-hk-loading-text="Menyimpan…">
  <label for=n>Nama Tipe</label><input id=n name=nama required><button id=svbtn type=submit name=aksi value=tambah>Simpan</button></form>
<script src="/js/hotelku-modal.js"></script></body></html>'''
FLASH_HTML='''<!doctype html><html><head><meta charset=utf-8><link rel=stylesheet href="/css/hotelku-modal.css"></head><body>
<div id="hk-flash" data-type="success" data-title="Tipe kamar dihapus" data-message="Tipe kamar &quot;X&quot; berhasil dihapus." hidden></div>
<script src="/js/hotelku-modal.js"></script></body></html>'''

def serve(ctx):
    def h(route):
        req=route.request; u=urllib.parse.urlparse(req.url); p=u.path
        if req.method=='POST':
            posts.append((p, urllib.parse.parse_qs(req.post_data or ''))); return route.fulfill(status=200,body='<html><body>OK '+p+'</body></html>',content_type='text/html')
        if p=='/t.html': return route.fulfill(body=TEST_HTML,content_type='text/html')
        if p=='/flash.html': return route.fulfill(body=FLASH_HTML,content_type='text/html')
        if p=='/demo.html': return route.fulfill(path=ROOT+'/contoh_modal.html',content_type='text/html')
        if p=='/keluar': return route.fulfill(body='<html><body>KELUAR</body></html>',content_type='text/html')
        try:
            ct='text/css' if p.endswith('.css') else 'application/javascript' if p.endswith('.js') else 'text/html'
            return route.fulfill(path=ROOT+p,content_type=ct)
        except Exception: return route.fulfill(status=404,body='')
    ctx.route('http://hk.test/**',h)

with sync_playwright() as pw:
    b=pw.chromium.launch(); ctx=b.new_context(viewport={'width':1100,'height':760}); serve(ctx)
    pg=ctx.new_page(); errs=[]; pg.on('pageerror',lambda e:errs.append(str(e))); pg.on('console',lambda m: errs.append(m.text) if m.type=='error' and 'net::' not in m.text else None)
    dialogs=[]; pg.on('dialog',lambda dlg:(dialogs.append(dlg.message),dlg.dismiss()))
    pg.goto('http://hk.test/t.html')
    ok('HKModal terdefinisi', pg.evaluate('typeof HKModal')=='object')

    # --- 1. Hapus dua langkah lewat form data-hk-delete
    pg.click('#delbtn'); pg.wait_for_selector('.hk-dialog')
    t1=pg.inner_text('.hk-title'); ok('Langkah 1: judul "Hapus tipe kamar?"', 'Hapus tipe kamar' in t1, t1)
    ok('Langkah 1: tampil nama (teks mentah, bukan HTML)', 'Deluxe <b>"x"</b>' in pg.inner_text('.hk-details'))
    ok('Langkah 1: tampil detail & dampak', '2 tamu' in pg.inner_text('.hk-details') and 'Ditolak bila masih dipakai' in pg.inner_text('.hk-note'))
    ok('Langkah 1: tidak ada elemen <b> hasil injeksi', pg.locator('.hk-dialog b').count()==0)
    ok('Belum ada POST di langkah 1', len(posts)==0)
    pg.screenshot(path=OUT+'/s1_langkah1.png')
    pg.click('.hk-btn-ghost'); pg.wait_for_selector('.hk-dialog',state='detached'); ok('Batal di langkah 1: tidak ada POST', len(posts)==0)
    # Lanjutkan -> langkah 2 -> Kembali -> langkah 1 lagi
    pg.click('#delbtn'); pg.wait_for_selector('.hk-dialog'); pg.click('.hk-btn-primary')
    pg.wait_for_function("document.querySelector('.hk-title') && document.querySelector('.hk-title').textContent.indexOf('terakhir')>-1")
    ok('Langkah 2 muncul (konfirmasi terakhir)', 'terakhir' in pg.inner_text('.hk-title'))
    ok('Langkah 2: identitas data sama', 'Deluxe' in pg.inner_text('.hk-details') and '2 tamu' in pg.inner_text('.hk-details'))
    ok('Langkah 2: tombol hapus nonaktif sesaat', pg.locator('.hk-btn-danger').is_disabled())
    pg.screenshot(path=OUT+'/s2_langkah2.png')
    pg.click('.hk-btn-ghost')  # Kembali
    pg.wait_for_function("document.querySelector('.hk-title') && document.querySelector('.hk-title').textContent.indexOf('Hapus')==0")
    ok('Tombol Kembali -> kembali ke langkah 1, belum ada POST', len(posts)==0)
    pg.click('.hk-btn-primary')
    pg.wait_for_function("document.querySelector('.hk-title') && document.querySelector('.hk-title').textContent.indexOf('terakhir')>-1")
    pg.wait_for_timeout(1000)
    ok('Langkah 2: tombol aktif setelah jeda', not pg.locator('.hk-btn-danger').is_disabled())
    pg.dblclick('.hk-btn-danger')   # klik ganda
    pg.wait_for_function("document.body.innerText.indexOf('OK /hapus')>-1", timeout=5000)
    pg.wait_for_timeout(300)
    ok('Klik ganda -> tepat 1 POST', len(posts)==1, len(posts))
    if posts:
        path,data=posts[0]
        ok('POST ke /hapus dengan konfirmasi_hapus=2', path=='/hapus' and data.get('konfirmasi_hapus')==['2'], data)
        ok('POST membawa _csrf, aksi, id', data.get('_csrf')==['TOKEN123'] and data.get('aksi')==['hapus'] and data.get('id_tipe_kamar')==['7'], data)

    # --- 2. Link konfirmasi (logout)
    pg.goto('http://hk.test/t.html'); pg.click('#lo'); pg.wait_for_selector('.hk-dialog')
    ok('Link logout: modal warning, tidak langsung pindah', 'Keluar dari akun' in pg.inner_text('.hk-title') and pg.url.endswith('/t.html'))
    pg.keyboard.press('Escape'); pg.wait_for_selector('.hk-dialog',state='detached')
    ok('Esc membatalkan, tetap di halaman', pg.url.endswith('/t.html'))
    pg.click('#lo'); pg.wait_for_selector('.hk-dialog'); pg.click('.hk-btn-primary')
    pg.wait_for_function("document.body.innerText.indexOf('KELUAR')>-1", timeout=5000); ok('Konfirmasi logout -> pindah ke /keluar', True)

    # --- 3. Form loading + validasi
    n0=len(posts)
    pg.goto('http://hk.test/t.html'); pg.click('#svbtn'); pg.wait_for_selector('.hk-dialog')
    ok('Form kosong -> modal "Data belum lengkap", tidak dikirim', 'belum lengkap' in pg.inner_text('.hk-title') and 'Nama Tipe' in pg.inner_text('.hk-msg') and len(posts)==n0, pg.inner_text('.hk-msg'))
    pg.click('.hk-btn-primary'); pg.wait_for_selector('.hk-dialog',state='detached')
    pg.fill('#n','Superior'); pg.click('#svbtn')
    pg.wait_for_function("document.body.innerText.indexOf('OK /simpan')>-1", timeout=5000); pg.wait_for_timeout(200)
    last=posts[-1] if len(posts)>n0 else None
    ok('Form valid -> terkirim, tombol submit (aksi=tambah) ikut terkirim', last and last[1].get('nama')==['Superior'] and last[1].get('aksi')==['tambah'], last)

    # --- 4. Flash dari server
    pg.goto('http://hk.test/flash.html'); pg.wait_for_selector('.hk-dialog')
    ok('Flash success muncul otomatis', 'dihapus' in pg.inner_text('.hk-title') and 'berhasil dihapus' in pg.inner_text('.hk-msg'))
    ok('Elemen #hk-flash dibersihkan', pg.locator('#hk-flash').count()==0)
    pg.screenshot(path=OUT+'/s3_flash_success.png')

    # --- 5. Demo: semua jenis + form modal + loading
    pg.goto('http://hk.test/demo.html')
    for t,exp in [('success','Perubahan tersimpan'),('error','tidak dapat disimpan'),('warning','Perhatian'),('info','Informasi hotel'),('confirm','Setujui pembayaran')]:
        pg.click(f'button[data-t={t}]'); pg.wait_for_selector('.hk-dialog'); ok(f'Demo {t}: judul benar', exp in pg.inner_text('.hk-title'))
        pg.screenshot(path=OUT+f'/d_{t}.png')
        pg.keyboard.press('Escape'); pg.wait_for_selector('.hk-dialog',state='detached')
    pg.click('button[data-t=confirm]'); pg.wait_for_selector('.hk-dialog'); pg.click('.hk-btn-primary'); pg.wait_for_function("document.getElementById('log').textContent.indexOf('DISETUJUI')>-1")
    ok('Konfirmasi ya -> hasil true', True)
    pg.click('button[data-t=form]'); pg.wait_for_selector('.hk-dialog')
    pg.screenshot(path=OUT+'/d_form.png')
    pg.click('.hk-btn-primary'); pg.wait_for_timeout(150)
    ok('Form modal kosong: tetap terbuka + error inline', pg.locator('.hk-dialog').count()==1 and pg.locator('.hk-field.hk-invalid').count()>=1, pg.locator('.hk-field.hk-invalid').count())
    pg.fill('input[name=harga]','650000'); pg.click('.hk-btn-primary'); pg.wait_for_selector('.hk-dialog',state='detached')
    ok('Form modal valid -> hasil objek', '650000' in pg.inner_text('#log'), pg.inner_text('#log'))
    pg.click('button[data-t=loading]'); pg.wait_for_selector('.hk-loading'); pg.screenshot(path=OUT+'/d_loading.png')
    pg.keyboard.press('Escape'); pg.wait_for_timeout(250)
    ok('Loading tidak bisa ditutup dengan Esc', pg.locator('.hk-loading').count()==1)
    pg.wait_for_selector('.hk-loading',state='detached',timeout=6000); ok('Loading tertutup otomatis', True)
    pg.click('button[data-t=delete]'); pg.wait_for_selector('.hk-dialog'); pg.screenshot(path=OUT+'/d_delete1.png'); pg.click('.hk-btn-primary')
    pg.wait_for_function("document.querySelector('.hk-title').textContent.indexOf('terakhir')>-1"); pg.screenshot(path=OUT+'/d_delete2.png')

    # --- 6. Mobile + gelap
    m=b.new_context(viewport={'width':390,'height':780},device_scale_factor=2,is_mobile=True); serve(m); mp=m.new_page()
    mp.goto('http://hk.test/demo.html'); mp.evaluate("document.documentElement.setAttribute('data-theme','dark')")
    mp.click('button[data-t=delete]'); mp.wait_for_selector('.hk-dialog'); mp.wait_for_timeout(450)
    box=mp.locator('.hk-dialog').bounding_box(); ok('Mobile: dialog selebar layar & menempel bawah', box and box['width']>=388 and box['y']+box['height']>=770, box)
    mp.screenshot(path=OUT+'/m_dark_delete.png')
    ok('Tidak ada alert/confirm bawaan browser terpanggil', len(dialogs)==0, dialogs)
    ok('Tidak ada error JS di konsol', len(errs)==0, errs)
    b.close()
bad=[n for n,c in results if not c]
print(f'\nHASIL: {len(results)-len(bad)} lulus, {len(bad)} gagal'); sys.exit(1 if bad else 0)
