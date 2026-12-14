<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Reservasi - Hotelku Admin</title>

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

/* Status reservasi */
.status { display:inline-flex; align-items:center; border-radius:20px; padding:6px 10px; font-size:11px; font-weight:700; white-space:nowrap; }
.status-menunggu { background:#fff1d7; color:#a66c14; }
.status-konfirmasi { background:#e3f6eb; color:#23865b; }
.status-selesai { background:#e8efff; color:#4169c9; }
.status-ditolak { background:#fde8e8; color:#c0392b; }
.status-checkin { background:#e6f4fb; color:#1f7aa5; }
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
        <a class="nav-link active" href="<?= url('admin/reservasi') ?>"><i class="bi bi-calendar-check-fill"></i><span>Reservasi</span></a>
        <a class="nav-link" href="<?= url('admin/pengajuan') ?>"><i class="bi bi-arrow-left-right"></i><span>Pengajuan</span></a>
        <a class="nav-link" href="<?= url('admin/pembayaran') ?>"><i class="bi bi-credit-card-fill"></i><span>Pembayaran</span></a>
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
                <h2><i class="bi bi-calendar-check-fill me-2 page-heading-icon" aria-hidden="true"></i>Data Reservasi</h2>
                <p class="topbar-description">Pantau pemesanan kamar dan kelola status reservasi.</p>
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

    <!-- NOTIFIKASI -->
    <?= hk_flash_render($pesan, $jenisPesan) ?>

    <!-- STATISTIK -->
    <div class="row g-3 mb-4">

        <div class="col-md-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="bi bi-calendar2-week"></i>
                </div>

                <div>
                    <h3><?= number_format($totalReservasi, 0, ',', '.') ?></h3>
                    <p>Total reservasi</p>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="bi bi-hourglass-split"></i>
                </div>

                <div>
                    <h3><?= number_format((int) $statistik['menunggu_pembayaran'], 0, ',', '.') ?></h3>
                    <p>Menunggu konfirmasi</p>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="bi bi-check-circle"></i>
                </div>

                <div>
                    <h3><?= number_format((int) $statistik['dikonfirmasi'], 0, ',', '.') ?></h3>
                    <p>Dikonfirmasi</p>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="bi bi-flag"></i>
                </div>

                <div>
                    <h3><?= number_format((int) $statistik['selesai'], 0, ',', '.') ?></h3>
                    <p>Selesai</p>
                </div>
            </div>
        </div>

    </div>

    <!-- DETAIL RESERVASI -->
    <?php if ($detail): ?>

        <div class="content-card mb-4">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">

                <h5 class="fw-bold mb-0">
                    <i class="bi bi-card-list me-2"></i>
                    Detail Reservasi #<?= (int) $detail['id_reservasi'] ?>
                </h5>

                <a href="<?= url('admin/reservasi') ?>" class="btn btn-outline-secondary btn-sm">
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

                    <h6 class="fw-bold mb-3">Informasi Reservasi</h6>

                    <p class="mb-2">
                        <span class="text-secondary">Tipe kamar:</span><br>
                        <strong><?= e($detail['nama_tipe'] ?: '-') ?></strong>
                    </p>

                    <p class="mb-2">
                        <span class="text-secondary">Check-in:</span><br>
                        <?= e(tanggalIndonesia($detail['tanggal_checkin'])) ?>
                    </p>

                    <p class="mb-2">
                        <span class="text-secondary">Check-out:</span><br>
                        <?= e(tanggalIndonesia($detail['tanggal_checkout'])) ?>
                    </p>

                    <p class="mb-2">
                        <span class="text-secondary">Lama menginap:</span><br>
                        <?= (int) ($detail['lama_menginap'] ?? 0) ?> malam
                    </p>

                    <p class="mb-2">
                        <span class="text-secondary">Petugas:</span><br>
                        <?= e($detail['nama_karyawan'] ?: 'Belum ditentukan') ?>
                    </p>

                    <p class="mb-2">
                        <span class="text-secondary">Status:</span><br>
                        <strong><?= e($detail['status_reservasi'] ?: '-') ?></strong>
                    </p>

                </div>

            </div>

            <hr>

            <h6 class="fw-bold mb-3">Data Tamu</h6>

            <?php if (empty($detailTamu)): ?>
                <p class="text-secondary small">
                    Belum ada data tamu untuk reservasi ini (dibuat sebelum form data tamu tersedia).
                </p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Identitas</th>
                                <th>Telepon</th>
                                <th>Email</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($detailTamu as $tamuItem): ?>
                                <tr>
                                    <td><?= e($tamuItem['nama_tamu']) ?></td>
                                    <td>
                                        <?php if (!empty($tamuItem['no_identitas'])): ?>
                                            <?= e($tamuItem['jenis_identitas']) ?>: <?= e($tamuItem['no_identitas']) ?>
                                        <?php else: ?>-<?php endif; ?>
                                    </td>
                                    <td><?= e($tamuItem['no_telepon'] ?: '-') ?></td>
                                    <td><?= e($tamuItem['email'] ?: '-') ?></td>
                                    <td>
                                        <?= $tamuItem['tamu_utama'] ? '<strong>Tamu utama</strong>' : 'Tamu tambahan' ?>
                                        <?php if (!empty($tamuItem['permintaan_khusus'])): ?>
                                            <div class="small text-secondary"><?= e($tamuItem['permintaan_khusus']) ?></div>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>

            <?php if (!empty($detailBiaya)): ?>
                <h6 class="fw-bold mb-3">Biaya Tambahan</h6>

                <div class="table-responsive mb-3">
                    <table class="table table-bordered align-middle">
                        <thead>
                            <tr>
                                <th>Jenis</th>
                                <th>Keterangan</th>
                                <th>Jumlah</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($detailBiaya as $biayaItem): ?>
                                <tr>
                                    <td><?= e($biayaItem['jenis']) ?></td>
                                    <td><?= e($biayaItem['keterangan'] ?: '-') ?></td>
                                    <td><?= rupiah($biayaItem['jumlah']) ?></td>
                                    <td><?= e($biayaItem['status']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <a href="<?= url('admin/biaya_tambahan') ?>" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-receipt me-1"></i> Kelola biaya tambahan
                </a>
            <?php endif; ?>

            <hr>

            <h6 class="fw-bold mb-3">Kamar yang Dipesan</h6>

            <div class="table-responsive">
                <table class="table table-bordered align-middle">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nomor Kamar</th>
                            <th>Status Kamar</th>
                            <th>Harga per Malam</th>
                            <th>Jumlah Malam</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (empty($detailKamar)): ?>

                        <tr>
                            <td colspan="6" class="text-center text-secondary">
                                Belum ada detail kamar pada reservasi ini.
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php $nomor = 1; ?>

                        <?php foreach ($detailKamar as $kamar): ?>

                            <tr>
                                <td><?= $nomor++ ?></td>

                                <td>
                                    <?= e($kamar['nomor_kamar'] ?: ('Kamar #' . $kamar['id_kamar'])) ?>
                                </td>

                                <td><?= e($kamar['status_kamar'] ?: '-') ?></td>

                                <td><?= rupiah($kamar['harga_permalam']) ?></td>

                                <td><?= (int) $kamar['jumlah_malam'] ?> malam</td>

                                <td>
                                    <?= rupiah(
                                        (float) $kamar['harga_permalam']
                                        * (int) $kamar['jumlah_malam']
                                    ) ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                    </tbody>

                </table>
            </div>

            <div class="row g-3 mt-3">

                <div class="col-md-6">
                    <div class="p-3 rounded bg-light">
                        <small class="text-secondary">Total dari detail kamar</small>

                        <?php
                        $totalDetailKamar = 0;

                        foreach ($detailKamar as $kamar) {
                            $totalDetailKamar +=
                                (float) $kamar['harga_permalam']
                                * (int) $kamar['jumlah_malam'];
                        }
                        ?>

                        <h5 class="fw-bold mt-1 mb-0">
                            <?= rupiah($totalDetailKamar) ?>
                        </h5>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="p-3 rounded bg-light">
                        <small class="text-secondary">Status pembayaran</small>

                        <?php if (empty($daftarPembayaran)): ?>

                            <h6 class="mt-2 mb-0">Belum ada transaksi</h6>

                        <?php else: ?>

                            <?php foreach ($daftarPembayaran as $bayar): ?>

                                <div class="border-bottom py-2">
                                    <strong>
                                        <?= e($bayar['status_pembayaran'] ?: 'Belum diketahui') ?>
                                    </strong>

                                    <div class="small text-secondary">
                                        <?= e($bayar['metode_pembayaran'] ?: '-') ?>
                                        · <?= rupiah($bayar['total_bayar']) ?>
                                    </div>
                                </div>

                            <?php endforeach; ?>

                        <?php endif; ?>

                    </div>
                </div>

            </div>

        </div>

    <?php elseif (isset($_GET['detail'])): ?>

        <div class="alert alert-warning">
            Reservasi yang diminta tidak ditemukan.
        </div>

    <?php endif; ?>

    <!-- DAFTAR RESERVASI -->
    <div class="content-card">

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

            <div>
                <h5 class="fw-bold mb-1">Daftar Reservasi</h5>

                <small class="text-secondary">
                    Menampilkan <?= count($daftarReservasi) ?>
                    dari <?= number_format($totalHasil, 0, ',', '.') ?> reservasi.
                </small>
            </div>

        </div>

        <!-- PENCARIAN DAN FILTER -->
        <form method="GET" action="<?= url('admin/reservasi') ?>" class="row g-2 mb-4">

            <div class="col-lg-6">

                <div class="input-group">
                    <span class="input-group-text bg-white">
                        <i class="bi bi-search"></i>
                    </span>

                    <input
                        type="text"
                        name="cari"
                        class="form-control"
                        placeholder="Cari ID, nama pelanggan, atau email..."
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

                <a href="<?= url('admin/reservasi') ?>" class="btn btn-outline-secondary">
                    Reset
                </a>

            </div>

        </form>

        <!-- TABEL -->
        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Pelanggan</th>
                        <th>Tipe Kamar</th>
                        <th>Tanggal Menginap</th>
                        <th>Lama</th>
                        <th>Total Bayar</th>
                        <th>Status Reservasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (empty($daftarReservasi)): ?>

                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <i class="bi bi-calendar-x text-secondary" style="font-size:38px;"></i>

                            <p class="text-secondary mt-2 mb-0">
                                Data reservasi tidak ditemukan.
                            </p>
                        </td>
                    </tr>

                <?php else: ?>

                    <?php foreach ($daftarReservasi as $r): ?>

                        <?php
                        $kelasStatus = 'status-menunggu';

                        if ($r['status_reservasi'] === 'Dikonfirmasi') {
                            $kelasStatus = 'status-konfirmasi';
                        } elseif ($r['status_reservasi'] === 'Selesai') {
                            $kelasStatus = 'status-selesai';
                        } elseif ($r['status_reservasi'] === 'Check-in') {
                            $kelasStatus = 'status-checkin';
                        } elseif (in_array($r['status_reservasi'], ['Ditolak', 'Dibatalkan'], true)) {
                            $kelasStatus = 'status-ditolak';
                        }
                        ?>

                        <tr>

                            <td>
                                <span class="badge text-bg-light">
                                    #<?= (int) $r['id_reservasi'] ?>
                                </span>
                            </td>

                            <td>
                                <div class="fw-semibold">
                                    <?= e($r['nama_pelanggan'] ?: 'Pelanggan tidak ditemukan') ?>
                                </div>

                                <small class="text-secondary">
                                    <?= e($r['email'] ?: '-') ?>
                                </small>
                            </td>

                            <td>
                                <?= e($r['nama_tipe'] ?: '-') ?>

                                <?php if ((int) $r['jumlah_kamar'] > 0): ?>
                                    <div class="small text-secondary">
                                        <?= (int) $r['jumlah_kamar'] ?> kamar
                                    </div>
                                <?php endif; ?>
                            </td>

                            <td>
                                <div>
                                    <small class="text-secondary">Masuk</small><br>
                                    <?= e(tanggalIndonesia($r['tanggal_checkin'])) ?>
                                </div>

                                <div class="mt-1">
                                    <small class="text-secondary">Keluar</small><br>
                                    <?= e(tanggalIndonesia($r['tanggal_checkout'])) ?>
                                </div>
                            </td>

                            <td>
                                <?= (int) ($r['lama_menginap'] ?? 0) ?> malam
                            </td>

                            <td>
                                <strong><?= rupiah($r['total_bayar']) ?></strong>

                                <?php if (!empty($r['status_pembayaran'])): ?>
                                    <div class="small text-secondary">
                                        <?= e($r['status_pembayaran']) ?>
                                    </div>
                                <?php endif; ?>
                            </td>

                            <td>
                                <span class="status <?= $kelasStatus ?>">
                                    <?= e($r['status_reservasi'] ?: 'Belum ditentukan') ?>
                                </span>
                            </td>

                            <td>
                                <div class="d-flex flex-column gap-2">

                                    <a
                                        href="<?= url('admin/reservasi') ?>?detail=<?= (int) $r['id_reservasi'] ?>"
                                        class="btn btn-sm btn-outline-primary"
                                    >
                                        <i class="bi bi-eye me-1"></i> Detail
                                    </a>

                                    <?php if ($r['status_reservasi'] !== 'Selesai'): ?>

                                        <button
                                            type="button"
                                            class="btn btn-sm btn-outline-warning"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalStatus"
                                            data-id="<?= (int) $r['id_reservasi'] ?>"
                                            data-status="<?= e($r['status_reservasi']) ?>"
                                        >
                                            <i class="bi bi-pencil-square me-1"></i> Status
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

<!-- MODAL UBAH STATUS -->
<div class="modal fade" id="modalStatus" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <form method="POST" action="<?= url('admin/reservasi') ?>" data-hk-loading>
<?= hk_csrf_field() ?>

                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Ubah Status Reservasi</h5>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                    ></button>
                </div>

                <div class="modal-body">

                    <input
                        type="hidden"
                        name="id_reservasi"
                        id="statusIdReservasi"
                    >

                    <label class="form-label">Status Reservasi</label>

                    <select
                        name="status_reservasi"
                        id="statusReservasi"
                        class="form-select"
                        required
                    >

                        <?php foreach ($statusTersedia as $status): ?>

                            <option value="<?= e($status) ?>">
                                <?= e($status) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                    <div class="alert alert-info small mt-3 mb-0">
                        Alur status: Menunggu Konfirmasi, Dikonfirmasi, Check-in, lalu Selesai.
                        Saat ditandai Selesai, biaya layanan dan keterlambatan dibuat otomatis dan
                        semua biaya tambahan harus lunas lebih dulu. Perubahan status di halaman ini
                        tidak otomatis mengubah status kamar atau status pembayaran.
                    </div>

                </div>

                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-outline-secondary"
                        data-bs-dismiss="modal"
                    >
                        Batal
                    </button>

                    <button
                        type="submit"
                        name="ubah_status"
                        class="btn btn-yellow"
                    ><i class="bi bi-save me-1" aria-hidden="true"></i> Simpan Status</button>

                </div>

            </form>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

<script>
const sidebar = document.getElementById('sidebar');
const sidebarOverlay = document.getElementById('sidebarOverlay');
const mobileToggle = document.getElementById('mobileToggle');
function setSidebar(open) { sidebar.classList.toggle('show', open); sidebarOverlay.classList.toggle('show', open); mobileToggle.setAttribute('aria-expanded', open ? 'true' : 'false'); }
mobileToggle.addEventListener('click', function () { setSidebar(!sidebar.classList.contains('show')); });
sidebarOverlay.addEventListener('click', function () { setSidebar(false); });
sidebar.querySelectorAll('.nav-link').forEach(function (link) { link.addEventListener('click', function () { if (window.innerWidth <= 991) setSidebar(false); }); });

const modalStatus = document.getElementById('modalStatus');

modalStatus.addEventListener('show.bs.modal', function (event) {
    const tombol = event.relatedTarget;

    document.getElementById('statusIdReservasi').value =
        tombol.getAttribute('data-id');

    document.getElementById('statusReservasi').value =
        tombol.getAttribute('data-status');
});
</script>

<script src="<?= asset('js/hotelku-modal.js') ?>"></script>
<script src="<?= asset('assets/admin/batik-admin.js') ?>" defer></script>
</body>
</html>