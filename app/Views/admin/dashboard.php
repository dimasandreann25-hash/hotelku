<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Dashboard Admin | Hotelku</title>

    <!-- Bootstrap -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- Bootstrap Icons -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet"
    >

    <!-- Google Font -->
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    <style>

    /* ========================================
       1. GLOBAL
    ======================================== */

    :root {
    /* WARNA UTAMA GOLD LUXURY */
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

        background: linear-gradient(
            135deg,
            #f7e6b9,
            var(--gold)
        );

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
        color: #8190a3;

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

        color: #b9c3d0;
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

        background: linear-gradient(
            100deg,
            rgba(212,175,101,.20),
            rgba(212,175,101,.05)
        );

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


    /* ========================================
       3. MAIN CONTENT
    ======================================== */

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


    /* ========================================
       4. WELCOME BANNER
    ======================================== */

    .welcome-banner {
        position: relative;

        min-height: 255px;
        display: flex;
        align-items: center;

        overflow: hidden;

        padding: 34px;
        margin-bottom: 28px;

        border-radius: 21px;

        background-color: var(--navy);

        /*
          Foto akan dibaca dari:
          hotel_reservasi/assets/img/hotel-banner.jpg
        */

        background-color: #392817;

        background-image:
            linear-gradient(
                90deg,
                rgba(38, 25, 14, 0.93) 0%,
                rgba(38, 25, 14, 0.75) 48%,
                rgba(38, 25, 14, 0.18) 100%
            ),
            url("https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1800&q=85");

        background-size: cover;
        background-position: center 55%;
        background-repeat: no-repeat;

        box-shadow: 0 14px 32px rgba(16,28,44,.13);
    }

    .welcome-content {
        position: relative;
        z-index: 2;

        width: 100%;
        max-width: 570px;
    }

    .welcome-label {
        display: inline-flex;
        align-items: center;
        gap: 8px;

        margin-bottom: 16px;

        color: var(--gold-light);
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 2px;
    }

    .welcome-label i {
        font-size: 15px;
    }

    .welcome-banner h2 {
        color: white;

        font-size: clamp(25px, 3vw, 35px);
        line-height: 1.25;
        font-weight: 800;
        letter-spacing: -.7px;

        margin-bottom: 12px;
    }

    .welcome-banner p {
        color: #dce3eb;

        font-size: 12px;
        line-height: 1.9;

        max-width: 450px;
        margin-bottom: 0;
    }

    .welcome-decoration {
        position: absolute;
        right: 35px;
        bottom: -35px;

        color: rgba(255,255,255,.15);
        font-size: 175px;

        pointer-events: none;
    }


    /* ========================================
       5. SECTION HEADING
    ======================================== */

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


    /* ========================================
       6. STATISTIC CARDS
    ======================================== */

    .stat-card {
        position: relative;

        display: flex;
        align-items: center;
        gap: 15px;

        width: 100%;
        height: 100%;
        min-height: 130px;

        padding: 21px;

        background: linear-gradient(
            90deg,
            #a77c30,
            #f1d58d,
            #c9a24b
        );

        box-shadow: 0 6px 23px rgba(25,27,32,.035);

        overflow: hidden;

        transition:
            transform .22s ease,
            box-shadow .22s ease;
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

        font-size: 29px;
        font-weight: 800;
        line-height: 1.2;
        letter-spacing: -.8px;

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


    /* ========================================
       7. CONTENT CARDS
    ======================================== */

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

    .view-all {
        display: inline-flex;
        align-items: center;
        gap: 7px;

        color: #9a742f;

        font-size: 11px;
        font-weight: 700;

        white-space: nowrap;
    }

    .view-all:hover {
        color: var(--navy);
    }


    /* ========================================
       8. TABLE
    ======================================== */

    .table-responsive {
        width: 100%;

        overflow-x: auto;

        border: 1px solid var(--border);
        border-radius: 12px;
    }

    .table {
        min-width: 600px;

        margin-bottom: 0;

        vertical-align: middle;
        white-space: nowrap;
    }

    .table thead th {
        padding: 15px 14px;

        background: #faf9f6;

        color: #7d8796;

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

        border-bottom: 1px solid #f0f1f5;
    }

    .table tbody tr:last-child td {
        border-bottom: none;
    }

    .table tbody tr:hover td {
        background: #fffcf5;
    }

    .reservation-id {
        color: #a17a31;
        font-weight: 800;
    }

    .customer-name {
        color: var(--navy);
        font-weight: 700;
    }

    .badge-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;

        padding: 7px 10px;

        border-radius: 8px;

        font-size: 10px;
        font-weight: 700;

        white-space: nowrap;
    }

    .status-waiting {
        background: var(--orange-bg);
        color: var(--orange);
    }

    .status-success {
        background: var(--green-bg);
        color: var(--green);
    }

    .status-other {
        background: var(--blue-bg);
        color: var(--blue);
    }

    .payment-amount {
        color: var(--navy);
        font-weight: 800;
    }


    /* ========================================
       9. EMPTY STATE
    ======================================== */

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


    /* ========================================
       10. FOOTER
    ======================================== */

    .footer {
        margin-top: 30px;
        padding: 20px 0 5px;

        color: #9ba2ae;
        font-size: 10px;

        text-align: center;

        border-top: 1px solid #e9ebf1;
    }


    /* ========================================
       11. RESPONSIVE
    ======================================== */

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
            font-size: 25px;
        }

        .date-badge {
            display: none;
        }

    }

    @media (max-width: 991px) {

        .sidebar {
            width: 260px;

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

        .welcome-banner {
            min-height: 235px;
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

        .topbar-right {
            gap: 0;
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

        .welcome-banner {
            min-height: 220px;

            padding: 24px 21px;

            border-radius: 16px;

            background-position: center;
        }

        .welcome-banner h2 {
            font-size: 25px;
        }

        .welcome-banner p {
            font-size: 11px;
        }

        .welcome-decoration {
            right: 5px;
            bottom: -25px;
            font-size: 120px;
        }

        .section-heading h4 {
            font-size: 14px;
        }

        .stat-card {
            min-height: 110px;
            padding: 16px;
        }

        .stat-number {
            font-size: 25px;
        }

        .stat-description {
            font-size: 9px;
        }

        .content-card {
            padding: 17px 13px;
            border-radius: 15px;
        }

        .content-card-header {
            align-items: flex-start;
        }

        .content-title {
            font-size: 13px;
        }

        .content-description {
            font-size: 10px;
        }

        .view-all {
            font-size: 10px;
        }

    }

    </style>

    <link rel="stylesheet" href="<?= asset('assets/admin/batik-theme.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/hotelku-modal.css') ?>">
    <link rel="stylesheet" href="<?= asset('assets/admin/admin-bali.css') ?>?v=<?= (int) (@filemtime(PUBLIC_PATH . '/assets/admin/admin-bali.css') ?: time()) ?>">
    <script>try{if(localStorage.getItem("hotelku_theme")==="dark")document.documentElement.setAttribute("data-theme","dark")}catch(e){}</script>
</head>

<body>


<!-- ========================================
     SIDEBAR
======================================== -->

<div
    class="sidebar-overlay"
    id="sidebarOverlay"
></div>

<aside class="sidebar" id="sidebar">

    <div class="brand">

        <div class="brand-icon">
            <i class="bi bi-buildings-fill"></i>
        </div>

        <div>
            <h1 class="brand-name">HOTELKU</h1>
            <div class="brand-subtitle">
                HOTEL MANAGEMENT
            </div>
        </div>

    </div>


    <div class="menu-label">
        Menu Utama
    </div>


    <nav class="sidebar-menu">

        <a
            class="nav-link active"
            href="<?= url('admin/dashboard') ?>"
        >
            <i class="bi bi-grid-1x2-fill"></i>
            <span>Dashboard</span>
        </a>

        <a
            class="nav-link"
            href="<?= url('admin/kamar') ?>"
        >
            <i class="bi bi-door-closed-fill"></i>
            <span>Data Kamar</span>
        </a>

        <a
            class="nav-link"
            href="<?= url('admin/tipe_kamar') ?>"
        >
            <i class="bi bi-grid-fill"></i>
            <span>Tipe Kamar</span>
        </a>

        <a
            class="nav-link"
            href="<?= url('admin/pelanggan') ?>"
        >
            <i class="bi bi-people-fill"></i>
            <span>Pelanggan</span>
        </a>

        <a
            class="nav-link"
            href="<?= url('admin/reservasi') ?>"
        >
            <i class="bi bi-calendar-check-fill"></i>
            <span>Reservasi</span>
        </a>

        <a
            class="nav-link"
            href="<?= url('admin/pengajuan') ?>"
        >
            <i class="bi bi-arrow-left-right"></i>
            <span>Pengajuan</span>
        </a>

        <a
            class="nav-link"
            href="<?= url('admin/pembayaran') ?>"
        >
            <i class="bi bi-credit-card-fill"></i>
            <span>Pembayaran</span>
        </a>

        <a
            class="nav-link"
            href="<?= url('admin/biaya_tambahan') ?>"
        >
            <i class="bi bi-receipt"></i>
            <span>Biaya Tambahan</span>
        </a>

        <a 
        class="nav-link" 
        href="<?= url('admin/layanan') ?>"
        >
        <i class="bi bi-bell"></i>
        <span>Layanan Hotel</span>
        </a>

        <a
            class="nav-link"
            href="<?= url('admin/karyawan') ?>"
        >
            <i class="bi bi-person-badge-fill"></i>
            <span>Data Karyawan</span>
        </a>

        <a
            class="nav-link"
            href="<?= url('admin/laporan') ?>"
        >
            <i class="bi bi-bar-chart-fill"></i>
            <span>Laporan</span>
        </a>

    </nav>


    <hr class="sidebar-divider">


    <div class="menu-label">
        Pengaturan
    </div>


    <nav class="sidebar-menu">

        <a class="nav-link" href="<?= url('admin/profil') ?>"><i class="bi bi-person-circle"></i><span>Profil Saya</span></a>
        <a
            class="nav-link"
            href="<?= url('admin/pengaturan') ?>"
        >
            <i class="bi bi-gear-fill"></i>
            <span>Pengaturan</span>
        </a>

    </nav>


    <div class="sidebar-bottom">

        <a
            class="nav-link logout-link"
            href="<?= url('auth/logout') ?>"
            data-hk-confirm data-hk-type="warning" data-hk-title="Keluar dari akun?" data-hk-message="Sesi admin Anda akan diakhiri. Anda perlu masuk kembali untuk melanjutkan." data-hk-confirm-text="Ya, Keluar"
        >
            <i class="bi bi-box-arrow-left"></i>
            <span>Keluar dari Akun</span>
        </a>

    </div>

</aside>


<!-- ========================================
     MAIN CONTENT
======================================== -->

<main class="main-content">


    <!-- TOPBAR -->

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

                <h2>Dashboard Admin</h2>

                <p class="topbar-description">
                    Ringkasan dan pengelolaan sistem Hotelku.
                </p>

            </div>

        </div>


        <div class="topbar-right">

            <div class="date-badge">

                <i class="bi bi-calendar3"></i>

                <span>
                    <?= e($tanggalHariIni) ?>
                </span>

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



    <!-- ========================================
         WELCOME BANNER
    ======================================== -->

    <section class="welcome-banner">

        <div class="welcome-content">

            <div class="welcome-label">
                <i class="bi bi-stars"></i>
                HOTELKU MANAGEMENT SYSTEM
            </div>

            <h2>
                <?= e($sapaan) ?>,<br>
                <?= e($namaAdmin) ?>!
            </h2>

            <p>
                Selamat datang di dashboard Hotelku.
                Pantau reservasi, kelola kamar, periksa pembayaran,
                dan pastikan operasional hotel berjalan dengan baik.
            </p>

        </div>

        <i class="bi bi-buildings-fill welcome-decoration"></i>

    </section>



    <!-- ========================================
         STATISTIK
    ======================================== -->

    <section class="mb-4">

        <div class="section-heading">

            <div>
                <h4>Ringkasan Hotel</h4>

                <p>
                    Informasi terkini berdasarkan data sistem.
                </p>
            </div>

            <div class="section-heading-icon">
                <i class="bi bi-graph-up-arrow"></i>
            </div>

        </div>


        <div class="row g-3">


            <!-- TOTAL KAMAR -->

            <div class="col-12 col-sm-6 col-xl-3">

                <div class="stat-card">

                    <div class="stat-icon icon-blue">
                        <i class="bi bi-door-closed-fill"></i>
                    </div>

                    <div class="stat-info">

                        <p class="stat-label">
                            Total Kamar
                        </p>

                        <h3 class="stat-number">
                            <?= number_format(
                                $totalKamar,
                                0,
                                ',',
                                '.'
                            ) ?>
                        </h3>

                        <span class="stat-description">
                            Jumlah kamar terdaftar
                        </span>

                    </div>

                </div>

            </div>



            <!-- TOTAL PELANGGAN -->

            <div class="col-12 col-sm-6 col-xl-3">

                <div class="stat-card">

                    <div class="stat-icon icon-green">
                        <i class="bi bi-people-fill"></i>
                    </div>

                    <div class="stat-info">

                        <p class="stat-label">
                            Total Pelanggan
                        </p>

                        <h3 class="stat-number">
                            <?= number_format(
                                $totalPelanggan,
                                0,
                                ',',
                                '.'
                            ) ?>
                        </h3>

                        <span class="stat-description">
                            Pelanggan terdaftar
                        </span>

                    </div>

                </div>

            </div>



            <!-- TOTAL RESERVASI -->

            <div class="col-12 col-sm-6 col-xl-3">

                <div class="stat-card">

                    <div class="stat-icon icon-yellow">
                        <i class="bi bi-calendar-check-fill"></i>
                    </div>

                    <div class="stat-info">

                        <p class="stat-label">
                            Total Reservasi
                        </p>

                        <h3 class="stat-number">
                            <?= number_format(
                                $totalReservasi,
                                0,
                                ',',
                                '.'
                            ) ?>
                        </h3>

                        <span class="stat-description">
                            Seluruh reservasi tercatat
                        </span>

                    </div>

                </div>

            </div>



            <!-- PEMBAYARAN MENUNGGU -->

            <div class="col-12 col-sm-6 col-xl-3">

                <div class="stat-card">

                    <div class="stat-icon icon-red">
                        <i class="bi bi-wallet2"></i>
                    </div>

                    <div class="stat-info">

                        <p class="stat-label">
                            Menunggu Verifikasi
                        </p>

                        <h3 class="stat-number">
                            <?= number_format(
                                $totalPembayaran,
                                0,
                                ',',
                                '.'
                            ) ?>
                        </h3>

                        <span class="stat-description">
                            Pembayaran perlu diperiksa
                        </span>

                    </div>

                </div>

            </div>


        </div>

    </section>



    <!-- ========================================
         RESERVASI TERBARU
    ======================================== -->

    <section
        class="content-card"
        id="reservasi"
    >

        <div class="content-card-header">

            <div>

                <h5 class="content-title">
                    <i class="bi bi-calendar2-week-fill"></i>
                    Reservasi Terbaru
                </h5>

                <p class="content-description">
                    Lima reservasi terakhir yang tercatat dalam sistem.
                </p>

            </div>

            <a
                href="<?= url('admin/reservasi') ?>"
                class="view-all"
            >
                Lihat Semua
                <i class="bi bi-arrow-right"></i>
            </a>

        </div>


        <div class="table-responsive">

            <table class="table">

                <thead>

                    <tr>
                        <th>ID Reservasi</th>
                        <th>Nama Pelanggan</th>
                        <th>Check-in</th>
                        <th>Check-out</th>
                        <th>Status Reservasi</th>
                    </tr>

                </thead>


                <tbody>

                <?php if (
                    $resultReservasi !== false &&
                    count($resultReservasi) > 0
                ): ?>

                    <?php foreach ($resultReservasi as $row): ?>

                        <?php

                        $status = $row['status_reservasi'] ?? '-';

                        $statusLower = strtolower(trim($status));

                        $classStatus = 'status-other';

                        if (
                            strpos($statusLower, 'menunggu') !== false
                        ) {

                            $classStatus = 'status-waiting';

                        } elseif (
                            strpos($statusLower, 'konfirmasi') !== false ||
                            strpos($statusLower, 'check-in') !== false ||
                            strpos($statusLower, 'check in') !== false ||
                            strpos($statusLower, 'selesai') !== false
                        ) {

                            $classStatus = 'status-success';

                        }

                        ?>

                        <tr>

                            <td>
                                <span class="reservation-id">
                                    #<?= e($row['id_reservasi']) ?>
                                </span>
                            </td>

                            <td>
                                <span class="customer-name">
                                    <?= e(
                                        $row['nama_pelanggan']
                                        ?? 'Tidak diketahui'
                                    ) ?>
                                </span>
                            </td>

                            <td>
                                <?= e(
                                    $row['tanggal_checkin'] ?? '-'
                                ) ?>
                            </td>

                            <td>
                                <?= e(
                                    $row['tanggal_checkout'] ?? '-'
                                ) ?>
                            </td>

                            <td>

                                <span class="badge-status <?= e($classStatus) ?>">

                                    <i class="bi bi-circle-fill"
                                       style="font-size:6px"></i>

                                    <?= e($status) ?>

                                </span>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>

                        <td colspan="5">

                            <div class="empty-state">

                                <i class="bi bi-calendar-x"></i>

                                <strong>Belum Ada Reservasi</strong>

                                <span>
                                    Belum ada data reservasi untuk ditampilkan,
                                    atau struktur kolom perlu diperiksa.
                                </span>

                            </div>

                        </td>

                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>



    <!-- ========================================
         PEMBAYARAN MENUNGGU VERIFIKASI
    ======================================== -->

    <section
        class="content-card"
        id="pembayaran"
    >

        <div class="content-card-header">

            <div>

                <h5 class="content-title">
                    <i class="bi bi-credit-card-2-front-fill"></i>
                    Pembayaran Menunggu Verifikasi
                </h5>

                <p class="content-description">
                    Periksa pembayaran pelanggan yang belum diverifikasi.
                </p>

            </div>

            <a
                href="<?= url('admin/pembayaran') ?>"
                class="view-all"
            >
                Kelola Pembayaran
                <i class="bi bi-arrow-right"></i>
            </a>

        </div>


        <div class="table-responsive">

            <table class="table">

                <thead>

                    <tr>
                        <th>ID Reservasi</th>
                        <th>Metode Pembayaran</th>
                        <th>Total Bayar</th>
                        <th>Status Pembayaran</th>
                    </tr>

                </thead>


                <tbody>

                <?php if (
                    $resultPembayaran !== false &&
                    count($resultPembayaran) > 0
                ): ?>

                    <?php foreach ($resultPembayaran as $row): ?>

                        <tr>

                            <td>
                                <span class="reservation-id">
                                    #<?= e($row['id_reservasi']) ?>
                                </span>
                            </td>

                            <td>
                                <?= e(
                                    $row['metode_pembayaran'] ?? '-'
                                ) ?>
                            </td>

                            <td>
                                <span class="payment-amount">
                                    <?= rupiah(
                                        $row['total_bayar'] ?? 0
                                    ) ?>
                                </span>
                            </td>

                            <td>

                                <span class="badge-status status-waiting">

                                    <i class="bi bi-clock-fill"></i>

                                    <?= e(
                                        $row['status_pembayaran'] ?? '-'
                                    ) ?>

                                </span>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>

                        <td colspan="4">

                            <div class="empty-state">

                                <i class="bi bi-check-circle"></i>

                                <strong>Tidak Ada Pembayaran Tertunda</strong>

                                <span>
                                    Saat ini tidak ada pembayaran yang
                                    menunggu verifikasi, atau data belum tersedia.
                                </span>

                            </div>

                        </td>

                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>



    <!-- ========================================
         FOOTER
    ======================================== -->

    <footer class="footer">

        &copy; <?= date('Y') ?> Hotelku Management System.

        Dirancang untuk pengelolaan hotel yang lebih mudah.

    </footer>


</main>


<!-- ========================================
     JAVASCRIPT
======================================== -->

<script>

document.addEventListener('DOMContentLoaded', function () {

    const mobileToggle = document.getElementById('mobileToggle');
    const sidebar = document.getElementById('sidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    function bukaSidebar() {

        sidebar.classList.add('show');
        sidebarOverlay.classList.add('show');

        mobileToggle.setAttribute('aria-expanded', 'true');

    }

    function tutupSidebar() {

        sidebar.classList.remove('show');
        sidebarOverlay.classList.remove('show');

        mobileToggle.setAttribute('aria-expanded', 'false');

    }

    mobileToggle.addEventListener('click', function () {

        if (sidebar.classList.contains('show')) {
            tutupSidebar();
        } else {
            bukaSidebar();
        }

    });

    sidebarOverlay.addEventListener('click', tutupSidebar);

    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape') {
            tutupSidebar();
        }

    });

    sidebar.querySelectorAll('.nav-link').forEach(function (link) {

        link.addEventListener('click', function () {

            if (window.innerWidth <= 991) {
                tutupSidebar();
            }

        });

    });

});

</script>

<script src="<?= asset('js/hotelku-modal.js') ?>"></script>
<script src="<?= asset('assets/admin/batik-admin.js') ?>" defer></script>
</body>
</html>