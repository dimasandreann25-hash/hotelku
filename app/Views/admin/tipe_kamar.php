<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kelola Tipe Kamar - Hotelku Admin</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet"
    >
    <link
    href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
    rel="stylesheet"
    >

    <style>
    
    :root {
        --navy: #392817;
        --navy-light: #523b24;
        --gold: #c9a24b;
        --gold-light: #f4e4bc;
        --gold-soft: #fbf3df;
        --background: #faf7f0;
        --white: #ffffff;
        --text: #3b3025;
        --muted: #8f8578;
        --border: #eae1d2;
        --green: #23865b;
        --green-bg: #e3f6eb;
        --blue: #4169c9;
        --blue-bg: #e8efff;
        --red: #c84e4e;
        --red-bg: #ffebeb;
        --orange: #a66c14;
        --orange-bg: #fff1d7;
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
        color: var(--text);
        font-family: 'Inter', 'Segoe UI', Arial, sans-serif;
        font-size: 14px;
    }

    a {
        text-decoration: none;
    }

    /* ========================================
    2. SIDEBAR
    ======================================== */

    .sidebar {
        width: 260px;
        height: 100vh;
        position: fixed;
        top: 0;
        left: 0;
        padding: 25px 17px;
        display: flex;
        flex-direction: column;

        background-color: #302115;
        background-image:
            linear-gradient(
                rgba(48, 33, 21, 0.94),
                rgba(48, 33, 21, 0.97)
            ),
            url("https://www.transparenttextures.com/patterns/black-scales.png");
        background-size: auto, 180px;

        color: white;
        overflow-y: auto;
        z-index: 1000;

        border-right: 1px solid rgba(201, 162, 75, 0.35);
        box-shadow: 5px 0 25px rgba(48, 33, 21, 0.08);

        transition: transform 0.25s ease;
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
        color: #aeb9c8;
        font-size: 9px;
        letter-spacing: 1.5px;
        margin-top: 3px;
    }

    .menu-label {
        color: #9ca3af;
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
        color: #c7cbd1;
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
        transform: translateX(2px);
    }

    .sidebar .nav-link.active {
        color: var(--gold-light);
        background: rgba(201, 162, 75, .16);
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

    /* MAIN CONTENT */

    .main-content {
        margin-left: 260px;
        min-height: 100vh;
        padding: 28px 32px;
        transition: margin .25s ease;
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

    /* SECTION HEADING */

    .section-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 17px;
    }

    .section-heading h4 {
        color: var(--navy);
        font-size: 16px;
        font-weight: 800;
        margin: 0;
    }

    .section-heading p {
        color: var(--muted);
        font-size: 11px;
        margin: 5px 0 0;
    }

    .section-heading-icon {
        display: grid;
        place-items: center;
        width: 38px;
        height: 38px;
        border-radius: 11px;
        background: var(--gold-soft);
        color: #a77c30;
        font-size: 18px;
    }

    /* STATISTICS */

    .stat-card {
        position: relative;
        display: flex;
        align-items: center;
        gap: 15px;
        width: 100%;
        height: 100%;
        min-height: 130px;
        padding: 21px;
        background: white;
        border: 1px solid var(--border);
        border-radius: 16px;
        box-shadow: 0 6px 23px rgba(25,27,32,.035);
        overflow: hidden;
        transition: transform .22s ease, box-shadow .22s ease;
    }

    .stat-card::after {
        content: "";
        position: absolute;
        left: 20px;
        right: 20px;
        bottom: 0;
        height: 3px;
        background: var(--gold);
        border-radius: 5px 5px 0 0;
        transform: scaleX(0);
        transform-origin: left;
        transition: transform .22s ease;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 13px 28px rgba(25,27,32,.075);
    }

    .stat-card:hover::after {
        transform: scaleX(1);
    }

    .stat-icon {
        width: 52px;
        height: 52px;
        flex: 0 0 52px;
        display: grid;
        place-items: center;
        border-radius: 15px;
        font-size: 23px;
    }

    /* Warna ikon statistik */
    .stat-card:nth-child(1) .stat-icon {
        background: #fff1c7;
        color: #a87913;
    }

    .stat-card:nth-child(2) .stat-icon {
        background: #e4f4e9;
        color: #268454;
    }

    .stat-card:nth-child(3) .stat-icon {
        background: #e8edff;
        color: #4d64bd;
    }

    .icon-blue {
        background: var(--blue-bg);
        color: var(--blue);
    }

    .icon-green {
        background: var(--green-bg);
        color: var(--green);
    }

    .icon-red {
        background: var(--red-bg);
        color: var(--red);
    }

    .icon-yellow {
        background: #fbf0d4;
        color: #9b7027;
    }

    .stat-info {
        flex: 1;
        min-width: 0;
    }

    .stat-label {
        color: var(--muted);
        font-size: 11px;
        font-weight: 500;
        line-height: 1.6;
        margin: 0 0 7px;
    }

    .stat-number {
        color: var(--navy);
        font-size: 27px;
        font-weight: 800;
        line-height: 1.3;
        letter-spacing: -.5px;
        margin: 0;
        overflow-wrap: anywhere;
    }

    .stat-description {
        display: block;
        color: #9ba3af;
        font-size: 9px;
        line-height: 1.6;
        margin-top: 7px;
    }

    /* CONTENT CARDS */

    .content-card {
        margin-top: 27px;
        padding: 24px;
        background: white;
        border: 1px solid var(--border);
        border-radius: 18px;
        box-shadow: 0 6px 23px rgba(25,27,32,.035);
    }

    .content-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 22px;
    }

    .content-title {
        display: flex;
        align-items: center;
        gap: 10px;
        color: var(--navy);
        font-size: 15px;
        font-weight: 800;
        margin: 0;
    }

    .content-title i {
        color: #b58c40;
        font-size: 19px;
    }

    .content-description {
        color: var(--muted);
        font-size: 11px;
        line-height: 1.7;
        margin: 6px 0 0;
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

    .form-control:focus,
    .form-select:focus {
        border-color: var(--gold);
        box-shadow: 0 0 0 .2rem rgba(201,162,75,.15);
    }

    textarea.form-control {
        resize: vertical;
    }

    .input-group .form-control {
        border-radius: 0 9px 9px 0;
    }

    .input-group-text {
        background: var(--gold-soft);
        color: #876524;
        font-weight: 700;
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
        font-size: 12px;
    }

    /* SEARCH */

    .search-form .form-control {
        min-height: 42px;
    }

    .search-form .btn {
        min-height: 42px;
    }

    /* TABLE */

    .table-responsive {
        width: 100%;
        overflow-x: auto;
        border: 1px solid var(--border);
        border-radius: 12px;
    }

    .table {
        min-width: 850px;
        margin-bottom: 0;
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

    .type-icon {
        width: 40px;
        height: 40px;
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 11px;
        background: var(--gold-soft);
        color: #a77c30;
        font-size: 19px;
    }

    .type-name {
        color: var(--navy);
        font-weight: 700;
    }

    .price-text {
        color: #9a742f !important;
        font-weight: 800;
        white-space: nowrap;
    }

    .description-cell {
        min-width: 180px;
        max-width: 300px;
        white-space: normal;
        line-height: 1.8 !important;
    }

    .badge-room-count {
        display: inline-flex;
        padding: 7px 10px;
        background: var(--gold-soft);
        color: #876524;
        border-radius: 8px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    /* NOTIFICATION */

    .alert {
        border: none;
        border-radius: 12px;
        font-size: 12px;
    }

    .alert-success {
        background: var(--green-bg);
        color: var(--green);
    }

    .alert-danger {
        background: var(--red-bg);
        color: var(--red);
    }

    /* EMPTY STATE */

    .empty-state {
        padding: 36px 20px;
        text-align: center;
        color: var(--muted);
        white-space: normal;
        line-height: 1.8;
    }

    .empty-state i {
        display: block;
        margin-bottom: 12px;
        color: var(--gold);
        font-size: 35px;
    }

    .empty-state strong {
        display: block;
        color: var(--navy);
        font-size: 12px;
        margin-bottom: 4px;
    }

    .empty-state span {
        font-size: 11px;
    }

    /* FOOTER */

    .footer {
        margin-top: 30px;
        padding: 20px 0 5px;
        color: #9ba2ae;
        font-size: 10px;
        text-align: center;
        border-top: 1px solid var(--border);
    }

    /* RESPONSIVE SIDEBAR */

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
            font-size: 21px;
        }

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
            backdrop-filter: blur(2px);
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
        }

        .topbar-left {
            align-items: flex-start;
            gap: 10px;
        }

        .topbar h2 {
            font-size: 19px;
        }

        .topbar-description {
            font-size: 10px;
        }

        .admin-profile {
            padding: 5px;
            border-radius: 12px;
        }

        .admin-profile-details {
            display: none;
        }

        .admin-avatar {
            width: 36px;
            height: 36px;
        }

        .stat-card {
            min-height: 110px;
            padding: 16px;
        }

        .stat-number {
            font-size: 23px;
        }

        .content-card {
            padding: 17px 13px;
            border-radius: 15px;
        }

        .content-card-header {
            align-items: flex-start;
        }
    }


    .page-heading-icon {
        display: inline-block;
        vertical-align: -0.08em;
        opacity: .92;
        font-size: .92em;
    }
