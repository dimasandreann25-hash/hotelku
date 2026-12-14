<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Register | Hotelku Luxury</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">


<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <link rel="stylesheet" href="<?= asset('assets/brand/auth-bali.css') ?>">
<link rel="stylesheet" href="<?= asset('css/hotelku-modal.css') ?>">
<link rel="stylesheet" href="<?= asset('css/hotelku-responsive.css') ?>?v=20261212">
<script src="<?= asset('js/hotelku-responsive.js') ?>?v=20261212" defer></script>
</head>

<body class="auth-register">

<div class="register-wrapper">

    <!-- SISI KIRI: FOTO HOTEL -->
    <div class="register-visual">

        <div class="brand">
            <i class="fa-solid fa-crown"></i> HOTELKU
        </div>

        <div class="visual-content">
            <div class="small-title">SELAMAT DATANG DI HOTELKU</div>

            <h1>Mulai liburan <span>di surga senja.</span></h1>

            <p>
                Nikmati pengalaman menginap yang istimewa.
                Buat akun Hotelku dan temukan kenyamanan
                serta pelayanan terbaik untuk perjalanan Anda.
            </p>
        </div>

        <div class="visual-footer">
            <i class="fa-solid fa-star"></i>
            Keramahan Nusantara • Pantai Bali • Kenyamanan resor
        </div>

    </div>

    <!-- SISI KANAN: FORM PENDAFTARAN -->
    <div class="register-form-section">

        <div class="form-heading">
            <div class="tagline">JOIN OUR HOTEL</div>
            <h2>Buat Akun Baru</h2>
            <p>Lengkapi informasi berikut untuk mendaftar.</p>
        </div>

        <?= hk_flash_render($error, 'danger', 'Registrasi belum berhasil') ?>

        <?php if ($success !== ''): ?>
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    HKModal.success(<?= json_encode($success, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>, 'Registrasi berhasil').then(function () {
                        window.location.href = '<?= url('auth/login') ?>';
                    });
                });
            </script>
        <?php endif; ?>

        <form action="<?= url('auth/register') ?>" method="POST" data-hk-loading data-hk-loading-text="Mendaftarkan akun…">

            <input type="hidden" name="csrf_token"
                   value="<?= htmlspecialchars(hk_csrf_token(), ENT_QUOTES, 'UTF-8') ?>">

            <!-- NAMA -->
            <label class="form-label" for="nama">Nama Lengkap</label>
            <div class="input-group-custom">
                <i class="fa-solid fa-user input-icon"></i>
                <input type="text" name="nama" id="nama"
                       class="form-control"
                       placeholder="Masukkan nama lengkap"
                       maxlength="100"
                       autocomplete="name"
                       value="<?= htmlspecialchars($nama, ENT_QUOTES, 'UTF-8') ?>"
                       required>
            </div>

            <!-- EMAIL -->
            <label class="form-label" for="email">Alamat Email</label>
            <div class="input-group-custom">
                <i class="fa-solid fa-envelope input-icon"></i>
                <input type="email" name="email" id="email"
                       class="form-control"
                       placeholder="contoh@email.com"
                       maxlength="254"
                       autocomplete="email"
                       value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"
                       required>
            </div>

            <!-- TELEPON -->
            <label class="form-label" for="no_telepon">Nomor Telepon</label>
            <div class="input-group-custom">
                <i class="fa-solid fa-phone input-icon"></i>
                <input type="tel" name="no_telepon" id="no_telepon"
                       class="form-control"
                       placeholder="081234567890"
                       maxlength="20"
                       autocomplete="tel"
                       value="<?= htmlspecialchars($no_telepon, ENT_QUOTES, 'UTF-8') ?>"
                       required>
            </div>

            <!-- ALAMAT -->
            <label class="form-label" for="alamat">Alamat Lengkap</label>
            <div class="input-group-custom">
                <i class="fa-solid fa-location-dot input-icon"
                   style="top: 20px; transform: none;"></i>
                <textarea name="alamat" id="alamat"
                          class="form-control"
                          rows="3"
                          maxlength="1000"
                          autocomplete="street-address"
                          placeholder="Masukkan alamat lengkap"
                          required><?= htmlspecialchars($alamat, ENT_QUOTES, 'UTF-8') ?></textarea>
            </div>

            <!-- PASSWORD -->
            <label class="form-label" for="password">Password</label>
            <div class="input-group-custom">
                <i class="fa-solid fa-lock input-icon"></i>
                <input type="password" name="password" id="password"
                       class="form-control"
                       placeholder="Minimal 8 karakter"
                       minlength="8"
                       autocomplete="new-password"
                       required>

                <button type="button" class="password-toggle"
                        onclick="togglePassword('password', this)"
                        aria-label="Tampilkan password">
                    <i class="fa-solid fa-eye"></i>
                </button>

                <div class="password-meter">
                    <span id="strengthBar"></span>
                </div>
                <div class="password-info" id="strengthText">
                    Kekuatan password
                </div>
            </div>

            <!-- KONFIRMASI PASSWORD -->
            <label class="form-label" for="konfirmasi_password">
                Konfirmasi Password
            </label>
            <div class="input-group-custom">
                <i class="fa-solid fa-shield-halved input-icon"></i>
                <input type="password"
                       name="konfirmasi_password"
                       id="konfirmasi_password"
                       class="form-control"
                       placeholder="Masukkan ulang password"
                       minlength="8"
                       autocomplete="new-password"
                       required>

                <button type="button" class="password-toggle"
                        onclick="togglePassword('konfirmasi_password', this)"
                        aria-label="Tampilkan konfirmasi password">
                    <i class="fa-solid fa-eye"></i>
                </button>
            </div>

            <button type="submit" class="btn-register">
                <i class="fa-solid fa-user-plus me-2"></i>
                DAFTAR SEKARANG
            </button>

        </form>

        <div class="login-text">
            Sudah memiliki akun?
            <a href="<?= url('auth/login') ?>">Login di sini</a>
        </div>

        <a href="<?= url('') ?>" class="back-home">
            <i class="fa-solid fa-arrow-left me-1"></i>
            Kembali ke halaman utama
        </a>

    </div>
