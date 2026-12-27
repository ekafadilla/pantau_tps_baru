<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-sipantau-tps.png') }}?v=1">

    <title>@hasSection('title')@yield('title')@else @yield('page-title', 'Dashboard')@endif | SI Pantau TPS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('css/rubick-shell.css') }}?v=1" rel="stylesheet">

   <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Arial, Helvetica, sans-serif; background: #f4f7f5; color: #26382f; font-size: 14px; }
        a { text-decoration: none; }
        .layout { display: flex; min-height: 100vh; }

        /* SIDEBAR  */
        .sidebar {
            width: 255px;
            min-width: 255px;
            flex: 0 0 255px;
            background: #135331;
            color: white;
            padding: 24px 18px;
            display: flex;
            flex-direction: column;
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 4px 6px 22px;
            margin-bottom: 18px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.12); /* Garis pemisah bawah logo */
            color: white;
        }
        .brand-icon {
            width: 42px;
            height: 42px;
            background: rgba(255, 255, 255, 0.12);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
            color: #98e2b8;
        }
        .brand-text {
            font-size: 15px;
            font-weight: 800;
            letter-spacing: 0.3px;
            line-height: 1.25;
        }
        .brand-text span {
            display: block;
            font-size: 10px;
            font-weight: 600;
            color: #98e2b8;
            letter-spacing: 0.8px;
            margin-top: 2px;
        }
        .menu-title {
            color: #7cd4a4;
            font-size: 11px;
            font-weight: 700;
            margin: 8px 10px 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .menu {
            position: relative;
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px 16px;
            margin-bottom: 6px;
            border-radius: 10px;
            font-size: 14px;
            color: #e6f4ec;
            transition: all 0.2s;
        }
        .menu i {
            font-size: 18px;
            color: #98e2b8; /* Warna ikon hijau mint */
        }
        .menu:hover {
            background: rgba(255, 255, 255, 0.08);
            color: white;
        }
        .menu.active {
            background: #278855;
            color: white;
            font-weight: 700;
        }
        .menu.active i {
            color: #a9f0c7;
        }
        /* Aksen pil melengkung di sebelah kiri menu aktif */
        .menu.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 22%;
            height: 56%;
            width: 4px;
            background: #a9f0c7;
            border-radius: 0 4px 4px 0;
        }

        /* TOMBOL KELUAR DI BAGIAN BAWAH */
        .sidebar-bottom {
            margin-top: auto;
            padding-top: 18px;
            border-top: 1px solid rgba(255, 255, 255, 0.12); /* Garis pemisah atas tombol keluar */
        }
        .logout {
            width: 100%;
            background: rgba(255, 255, 255, 0.05);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.22);
            padding: 12px;
            border-radius: 10px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font-weight: 700;
            font-size: 14px;
            transition: all 0.2s;
        }
        .logout i {
            font-size: 18px;
            color: #ff8a80;
        }
        .logout:hover {
            background: #dc2626;
        }

        /* MAIN CONTENT & TOPBAR */
        .main { flex: 1; min-width: 0; }
        .topbar {
            min-height: 72px;
            background: white;
            border-bottom: 1px solid #e4ebe6;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 30px;
            gap: 15px;
        }
        .topbar-title { margin: 0; font-size: 18px; font-weight: 700; color: #26382f; }
        .user-info { display: flex; align-items: center; gap: 10px; font-size: 13px; white-space: nowrap; }
        .user-info span { font-size: 12px; color: #718078; }
        .avatar {
            width: 38px;
            height: 38px;
            min-width: 38px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 50%;
            background: #e2f1e7;
            color: #176b43;
            font-weight: 700;
        }
        .content { padding: 28px 30px; max-width: 1500px; margin: auto; }
        .card { border-color: #e1e9e3 !important; border-radius: 9px; }
        .btn-success { background: #176b43; border-color: #176b43; }
        .btn-success:hover { background: #125735; border-color: #125735; }

        @media(max-width: 768px) {
            .layout { display: block; }
            .sidebar { width: 100%; min-width: 0; padding: 15px; }
            .brand { padding-bottom: 15px; }
            .sidebar-bottom { margin-top: 20px; }
            .topbar { padding: 15px; }
            .content { padding: 18px 12px; }
        }
    
        /* ==================================================
           SUPIR MODERN UI SYSTEM 2026
           ================================================== */

        :root {
            --supir-green: #176b43;
            --supir-green-dark: #125735;
            --supir-green-soft: #e9f5ed;
            --supir-bg: #f4f7f5;
            --supir-card: #ffffff;
            --supir-border: #e3ebe5;
            --supir-text: #26382f;
            --supir-muted: #718078;
            --supir-radius: 15px;
        }

        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background: var(--supir-bg);
            color: var(--supir-text);
        }

        .layout > .sidebar {
            background: linear-gradient(165deg, #176b43, #104a30) !important;
            padding: 24px 17px !important;
        }

        .layout > .sidebar .brand {
            padding-bottom: 22px;
            margin-bottom: 20px;
        }

        .layout > .sidebar .menu-title {
            margin: 15px 11px 10px;
            font-size: 10px;
            letter-spacing: 1.1px;
            color: #b8d9c6;
        }

        .layout > .sidebar .menu {
            min-height: 44px;
            padding: 11px 13px;
            margin-bottom: 5px;
            border-radius: 9px;
            font-size: 13px;
        }

        .layout > .main {
            background:
                radial-gradient(circle at 95% 0%, rgba(46,139,87,.055), transparent 30%),
                #f4f7f5 !important;
        }

        .layout > .main > .topbar {
            display: flex;
            flex-wrap: nowrap;
            gap: 13px;
            min-height: 72px;
            padding: 12px 28px;
            background: rgba(255,255,255,.96);
            border-bottom: 1px solid #e5ece7;
            box-shadow: 0 3px 18px rgba(25,65,43,.045);
        }

        .topbar-title {
            flex: 1;
            min-width: 0;
            font-size: 17px !important;
            font-weight: 700 !important;
        }

        .user-info {
            gap: 10px;
        }

        .user-info strong {
            color: #26382f;
            font-size: 13px;
        }

        .user-info span {
            color: #718078;
            font-size: 11px;
        }

        .layout > .main > .content {
            max-width: 1600px;
            padding: 28px 30px 40px;
        }

        /* PAGE HEADING */
        .supir-page-heading {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 14px;
            margin-bottom: 23px;
        }

        .supir-page-heading h2 {
            margin: 0 0 6px;
            color: #1e392a;
            font-size: 23px;
            font-weight: 750;
            letter-spacing: -.5px;
        }

        .supir-page-heading p {
            margin: 0;
            color: #78877e;
            font-size: 13px;
        }

        .supir-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            margin-bottom: 8px;
            color: #278052;
            font-size: 10px;
            font-weight: 750;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        /* HERO */
        .supir-hero {
            position: relative;
            overflow: hidden;
            padding: 27px 29px;
            margin-bottom: 24px;
            border: 1px solid #d8ebdf;
            border-radius: 17px;
            background: linear-gradient(115deg,#e2f3e8,#f7fbf8 65%,#e9f5ed);
            box-shadow: 0 7px 22px rgba(23,107,67,.045);
        }

        .supir-hero::after {
            content: "";
            position: absolute;
            width: 190px;
            height: 190px;
            right: -45px;
            top: -95px;
            border-radius: 50%;
            background: rgba(23,107,67,.07);
        }

        .supir-hero h2 {
            color: #145b39;
            font-size: 24px;
            font-weight: 800;
            margin: 0 0 8px;
        }

        .supir-hero p {
            color: #60776a;
            margin: 0;
            font-size: 13px;
        }

        /* STAT CARDS */
        .supir-stat {
            position: relative;
            display: flex;
            align-items: center;
            gap: 15px;
            height: 100%;
            min-height: 122px;
            padding: 19px;
            overflow: hidden;
            border: 1px solid var(--supir-border);
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 4px 14px rgba(27,57,39,.035);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .supir-stat:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 23px rgba(27,75,47,.09);
        }

        .supir-stat-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 47px;
            height: 47px;
            flex: 0 0 47px;
            border-radius: 13px;
            background: var(--stat-bg,#e9f5ed);
            color: var(--stat-color,#176b43);
            font-size: 21px;
        }

        .supir-stat-label {
            color: #748178;
            font-size: 12px;
            font-weight: 600;
        }

        .supir-stat-value {
            margin-top: 5px;
            color: var(--stat-color,#176b43);
            font-size: 27px;
            font-weight: 800;
            line-height: 1.2;
        }

        .supir-stat:nth-child(2) {
            --stat-color: #2876b8;
            --stat-bg: #e8f2fc;
        }

        .supir-stat:nth-child(3) {
            --stat-color: #b7791f;
            --stat-bg: #fff4df;
        }

        .supir-stat:nth-child(4) {
            --stat-color: #176b43;
            --stat-bg: #e5f3e9;
        }

        /* PANEL */
        .supir-panel {
            overflow: hidden;
            margin-bottom: 20px;
            border: 1px solid #e2ebe5;
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 5px 18px rgba(27,57,39,.035);
        }

        .supir-panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            padding: 17px 20px;
            border-bottom: 1px solid #e9efeb;
            background: #fbfdfb;
        }

        .supir-panel-header h5 {
            margin: 0;
            color: #24543a;
            font-size: 14px;
            font-weight: 750;
        }

        .supir-panel-header p {
            margin: 4px 0 0;
            color: #829087;
            font-size: 11px;
        }

        .supir-panel-body {
            padding: 21px;
        }

        /* TABLE */
        .supir-table {
            margin: 0;
            font-size: 12px;
            vertical-align: middle;
        }

        .supir-table thead th {
            padding: 13px 15px;
            background: #f5f9f6;
            color: #68796e;
            border-bottom: 1px solid #e5ece7;
            font-size: 10px;
            font-weight: 750;
            letter-spacing: .055em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .supir-table tbody td {
            padding: 14px 15px;
            color: #46564c;
            border-color: #edf1ee;
        }

        .supir-table tbody tr:hover {
            background: #f5faf6;
        }

        .supir-table .table-location {
            color: #26382f;
            font-weight: 700;
        }

        /* STATUS */
        .supir-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 10px;
            font-weight: 750;
            white-space: nowrap;
        }

        .supir-status::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .supir-status.success { background:#e5f5eb; color:#217342; }
        .supir-status.primary { background:#e8f2fc; color:#2458a6; }
        .supir-status.info { background:#e5f5f7; color:#19728a; }
        .supir-status.warning { background:#fff4df; color:#916000; }
        .supir-status.danger { background:#ffe9e9; color:#a52c2c; }
        .supir-status.secondary { background:#edf0ee; color:#59665e; }

        /* DETAIL */
        .supir-detail-row {
            display: grid;
            grid-template-columns: minmax(140px, 220px) 1fr;
            gap: 15px;
            padding: 13px 0;
            border-bottom: 1px solid #edf1ee;
            font-size: 13px;
        }

        .supir-detail-row:last-child {
            border-bottom: 0;
        }

        .supir-detail-label {
            color: #7a8980;
            font-size: 12px;
        }

        .supir-detail-value {
            color: #2b3c32;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        /* FORMS */
        .supir-form-label {
            display: block;
            margin-bottom: 7px;
            color: #34483a;
            font-size: 12px;
            font-weight: 700;
        }

        .supir-form-control {
            width: 100%;
            min-height: 42px;
            padding: 10px 12px;
            border: 1px solid #dce6df;
            border-radius: 9px;
            background: #fff;
            color: #26382f;
            font-size: 13px;
        }

        .supir-form-control:focus {
            outline: none;
            border-color: #39895e;
            box-shadow: 0 0 0 3px rgba(23,107,67,.10);
        }

        .supir-form-help {
            display: block;
            margin-top: 6px;
            color: #829087;
            font-size: 11px;
        }

        .supir-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 38px;
            padding: 9px 15px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            transition: .2s ease;
        }

        .supir-btn-primary {
            background: #176b43;
            color: #fff;
        }

        .supir-btn-primary:hover {
            background: #125735;
            color: #fff;
            transform: translateY(-1px);
        }

        .supir-btn-light {
            border-color: #dce6df;
            background: #fff;
            color: #405247;
        }

        .supir-btn-light:hover {
            background: #f1f7f3;
            color: #176b43;
        }

        .supir-empty {
            padding: 42px 20px;
            text-align: center;
            color: #7a8980;
        }

        .supir-empty i {
            display: block;
            margin-bottom: 13px;
            color: #8bb99a;
            font-size: 35px;
        }

        /* ALERT */
        .supir-alert {
            padding: 13px 16px;
            margin-bottom: 18px;
            border: 1px solid #dce9e0;
            border-radius: 10px;
            font-size: 12px;
        }

        /* DARK MODE */
        html[data-theme="dark"] body {
            background: #101a14 !important;
            color: #e5eee8 !important;
        }

        html[data-theme="dark"] .layout > .main {
            background: #101a14 !important;
        }

        html[data-theme="dark"] .layout > .main > .topbar {
            background: rgba(24,40,30,.97) !important;
            border-color: #344a3b !important;
        }

        html[data-theme="dark"] .topbar-title,
        html[data-theme="dark"] .user-info strong {
            color: #e5eee8 !important;
        }

        html[data-theme="dark"] .layout > .main > .content {
            color: #e5eee8;
        }

        html[data-theme="dark"] .supir-page-heading h2 {
            color: #e5eee8 !important;
        }

        html[data-theme="dark"] .supir-page-heading p {
            color: #a9bdaf !important;
        }

        html[data-theme="dark"] .supir-hero {
            background: linear-gradient(115deg,#1d3829,#192c21 70%,#243d2d) !important;
            border-color: #3c5b46 !important;
        }

        html[data-theme="dark"] .supir-hero h2 {
            color: #c8f0d5 !important;
        }

        html[data-theme="dark"] .supir-hero p {
            color: #b2cbbb !important;
        }

        html[data-theme="dark"] .supir-stat,
        html[data-theme="dark"] .supir-panel {
            background: #192a21 !important;
            border-color: #354c3d !important;
            color: #e5eee8 !important;
        }

        html[data-theme="dark"] .supir-stat-label {
            color: #b0c3b5 !important;
        }

        html[data-theme="dark"] .supir-panel-header {
            background: #203529 !important;
            border-color: #354c3d !important;
        }

        html[data-theme="dark"] .supir-panel-header h5 {
            color: #d9eee0 !important;
        }

        html[data-theme="dark"] .supir-panel-header p {
            color: #a9bdaf !important;
        }

        html[data-theme="dark"] .supir-table {
            color: #dce9df !important;
        }

        html[data-theme="dark"] .supir-table thead th {
            background: #243b2e !important;
            color: #c2d5c8 !important;
            border-color: #405b48 !important;
        }

        html[data-theme="dark"] .supir-table tbody td {
            color: #dce9df !important;
            border-color: #354c3d !important;
        }

        html[data-theme="dark"] .supir-table tbody tr:hover {
            background: #243b2e !important;
        }

        html[data-theme="dark"] .supir-table .table-location {
            color: #e5eee8 !important;
        }

        html[data-theme="dark"] .supir-detail-row {
            border-color: #354c3d !important;
        }

        html[data-theme="dark"] .supir-detail-label {
            color: #a9bdaf !important;
        }

        html[data-theme="dark"] .supir-detail-value {
            color: #e5eee8 !important;
        }

        html[data-theme="dark"] .supir-form-label {
            color: #dce9df !important;
        }

        html[data-theme="dark"] .supir-form-control,
        html[data-theme="dark"] .supir-form-control option {
            background: #243b2e !important;
            color: #e5eee8 !important;
            border-color: #496653 !important;
            color-scheme: dark;
        }

        html[data-theme="dark"] .supir-form-help {
            color: #a9bdaf !important;
        }

        html[data-theme="dark"] .supir-btn-light {
            background: #243b2e !important;
            border-color: #496653 !important;
            color: #e5eee8 !important;
        }

        html[data-theme="dark"] .supir-empty {
            color: #b0c3b5 !important;
        }

        html[data-theme="dark"] .supir-alert {
            background: #203529 !important;
            border-color: #496653 !important;
            color: #dce9df !important;
        }

        html[data-theme="dark"] .supir-status.success { background:#1d3829 !important; color:#bce8c9 !important; }
        html[data-theme="dark"] .supir-status.primary { background:#20364b !important; color:#b9d8fa !important; }
        html[data-theme="dark"] .supir-status.info { background:#1b3940 !important; color:#b9e6ed !important; }
        html[data-theme="dark"] .supir-status.warning { background:#40351e !important; color:#f4d99a !important; }
        html[data-theme="dark"] .supir-status.danger { background:#402727 !important; color:#ffcaca !important; }
        html[data-theme="dark"] .supir-status.secondary { background:#303a33 !important; color:#d0d9d2 !important; }

        /* RESPONSIVE */
        @media(max-width: 768px) {
            .layout > .main > .content {
                padding: 18px 14px 28px !important;
            }

            .layout > .main > .topbar {
                gap: 8px;
                padding: 10px 13px;
            }

            .supir-page-heading h2 {
                font-size: 20px;
            }

            .supir-hero {
                padding: 21px;
            }

            .supir-hero h2 {
                font-size: 20px;
            }

            .supir-panel-body {
                padding: 15px;
            }

            .supir-detail-row {
                grid-template-columns: 1fr;
                gap: 5px;
            }
        }

        @media(max-width: 480px) {
            .layout > .main > .topbar {
                flex-wrap: wrap;
            }

            .topbar-title {
                font-size: 14px !important;
            }

            .user-info > div:first-child {
                display: none;
            }

            .supir-stat {
                min-height: 100px;
                padding: 14px;
            }

            .supir-stat-value {
                font-size: 23px;
            }

            .supir-stat-icon {
                width: 40px;
                height: 40px;
                flex-basis: 40px;
                font-size: 18px;
            }
        }

        /* LOGO BARU SI PANTAU TPS */
        .layout > .sidebar .supir-brand {
            display: flex;
            align-items: center;
            gap: 11px;
            color: #ffffff;
            text-decoration: none;
            min-height: 66px;
        }

        .supir-brand-logo {
            width: 49px;
            height: 49px;
            flex: 0 0 49px;
            object-fit: contain;
            padding: 3px;
            border-radius: 10px;
            background: #ffffff;
        }

        .layout > .sidebar .supir-brand .brand-text {
            color: #ffffff;
            font-size: 14px;
            font-weight: 800;
            letter-spacing: .3px;
        }

        .layout > .sidebar .supir-brand .brand-text span {
            display: block;
            margin-top: 4px;
            color: #b8e5c8;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: .8px;
        }

        @media(max-width: 768px) {
            .supir-brand-logo {
                width: 44px;
                height: 44px;
                flex-basis: 44px;
            }
        }
</style>
    <link rel="stylesheet" href="{{ asset('css/ui-konsisten.css') }}">
    <link rel="stylesheet" href="{{ asset('css/tema-global.css') }}?v=3">
    <script>
    try {
        document.documentElement.setAttribute(
            'data-theme',
            localStorage.getItem('sipantau-theme') || 'light'
        );
    } catch (error) {
        document.documentElement.setAttribute('data-theme', 'light');
    }
    </script>
</head>
<body>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<div class="layout">

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">
        <!-- BRAND / LOGO -->
        <a href="{{ route('dashboard.role', ['role' => 'supir']) }}" class="brand supir-brand">
            <img
                src="{{ asset('images/logo-sipantau-tps.png') }}"
                alt="Logo SI Pantau TPS"
                class="supir-brand-logo"
            >
            <div class="brand-text">
                SI PANTAU TPS
                <span>DLH INDRAMAYU</span>
            </div>
        </a>

        <!-- MENU UTAMA -->
        <div class="menu-title">Menu Utama</div>

        <a class="menu {{ request()->routeIs('supir.dashboard') ? 'active' : '' }}"
           href="{{ route('supir.dashboard') }}">
            <i class="bi bi-grid-1x2-fill"></i>
            <span>Dashboard</span>
        </a>

        <a class="menu {{ request()->routeIs('supir.tugas.*') ? 'active' : '' }}"
           href="{{ route('supir.tugas.index') }}">
            <i class="bi bi-clipboard-check-fill"></i>
            <span>Daftar Tugas</span>
        </a>

        <a class="menu {{ request()->routeIs('supir.riwayat') ? 'active' : '' }}"
           href="{{ route('supir.riwayat') }}">
            <i class="bi bi-clock-history"></i>
            <span>Riwayat Penanganan</span>
        </a>

        <a class="menu {{ request()->routeIs('supir.kehadiran.*') ? 'active' : '' }}"
           href="{{ route('supir.kehadiran.edit') }}">
            <i class="bi bi-calendar-check-fill"></i>
            <span>Status Kehadiran</span>
        </a>
        <!-- PENGATURAN -->
        <div class="menu-title" style="margin-top: 18px;">Pengaturan</div>

        <a class="menu {{ request()->routeIs('pengaturan.*') ? 'active' : '' }}"
           href="{{ route('pengaturan.edit') }}">
            <i class="bi bi-gear-fill"></i>
            <span>Pengaturan Akun</span>
        </a>

        <!-- TOMBOL KELUAR -->
        <div class="sidebar-bottom">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="main">
        <header class="topbar">
            <button type="button" class="sidebar-toggle" id="sidebarToggle" aria-label="Buka menu"><i class="bi bi-list"></i></button>
            <h1 class="topbar-title">@yield('page-title', 'Dashboard Supir')</h1>
            <button type="button" class="theme-toggle" data-theme-toggle aria-label="Aktifkan mode gelap" title="Aktifkan mode gelap">
                <i class="bi bi-moon-stars"></i>
                <span class="theme-label">Mode gelap</span>
            </button>
            <button type="button" id="enable-push"
                class="btn btn-outline-success btn-sm">
                <i class="bi bi-bell"></i>
                Aktifkan Notifikasi
            </button>            <div class="user-info">
                <div>
                    <strong>{{ auth()->user()->name ?? 'Supir' }}</strong><br>
                    <span>Supir</span>
                </div>
                <div class="avatar">
                    {{ strtoupper(substr(auth()->user()->name ?? 'S', 0, 1)) }}
                </div>
            </div>
        </header>

        <section class="content">
            @yield('content')
        </section>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
(function () {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const toggle = document.getElementById('sidebarToggle');

    if (!sidebar || !overlay || !toggle) return;

    function closeSidebar() {
        sidebar.classList.remove('open');
        overlay.classList.remove('open');
        document.body.classList.remove('sidebar-open');
    }

    function toggleSidebar() {
        sidebar.classList.toggle('open');
        overlay.classList.toggle('open');
        document.body.classList.toggle('sidebar-open');
    }

    toggle.addEventListener('click', toggleSidebar);
    overlay.addEventListener('click', closeSidebar);

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') closeSidebar();
    });

    sidebar.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', function () {
            if (window.innerWidth <= 991) closeSidebar();
        });
    });

    window.addEventListener('resize', function () {
        if (window.innerWidth > 991) closeSidebar();
    });
})();
</script>
    <script src="{{ asset('js/push-notification.js') }}" defer></script>
<script src="{{ asset('js/tema-global.js') }}?v=3" defer></script>
</body>
</html>