</style>
    <link rel="stylesheet" href="<?= asset('assets/admin/batik-theme.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/hotelku-modal.css') ?>">
    <link rel="stylesheet" href="<?= asset('assets/admin/admin-bali.css') ?>?v=<?= (int) (@filemtime(PUBLIC_PATH . '/assets/admin/admin-bali.css') ?: time()) ?>">
    <script>try{if(localStorage.getItem("hotelku_theme")==="dark")document.documentElement.setAttribute("data-theme","dark")}catch(e){}</script>
</head>

<body>

<div class="sidebar-overlay" id="sidebarOverlay"></div>

<aside class="sidebar" id="sidebar">

    <div class="brand">
        <div class="brand-icon">
            <i class="bi bi-buildings-fill"></i>
        </div>

        <div>
            <h1 class="brand-name">HOTELKU</h1>
            <div class="brand-subtitle">HOTEL MANAGEMENT</div>
        </div>
    </div>

    <div class="menu-label">Menu Utama</div>

    <nav class="sidebar-menu">

        <a class="nav-link" href="<?= url('admin/dashboard') ?>">
            <i class="bi bi-grid-1x2-fill"></i>
            <span>Dashboard</span>
        </a>

        <a class="nav-link" href="<?= url('admin/kamar') ?>">
            <i class="bi bi-door-closed-fill"></i>
            <span>Data Kamar</span>
        </a>

        <a class="nav-link active" href="<?= url('admin/tipe_kamar') ?>">
            <i class="bi bi-grid-fill"></i>
            <span>Tipe Kamar</span>
        </a>

        <a class="nav-link" href="<?= url('admin/pelanggan') ?>">
            <i class="bi bi-people-fill"></i>
            <span>Pelanggan</span>
        </a>

        <a class="nav-link" href="<?= url('admin/reservasi') ?>">
            <i class="bi bi-calendar-check-fill"></i>
            <span>Reservasi</span>
        </a>

        <a class="nav-link" href="<?= url('admin/pengajuan') ?>">
            <i class="bi bi-arrow-left-right"></i>
            <span>Pengajuan</span>
        </a>

        <a class="nav-link" href="<?= url('admin/pembayaran') ?>">
            <i class="bi bi-credit-card-fill"></i>
            <span>Pembayaran</span>
        </a>

        <a class="nav-link" href="<?= url('admin/biaya_tambahan') ?>">
            <i class="bi bi-receipt"></i>
            <span>Biaya Tambahan</span>
        </a>

        <a class="nav-link" href="<?= url('admin/layanan') ?>">
            <i class="bi bi-bell"></i>
            <span>Layanan Hotel</span>
        </a>

        <a class="nav-link" href="<?= url('admin/karyawan') ?>">
            <i class="bi bi-person-badge-fill"></i>
            <span>Data Karyawan</span>
        </a>

        <a class="nav-link" href="<?= url('admin/laporan') ?>">
            <i class="bi bi-bar-chart-fill"></i>
            <span>Laporan</span>
        </a>

    </nav>

    <hr class="sidebar-divider">

    <div class="menu-label">Pengaturan</div>

    <nav class="sidebar-menu">
        <a class="nav-link" href="<?= url('admin/profil') ?>"><i class="bi bi-person-circle"></i><span>Profil Saya</span></a>
        <a class="nav-link" href="<?= url('admin/pengaturan') ?>">
            <i class="bi bi-gear-fill"></i>
            <span>Pengaturan</span>
        </a>
    </nav>

    <div class="sidebar-bottom">
        <a
            class="nav-link logout-link"
            href="<?= url('auth/logout') ?>"
            data-hk-confirm
            data-hk-type="warning"
            data-hk-title="Keluar dari akun?"
            data-hk-message="Sesi admin Anda akan diakhiri. Anda perlu masuk kembali untuk melanjutkan."
            data-hk-confirm-text="Ya, Keluar"
        >
            <i class="bi bi-box-arrow-left"></i>
            <span>Keluar dari Akun</span>
        </a>
    </div>

