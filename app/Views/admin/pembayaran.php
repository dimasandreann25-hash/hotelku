<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pembayaran - Hotelku Admin</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet"
    >

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
:root {
    --kuning: #d4af65;
    --kuning-gelap: #b89448;
    --sidebar: #302115;
    --background: #faf7f0;
    --gold: #c9a24b;
    --gold-light: #f7e6b9;
    --gold-soft: #fbf3df;
    --navy: #392817;
    --muted: #8f8578;
    --border: #eae1d2;
}

* {
    box-sizing: border-box;
}

html {
    scroll-behavior: smooth;
    scroll-padding-top: 25px;
}

body {
    margin: 0;
    background: var(--background);
    color: #3b3025;
    font-family: 'Inter', 'Segoe UI', Arial, sans-serif;
    font-size: 14px;
}

/* SIDEBAR */
.sidebar {
    width: 260px;
    height: 100vh;
    position: fixed;
    inset: 0 auto 0 0;
    padding: 25px 17px;
    display: flex;
    flex-direction: column;
    background-color: #302115;
    background-image:
        linear-gradient(
            rgba(48, 33, 21, .94),
            rgba(48, 33, 21, .97)
        ),
        url("https://www.transparenttextures.com/patterns/black-scales.png");
    background-size: auto, 180px;
    color: white;
    overflow-y: auto;
    z-index: 1000;
    border-right: 1px solid rgba(201, 162, 75, .35);
    box-shadow: 5px 0 25px rgba(48, 33, 21, .08);
    transition: transform .25s ease;
}

.brand {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 0 10px 25px;
    margin-bottom: 27px;
    border-bottom: 1px solid rgba(255,255,255,.10);
}

.brand-icon {
    width: 45px;
    height: 45px;
    flex-shrink: 0;
    display: grid;
    place-items: center;
    border-radius: 13px;
    background: linear-gradient(135deg, #f7e6b9, var(--gold));
    color: var(--navy);
    font-size: 23px;
}

.brand-name {
    color: white;
    font-size: 21px;
    font-weight: 800;
    letter-spacing: 2px;
    margin: 0;
}

.brand-subtitle {
    color: #c4b8a8;
    font-size: 9px;
    letter-spacing: 1.5px;
    margin-top: 3px;
}

.menu-label {
    color: #b7aa9b;
    padding: 0 13px;
    margin-bottom: 12px;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1.6px;
    text-transform: uppercase;
}

.sidebar-menu {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.sidebar .nav-link {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 12px 14px;
    color: #d0c7bd;
    font-size: 12px;
    font-weight: 500;
    border-radius: 10px;
    border-left: 3px solid transparent;
    transition: all .2s ease;
}

.sidebar .nav-link i {
    width: 21px;
    flex-shrink: 0;
    font-size: 17px;
    text-align: center;
}

.sidebar .nav-link:hover {
    background: rgba(255,255,255,.07);
    color: white;
}

.sidebar .nav-link.active {
    color: var(--gold-light);
    background: rgba(201,162,75,.16);
    border-left-color: var(--gold);
    font-weight: 700;
}

.sidebar-divider {
    border-color: rgba(255,255,255,.12);
    margin: 22px 0 15px;
}

.sidebar-bottom {
    margin-top: auto;
    padding-top: 20px;
}

.sidebar .logout-link {
    color: #ffb5b5;
}

.sidebar .logout-link:hover {
    background: rgba(220,70,70,.13);
    color: #ffd0d0;
}

/* KONTEN UTAMA */
.main-content {
    margin-left: 260px;
    min-height: 100vh;
    padding: 28px 32px;
    min-width: 0;
}

.topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 25px;
}

.topbar-left {
    display: flex;
    align-items: center;
    gap: 14px;
    min-width: 0;
}

.topbar h2 {
    color: var(--navy);
    font-size: 25px;
    font-weight: 800;
    letter-spacing: -.6px;
    margin: 0;
}

.topbar-description {
    color: var(--muted);
    font-size: 12px;
    margin: 6px 0 0;
}

.topbar-right {
    display: flex;
    align-items: center;
    gap: 12px;
}

.date-badge {
    display: flex;
    align-items: center;
    gap: 9px;
    padding: 11px 14px;
    background: white;
    border: 1px solid var(--border);
    border-radius: 12px;
    color: #687487;
    font-size: 11px;
    font-weight: 600;
    white-space: nowrap;
}

.date-badge i {
    color: var(--gold);
    font-size: 17px;
}

.admin-profile {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 7px 12px 7px 7px;
    background: white;
    border: 1px solid var(--border);
    border-radius: 13px;
    min-width: 0;
}

.admin-avatar {
    width: 38px;
    height: 38px;
    flex-shrink: 0;
    display: grid;
    place-items: center;
    background: var(--gold-light);
    color: var(--navy);
    border-radius: 11px;
    font-size: 18px;
}

.admin-profile-name {
    max-width: 140px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    color: var(--navy);
    font-size: 11px;
    font-weight: 700;
}

.admin-profile-role {
    color: var(--muted);
    font-size: 10px;
    margin-top: 3px;
}

.mobile-toggle {
    display: none;
    align-items: center;
    justify-content: center;
    width: 42px;
    height: 42px;
    flex-shrink: 0;
    background: var(--navy);
    color: white;
    border: none;
    border-radius: 11px;
    font-size: 22px;
    cursor: pointer;
}

.sidebar-overlay {
    display: none;
}

/* STATISTIK */
.stat-card {
    position: relative;
    display: flex;
    align-items: center;
    gap: 15px;
    width: 100%;
    height: 100%;
    min-height: 110px;
    padding: 20px;
    background: white;
    border: 1px solid var(--border);
    border-radius: 16px;
    box-shadow: 0 6px 23px rgba(25,27,32,.035);
    overflow: hidden;
    transition: transform .22s ease, box-shadow .22s ease;
}

.stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 13px 28px rgba(25,27,32,.075);
}

