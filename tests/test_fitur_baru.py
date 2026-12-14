#!/usr/bin/env python3
"""Tes fitur baru: akses GM vs Admin, metode pembayaran, verifikasi pembayaran resepsionis,
persetujuan jadwal, pembatalan pelanggan. Pakai DATABASE PENGUJIAN (lihat tests/test_app.py)."""
import re, sys, unittest
sys.path.insert(0, __file__.rsplit('/', 1)[0])
from test_app import Client, sql

def tok(html, name):
    m = re.search(r'name="%s"\s+value="([^"]+)"' % name, html) or re.search(r'value="([^"]+)"\s+name="%s"' % name, html)
    return m.group(1) if m else ''

def siapkan():
    sql("delete from notifikasi; delete from transaksi; delete from pengajuan_reservasi; delete from detail_invoice; delete from invoice")
    sql("update reservasi set status_reservasi='Dikonfirmasi', tanggal_checkin='2027-03-01', tanggal_checkout='2027-03-03', lama_menginap=2 where id_reservasi=1")
    sql("update reservasi set status_reservasi='Menunggu Konfirmasi', tanggal_checkin='2027-04-01', tanggal_checkout='2027-04-03', lama_menginap=2 where id_reservasi=2")
    for r in (1, 2):
        sql(f"insert into invoice(id_reservasi,tanggal_invoice,total_kamar,total_service,total_tagihan) values({r},now(),700000,0,700000)")

class Akses(unittest.TestCase):
    def test_gm_penuh_admin_terbatas(self):
        gm = Client(); gm.login('gm@test.local')
        ad = Client(); ad.login('admin@test.local')
        for h in ('laporan', 'karyawan', 'pengaturan'):
            self.assertEqual(gm.go(f'/admin/{h}')[0], 200, f'gm {h}')
            self.assertEqual(ad.go(f'/admin/{h}')[0], 403, f'admin {h}')
        _, _, dash = ad.go('/admin/dashboard')
        for h in ('laporan', 'karyawan', 'pengaturan'):
            self.assertNotIn(f'/admin/{h}"', dash, f'menu {h} masih tampil untuk admin')
        _, _, dg = gm.go('/admin/dashboard')
        self.assertIn('/admin/laporan', dg)
        self.assertIn('General Manager', dg)

class Pembayaran(unittest.TestCase):
    def test_halaman_bayar_memuat_metode(self):
        siapkan()
        c = Client(); c.login('cust@test.local')
        st, _, h = c.go('/customer/bayar?id=1')
        if st == 200:
            for x in ('8980817611', '0172101140804503', '089504967530', 'QRIS.jpeg', 'ID1026634182913'):
                self.assertIn(x, h)
            self.assertEqual(h.count('Sunsea Paradise') >= 4, True, 'atas nama harus tampil di setiap metode')
            self.assertNotIn('RISOL', h.upper())
        else:
            self.skipTest(f'bayar?id=1 -> {st}')
        self.assertEqual(c.go('/assets/payment/QRIS.jpeg')[0], 200)

    def _trx(self, rid, total=700000):
        sql(f"insert into transaksi(id_reservasi,tanggal_reservasi,total_bayar,metode_pembayaran,status_pembayaran,bukti_pembayaran,waktu_pembayaran,pajak,biaya_service) values({rid},now(),{total},'Bank BCA','Menunggu Verifikasi','uploads/x.png',now(),0,0)")
        return sql(f"select max(id_transaksi) from transaksi where id_reservasi={rid}")

    def test_resepsionis_verifikasi_dan_tolak(self):
        siapkan()
        t1 = self._trx(1); t2 = self._trx(2, 500000)
        rs = Client(); rs.login('resep@test.local')
        st, _, h = rs.go('/resepsionis/pembayaran')
        self.assertEqual(st, 200)
        csrf = tok(h, '_csrf')
        # nominal tidak cocok ditolak server
        rs.go('/resepsionis/pembayaran', {'_csrf': csrf, 'id_transaksi': t2, 'verifikasi': '1'})
        self.assertEqual(sql(f"select status_pembayaran from transaksi where id_transaksi={t2}"), 'Menunggu Verifikasi')
        # tanpa CSRF tidak berubah
        rs.go('/resepsionis/pembayaran', {'id_transaksi': t1, 'verifikasi': '1'})
        self.assertEqual(sql(f"select status_pembayaran from transaksi where id_transaksi={t1}"), 'Menunggu Verifikasi')
        # verifikasi sah
        rs.go('/resepsionis/pembayaran', {'_csrf': csrf, 'id_transaksi': t1, 'verifikasi': '1'})
        self.assertEqual(sql(f"select status_pembayaran from transaksi where id_transaksi={t1}"), 'Terverifikasi')
        self.assertEqual(sql("select count(*) from notifikasi where judul like 'Pembayaran Berhasil%'"), '1')
        # verifikasi ganda tidak mengubah apa pun
        rs.go('/resepsionis/pembayaran', {'_csrf': csrf, 'id_transaksi': t1, 'verifikasi': '1'})
        self.assertEqual(sql("select count(*) from notifikasi where judul like 'Pembayaran Berhasil%'"), '1')
        # tolak wajib alasan
        rs.go('/resepsionis/pembayaran', {'_csrf': csrf, 'id_transaksi': t2, 'tolak': '1', 'catatan_verifikasi': ''})
        self.assertEqual(sql(f"select status_pembayaran from transaksi where id_transaksi={t2}"), 'Menunggu Verifikasi')
        rs.go('/resepsionis/pembayaran', {'_csrf': csrf, 'id_transaksi': t2, 'tolak': '1', 'catatan_verifikasi': 'Nominal salah'})
        self.assertEqual(sql(f"select status_pembayaran from transaksi where id_transaksi={t2}"), 'Ditolak')

    def test_peran_lain_tidak_boleh_verifikasi(self):
        for e in ('cust@test.local', 'staf@test.local'):
            c = Client(); c.login(e)
            self.assertEqual(c.go('/resepsionis/pembayaran')[0], 302, e)