</aside>

<main class="main-content">
<header class="topbar">

    <div class="topbar-left">

        <button
            class="mobile-toggle"
            id="mobileToggle"
            type="button"
            aria-label="Buka menu navigasi"
            aria-expanded="false"
        >
            <i class="bi bi-list"></i>
        </button>

        <div>
            <h2><i class="bi bi-grid-fill me-2 page-heading-icon" aria-hidden="true"></i>Data Tipe Kamar</h2>

            <p class="topbar-description">
                Kelola kategori, kapasitas, dan harga kamar Hotelku.
            </p>
        </div>

    </div>

    <div class="topbar-right">

        <div class="date-badge">
            <i class="bi bi-calendar3"></i>
            <span><?= e($tanggalHariIni) ?></span>
        </div>

        <div class="admin-profile">

            <div class="admin-avatar">
                <i class="bi bi-person-fill"></i>
            </div>

            <div class="admin-profile-details">
                <div class="admin-profile-name">
                    <?= e($namaAdmin) ?>
                </div>

                <div class="admin-profile-role">
                    Administrator
                </div>
            </div>

        </div>

    </div>

</header>

    <!-- NOTIFIKASI -->
    <?= hk_flash_render($pesan, $jenisPesan, 'Tindakan tidak dapat diproses') ?>

    <!-- STATISTIK -->
