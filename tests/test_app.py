#!/usr/bin/env python3
"""
Tes otomatis Hotelku (MVC): routing, autentikasi, hak akses, CSRF, CRUD, registrasi.
Jalankan terhadap server yang sedang aktif dan DATABASE PENGUJIAN (jangan data produksi):

    BASE_URL=http://127.0.0.1:8082 DB_NAME=hotelku_test python3 tests/test_app.py

Akun uji (dibuat oleh tests/seed_test_data.sql): admin@test.local, resep@test.local,
staf@test.local, cust@test.local dengan kata sandi "Rahasia123".
"""
import http.cookiejar, os, re, subprocess, sys, unittest, urllib.error, urllib.parse, urllib.request, uuid

BASE = os.environ.get('BASE_URL', 'http://127.0.0.1:8082').rstrip('/')
DB = dict(host=os.environ.get('DB_HOST', 'localhost'), name=os.environ.get('DB_NAME', 'sistem_reservasi_hotel'),
          user=os.environ.get('DB_USER', 'postgres'), pw=os.environ.get('DB_PASS', 'admin'))
PW = 'Rahasia123'


class NoRedirect(urllib.request.HTTPRedirectHandler):
    def redirect_request(self, *a, **k):
        return None


class Client:
    def __init__(self):
        self.op = urllib.request.build_opener(NoRedirect, urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar()))

    def go(self, path, data=None):
        body = urllib.parse.urlencode(data).encode() if data is not None else None
        try:
            r = self.op.open(BASE + path, data=body, timeout=30)
            return r.status, r.headers.get('Location', ''), r.read().decode('utf-8', 'replace')
        except urllib.error.HTTPError as e:
            return e.code, e.headers.get('Location', ''), e.read().decode('utf-8', 'replace')

    @staticmethod
    def token(html, name='_csrf'):
        m = re.search(r'name="%s"\s+value="([0-9a-f]+)"' % name, html) or re.search(r'name="%s" value="([0-9a-f]+)"' % name, html)
        return m.group(1) if m else ''

    def login(self, email, password=PW):
        _, _, h = self.go('/auth/login')
        return self.go('/auth/login', {'email': email, 'password': password, '_csrf': self.token(h)})


def sql(q):
    env = dict(os.environ, PGPASSWORD=DB['pw'])
    return subprocess.run(['psql', '-h', DB['host'], '-U', DB['user'], '-d', DB['name'], '-Atc', q],
                          capture_output=True, text=True, env=env).stdout.strip()


class Routing(unittest.TestCase):
    def test_home_and_login_public(self):
        for p in ('/', '/auth/login', '/auth/register'):
            self.assertEqual(Client().go(p)[0], 200, p)

    def test_unknown_is_404(self):
        self.assertEqual(Client().go('/tidak-ada')[0], 404)

    def test_legacy_php_url_redirects(self):
        st, loc, _ = Client().go('/auth/login.php')
        self.assertEqual(st, 301)
        self.assertTrue(loc.endswith('/auth/login'))

    def test_wrong_method_405(self):
        self.assertEqual(Client().go('/admin/notif', {'x': '1'})[0], 405)

    def test_static_assets(self):
        self.assertEqual(Client().go('/css/style.css')[0], 200)


class Auth(unittest.TestCase):
    ROLES = {'admin@test.local': '/admin/dashboard', 'resep@test.local': '/resepsionis/dashboard',
             'staf@test.local': '/karyawan/dashboard', 'cust@test.local': '/customer/dashboard'}

    def test_login_redirects_per_role(self):
        for email, dest in self.ROLES.items():
            st, loc, _ = Client().login(email)
            self.assertEqual(st, 302, email)
            self.assertTrue(loc.endswith(dest), (email, loc))

    def test_wrong_password_rejected(self):
        c = Client()
        st, _, body = c.login('admin@test.local', 'salah-total')
        self.assertEqual(st, 200)
        self.assertEqual(c.go('/admin/dashboard')[0], 302)

    def test_login_without_csrf_rejected(self):
        st, loc, _ = Client().go('/auth/login', {'email': 'admin@test.local', 'password': PW})
        self.assertNotEqual(st, 302 if loc.endswith('/admin/dashboard') else -1)

    def test_logout_ends_session(self):
        c = Client(); c.login('admin@test.local')
        self.assertEqual(c.go('/admin/dashboard')[0], 200)
        c.go('/auth/logout')
        self.assertEqual(c.go('/admin/dashboard')[0], 302)


