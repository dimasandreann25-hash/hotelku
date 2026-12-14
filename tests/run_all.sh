#!/bin/bash
# Menjalankan seluruh pemeriksaan otomatis Hotelku. Gunakan DATABASE PENGUJIAN.
#   BASE_URL=http://127.0.0.1:8082 DB_NAME=hotelku_test ./tests/run_all.sh
cd "$(dirname "$0")/.." || exit 1
fail=0
echo "== 1. Sintaks PHP"
while IFS= read -r f; do php -l "$f" >/dev/null 2>/tmp/lint.err || { echo "GAGAL: $f"; cat /tmp/lint.err; fail=1; }; done < <(find app config public -name '*.php')
echo "== 2. Tidak ada query database di View"
if grep -rnE '\$pdo|->prepare\(|->query\(|new PDO' app/Views; then echo "GAGAL: ada akses DB di View"; fail=1; else echo "OK"; fi
echo "== 3. Tes perilaku (routing, auth, hak akses, CSRF, CRUD, registrasi)"
python3 tests/test_app.py || fail=1
python3 tests/test_fitur_baru.py || fail=1
[ $fail -eq 0 ] && echo "SEMUA PEMERIKSAAN LULUS" || echo "ADA PEMERIKSAAN GAGAL"
exit $fail