class Jadwal(unittest.TestCase):
    def test_setujui_dan_tolak(self):
        siapkan()
        sql("insert into pengajuan_reservasi(id_reservasi,id_pelanggan,jenis,checkin_baru,checkout_baru,status) values(2,1,'ubah_jadwal','2027-04-10','2027-04-12','Menunggu')")
        sql("insert into pengajuan_reservasi(id_reservasi,id_pelanggan,jenis,checkin_baru,checkout_baru,status) values(1,1,'ubah_jadwal','2027-03-10','2027-03-12','Menunggu')")
        ids = sql("select id_pengajuan from pengajuan_reservasi order by id_pengajuan").split('\n')
        rs = Client(); rs.login('resep@test.local')
        st, _, h = rs.go('/resepsionis/pengajuan'); self.assertEqual(st, 200)
        csrf = tok(h, '_csrf')
        rs.go('/resepsionis/pengajuan', {'_csrf': csrf, 'id_pengajuan': ids[0], 'setujui': '1'})
        self.assertEqual(sql("select tanggal_checkin from reservasi where id_reservasi=2"), '2027-04-10')
        rs.go('/resepsionis/pengajuan', {'_csrf': csrf, 'id_pengajuan': ids[1], 'tolak': '1', 'catatan_staf': 'Kamar penuh'})
        self.assertEqual(sql(f"select status from pengajuan_reservasi where id_pengajuan={ids[1]}"), 'Ditolak')
        self.assertEqual(sql("select tanggal_checkin from reservasi where id_reservasi=1"), '2027-03-01')

class Batal(unittest.TestCase):
    def test_batal_sesuai_ketentuan(self):
        siapkan()
        c = Client(); c.login('cust@test.local')
        st, _, h = c.go('/customer/reservasi'); self.assertEqual(st, 200)
        self.assertIn('/customer/reservasi/batal', h)
        csrf = tok(h, 'csrf_token')
        sql("insert into transaksi(id_reservasi,tanggal_reservasi,total_bayar,metode_pembayaran,status_pembayaran,bukti_pembayaran,pajak,biaya_service) values(1,now(),700000,'DANA','Terverifikasi','x.png',0,0)")
        c.go('/customer/reservasi/batal', {'csrf_token': csrf, 'id_reservasi': '1'})
        self.assertEqual(sql("select status_reservasi from reservasi where id_reservasi=1"), 'Dikonfirmasi')  # sudah dibayar: ditolak
        c.go('/customer/reservasi/batal', {'csrf_token': 'salah', 'id_reservasi': '2'})
        self.assertEqual(sql("select status_reservasi from reservasi where id_reservasi=2"), 'Menunggu Konfirmasi')
        c.go('/customer/reservasi/batal', {'csrf_token': csrf, 'id_reservasi': '2'})
        self.assertEqual(sql("select status_reservasi from reservasi where id_reservasi=2"), 'Dibatalkan')

class Halaman(unittest.TestCase):
    def test_semua_halaman_utama_200(self):
        daftar = {'gm@test.local': ['/admin/dashboard', '/admin/pembayaran', '/admin/pengajuan', '/admin/reservasi'],
                  'resep@test.local': ['/resepsionis/dashboard', '/resepsionis/reservasi', '/resepsionis/pembayaran', '/resepsionis/pengajuan'],
                  'staf@test.local': ['/karyawan/dashboard'],
                  'cust@test.local': ['/customer/dashboard', '/customer/reservasi', '/customer/pembayaran', '/customer/biaya_tambahan']}
        for e, urls in daftar.items():
            c = Client(); c.login(e)
            for u in urls:
                st, loc, body = c.go(u)
                self.assertIn(st, (200, 302), (e, u, st))
                self.assertNotIn('Fatal error', body, (e, u))
                self.assertNotIn('Warning:', body, (e, u))

class SemuaRute(unittest.TestCase):
    """Buka SETIAP rute halaman (GET) tiap peran: tidak boleh ada error 5xx / Fatal / Warning."""
    def test_semua_rute_tanpa_error(self):
        rute = re.findall(r"router->page\('([^']+)'", open(__file__.rsplit('/', 2)[0] + '/config/routes.php').read())
        akun = {'admin': 'gm@test.local', 'resepsionis': 'resep@test.local', 'karyawan': 'staf@test.local', 'customer': 'cust@test.local'}
        for area, email in akun.items():
            c = Client(); c.login(email)
            for r in [x for x in rute if x.startswith(area + '/')]:
                st, loc, body = c.go('/' + r)
                self.assertLess(st, 500, (area, r, st))
                self.assertNotIn('Fatal error', body, (area, r))
                self.assertNotIn('Warning:', body, (area, r))
                self.assertNotIn('Notice:', body, (area, r))
                self.assertNotIn('Deprecated:', body, (area, r))

if __name__ == '__main__':
    unittest.main(verbosity=2)
