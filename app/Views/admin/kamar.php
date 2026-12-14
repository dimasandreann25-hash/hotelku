<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Kamar | Hotelku</title>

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
            color: #b5a58f;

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

            color: #d0c6b9;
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

        .sidebar-overlay {
            display: none;
        }


        /* ========================================
           3. MAIN CONTENT DAN TOPBAR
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


        /* ========================================
           4. SECTION HEADING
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
           5. STATISTIC CARDS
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

            background: white;

            border: 1px solid var(--border);
            border-radius: 17px;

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
           6. CONTENT CARD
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


        /* ========================================
           7. FORM DAN TOMBOL
        ======================================== */

        .form-label {
            color: var(--navy);
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .form-control,
        .form-select {
            min-height: 44px;

            border: 1px solid var(--border);
            border-radius: 10px;

            color: var(--text);
            font-family: inherit;
            font-size: 12px;

            background-color: #fff;

            transition: border-color .2s, box-shadow .2s;
        }

        textarea.form-control {
            min-height: 100px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--gold);
            box-shadow: 0 0 0 .2rem rgba(201,162,75,.15);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;

            min-height: 40px;

            padding: 10px 16px;

            border-radius: 10px;

            font-family: inherit;
            font-size: 11px;
            font-weight: 700;

            transition: all .2s ease;
        }

        .btn-gold {
            background: linear-gradient(
                135deg,
                #d9b765,
                #b88c36
            );

            color: #302115;
            border: 1px solid #c9a24b;
        }

        .btn-gold:hover {
            background: linear-gradient(
                135deg,
                #c9a24b,
                #a78032
            );

            color: #302115;
            transform: translateY(-1px);
        }

        .btn-light-custom {
            background: #fff;
            color: var(--text);
            border: 1px solid var(--border);
        }

        .btn-light-custom:hover {
            background: var(--gold-soft);
            border-color: var(--gold);
            color: var(--navy);
        }

        .btn-edit {
            background: var(--blue-bg);
            color: var(--blue);
            border: 1px solid transparent;
        }

        .btn-edit:hover {
            background: #d8e3ff;
            color: #294da9;
        }

        .btn-delete {
            background: var(--red-bg);
            color: var(--red);
            border: 1px solid transparent;
        }

        .btn-delete:hover {
            background: #ffdada;
            color: #a52d2d;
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
            min-width: 900px;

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

        .room-number {
            color: #a17a31;
            font-weight: 800;
        }

        .room-type {
            color: var(--navy);
            font-weight: 700;
        }

        .room-price {
            color: var(--navy);
            font-weight: 800;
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

        .status-tersedia {
            background: var(--green-bg);
            color: var(--green);
        }

        .status-terisi {
            background: var(--orange-bg);
            color: var(--orange);
        }

        .status-perawatan {
            background: var(--red-bg);
            color: var(--red);
        }

        .status-other {
            background: var(--blue-bg);
            color: var(--blue);
        }

        .action-buttons {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .action-buttons .btn {
            min-height: 34px;
            padding: 7px 10px;
        }


        /* ========================================
           9. FILTER
        ======================================== */

        .filter-form {
            display: grid;
            grid-template-columns: minmax(180px, 1fr) 190px auto auto;
            gap: 10px;
            align-items: end;
        }

        .search-box {
            position: relative;
        }

        .search-box > i {
            position: absolute;
            left: 13px;
            top: 50%;

            color: var(--muted);

            transform: translateY(-50%);
            pointer-events: none;
        }

        .search-box .form-control {
            padding-left: 37px;
        }


        /* ========================================
           10. ALERT DAN EMPTY STATE
        ======================================== */

        .alert {
            border-radius: 12px;
            font-size: 12px;
            line-height: 1.7;
        }

        .alert-success {
            background: var(--green-bg);
            color: var(--green);
            border-color: #c9ebd7;
        }

        .alert-danger {
            background: var(--red-bg);
            color: #a52d2d;
            border-color: #f3cccc;
        }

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
           11. FOOTER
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
           12. RESPONSIVE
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

            .filter-form {
                grid-template-columns: minmax(150px, 1fr) 170px auto auto;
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

            .filter-form {
                grid-template-columns: 1fr 1fr;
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

            .filter-form {
                grid-template-columns: 1fr;
            }

            .action-buttons {
                flex-wrap: wrap;
            }
        }
    
    /* Ikon judul halaman Hotelku */
    .page-title-icon {
        display: inline-block;
        margin-right: .35rem;
        vertical-align: -0.08em;
        font-size: 1em;
        opacity: .95;
    }
    .page-title i.bi { line-height: 1; }
    
</style>
    <link rel="stylesheet" href="<?= asset('assets/admin/batik-theme.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/hotelku-modal.css') ?>">
    <link rel="stylesheet" href="<?= asset('assets/admin/admin-bali.css') ?>?v=<?= (int) (@filemtime(PUBLIC_PATH . '/assets/admin/admin-bali.css') ?: time()) ?>">
    <script>try{if(localStorage.getItem("hotelku_theme")==="dark")document.documentElement.setAttribute("data-theme","dark")}catch(e){}</script>
</head>
<body>

<!-- SIDEBAR OVERLAY -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- SIDEBAR -->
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

        <a class="nav-link active" href="<?= url('admin/kamar') ?>">
            <i class="bi bi-door-closed-fill"></i>
            <span>Data Kamar</span>
        </a>

        <a class="nav-link" href="<?= url('admin/tipe_kamar') ?>">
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
            data-hk-confirm data-hk-type="warning" data-hk-title="Keluar dari akun?" data-hk-message="Sesi admin Anda akan diakhiri. Anda perlu masuk kembali untuk melanjutkan." data-hk-confirm-text="Ya, Keluar"
        >
            <i class="bi bi-box-arrow-left"></i>
            <span>Keluar dari Akun</span>
        </a>
    </div>

</aside>


<!-- MAIN CONTENT -->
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
                <h2><i class="bi bi-door-closed-fill page-title-icon" aria-hidden="true"></i> Data Kamar</h2>

                <p class="topbar-description">
                    Kelola informasi kamar dan ketersediaan hotel.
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
    <?= hk_flash_render($pesan, $jenisPesan) ?>


    <!-- STATISTIK KAMAR -->
    <section class="mb-4">

        <div class="section-heading">

            <div>
                <h4>Ringkasan Kamar</h4>

                <p>
                    Informasi jumlah dan status kamar hotel.
                </p>
            </div>

            <div class="section-heading-icon">
                <i class="bi bi-door-closed-fill"></i>
            </div>

        </div>

        <div class="row g-3">

            <div class="col-12 col-sm-6 col-xl-3">

                <div class="stat-card">

                    <div class="stat-icon icon-blue">
                        <i class="bi bi-buildings-fill"></i>
                    </div>

                    <div class="stat-info">

                        <p class="stat-label">Total Kamar</p>

                        <h3 class="stat-number">
                            <?= number_format($totalKamar, 0, ',', '.') ?>
                        </h3>

                        <span class="stat-description">
                            Seluruh kamar terdaftar
                        </span>

                    </div>

                </div>

            </div>


            <div class="col-12 col-sm-6 col-xl-3">

                <div class="stat-card">

                    <div class="stat-icon icon-green">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>

                    <div class="stat-info">

                        <p class="stat-label">Kamar Tersedia</p>

                        <h3 class="stat-number">
                            <?= number_format($totalTersedia, 0, ',', '.') ?>
                        </h3>

                        <span class="stat-description">
                            Siap digunakan pelanggan
                        </span>

                    </div>

                </div>

            </div>


            <div class="col-12 col-sm-6 col-xl-3">

                <div class="stat-card">

                    <div class="stat-icon icon-yellow">
                        <i class="bi bi-person-fill"></i>
                    </div>

                    <div class="stat-info">

                        <p class="stat-label">Kamar Terisi</p>

                        <h3 class="stat-number">
                            <?= number_format($totalTerisi, 0, ',', '.') ?>
                        </h3>

                        <span class="stat-description">
                            Sedang digunakan pelanggan
                        </span>

                    </div>

                </div>

            </div>


            <div class="col-12 col-sm-6 col-xl-3">

                <div class="stat-card">

                    <div class="stat-icon icon-red">
                        <i class="bi bi-gear-fill"></i>
                    </div>

                    <div class="stat-info">

                        <p class="stat-label">Dalam Perawatan</p>

                        <h3 class="stat-number">
                            <?= number_format($totalPerawatan, 0, ',', '.') ?>
                        </h3>

                        <span class="stat-description">
                            Kamar belum dapat digunakan
                        </span>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- FORM TAMBAH / EDIT KAMAR -->
    <section class="content-card" id="form-kamar">

        <div class="content-card-header">

            <div>
                <h5 class="content-title">

                    <i class="bi bi-<?= $kamarEdit ? 'pencil-square' : 'plus-circle-fill' ?>"></i>

                    <?= $kamarEdit ? 'Edit Data Kamar' : 'Tambah Kamar Baru' ?>

                </h5>

                <p class="content-description">
                    <?= $kamarEdit
                        ? 'Perbarui informasi kamar yang dipilih.'
                        : 'Masukkan informasi kamar untuk menambah data baru.' ?>
                </p>
            </div>

            <?php if ($kamarEdit): ?>

                <a href="<?= url('admin/kamar') ?>" class="btn btn-light-custom">
                    <i class="bi bi-x-circle"></i>
                    Batal Edit
                </a>

            <?php endif; ?>

        </div>


        <?php if (count($daftarTipeKamar) === 0): ?>

            <div class="alert alert-warning">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                Belum ada tipe kamar. Tambahkan tipe kamar terlebih dahulu
                melalui menu <strong>Tipe Kamar</strong>.
            </div>

        <?php endif; ?>


        <form method="POST" action="<?= url('admin/kamar') ?>" data-hk-loading>
<?= hk_csrf_field() ?>

            <input
                type="hidden"
                name="aksi"
                value="<?= $kamarEdit ? 'edit' : 'tambah' ?>"
            >

            <?php if ($kamarEdit): ?>

                <input
                    type="hidden"
                    name="id_kamar"
                    value="<?= e($kamarEdit['id_kamar']) ?>"
                >

            <?php endif; ?>


            <div class="row g-3">

                <!-- NOMOR KAMAR -->
                <div class="col-12 col-md-6">

                    <label class="form-label" for="nomor_kamar">
                        Nomor Kamar
                    </label>

                    <input
                        type="text"
                        class="form-control"
                        id="nomor_kamar"
                        name="nomor_kamar"
                        placeholder="Contoh: 101"
                        value="<?= e($kamarEdit['nomor_kamar'] ?? '') ?>"
                        required
                    >

                </div>


                <!-- TIPE KAMAR -->
                <div class="col-12 col-md-6">

                    <label class="form-label" for="id_tipe_kamar">
                        Tipe Kamar
                    </label>

                    <select
                        class="form-select"
                        id="id_tipe_kamar"
                        name="id_tipe_kamar"
                        required
                    >

                        <option value="">Pilih tipe kamar</option>

                        <?php foreach ($daftarTipeKamar as $tipe): ?>

                            <option
                                value="<?= e($tipe['id_tipe_kamar']) ?>"
                                <?= (
                                    isset($kamarEdit['id_tipe_kamar']) &&
                                    (int) $kamarEdit['id_tipe_kamar'] ===
                                    (int) $tipe['id_tipe_kamar']
                                ) ? 'selected' : '' ?>
                            >

                                <?= e($tipe['nama_tipe']) ?>
                                — <?= e($tipe['kapasitas']) ?> orang
                                (<?= e(rupiah($tipe['harga_permalam'])) ?>/malam)

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <!-- LANTAI -->
                <div class="col-12 col-md-6">

                    <label class="form-label" for="lantai">
                        Lantai
                    </label>

                    <input
                        type="number"
                        class="form-control"
                        id="lantai"
                        name="lantai"
                        min="0"
                        placeholder="Contoh: 1"
                        value="<?= e($kamarEdit['lantai'] ?? '1') ?>"
                        required
                    >

                </div>


                <!-- STATUS -->
                <div class="col-12 col-md-6">

                    <label class="form-label" for="status">
                        Status Kamar
                    </label>

                    <select
                        class="form-select"
                        id="status"
                        name="status"
                        required
                    >

                        <?php
                        $statusTerpilih = $kamarEdit['status_kamar'] ?? 'Tersedia';
                        ?>

                        <option
                            value="Tersedia"
                            <?= $statusTerpilih === 'Tersedia' ? 'selected' : '' ?>
                        >
                            Tersedia
                        </option>

                        <option
                            value="Terisi"
                            <?= $statusTerpilih === 'Terisi' ? 'selected' : '' ?>
                        >
                            Terisi
                        </option>

                        <option
                            value="Perawatan"
                            <?= $statusTerpilih === 'Perawatan' ? 'selected' : '' ?>
                        >
                            Perawatan
                        </option>

                    </select>

                </div>


                <!-- TOMBOL -->
                <div class="col-12">

                    <div class="d-flex flex-wrap gap-2 mt-2">

                        <button
                            type="submit"
                            class="btn btn-gold"
                            <?= count($daftarTipeKamar) === 0 ? 'disabled' : '' ?>
                        >

                            <i class="bi bi-<?= $kamarEdit ? 'save-fill' : 'plus-circle-fill' ?>"></i>

                            <?= $kamarEdit ? 'Simpan Perubahan' : 'Tambah Kamar' ?>

                        </button>

                        <?php if ($kamarEdit): ?>

                            <a
                                href="<?= url('admin/kamar') ?>"
                                class="btn btn-light-custom"
                            >
                                <i class="bi bi-arrow-counterclockwise"></i>
                                Reset
                            </a>

                        <?php endif; ?>

                    </div>

                </div>

            </div>

        </form>

    </section>


    <!-- DAFTAR KAMAR -->
    <section class="content-card" id="daftar-kamar">

        <div class="content-card-header">

            <div>

                <h5 class="content-title">
                    <i class="bi bi-list-ul"></i>
                    Daftar Kamar Hotel
                </h5>

                <p class="content-description">
                    Cari, filter, edit, dan hapus data kamar hotel.
                </p>

            </div>

            <div class="section-heading-icon">
                <i class="bi bi-database-fill"></i>
            </div>

        </div>


        <!-- FORM PENCARIAN DAN FILTER -->
        <form
            method="GET"
            action="<?= url('admin/kamar') ?>"
            class="filter-form mb-4"
        >

            <div>

                <label class="form-label" for="cari">
                    Cari Kamar
                </label>

                <div class="search-box">

                    <i class="bi bi-search"></i>

                    <input
                        type="text"
                        class="form-control"
                        id="cari"
                        name="cari"
                        placeholder="Nomor atau tipe kamar..."
                        value="<?= e($cari) ?>"
                    >

                </div>

            </div>


            <div>

                <label class="form-label" for="filter-status">
                    Filter Status
                </label>

                <select
                    class="form-select"
                    id="filter-status"
                    name="status"
                >

                    <option value="">Semua Status</option>

                    <option
                        value="Tersedia"
                        <?= $filterStatus === 'Tersedia' ? 'selected' : '' ?>
                    >
                        Tersedia
                    </option>

                    <option
                        value="Terisi"
                        <?= $filterStatus === 'Terisi' ? 'selected' : '' ?>
                    >
                        Terisi
                    </option>

                    <option
                        value="Perawatan"
                        <?= $filterStatus === 'Perawatan' ? 'selected' : '' ?>
                    >
                        Perawatan
                    </option>

                </select>

            </div>


            <button type="submit" class="btn btn-gold">
                <i class="bi bi-search"></i>
                Cari
            </button>


            <a href="<?= url('admin/kamar') ?>" class="btn btn-light-custom">
                <i class="bi bi-arrow-counterclockwise"></i>
                Reset
            </a>

        </form>


        <!-- INFORMASI JUMLAH DATA -->
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">

            <span class="content-description">
                Menampilkan
                <strong><?= count($daftarKamar) ?></strong>
                data kamar
            </span>

            <?php if ($cari !== '' || $filterStatus !== ''): ?>

                <span class="badge-status status-other">
                    <i class="bi bi-funnel-fill"></i>
                    Filter aktif
                </span>

            <?php endif; ?>

        </div>


        <!-- TABEL -->
        <div class="table-responsive">

            <table class="table">

                <thead>

                    <tr>
                        <th>No.</th>
                        <th>Nomor Kamar</th>
                        <th>Tipe Kamar</th>
                        <th>Kapasitas</th>
                        <th>Lantai</th>
                        <th>Harga / Malam</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>

                </thead>

                <tbody>

                <?php if (count($daftarKamar) > 0): ?>

                    <?php foreach ($daftarKamar as $index => $kamar): ?>

                        <?php

                        $statusKamar = strtolower(
                            trim($kamar['status_kamar'] ?? '')
                        );

                        $classStatus = 'status-other';

                        if ($statusKamar === 'tersedia') {
                            $classStatus = 'status-tersedia';
                        } elseif ($statusKamar === 'terisi') {
                            $classStatus = 'status-terisi';
                        } elseif ($statusKamar === 'perawatan') {
                            $classStatus = 'status-perawatan';
                        }

                        ?>

                        <tr>

                            <td>
                                <?= $index + 1 ?>
                            </td>

                            <td>
                                <span class="room-number">
                                    <?= e($kamar['nomor_kamar']) ?>
                                </span>
                            </td>

                            <td>
                                <span class="room-type">
                                    <?= e($kamar['nama_tipe'] ?? 'Belum ditentukan') ?>
                                </span>
                            </td>

                            <td>
                                <?= e($kamar['kapasitas'] ?? '-') ?> orang
                            </td>

                            <td>
                                Lantai <?= e($kamar['lantai']) ?>
                            </td>

                            <td>
                                <span class="room-price">
                                    <?= rupiah($kamar['harga_permalam'] ?? 0) ?>
                                </span>
                            </td>

                            <td>

                                <span class="badge-status <?= e($classStatus) ?>">

                                    <i
                                        class="bi bi-circle-fill"
                                        style="font-size:6px"
                                    ></i>

                                    <?= e($kamar['status_kamar']) ?>

                                </span>

                            </td>

                            <td>

                                <div class="action-buttons">

                                    <a
                                        href="<?= url('admin/kamar') ?>?edit=<?= e($kamar['id_kamar']) ?>#form-kamar"
                                        class="btn btn-edit"
                                        title="Edit kamar"
                                    >
                                        <i class="bi bi-pencil-square"></i>
                                        Edit
                                    </a>

                                    <form
                                        method="POST"
                                        action="<?= url('admin/kamar') ?>"
                                        data-hk-delete data-hk-entity="Kamar" data-hk-name="<?= e('Kamar ' . $kamar['nomor_kamar']) ?>" data-hk-details="<?= e(json_encode([['Tipe kamar', $kamar['nama_tipe'] ?? '-'], ['Lantai', $kamar['lantai'] ?? '-'], ['Status', $kamar['status_kamar'] ?? '-']], JSON_UNESCAPED_UNICODE)) ?>" data-hk-impact="Kamar yang masih terhubung dengan data reservasi tidak dapat dihapus. Sistem akan menolak penghapusan bila ada relasi."
                                    >
<?= hk_csrf_field() ?>

                                        <input
                                            type="hidden"
                                            name="aksi"
                                            value="hapus"
                                        >

                                        <input
                                            type="hidden"
                                            name="id_kamar"
                                            value="<?= e($kamar['id_kamar']) ?>"
                                        >

                                        <button
                                            type="submit"
                                            class="btn btn-delete"
                                            title="Hapus kamar"
                                        >
                                            <i class="bi bi-trash-fill"></i>
                                            Hapus
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>

                        <td colspan="8">

                            <div class="empty-state">

                                <i class="bi bi-door-closed"></i>

                                <strong>Data Kamar Tidak Ditemukan</strong>

                                <span>
                                    Belum ada data kamar yang cocok dengan pencarian.
                                    Coba ubah kata kunci atau filter status.
                                </span>

                            </div>

                        </td>

                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>


    <!-- FOOTER -->
    <footer class="footer">

        &copy; <?= date('Y') ?> Hotelku Management System.

        Dirancang untuk pengelolaan hotel yang lebih mudah.

    </footer>

</main>


<!-- JAVASCRIPT -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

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