<div class="row g-3 mb-4">

    <!-- TOTAL TIPE KAMAR -->
    <div class="col-12 col-md-6 col-xl-4">
        <div class="stat-card">

            <div class="stat-icon">
                <i class="bi bi-building"></i>
            </div>

            <div>
                <h3 class="stat-number">
                    <?= number_format($totalTipe, 0, ',', '.') ?>
                </h3>

                <p class="stat-label">
                    Tipe Kamar Ditampilkan
                </p>
            </div>

        </div>
    </div>

    <!-- JUMLAH KAMAR -->
    <div class="col-12 col-md-6 col-xl-4">
        <div class="stat-card">

            <div class="stat-icon">
                <i class="bi bi-door-closed"></i>
            </div>

            <div>
                <h3 class="stat-number">
                    <?= number_format($totalKamar, 0, ',', '.') ?>
                </h3>

                <p class="stat-label">
                    Jumlah Kamar
                </p>
            </div>

        </div>
    </div>

    <!-- RENTANG HARGA -->
    <div class="col-12 col-md-6 col-xl-4">
        <div class="stat-card">

            <div class="stat-icon">
                <i class="bi bi-cash-stack"></i>
            </div>

            <div>
                <?php if ($totalTipe > 0): ?>

                    <h3 class="stat-number" style="font-size: 18px;">
                        <?= rupiahRingkas($hargaTermurah) ?>
                    </h3>

                    <p class="stat-label">
                        s.d. <?= rupiahRingkas($hargaTermahal) ?> / malam
                    </p>

                <?php else: ?>

                    <h3 class="stat-number" style="font-size: 18px;">
                        Belum ada data
                    </h3>

                    <p class="stat-label">
                        Rentang harga kamar
                    </p>

                <?php endif; ?>
            </div>

        </div>
    </div>