.stat-icon {
    width: 50px;
    height: 50px;
    flex: 0 0 50px;
    display: grid;
    place-items: center;
    background: var(--gold-soft);
    color: #a77c30;
    border-radius: 14px;
    font-size: 22px;
}

.stat-card h3,
.stat-number {
    color: var(--navy);
    font-size: 27px;
    font-weight: 800;
    line-height: 1.3;
    margin: 0 0 7px;
    overflow-wrap: anywhere;
}

.stat-card p,
.stat-label {
    color: var(--muted);
    font-size: 11px;
    line-height: 1.6;
    margin: 0;
}

.stat-description {
    display: block;
    color: #9ba3af;
    font-size: 10px;
    line-height: 1.6;
    margin-top: 7px;
}

/* KARTU KONTEN */
.content-card {
    margin-top: 27px;
    padding: 24px;
    background: white;
    border: 1px solid var(--border);
    border-radius: 18px;
    box-shadow: 0 6px 23px rgba(25,27,32,.035);
    min-width: 0;
}

.content-card h4 {
    color: var(--navy);
    font-size: 16px;
    font-weight: 800;
}

.content-card h5 {
    color: var(--navy);
    font-size: 15px;
    font-weight: 800;
}

.content-card .text-secondary {
    font-size: 11px;
}

/* FORM */
.form-label {
    color: var(--navy);
    font-size: 11px;
    font-weight: 700;
    margin-bottom: 8px;
}

.form-control,
.form-select,
.input-group-text {
    font-family: inherit;
    font-size: 12px;
    border-color: var(--border);
    border-radius: 9px;
}

.form-control,
.form-select {
    padding: 11px 12px;
}

.input-group-text {
    padding: 9px 12px;
    background: var(--gold-soft);
    color: #876524;
    font-weight: 700;
}

.form-control:focus,
.form-select:focus {
    border-color: var(--gold);
    box-shadow: 0 0 0 .2rem rgba(201,162,75,.15);
}

textarea.form-control {
    resize: vertical;
}

.btn {
    font-size: 12px;
    border-radius: 9px;
    padding: 10px 15px;
}

.btn-sm {
    font-size: 11px;
    padding: 7px 10px;
}

.btn-yellow {
    background: var(--gold);
    color: #302115;
    border: 1px solid var(--gold);
    border-radius: 9px;
    padding: 10px 15px;
    font-size: 12px;
    font-weight: 700;
}

.btn-yellow:hover {
    background: #b58c40;
    border-color: #b58c40;
    color: white;
}

.btn-outline-secondary,
.btn-outline-primary,
.btn-outline-danger {
    border-radius: 8px;
}

.alert {
    border: none;
    border-radius: 12px;
    font-size: 12px;
}

.alert-success {
    background: #e3f6eb;
    color: #23865b;
}