</div>

<script src="<?= asset('js/hotelku-modal.js') ?>"></script>
<script>
// Tampilkan dan sembunyikan password
function togglePassword(id, button) {
    const input = document.getElementById(id);
    const icon = button.querySelector('i');

    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

// Indikator kekuatan password
const passwordInput = document.getElementById('password');
const strengthBar = document.getElementById('strengthBar');
const strengthText = document.getElementById('strengthText');

passwordInput.addEventListener('input', function () {
    const value = this.value;
    let score = 0;

    if (value.length >= 8) score++;
    if (/[A-Z]/.test(value)) score++;
    if (/[a-z]/.test(value)) score++;
    if (/[0-9]/.test(value)) score++;
    if (/[^A-Za-z0-9]/.test(value)) score++;

    const levels = [
        { width: '0%', text: 'Kekuatan password', color: '#333' },
        { width: '20%', text: 'Sangat lemah', color: '#e74c3c' },
        { width: '40%', text: 'Lemah', color: '#e67e22' },
        { width: '60%', text: 'Cukup', color: '#f1c40f' },
        { width: '80%', text: 'Kuat', color: '#2ecc71' },
        { width: '100%', text: 'Sangat kuat', color: '#27ae60' }
    ];

    const level = levels[score];

    strengthBar.style.width = level.width;
    strengthBar.style.background = level.color;
    strengthText.textContent = level.text;
});

// Validasi kecocokan password sebelum dikirim
document.querySelector('form').addEventListener('submit', function(e) {
    const password = document.getElementById('password').value;
    const confirm = document.getElementById('konfirmasi_password').value;

    if (password !== confirm) {
        e.preventDefault();
        HKModal.warning('Konfirmasi password tidak sama. Pastikan kedua isian sama.', 'Password tidak cocok');
    }
});
</script>

</body>
</html>