class AccessControl(unittest.TestCase):
    AREA = {'admin@test.local': 'admin', 'resep@test.local': 'resepsionis', 'staf@test.local': 'karyawan', 'cust@test.local': 'customer'}

    def test_guest_blocked(self):
        for a in self.AREA.values():
            st, loc, _ = Client().go(f'/{a}/dashboard')
            self.assertEqual((st, loc.endswith('/auth/login')), (302, True), a)

    def test_cross_role_blocked(self):
        for email, own in self.AREA.items():
            c = Client(); c.login(email)
            for other in self.AREA.values():
                st, loc, _ = c.go(f'/{other}/dashboard')
                if other == own:
                    self.assertEqual(st, 200, (email, other))
                else:
                    self.assertEqual((st, loc.endswith('/auth/login')), (302, True), (email, other))


class Csrf(unittest.TestCase):
    def test_admin_write_without_csrf_changes_nothing(self):
        c = Client(); c.login('admin@test.local')
        nama = 'TanpaCSRF-' + uuid.uuid4().hex[:6]
        c.go('/admin/tipe_kamar', {'aksi': 'tambah', 'nama_tipe': nama, 'kapasitas': '2', 'harga_permalam': '100000', 'deskripsi': 'x'})
        self.assertEqual(sql(f"select count(*) from tipe_kamar where nama_tipe='{nama}'"), '0')


class AdminCrud(unittest.TestCase):
    def test_tipe_kamar_create_update_delete(self):
        c = Client(); c.login('admin@test.local')
        nama = 'Uji-' + uuid.uuid4().hex[:6]
        tok = lambda: c.token(c.go('/admin/tipe_kamar')[2])
        st, _, _ = c.go('/admin/tipe_kamar', {'_csrf': tok(), 'aksi': 'tambah', 'nama_tipe': nama, 'kapasitas': '3', 'harga_permalam': '123000', 'deskripsi': 'tipe uji'})
        self.assertIn(st, (200, 302))
        idt = sql(f"select id_tipe_kamar from tipe_kamar where nama_tipe='{nama}'")
        self.assertTrue(idt, 'tipe kamar harus tersimpan')
        c.go('/admin/tipe_kamar', {'_csrf': tok(), 'aksi': 'edit', 'id_tipe_kamar': idt, 'nama_tipe': nama, 'kapasitas': '4', 'harga_permalam': '150000', 'deskripsi': 'diubah'})
        self.assertEqual(sql(f"select kapasitas||'/'||harga_permalam::int from tipe_kamar where id_tipe_kamar={idt}"), '4/150000')
        c.go('/admin/tipe_kamar', {'_csrf': tok(), 'aksi': 'hapus', 'id_tipe_kamar': idt, 'konfirmasi_hapus': '2'})
        self.assertEqual(sql(f"select count(*) from tipe_kamar where id_tipe_kamar={idt}"), '0')

    def test_validation_rejects_bad_input(self):
        c = Client(); c.login('admin@test.local')
        tok = c.token(c.go('/admin/tipe_kamar')[2])
        c.go('/admin/tipe_kamar', {'_csrf': tok, 'aksi': 'tambah', 'nama_tipe': '', 'kapasitas': '-5', 'harga_permalam': 'abc', 'deskripsi': ''})
        self.assertEqual(sql("select count(*) from tipe_kamar where nama_tipe=''"), '0')


class Register(unittest.TestCase):
    def test_register_then_login(self):
        c = Client()
        email = f'reg_{uuid.uuid4().hex[:8]}@test.local'
        tok = c.token(c.go('/auth/register')[2], 'csrf_token')
        st, loc, _ = c.go('/auth/register', {'csrf_token': tok, 'nama': 'Registrasi Uji', 'email': email, 'no_telepon': '081234567890',
                                              'alamat': 'Jember', 'password': PW, 'konfirmasi_password': PW})
        self.assertEqual(sql(f"select count(*) from pelanggan where email='{email}'"), '1', (st, loc))
        st, loc, _ = Client().login(email)
        self.assertEqual(st, 302)
        self.assertTrue(loc.endswith('/customer/dashboard'))
        sql(f"delete from pelanggan where email='{email}'")


class XssAndErrors(unittest.TestCase):
    def test_output_is_escaped(self):
        c = Client(); c.login('admin@test.local')
        _, _, html = c.go('/admin/kamar?cari=' + urllib.parse.quote('<script>alert(1)</script>'))
        self.assertNotIn('<script>alert(1)</script>', html)

    def test_no_php_errors_leak(self):
        c = Client(); c.login('admin@test.local')
        for p in ('/admin/kamar', '/admin/reservasi', '/admin/laporan', '/admin/dashboard'):
            _, _, h = c.go(p)
            self.assertNotRegex(h, r'(Fatal error|Warning:|Notice:|Deprecated:|Stack trace)', p)


if __name__ == '__main__':
    unittest.main(verbosity=2)