.alert-danger {
    background: #ffebeb;
    color: #c84e4e;
}

/* TABEL PELANGGAN */
.table-responsive {
    width: 100%;
    overflow-x: auto;
    border: 1px solid var(--border);
    border-radius: 12px;
}

.table {
    width: 100%;
    min-width: 850px;
    margin-bottom: 0;
    font-size: 11px;
    vertical-align: middle;
}

.table thead th {
    padding: 15px 14px;
    background: #faf9f6;
    color: #7d756a;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: .6px;
    text-transform: uppercase;
    white-space: nowrap;
    border-bottom: 1px solid var(--border);
}

.table tbody td {
    padding: 15px 14px;
    color: #596577;
    font-size: 11px;
    border-bottom: 1px solid #f0ece5;
}

.table tbody tr:last-child td {
    border-bottom: none;
}

.table tbody tr:hover td {
    background: #fffcf5;
}

.table .fw-semibold,
.table .fw-bold {
    color: var(--navy);
    font-size: 11px;
}

.table small {
    font-size: 10px;
}

.table .text-truncate {
    max-width: 180px;
}

/* FOTO PELANGGAN DI TABEL */
.avatar,
.avatar-fallback {
    width: 40px;
    height: 40px;
    flex: 0 0 40px;
    border-radius: 50%;
    object-fit: cover;
}

.avatar-fallback {
    display: grid;
    place-items: center;
    background: var(--gold-light);
    color: #70551c;
    font-size: 15px;
    font-weight: 700;
}

/* DETAIL PELANGGAN */
.customer-detail-photo,
.content-card .rounded-circle {
    width: 90px !important;
    height: 90px !important;
    object-fit: cover;
}

.content-card .rounded-circle i {
    font-size: 32px !important;
}

/* PAGINATION */
.pagination {
    gap: 4px;
}

.pagination .page-link {
    padding: 8px 12px;
    border-radius: 8px;
    font-size: 11px;
    color: var(--navy);
    border-color: var(--border);
}

.pagination .page-item.active .page-link {
    background: var(--gold);
    border-color: var(--gold);
    color: var(--navy);
}

footer {
    font-size: 10px !important;
}

/* RESPONSIVE */
@media (max-width: 1200px) {
    .main-content {
        padding: 25px 23px;
    }

    .stat-card {
        padding: 18px 15px;
        gap: 12px;
    }

    .stat-icon {
        width: 46px;
        height: 46px;
        flex-basis: 46px;
    }

    .stat-card h3,
    .stat-number {
        font-size: 24px;
    }

    .date-badge {
        display: none;
    }
}

@media (max-width: 991px) {
    .sidebar {
        width: 250px;
        transform: translateX(-100%);
        box-shadow: 10px 0 35px rgba(0,0,0,.15);
    }

    .sidebar.show {
        transform: translateX(0);
    }

    .sidebar-overlay.show {
        display: block;
        position: fixed;
        inset: 0;
        background: rgba(5,12,22,.48);
        z-index: 999;
    }

    .main-content {
        margin-left: 0;
        padding: 23px;
    }

    .mobile-toggle {
        display: inline-flex;
    }
}

@media (max-width: 575px) {
    .main-content {
        padding: 17px 13px;
    }

    .topbar {
        align-items: flex-start;
        gap: 12px;
    }

    .topbar h2 {
        font-size: 19px;
    }

    .topbar-description {
        font-size: 10px;
    }

    .admin-profile {
        padding: 5px;
    }

    .admin-profile-details {
        display: none;
    }

    .admin-avatar {
        width: 36px;
        height: 36px;
    }

    .stat-card {
        min-height: 100px;
        padding: 16px;
    }

    .stat-card h3,
    .stat-number {
        font-size: 23px;
    }

    .content-card {
        padding: 17px 13px;
        border-radius: 15px;
    }

    .content-card .rounded-circle,
    .customer-detail-photo {
        width: 78px !important;
        height: 78px !important;
    }
}

    .page-heading-icon {
        display: inline-block;
        vertical-align: -0.08em;
        opacity: .92;
        font-size: .92em;
    }

