<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Laporan Admin - Hotelku</title>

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

/* Elemen khusus laporan */
.filter-card { background:#fff; border:1px solid var(--border); padding:20px; border-radius:16px; margin-bottom:24px; box-shadow:0 6px 23px rgba(25,27,32,.035); }
.chart-container { position:relative; height:320px; }
.report-icon { width:42px; height:42px; display:grid; place-items:center; border-radius:12px; background:var(--gold-soft); color:#a77c30; font-size:20px; }
.text-money { color:var(--navy); font-weight:700; white-space:nowrap; }
.section-title { color:var(--navy); font-size:15px; font-weight:800; margin:0 0 5px; }
.page-heading-icon { display:inline-block; vertical-align:-.08em; color:var(--gold); font-size:.92em; }
.badge.text-bg-warning { background:var(--gold-soft)!important; color:#76591f!important; }
@media print { .sidebar,.sidebar-overlay,.mobile-toggle,.filter-card,.topbar-right { display:none!important; } .main-content { margin:0!important; padding:0!important; } .content-card { box-shadow:none!important; break-inside:avoid; } }</style>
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
        <a class="nav-link" href="<?= url('admin/pembayaran') ?>"><i class="bi bi-credit-card-fill"></i><span>Pembayaran</span></a>
        <a class="nav-link" href="<?= url('admin/biaya_tambahan') ?>"><i class="bi bi-receipt"></i><span>Biaya Tambahan</span></a>
        <a class="nav-link" href="<?= url('admin/layanan') ?>"><i class="bi bi-bell"></i><span>Layanan Hotel</span></a>
        <a class="nav-link" href="<?= url('admin/karyawan') ?>"><i class="bi bi-person-badge-fill"></i><span>Data Karyawan</span></a>
        <a class="nav-link active" href="<?= url('admin/laporan') ?>"><i class="bi bi-bar-chart-fill"></i><span>Laporan</span></a>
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

    <!-- TOPBAR -->
<header class="topbar">
        <div class="topbar-left">
            <button class="mobile-toggle" id="mobileToggle" type="button" aria-label="Buka menu navigasi" aria-expanded="false"><i class="bi bi-list"></i></button>
            <div>
                <h2><i class="bi bi-bar-chart-fill me-2 page-heading-icon" aria-hidden="true"></i>Laporan Hotel</h2>
                <p class="topbar-description">Ringkasan reservasi, pembayaran, dan aktivitas hotel.</p>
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

    <!-- FILTER -->
    <div class="filter-card no-print">

        <form method="GET" action="<?= url('admin/laporan') ?>">

            <div class="row g-3 align-items-end">

                <div class="col-12 col-md-6 col-xl-3">

                    <label class="form-label">
                        Tanggal Mulai
                    </label>

                    <input
                        type="date"
                        name="tanggal_mulai"
                        class="form-control"
                        value="<?= e($tanggalMulai) ?>"
                        required
                    >

                </div>

                <div class="col-12 col-md-6 col-xl-3">

                    <label class="form-label">
                        Tanggal Akhir
                    </label>

                    <input
                        type="date"
                        name="tanggal_akhir"
                        class="form-control"
                        value="<?= e($tanggalAkhir) ?>"
                        required
                    >

                </div>

                <div class="col-12 col-md-6 col-xl-3">

                    <label class="form-label">
                        Status Reservasi
                    </label>

                    <select
                        name="status"
                        class="form-select"
                    >

                        <option value="">
                            Semua Status
                        </option>

                        <?php foreach ($daftarStatus as $status): ?>

                            <option
                                value="<?= e($status) ?>"
                                <?= $filterStatus === $status
                                    ? 'selected'
                                    : '' ?>
                            >
                                <?= e($status) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

                <div class="col-12 col-md-6 col-xl-3">

                    <label class="form-label">
                        Cari Reservasi
                    </label>

                    <input
                        type="search"
                        name="q"
                        class="form-control"
                        placeholder="Nama, email, ID reservasi..."
                        value="<?= e($pencarian) ?>"
                    >

                </div>

                <div class="col-12 d-flex flex-wrap gap-2">

                    <button
                        type="submit"
                        class="btn btn-yellow"
                    >
                        <i class="bi bi-funnel me-1"></i>
                        Terapkan Filter
                    </button>

                    <a
                        href="<?= url('admin/laporan') ?>"
                        class="btn btn-outline-secondary"
                    >
                        <i class="bi bi-arrow-counterclockwise me-1"></i>
                        Reset
                    </a>

                    <button
                        type="button"
                        class="btn btn-outline-dark"
                        onclick="window.print()"
                    >
                        <i class="bi bi-printer me-1"></i>
                        Cetak
                    </button>

                    <a
                        href="?<?= e(http_build_query([
                            'tanggal_mulai' => $tanggalMulai,
                            'tanggal_akhir' => $tanggalAkhir,
                            'status' => $filterStatus,
                            'q' => $pencarian,
                            'export' => 'csv'
                        ])) ?>"
                        class="btn btn-success"
                    >
                        <i class="bi bi-file-earmark-spreadsheet me-1"></i>
                        Ekspor CSV
                    </a>

                </div>

            </div>

        </form>

    </div>


    <!-- JUDUL PERIODE -->
    <div class="mb-3">

        <h5 class="fw-bold">
            Ringkasan Laporan
        </h5>

        <div class="text-secondary small">
            Periode check-in:
            <?= tanggalIndonesia($tanggalMulai) ?>
            sampai
            <?= tanggalIndonesia($tanggalAkhir) ?>
        </div>

    </div>


    <!-- STATISTIK -->
    <div class="row g-3 mb-4">

        <div class="col-12 col-md-6 col-xl-3">

            <div class="stat-card">

                <div class="stat-icon">
                    <i class="bi bi-calendar-check"></i>
                </div>

                <div>
                    <h3>
                        <?= number_format(
                            (int) $statistikReservasi['total_reservasi'],
                            0,
                            ',',
                            '.'
                        ) ?>
                    </h3>

                    <p>Total Reservasi</p>
                </div>

            </div>

        </div>


        <div class="col-12 col-md-6 col-xl-3">

            <div class="stat-card">

                <div class="stat-icon">
                    <i class="bi bi-cash-stack"></i>
                </div>

                <div>
                    <h3 class="stat-value">
                        <?= rupiah(
                            $statistikPendapatan['total_pendapatan']
                        ) ?>
                    </h3>

                    <p>Pendapatan Terverifikasi<br><small>termasuk biaya tambahan <?= rupiah($biayaTambahanLunas) ?></small></p>
                </div>

            </div>

        </div>


        <div class="col-12 col-md-6 col-xl-3">

            <div class="stat-card">

                <div class="stat-icon">
                    <i class="bi bi-people"></i>
                </div>

                <div>
                    <h3>
                        <?= number_format(
                            $totalPelanggan,
                            0,
                            ',',
                            '.'
                        ) ?>
                    </h3>

                    <p>Total Pelanggan</p>
                </div>

            </div>

        </div>


        <div class="col-12 col-md-6 col-xl-3">

            <div class="stat-card">

                <div class="stat-icon">
                    <i class="bi bi-door-closed"></i>
                </div>

                <div>
                    <h3>
                        <?= number_format(
                            (int) $statistikKamar['total_kamar'],
                            0,
                            ',',
                            '.'
                        ) ?>
                    </h3>

                    <p>Total Kamar</p>

                </div>

            </div>

        </div>

    </div>


    <!-- STATISTIK TAMBAHAN -->
    <div class="row g-3 mb-4">

        <div class="col-12 col-md-6">

            <div class="content-card">

                <div class="d-flex align-items-center gap-3">

                    <div class="report-icon">
                        <i class="bi bi-check-circle"></i>
                    </div>

                    <div>
                        <div class="text-secondary small">
                            Reservasi Tidak Dibatalkan
                        </div>

                        <h4 class="fw-bold mb-0">
                            <?= number_format(
                                (int) $statistikReservasi['reservasi_aktif'],
                                0,
                                ',',
                                '.'
                            ) ?>
                        </h4>
                    </div>

                </div>

            </div>

        </div>


        <div class="col-12 col-md-6">

            <div class="content-card">

                <div class="d-flex align-items-center gap-3">

                    <div class="report-icon">
                        <i class="bi bi-door-open"></i>
                    </div>

                    <div>
                        <div class="text-secondary small">
                            Kamar Tersedia
                        </div>

                        <h4 class="fw-bold mb-0">
                            <?= number_format(
                                (int) $statistikKamar['kamar_tersedia'],
                                0,
                                ',',
                                '.'
                            ) ?>
                        </h4>

                        <small class="text-secondary">
                            Kamar terisi:
                            <?= number_format(
                                (int) $statistikKamar['kamar_terisi'],
                                0,
                                ',',
                                '.'
                            ) ?>
                        </small>
                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- GRAFIK -->
    <div class="content-card">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>
                <h5 class="section-title">
                    Grafik Aktivitas Hotel
                </h5>

                <p class="text-secondary small mb-0">
                    Tren enam bulan terakhir.
                </p>
            </div>

            <i class="bi bi-bar-chart-line fs-3 text-warning"></i>

        </div>

        <div class="chart-container">
            <canvas id="grafikHotel"></canvas>
        </div>

    </div>


    <!-- TABEL RESERVASI -->
    <div class="content-card">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

            <div>
                <h5 class="section-title">
                    Laporan Reservasi
                </h5>

                <p class="text-secondary small mb-0">
                    Daftar reservasi berdasarkan filter yang dipilih.
                </p>
            </div>

            <span class="badge text-bg-warning">
                <?= count($laporan) ?> data
            </span>

        </div>


        <div class="table-responsive">

            <table class="table table-hover table-bordered align-middle">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Pelanggan</th>
                        <th>Tipe Kamar</th>
                        <th>Nomor Kamar</th>
                        <th>Check-in</th>
                        <th>Check-out</th>
                        <th>Malam</th>
                        <th>Status Reservasi</th>
                        <th>Total Tagihan</th>
                        <th>Pembayaran Terverifikasi</th>
                        <th>Status Pembayaran</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (empty($laporan)): ?>

                        <tr>
                            <td colspan="11" class="text-center py-5">

                                <i class="bi bi-inbox fs-1 text-secondary"></i>

                                <p class="mt-2 mb-0">
                                    Tidak ada data reservasi pada periode ini.
                                </p>

                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($laporan as $item): ?>

                            <tr>

                                <td>
                                    #<?= (int) $item['id_reservasi'] ?>
                                </td>

                                <td>
                                    <div class="fw-semibold">
                                        <?= e($item['nama_pelanggan'] ?? '-') ?>
                                    </div>

                                    <small class="text-secondary">
                                        <?= e($item['email'] ?? '-') ?>
                                    </small>
                                </td>

                                <td>
                                    <?= e($item['nama_tipe'] ?? '-') ?>
                                </td>

                                <td>
                                    <?= e($item['nomor_kamar']) ?>
                                </td>

                                <td>
                                    <?= tanggalIndonesia(
                                        $item['tanggal_checkin']
                                    ) ?>
                                </td>

                                <td>
                                    <?= tanggalIndonesia(
                                        $item['tanggal_checkout']
                                    ) ?>
                                </td>

                                <td>
                                    <?= (int) ($item['lama_menginap'] ?? 0) ?>
                                </td>

                                <td>
                                    <span class="badge text-bg-<?= e(
                                        labelStatus(
                                            $item['status_reservasi']
                                        )
                                    ) ?>">
                                        <?= e(
                                            $item['status_reservasi']
                                        ) ?>
                                    </span>
                                </td>

                                <td class="text-money">
                                    <?= rupiah(
                                        $item['total_tagihan']
                                    ) ?>
                                </td>

                                <td class="text-money">
                                    <?= rupiah(
                                        $item['total_terverifikasi']
                                    ) ?>
                                </td>

                                <td>
                                    <span class="badge text-bg-<?= e(
                                        labelStatus(
                                            $item['status_pembayaran']
                                        )
                                    ) ?>">
                                        <?= e(
                                            $item['status_pembayaran']
                                        ) ?>
                                    </span>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>


    <!-- TABEL PEMBAYARAN -->
    <div class="content-card">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">

            <div>
                <h5 class="section-title">
                    Laporan Pembayaran
                </h5>

                <p class="text-secondary small mb-0">
                    Transaksi berdasarkan tanggal pembayaran yang tercatat.
                </p>
            </div>

            <span class="badge text-bg-warning">
                <?= count($laporanPembayaran) ?> transaksi
            </span>

        </div>


        <div class="table-responsive">

            <table class="table table-hover table-bordered align-middle">

                <thead>
                    <tr>
                        <th>ID Transaksi</th>
                        <th>ID Reservasi</th>
                        <th>Nama Pelanggan</th>
                        <th>Tanggal</th>
                        <th>Metode Pembayaran</th>
                        <th>Total Bayar</th>
                        <th>Status Pembayaran</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (empty($laporanPembayaran)): ?>

                        <tr>
                            <td colspan="7" class="text-center py-4">
                                Tidak ada transaksi pada periode ini.
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($laporanPembayaran as $item): ?>

                            <tr>

                                <td>
                                    #<?= (int) $item['id_transaksi'] ?>
                                </td>

                                <td>
                                    #<?= (int) $item['id_reservasi'] ?>
                                </td>

                                <td>
                                    <?= e(
                                        $item['nama_pelanggan'] ?? '-'
                                    ) ?>
                                </td>

                                <td>
                                    <?= tanggalIndonesia(
                                        $item['tanggal_reservasi']
                                    ) ?>
                                </td>

                                <td>
                                    <?= e(
                                        $item['metode_pembayaran']
                                    ) ?>
                                </td>

                                <td class="text-money">
                                    <?= rupiah(
                                        $item['total_bayar']
                                    ) ?>
                                </td>

                                <td>
                                    <span class="badge text-bg-<?= e(
                                        labelStatus(
                                            $item['status_pembayaran']
                                        )
                                    ) ?>">
                                        <?= e(
                                            $item['status_pembayaran']
                                        ) ?>
                                    </span>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>


    <!-- FOOTER -->
    <footer class="text-center text-secondary mt-4 mb-3 small">

        <p>
            &copy; <?= date('Y') ?> Hotelku.
            Laporan Administrasi Hotel.
        </p>

        <p>
            Dicetak pada:
            <?= date('d-m-Y H:i') ?>
        </p>

    </footer>