</div>

    <!-- FORM TAMBAH / EDIT -->
    <section class="content-card" id="form-tipe">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <h5 class="fw-bold mb-0">
                <i class="bi bi-<?= $modeEdit ? 'pencil-square' : 'plus-circle' ?> me-2"></i>

                <?= $modeEdit ? 'Edit Tipe Kamar' : 'Tambah Tipe Kamar' ?>
            </h5>

            <?php if ($modeEdit): ?>
                <a
                    href="<?= url('admin/tipe_kamar') ?>"
                    class="btn btn-outline-secondary btn-sm"
                >
                    <i class="bi bi-x-circle me-1"></i>
                    Batal Edit
                </a>
            <?php endif; ?>

        </div>

        <form
            method="POST"
            action="<?= url('admin/tipe_kamar') ?>"
            data-hk-loading
            data-hk-loading-text="Menyimpan data tipe kamar…"
        >
            <?= hk_csrf_field() ?>

            <input
                type="hidden"
                name="aksi"
                value="<?= $modeEdit ? 'edit' : 'tambah' ?>"
            >

            <?php if ($modeEdit): ?>
                <input
                    type="hidden"
                    name="id_tipe_kamar"
                    value="<?= (int) $tipeEdit['id_tipe_kamar'] ?>"
                >
            <?php endif; ?>

            <div class="row g-3">

                <div class="col-md-6">

                    <label class="form-label">
                        Nama Tipe Kamar
                    </label>

                    <input
                        type="text"
                        name="nama_tipe"
                        class="form-control"
                        placeholder="Contoh: Standard, Deluxe, Suite"
                        maxlength="100"
                        required
                        value="<?= $modeEdit ? e($tipeEdit['nama_tipe']) : '' ?>"
                    >

                </div>

                <div class="col-md-3">

                    <label class="form-label">
                        Kapasitas Tamu
                    </label>

                    <div class="input-group">

                        <input
                            type="number"
                            name="kapasitas"
                            class="form-control"
                            min="1"
                            required
                            placeholder="Contoh: 2"
                            value="<?= $modeEdit ? e($tipeEdit['kapasitas']) : '' ?>"
                        >

                        <span class="input-group-text">
                            Orang
                        </span>

                    </div>

                </div>

                <div class="col-md-3">

                    <label class="form-label">
                        Harga per Malam
                    </label>

                    <div class="input-group">

                        <span class="input-group-text">Rp</span>

                        <input
                            type="number"
                            name="harga_permalam"
                            class="form-control"
                            min="0"
                            step="0.01"
                            required
                            placeholder="Contoh: 350000"
                            value="<?= $modeEdit ? e($tipeEdit['harga_permalam']) : '' ?>"
                        >

                    </div>

                    <small class="text-secondary">
                        Masukkan angka tanpa pemisah ribuan.
                    </small>

                </div>

                <div class="col-12">

                    <label class="form-label">
                        Deskripsi Tipe Kamar
                    </label>

                    <textarea
                        name="deskripsi"
                        class="form-control"
                        rows="4"
                        placeholder="Tuliskan fasilitas dan deskripsi tipe kamar..."
                    ><?= $modeEdit ? e($tipeEdit['deskripsi'] ?? '') : '' ?></textarea>

                </div>

                <div class="col-12">

                    <button
                        type="submit"
                        class="btn btn-yellow"
                    >
                        <i class="bi bi-save me-1"></i>

                        <?= $modeEdit ? 'Simpan Perubahan' : 'Tambah Tipe Kamar' ?>
                    </button>

                    <?php if ($modeEdit): ?>
                        <a
                            href="<?= url('admin/tipe_kamar') ?>"
                            class="btn btn-outline-secondary ms-1"
                        >
                            Batal
                        </a>
                    <?php endif; ?>

                </div>

            </div>

        </form>

    </section>

    <!-- DAFTAR TIPE KAMAR -->
    <section class="content-card">

        <div class="mb-4">
            <h5 class="fw-bold mb-1">Daftar Tipe Kamar</h5>

            <div class="text-secondary small">
                Daftar kategori kamar yang tersedia di Hotelku
            </div>
        </div>

        <!-- PENCARIAN -->
        <form
            method="GET"
            action="<?= url('admin/tipe_kamar') ?>"
            class="row g-2 mb-4"
        >

            <div class="col-md-6">

                <input
                    type="text"
                    name="cari"
                    class="form-control"
                    placeholder="Cari nama atau deskripsi tipe kamar..."
                    value="<?= e($pencarian) ?>"
                >

            </div>

            <div class="col-md-3">

                <button
                    type="submit"
                    class="btn btn-yellow"
                >
                    <i class="bi bi-search me-1"></i>
                    Cari
                </button>

                <a
                    href="<?= url('admin/tipe_kamar') ?>"
                    class="btn btn-outline-secondary"
                >
                    Reset
                </a>

            </div>

        </form>

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Tipe</th>
                        <th>Kapasitas</th>
                        <th>Harga/Malam</th>
                        <th>Jumlah Kamar</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (count($daftarTipe) > 0): ?>

                        <?php foreach ($daftarTipe as $index => $tipe): ?>

                            <tr>

                                <td>
                                    <?= $index + 1 ?>
                                </td>

                                <td>
                                    <div class="d-flex align-items-center gap-2">

                                        <div class="type-icon">
                                            <i class="bi bi-building"></i>
                                        </div>

                                        <div>
                                            <div class="fw-bold">
                                                <?= e($tipe['nama_tipe']) ?>
                                            </div>

                                            <small class="text-secondary">
                                                ID: <?= (int) $tipe['id_tipe_kamar'] ?>
                                            </small>
                                        </div>

                                    </div>
                                </td>

                                <td>
                                    <i class="bi bi-people me-1 text-secondary"></i>

                                    <?= e($tipe['kapasitas'] ?? '-') ?>
                                    orang
                                </td>

                                <td class="price-text">
                                    <?= rupiahRingkas($tipe['harga_permalam']) ?>
                                </td>

                                <td>
                                    <span class="badge bg-warning-subtle text-dark">
                                        <?= (int) $tipe['jumlah_kamar'] ?> kamar
                                    </span>
                                </td>

                                <td class="description-cell">
                                    <?php if (!empty($tipe['deskripsi'])): ?>

                                        <?= nl2br(e($tipe['deskripsi'])) ?>

                                    <?php else: ?>

                                        <span class="text-secondary">
                                            Belum ada deskripsi
                                        </span>

                                    <?php endif; ?>
                                </td>

                                <td>
                                    <div class="d-flex gap-2">

                                        <a
                                            href="<?= url('admin/tipe_kamar') ?>?edit=<?= (int) $tipe['id_tipe_kamar'] ?>#form-tipe"
                                            class="btn btn-sm btn-outline-primary"
                                            title="Edit tipe kamar"
                                        >
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <?php
                                        $detailHapus = [
                                            ['Kapasitas', (int) $tipe['kapasitas'] . ' tamu'],
                                            ['Harga / malam', rupiahRingkas($tipe['harga_permalam'])],
                                            ['Kamar terkait', (int) $tipe['jumlah_kamar']],
                                            ['Reservasi terkait', (int) $tipe['jumlah_reservasi']],
                                            ['Favorit pelanggan', (int) $tipe['jumlah_favorit']],
                                        ];

                                        if ((int) $tipe['jumlah_kamar'] > 0 || (int) $tipe['jumlah_reservasi'] > 0) {
                                            $dampakHapus = 'Tipe ini masih dipakai oleh kamar atau riwayat reservasi, sehingga sistem akan menolak penghapusan.';
                                        } elseif ((int) $tipe['jumlah_favorit'] > 0) {
                                            $dampakHapus = 'Daftar favorit pelanggan yang memuat tipe ini ikut terhapus secara otomatis.';
                                        } else {
                                            $dampakHapus = 'Tipe ini belum dipakai data lain. Penghapusan tidak dapat dibatalkan.';
                                        }
                                        ?>
                                        <form
                                            method="POST"
                                            action="<?= url('admin/tipe_kamar') ?>"
                                            data-hk-delete
                                            data-hk-entity="Tipe kamar"
                                            data-hk-name="<?= e($tipe['nama_tipe']) ?>"
                                            data-hk-details="<?= e(json_encode($detailHapus, JSON_UNESCAPED_UNICODE)) ?>"
                                            data-hk-impact="<?= e($dampakHapus) ?>"
                                        >
                                            <?= hk_csrf_field() ?>

                                            <input
                                                type="hidden"
                                                name="aksi"
                                                value="hapus"
                                            >

                                            <input
                                                type="hidden"
                                                name="id_tipe_kamar"
                                                value="<?= (int) $tipe['id_tipe_kamar'] ?>"
                                            >

                                            <button
                                                type="submit"
                                                class="btn btn-sm btn-outline-danger"
                                                title="Hapus tipe kamar"
                                            >
                                                <i class="bi bi-trash"></i>
                                            </button>

                                        </form>

                                    </div>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="7" class="text-center py-5">

                                <i class="bi bi-inbox fs-1 text-secondary"></i>

                                <p class="text-secondary mt-2 mb-0">
                                    Belum ada tipe kamar atau data pencarian tidak ditemukan.
                                </p>

                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

        <div class="text-secondary small mt-3">
            Menampilkan <?= count($daftarTipe) ?> tipe kamar.
        </div>

    </section>

    <footer class="text-center text-secondary small py-3">
        &copy; <?= date('Y') ?> Hotelku Admin Panel
    </footer>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Buka/tutup sidebar pada perangkat tablet dan ponsel.
    document.addEventListener('DOMContentLoaded', function () {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const toggle = document.getElementById('mobileToggle');

        function setSidebar(open) {
            if (!sidebar || !overlay || !toggle) return;
            sidebar.classList.toggle('show', open);
            overlay.classList.toggle('show', open);
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            document.body.style.overflow = open ? 'hidden' : '';
        }

        if (toggle) {
            toggle.addEventListener('click', function () {
                setSidebar(!sidebar.classList.contains('show'));
            });
        }

        if (overlay) {
            overlay.addEventListener('click', function () {
                setSidebar(false);
            });
        }

        document.querySelectorAll('#sidebar .nav-link').forEach(function (link) {
            link.addEventListener('click', function () {
                if (window.innerWidth <= 991) setSidebar(false);
            });
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth > 991) setSidebar(false);
        });
    });
</script>

<script src="<?= asset('js/hotelku-modal.js') ?>"></script>
<script src="<?= asset('assets/admin/batik-admin.js') ?>" defer></script>
</body>
</html>