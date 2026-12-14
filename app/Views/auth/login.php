<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login | Hotelku Luxury</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">


<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link rel="stylesheet" href="<?= asset('assets/brand/auth-bali.css') ?>">
<link rel="stylesheet" href="<?= asset('css/hotelku-modal.css') ?>">
<link rel="stylesheet" href="<?= asset('css/hotelku-responsive.css') ?>?v=20261212">
<script src="<?= asset('js/hotelku-responsive.js') ?>?v=20261212" defer></script>
</head>

<body class="auth-login">

<div class="login-wrapper">

    <!-- PANORAMA SENJA BALI -->
    <section class="hotel-side">

        <div class="hotel-content">

            <div class="hotel-tag">
                Bali Beach Resort
            </div>

            <h1>
                Senja di tepi laut,<br>
                <span>sentuhan Nusantara.</span>
            </h1>

            <div class="gold-line"></div>

            <p>
                Masuk untuk mengelola reservasi, layanan, dan perjalanan
                menginap Anda di resor tepi pantai kami. Keramahan khas
                Indonesia, dalam suasana modern yang mewah.
            </p>

            <ul class="role-legend" aria-label="Peran pengguna">
                <li><i style="background:#4FB3E6"></i>Tamu</li>
                <li><i style="background:#E9BE45"></i>Admin</li>
                <li><i style="background:#9B72D0"></i>Resepsionis</li>
                <li><i style="background:#FB923C"></i>Karyawan</li>
            </ul>

        </div>

    </section>

    <!-- FORM LOGIN -->
    <section class="login-side">

        <div class="login-card">

            <div class="brand">
                HOTEL<span>KU</span>
            </div>

            <div class="welcome">
                SELAMAT DATANG KEMBALI
            </div>

            <h2>Masuk ke Hotelku</h2>

            <p class="subtitle">
                Gunakan akun Anda untuk mengakses sistem reservasi hotel.
                Satu pintu masuk untuk tamu dan seluruh tim hotel.
            </p>

            <?= hk_flash_render($error, 'danger', 'Gagal masuk') ?>

            <form method="POST" action="<?= url('auth/login') ?>" data-hk-loading data-hk-loading-text="Memeriksa akun…">
                <?= hk_csrf_field() ?>

                <div class="mb-4">

                    <label class="form-label" for="email">
                        Email Address
                    </label>

                    <div class="input-box">

                        <i class="fa-regular fa-envelope input-icon"></i>

                        <input
                            type="email"
                            name="email"
                            id="email"
                            class="form-control"
                            placeholder="nama@email.com"
                            autocomplete="username"
                            value="<?= htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                            required
                        >

                    </div>

                </div>

                <div class="mb-4">

                    <label class="form-label" for="password">
                        Password
                    </label>

                    <div class="input-box">

                        <i class="fa-solid fa-lock input-icon"></i>

                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="form-control"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            required
                        >

                        <i
                            class="fa-regular fa-eye toggle-password"
                            id="togglePassword"
                            onclick="togglePasswordVisibility()"
                        ></i>

                    </div>

                </div>

                <button type="submit" class="btn-login">
                    MASUK
                    <i class="fa-solid fa-arrow-right"></i>
                </button>

            </form>

            <div class="register">
                Belum memiliki akun?
                <a href="<?= url('auth/register') ?>">Daftar sekarang</a>
            </div>

            <div class="footer">
                © 2026 HOTELKU. All Rights Reserved.
                <br>
                Modern Luxury Bali Beach Resort
            </div>

        </div>

    </section>

</div>

<script src="<?= asset('js/hotelku-modal.js') ?>"></script>
<script>
function togglePasswordVisibility() {

    const password = document.getElementById('password');
    const icon = document.getElementById('togglePassword');

    if (password.type === 'password') {

        password.type = 'text';

        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');

    } else {

        password.type = 'password';

        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}
</script>

</body>
</html>


Code login