</main>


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

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const bulan = <?= json_encode(
        $grafikBulan,
        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
    ) ?>;

    const reservasi = <?= json_encode($grafikReservasi) ?>;

    const pendapatan = <?= json_encode($grafikPendapatan) ?>;

    const canvas = document.getElementById('grafikHotel');

    new Chart(canvas, {
        type: 'bar',

        data: {
            labels: bulan,

            datasets: [
                {
                    label: 'Jumlah Reservasi',
                    data: reservasi,
                    backgroundColor: '#c9a24b',
                    borderRadius: 5,
                    yAxisID: 'y'
                },
                {
                    label: 'Pendapatan Terverifikasi (Rp)',
                    data: pendapatan,
                    type: 'line',
                    borderColor: '#198754',
                    backgroundColor: '#198754',
                    tension: 0.3,
                    pointRadius: 4,
                    yAxisID: 'y1'
                }
            ]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            interaction: {
                mode: 'index',
                intersect: false
            },

            plugins: {
                legend: {
                    position: 'bottom'
                },

                tooltip: {
                    callbacks: {
                        label: function(context) {
                            if (context.datasetIndex === 1) {
                                return context.dataset.label + ': Rp ' +
                                    Number(context.raw).toLocaleString('id-ID');
                            }

                            return context.dataset.label + ': ' +
                                Number(context.raw).toLocaleString('id-ID');
                        }
                    }
                }
            },

            scales: {
                y: {
                    beginAtZero: true,
                    position: 'left',
                    title: {
                        display: true,
                        text: 'Jumlah Reservasi'
                    },
                    ticks: {
                        precision: 0
                    }
                },

                y1: {
                    beginAtZero: true,
                    position: 'right',
                    title: {
                        display: true,
                        text: 'Pendapatan (Rp)'
                    },
                    grid: {
                        drawOnChartArea: false
                    }
                }
            }
        }
    });
</script>

<script src="<?= asset('js/hotelku-modal.js') ?>"></script>
<script src="<?= asset('assets/admin/batik-admin.js') ?>" defer></script>
</body>
</html>