/* Status pembayaran */
.status { display:inline-flex; align-items:center; border-radius:20px; padding:6px 10px; font-size:11px; font-weight:700; white-space:nowrap; }
.status-menunggu { background:#fff1d7; color:#a66c14; }
.status-terverifikasi { background:#e3f6eb; color:#23865b; }
.status-ditolak { background:#fde8e8; color:#c0392b; }
.page-heading-icon { display:inline-block; vertical-align:-.08em; color:var(--gold); font-size:.92em; }</style>
    <link rel="stylesheet" href="<?= asset('assets/admin/batik-theme.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/hotelku-modal.css') ?>">
    <link rel="stylesheet" href="<?= asset('assets/admin/admin-bali.css') ?>?v=<?= (int) (@filemtime(PUBLIC_PATH . '/assets/admin/admin-bali.css') ?: time()) ?>">
    <script>try{if(localStorage.getItem("hotelku_theme")==="dark")document.documentElement.setAttribute("data-theme","dark")}catch(e){}</script>
</head>

<body>

<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">
    <div class="brand">
        <div class="brand-icon"><i class="bi bi-buildings-fill"></i></div>
        <div>
            <h1 class="brand-name">HOTELKU</h1>
            <div class="brand-subtitle">HOTEL MANAGEMENT</div>
        </div>
    </div>

    <div class="menu-label">Menu Utama</div>
    <nav class="sidebar-menu">
        <a class="nav-link" href="<?= url('admin/dashboard') ?>"><i class="bi bi-grid-1x2-fill"></i><span>Dashboard</span></a>
        <a class="nav-link" href="<?= url('admin/kamar') ?>"><i class="bi bi-door-closed-fill"></i><span>Data Kamar</span></a>
        <a class="nav-link" href="<?= url('admin/tipe_kamar') ?>"><i class="bi bi-grid-fill"></i><span>Tipe Kamar</span></a>
        <a class="nav-link" href="<?= url('admin/pelanggan') ?>"><i class="bi bi-people-fill"></i><span>Pelanggan</span></a>
        <a class="nav-link" href="<?= url('admin/reservasi') ?>"><i class="bi bi-calendar-check-fill"></i><span>Reservasi</span></a>
        <a class="nav-link" href="<?= url('admin/pengajuan') ?>"><i class="bi bi-arrow-left-right"></i><span>Pengajuan</span></a>
        <a class="nav-link active" href="<?= url('admin/pembayaran') ?>"><i class="bi bi-credit-card-fill"></i><span>Pembayaran</span></a>
        <a class="nav-link" href="<?= url('admin/biaya_tambahan') ?>"><i class="bi bi-receipt"></i><span>Biaya Tambahan</span></a>
        <a class="nav-link" href="<?= url('admin/layanan') ?>"><i class="bi bi-bell"></i><span>Layanan Hotel</span></a>
        <a class="nav-link" href="<?= url('admin/karyawan') ?>"><i class="bi bi-person-badge-fill"></i><span>Data Karyawan</span></a>
        <a class="nav-link" href="<?= url('admin/laporan') ?>"><i class="bi bi-bar-chart-fill"></i><span>Laporan</span></a>
    </nav>

    <hr class="sidebar-divider">
    <div class="menu-label">Pengaturan</div>
    <nav class="sidebar-menu">
        <a class="nav-link" href="<?= url('admin/profil') ?>"><i class="bi bi-person-circle"></i><span>Profil Saya</span></a>
        <a class="nav-link" href="<?= url('admin/pengaturan') ?>"><i class="bi bi-gear-fill"></i><span>Pengaturan</span></a>
    </nav>
    <div class="sidebar-bottom">
        <a class="nav-link logout-link" href="<?= url('auth/logout') ?>" data-hk-confirm data-hk-type="warning" data-hk-title="Keluar dari akun?" data-hk-message="Sesi admin Anda akan diakhiri. Anda perlu masuk kembali untuk melanjutkan." data-hk-confirm-text="Ya, Keluar">
            <i class="bi bi-box-arrow-left"></i><span>Keluar dari Akun</span>
        </a>
    </div>
</aside>
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- KONTEN UTAMA -->
<main class="main-content">

<header class="topbar">
        <div class="topbar-left">
            <button class="mobile-toggle" id="mobileToggle" type="button" aria-label="Buka menu navigasi" aria-expanded="false"><i class="bi bi-list"></i></button>
            <div>
                <h2><i class="bi bi-credit-card-fill me-2 page-heading-icon" aria-hidden="true"></i>Data Pembayaran</h2>
                <p class="topbar-description">Pantau transaksi dan verifikasi pembayaran pelanggan.</p>
            </div>
        </div>

        <div class="topbar-right">
            <div class="date-badge">
                <i class="bi bi-calendar3"></i>
                <span><?= e($tanggalHariIni) ?></span>
            </div>
            <div class="admin-profile">
                <div class="admin-avatar"><i class="bi bi-person-fill"></i></div>
                <div class="admin-profile-details">
                    <div class="admin-profile-name"><?= e($namaAdmin) ?></div>
                    <div class="admin-profile-role">Administrator</div>
                </div>
            </div>
        </div>
    </header>

    <?php if ($biayaMenungguVerifikasi > 0): ?>
        <div class="alert alert-warning d-flex justify-content-between align-items-center flex-wrap gap-2">
            <span>
                <i class="bi bi-receipt me-1"></i>
                Ada <strong><?= (int) $biayaMenungguVerifikasi ?></strong> pembayaran biaya tambahan yang menunggu verifikasi.
            </span>
            <a href="<?= url('admin/biaya_tambahan') ?>?status=Menunggu+Verifikasi" class="btn btn-sm btn-outline-dark">Buka Biaya Tambahan</a>
        </div>
    <?php endif; ?>

    <!-- NOTIFIKASI -->
    <?= hk_flash_render($pesan, $jenisPesan) ?>

    <!-- STATISTIK -->
    <div class="row g-3 mb-4">

        <div class="col-md-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="bi bi-receipt"></i>
                </div>

                <div>
                    <h3><?= number_format((int) $statistik['total_transaksi'], 0, ',', '.') ?></h3>
                    <p>Total transaksi</p>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="bi bi-hourglass-split"></i>
                </div>

                <div>
                    <h3><?= number_format((int) $statistik['menunggu_verifikasi'], 0, ',', '.') ?></h3>
                    <p>Menunggu verifikasi</p>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="bi bi-check-circle"></i>
                </div>

                <div>
                    <h3><?= number_format((int) $statistik['terverifikasi'], 0, ',', '.') ?></h3>
                    <p>Pembayaran terverifikasi</p>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="bi bi-wallet2"></i>
                </div>

                <div>
                    <h5 class="fw-bold mb-0">
                        <?= rupiah($statistik['nominal_terverifikasi']) ?>
                    </h5>

                    <p>Total nominal terverifikasi</p>
                </div>
            </div>
        </div>

    </div>

    <!-- DETAIL PEMBAYARAN -->
    <?php if ($detail): ?>

        <div class="content-card mb-4">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">

                <h5 class="fw-bold mb-0">
                    <i class="bi bi-receipt me-2"></i>
                    Detail Transaksi #<?= (int) $detail['id_transaksi'] ?>
                </h5>

                <a href="<?= url('admin/pembayaran') ?>" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-x-lg"></i> Tutup Detail
                </a>

            </div>

            <div class="row g-4">

                <div class="col-md-6">

                    <h6 class="fw-bold mb-3">Informasi Pelanggan</h6>

                    <p class="mb-2">
                        <span class="text-secondary">Nama:</span><br>
                        <strong><?= e($detail['nama_pelanggan'] ?: '-') ?></strong>
                    </p>

                    <p class="mb-2">
                        <span class="text-secondary">Email:</span><br>
                        <?= e($detail['email'] ?: '-') ?>
                    </p>

                    <p class="mb-2">
                        <span class="text-secondary">Telepon:</span><br>
                        <?= e($detail['no_telepon'] ?: '-') ?>
                    </p>

                    <p class="mb-2">
                        <span class="text-secondary">Alamat:</span><br>
                        <?= nl2br(e($detail['alamat'] ?: '-')) ?>
                    </p>

                </div>

                <div class="col-md-6">

                    <h6 class="fw-bold mb-3">Informasi Transaksi</h6>

                    <p class="mb-2">
                        <span class="text-secondary">ID Reservasi:</span><br>
                        <strong>#<?= (int) ($detail['id_reservasi'] ?? 0) ?></strong>
                    </p>

                    <p class="mb-2">
                        <span class="text-secondary">Tanggal transaksi:</span><br>
                        <?= e(tanggalIndonesia($detail['tanggal_reservasi'])) ?>
                    </p>

                    <p class="mb-2">
                        <span class="text-secondary">Metode pembayaran:</span><br>
                        <?= e($detail['metode_pembayaran'] ?: '-') ?>
                    </p>

                    <p class="mb-2">
                        <span class="text-secondary">Tipe kamar:</span><br>
                        <?= e($detail['nama_tipe'] ?: '-') ?>
                    </p>

                    <p class="mb-2">
                        <span class="text-secondary">Tanggal menginap:</span><br>
                        <?= e(tanggalIndonesia($detail['tanggal_checkin'])) ?>
                        sampai
                        <?= e(tanggalIndonesia($detail['tanggal_checkout'])) ?>
                    </p>

                    <p class="mb-2">
                        <span class="text-secondary">Nominal:</span><br>
                        <span class="fs-4 fw-bold">
                            <?= rupiah($detail['total_bayar']) ?>
                        </span>
                    </p>

                    <p class="mb-2">
                        <span class="text-secondary">Status pembayaran:</span><br>
                        <strong><?= e($detail['status_pembayaran'] ?: '-') ?></strong>
                    </p>

                    <p class="mb-2">
                        <span class="text-secondary">Total tagihan invoice:</span><br>
                        <strong><?= rupiah($detail['total_tagihan'] ?? 0) ?></strong>
                    </p>

                    <p class="mb-2">
                        <span class="text-secondary">Bukti pembayaran:</span><br>

                        <?php
                        $bukti = $detail['bukti_pembayaran'] ?? '';
                        $namaBukti = basename(str_replace('\\', '/', $bukti));

                        $folderBukti = realpath(
                            PUBLIC_PATH . '/uploads/bukti_pembayaran'
                        );

                        $fileBukti = $folderBukti
                            ? realpath($folderBukti . DIRECTORY_SEPARATOR . $namaBukti)
                            : false;

                        $buktiValid = (
                            $bukti !== ''
                            && $folderBukti !== false
                            && $fileBukti !== false
                            && is_file($fileBukti)
                            && dirname($fileBukti) === $folderBukti
                            && in_array(
                                strtolower(pathinfo($fileBukti, PATHINFO_EXTENSION)),
                                ['jpg', 'jpeg', 'png', 'webp'],
                                true
                            )
                        );
                        ?>

                        <?php if ($buktiValid): ?>
                            <a
                                href="<?= asset('uploads/bukti_pembayaran/') ?><?= rawurlencode($namaBukti) ?>"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="btn btn-sm btn-outline-primary mt-2"
                            >
                                <i class="bi bi-image me-1"></i>
                                Lihat Bukti Pembayaran
                            </a>
                        <?php else: ?>
                            <span class="text-danger">Bukti tidak tersedia.</span>
                        <?php endif; ?>
                    </p>
                </div>

            </div>

            <?php if ($detail['status_pembayaran'] === 'Menunggu Verifikasi'): ?>

                <hr>

                <form
                    method="POST"
                    action="<?= url('admin/pembayaran') ?>"
                    data-hk-confirm data-hk-type="confirm" data-hk-title="Verifikasi pembayaran?" data-hk-message="Pastikan dana pembayaran sudah diterima sebelum memverifikasi transaksi ini." data-hk-confirm-text="Ya, Verifikasi"
                >
<?= hk_csrf_field() ?>

                    <input
                        type="hidden"
                        name="id_transaksi"
                        value="<?= (int) $detail['id_transaksi'] ?>"
                    >

                    <button
                        type="submit"
                        name="verifikasi_pembayaran"
                        class="btn btn-success"
                    >
                        <i class="bi bi-check-circle me-1"></i>
                        Verifikasi Pembayaran
                    </button>

                    <button
                        type="button"
                        class="btn btn-outline-danger ms-2"
                        data-bs-toggle="modal"
                        data-bs-target="#modalTolak"
                        data-id="<?= (int) $detail['id_transaksi'] ?>"
                    >
                        <i class="bi bi-x-circle me-1"></i>
                        Tolak
                    </button>

                </form>

            <?php endif; ?>

        </div>

    <?php elseif (isset($_GET['detail'])): ?>

        <div class="alert alert-warning">
            Transaksi yang diminta tidak ditemukan.
        </div>

    <?php endif; ?>

    <!-- TABEL TRANSAKSI -->
    <div class="content-card">

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

            <div>
                <h5 class="fw-bold mb-1">Daftar Transaksi</h5>

                <small class="text-secondary">
                    Menampilkan <?= count($daftarTransaksi) ?>
                    dari <?= number_format($totalHasil, 0, ',', '.') ?> transaksi.
                </small>
            </div>

        </div>

        <!-- PENCARIAN DAN FILTER -->
        <form method="GET" action="<?= url('admin/pembayaran') ?>" class="row g-2 mb-4">

            <div class="col-lg-6">

                <div class="input-group">
                    <span class="input-group-text bg-white">
                        <i class="bi bi-search"></i>
                    </span>

                    <input
                        type="text"
                        name="cari"
                        class="form-control"
                        placeholder="Cari ID transaksi, ID reservasi, atau pelanggan..."
                        value="<?= e($cari) ?>"
                    >
                </div>

            </div>

            <div class="col-lg-3">

                <select name="status" class="form-select">

                    <option value="">Semua Status</option>

                    <?php foreach ($statusTersedia as $status): ?>

                        <option
                            value="<?= e($status) ?>"
                            <?= $filterStatus === $status ? 'selected' : '' ?>
                        >
                            <?= e($status) ?>
                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <div class="col-lg-3 d-flex gap-2">

                <button type="submit" class="btn btn-yellow">
                    <i class="bi bi-search me-1"></i> Cari
                </button>

                <a href="<?= url('admin/pembayaran') ?>" class="btn btn-outline-secondary">
                    Reset
                </a>

            </div>

        </form>

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead>
                    <tr>
                        <th>ID Transaksi</th>
                        <th>Reservasi</th>
                        <th>Pelanggan</th>
                        <th>Tanggal</th>
                        <th>Metode</th>
                        <th>Nominal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (empty($daftarTransaksi)): ?>

                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <i class="bi bi-credit-card text-secondary" style="font-size:38px;"></i>

                            <p class="text-secondary mt-2 mb-0">
                                Data transaksi tidak ditemukan.
                            </p>
                        </td>
                    </tr>

                <?php else: ?>

                    <?php foreach ($daftarTransaksi as $t): ?>

                        <?php
                        $kelasStatus = 'status-menunggu';

                        if ($t['status_pembayaran'] === 'Terverifikasi') {
                            $kelasStatus = 'status-terverifikasi';
                        } elseif ($t['status_pembayaran'] === 'Ditolak') {
                            $kelasStatus = 'status-ditolak';
                        }
                        ?>

                        <tr>

                            <td>
                                <span class="badge text-bg-light">
                                    #<?= (int) $t['id_transaksi'] ?>
                                </span>
                            </td>

                            <td>
                                <strong>
                                    #<?= (int) ($t['id_reservasi'] ?? 0) ?>
                                </strong>

                                <div class="small text-secondary">
                                    <?= e($t['nama_tipe'] ?: '-') ?>
                                </div>
                            </td>

                            <td>
                                <div class="fw-semibold">
                                    <?= e($t['nama_pelanggan'] ?: 'Pelanggan tidak ditemukan') ?>
                                </div>

                                <small class="text-secondary">
                                    <?= e($t['email'] ?: '-') ?>
                                </small>
                            </td>

                            <td>
                                <?= e(tanggalIndonesia($t['tanggal_reservasi'])) ?>
                            </td>

                            <td>
                                <?= e($t['metode_pembayaran'] ?: '-') ?>
                            </td>

                            <td>
                                <strong><?= rupiah($t['total_bayar']) ?></strong>
                            </td>

                            <td>
                                <span class="status <?= $kelasStatus ?>">
                                    <?= e($t['status_pembayaran'] ?: 'Belum diketahui') ?>
                                </span>
                            </td>

                            <td>
                                <div class="d-flex flex-column gap-2">

                                    <a
                                        href="<?= url('admin/pembayaran') ?>?detail=<?= (int) $t['id_transaksi'] ?>"
                                        class="btn btn-sm btn-outline-primary"
                                    >
                                        <i class="bi bi-eye me-1"></i> Detail
                                    </a>

                                    <?php if ($t['status_pembayaran'] === 'Menunggu Verifikasi'): ?>

                                        <form
                                            method="POST"
                                            action="<?= url('admin/pembayaran') ?>"
                                            data-hk-confirm data-hk-type="confirm" data-hk-title="Verifikasi pembayaran?" data-hk-message="Pastikan dana pembayaran sudah diterima sebelum memverifikasi transaksi ini." data-hk-confirm-text="Ya, Verifikasi"
                                        >
<?= hk_csrf_field() ?>

                                            <input
                                                type="hidden"
                                                name="id_transaksi"
                                                value="<?= (int) $t['id_transaksi'] ?>"
                                            >

                                            <button
                                                type="submit"
                                                name="verifikasi_pembayaran"
                                                class="btn btn-sm btn-success w-100"
                                            >
                                                <i class="bi bi-check-lg me-1"></i>
                                                Verifikasi
                                            </button>

                                        </form>

                                        <button
                                            type="button"
                                            class="btn btn-sm btn-outline-danger w-100"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalTolak"
                                            data-id="<?= (int) $t['id_transaksi'] ?>"
                                        >
                                            <i class="bi bi-x-lg me-1"></i>
                                            Tolak
                                        </button>

                                    <?php endif; ?>

                                </div>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

        <!-- PAGINATION -->
        <?php if ($totalHalaman > 1): ?>

            <nav class="mt-4" aria-label="Navigasi halaman">

                <ul class="pagination justify-content-end flex-wrap">

                    <?php
                    $halamanSebelumnya = max(1, $halaman - 1);
                    $halamanBerikutnya = min($totalHalaman, $halaman + 1);
                    ?>

                    <li class="page-item <?= $halaman <= 1 ? 'disabled' : '' ?>">

                        <a
                            class="page-link"
                            href="?cari=<?= urlencode($cari) ?>&status=<?= urlencode($filterStatus) ?>&halaman=<?= $halamanSebelumnya ?>"
                        >
                            Sebelumnya
                        </a>

                    </li>

                    <?php for ($i = 1; $i <= $totalHalaman; $i++): ?>

                        <li class="page-item <?= $i === $halaman ? 'active' : '' ?>">

                            <a
                                class="page-link"
                                href="?cari=<?= urlencode($cari) ?>&status=<?= urlencode($filterStatus) ?>&halaman=<?= $i ?>"
                            >
                                <?= $i ?>
                            </a>

                        </li>

                    <?php endfor; ?>

                    <li class="page-item <?= $halaman >= $totalHalaman ? 'disabled' : '' ?>">

                        <a
                            class="page-link"
                            href="?cari=<?= urlencode($cari) ?>&status=<?= urlencode($filterStatus) ?>&halaman=<?= $halamanBerikutnya ?>"
                        >
                            Berikutnya
                        </a>

                    </li>

                </ul>

            </nav>

        <?php endif; ?>

    </div>

    <footer class="text-center text-secondary mt-4 small">
        &copy; <?= date('Y') ?> Hotelku — Admin Panel
    </footer>

</main>

<!-- MODAL TOLAK PEMBAYARAN -->
<div class="modal fade" id="modalTolak" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="<?= url('admin/pembayaran') ?>" data-hk-loading>
<?= hk_csrf_field() ?>
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Tolak Pembayaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?= e(hk_csrf_token()) ?>">
                    <input type="hidden" name="id_transaksi" id="tolakIdTransaksi">
                    <label for="tolakCatatan" class="form-label">Alasan penolakan</label>
                    <textarea class="form-control" id="tolakCatatan" name="catatan_verifikasi" rows="3" maxlength="300" required placeholder="Contoh: nominal transfer tidak sesuai atau bukti tidak terbaca"></textarea>
                    <div class="form-text">Alasan ini dilihat pelanggan, lalu pelanggan dapat mengirim ulang bukti pembayaran.</div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="tolak_pembayaran" class="btn btn-danger"><i class="bi bi-x-lg me-1"></i> Tolak Pembayaran</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

<script>
(function () {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const toggle = document.getElementById('mobileToggle');
    function setSidebar(open) {
        sidebar.classList.toggle('show', open);
        overlay.classList.toggle('show', open);
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    }
    toggle.addEventListener('click', function () {
        setSidebar(!sidebar.classList.contains('show'));
    });
    overlay.addEventListener('click', function () { setSidebar(false); });
    sidebar.querySelectorAll('.nav-link').forEach(function (link) {
        link.addEventListener('click', function () {
            if (window.innerWidth <= 991) setSidebar(false);
        });
    });
})();
</script>
<script>
document.getElementById('modalTolak').addEventListener('show.bs.modal', function (event) {
    document.getElementById('tolakIdTransaksi').value = event.relatedTarget.getAttribute('data-id');
});
</script>
<script src="<?= asset('js/hotelku-modal.js') ?>"></script>
<script src="<?= asset('assets/admin/batik-admin.js') ?>" defer></script>
</body>
</html>