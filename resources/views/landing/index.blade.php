<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SI Pantau TPS | DLH Kabupaten Indramayu</title>

    <link rel="icon" type="image/png" href="{{ asset('images/logo-sipantau-tps.png') }}?v=3">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/logo-sipantau-tps.png') }}?v=3">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-sipantau-tps.png') }}?v=3">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/tema-global.css') }}?v=6">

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

    <style>
        :root {
            --bg-canvas: #ebf0e8;
            --bg-surface: #f7faf5;
            --bg-card: #ffffff;
            --bg-deep: #112a1f;
            --bg-deep-2: #193c2c;
            --ink-primary: #13241b;
            --ink-secondary: #3f5247;
            --ink-muted: #64786c;
            --forest: #1b4d33;
            --forest-hover: #143b26;
            --moss: #2f7a4e;
            --lime: #d2f159;
            --lime-hover: #c3e642;
            --border-soft: rgba(19, 36, 27, 0.09);
            --border-strong: rgba(19, 36, 27, 0.16);
            --shadow-sm: 0 4px 14px rgba(17, 42, 31, 0.06);
            --shadow-md: 0 14px 34px rgba(17, 42, 31, 0.10);
            --shadow-lg: 0 24px 54px rgba(17, 42, 31, 0.18);
            --ease-out-expo: cubic-bezier(0.16, 1, 0.3, 1);
        }

        html[data-theme="dark"] {
            --bg-canvas: #0c1510;
            --bg-surface: #121f18;
            --bg-card: #182920;
            --bg-deep: #0b1912;
            --bg-deep-2: #12291e;
            --ink-primary: #edf4ef;
            --ink-secondary: #b5c6bb;
            --ink-muted: #84998c;
            --forest: #2e734a;
            --forest-hover: #255e3c;
            --moss: #65c086;
            --lime: #d2f159;
            --lime-hover: #ddf774;
            --border-soft: rgba(237, 244, 239, 0.09);
            --border-strong: rgba(237, 244, 239, 0.17);
            --shadow-sm: 0 4px 14px rgba(0, 0, 0, 0.3);
            --shadow-md: 0 14px 34px rgba(0, 0, 0, 0.4);
            --shadow-lg: 0 24px 54px rgba(0, 0, 0, 0.5);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            margin: 0 !important;
            padding: 0 !important;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 64px;
        }

        body {
            font-family: "Inter", system-ui, -apple-system, sans-serif;
            background-color: var(--bg-canvas);
            color: var(--ink-primary);
            line-height: 1.6;
            font-size: 14.5px;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        h1, h2, h3, h4 {
            font-family: "Plus Jakarta Sans", "Inter", sans-serif;
            letter-spacing: -0.03em;
            color: var(--ink-primary);
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button, input {
            font: inherit;
        }

        .container {
            width: min(92%, 1180px);
            margin-inline: auto;
        }

        /* =========================================
           SLIM FLUSH NAVBAR (POUILS STYLE)
        ========================================= */
        .navbar {
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            right: 0 !important;
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            z-index: 1000;
            background: #ffffff;
            border-bottom: 1px solid rgba(19, 36, 27, 0.08);
            transition: background 0.25s ease, box-shadow 0.25s ease;
        }

        main {
            padding-top: 56px;
        }

        html[data-theme="dark"] .navbar {
            background: #122019;
            border-bottom-color: rgba(237, 244, 239, 0.08);
        }

        .navbar.is-scrolled {
            box-shadow: 0 6px 20px rgba(17, 42, 31, 0.08);
        }

        .navbar-content {
            height: 56px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            flex-shrink: 0;
        }

        .brand img {
            width: 30px;
            height: 30px;
            object-fit: contain;
            transition: transform 0.35s var(--ease-out-expo);
        }

        .brand:hover img {
            transform: scale(1.08) rotate(-5deg);
        }

        .brand-text h2 {
            font-size: 14.5px;
            font-weight: 800;
            line-height: 1.1;
            color: var(--forest);
            letter-spacing: -0.02em;
        }

        html[data-theme="dark"] .brand-text h2 {
            color: var(--lime);
        }

        .brand-text p {
            font-size: 10px;
            color: var(--ink-muted);
            font-weight: 500;
        }

        .mobile-menu {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex: 1;
            gap: 20px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 28px;
            margin-inline: auto;
        }

        .nav-links a {
            position: relative;
            font-size: 13px;
            font-weight: 600;
            color: var(--ink-secondary);
            transition: color 0.2s ease;
        }

        .nav-links a::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: -5px;
            width: 0;
            height: 2px;
            border-radius: 99px;
            background: var(--forest);
            transition: width 0.3s var(--ease-out-expo);
        }

        html[data-theme="dark"] .nav-links a::after {
            background: var(--lime);
        }

        .nav-links a:hover {
            color: var(--forest);
        }

        html[data-theme="dark"] .nav-links a:hover {
            color: var(--lime);
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .theme-toggle {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            width: 34px;
            height: 34px;
            border-radius: 999px;
            border: 1px solid var(--border-strong);
            background: var(--bg-surface);
            color: var(--ink-secondary);
            font-size: 13px;
            cursor: pointer;
            transition: all 0.25s ease;
        }

        .theme-toggle:hover {
            border-color: var(--forest);
            color: var(--forest);
        }

        .btn-nav-masuk {
            background: transparent;
            color: var(--ink-primary);
            border-color: var(--border-strong);
            padding: 7px 15px;
        }

        .btn-nav-masuk:hover {
            border-color: var(--forest);
            color: var(--forest);
            background: var(--bg-surface);
        }

        .btn-nav-daftar {
            background: var(--forest);
            color: #ffffff;
            padding: 7px 17px;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(27, 77, 51, 0.22);
        }

        .btn-nav-daftar:hover {
            background: var(--forest-hover);
            box-shadow: 0 6px 16px rgba(27, 77, 51, 0.3);
        }

        .theme-label {
            display: none;
        }

        /* =========================================
           BUTTONS
        ========================================= */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 8px 16px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 600;
            border: 1px solid transparent;
            cursor: pointer;
            white-space: nowrap;
            transition: transform 0.25s var(--ease-out-expo),
                        background 0.25s ease,
                        box-shadow 0.25s ease,
                        border-color 0.25s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .btn:active {
            transform: translateY(0);
        }

        .btn .arrow-move {
            transition: transform 0.25s var(--ease-out-expo);
        }

        .btn:hover .arrow-move {
            transform: translateX(4px);
        }

        .btn-lime {
            background: var(--lime);
            color: #112a1f;
            font-weight: 700;
            box-shadow: 0 4px 14px rgba(210, 241, 89, 0.28);
        }

        .btn-lime:hover {
            background: var(--lime-hover);
            box-shadow: 0 8px 22px rgba(210, 241, 89, 0.42);
        }

        .btn-nav-ghost {
            background: transparent;
            color: #ffffff;
            border-color: rgba(255, 255, 255, 0.22);
        }

        .btn-nav-ghost:hover {
            background: rgba(255, 255, 255, 0.12);
            border-color: rgba(255, 255, 255, 0.4);
        }

        .btn-forest {
            background: var(--forest);
            color: #ffffff;
            padding: 11px 22px;
            box-shadow: 0 8px 20px rgba(27, 77, 51, 0.24);
        }

        .btn-forest:hover {
            background: var(--forest-hover);
            box-shadow: 0 12px 26px rgba(27, 77, 51, 0.32);
        }

        .btn-outline {
            background: var(--bg-card);
            color: var(--ink-primary);
            border-color: var(--border-strong);
            padding: 11px 22px;
        }

        .btn-outline:hover {
            border-color: var(--forest);
            background: var(--bg-surface);
        }

        .mobile-menu-toggle {
            display: none;
            width: 36px;
            height: 36px;
            border-radius: 10px;
            border: 1px solid var(--border-strong);
            background: var(--bg-surface);
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 4px;
            cursor: pointer;
        }

        .mobile-menu-toggle span {
            width: 16px;
            height: 2px;
            border-radius: 2px;
            background: var(--ink-primary);
        }

        /* =========================================
           HERO — DEEP FOREST EDITORIAL CANVAS
        ========================================= */
        .hero-wrap {
            padding: 18px 0 36px;
        }

        .hero-shell {
            position: relative;
            border-radius: 26px;
            overflow: hidden;
            background: linear-gradient(135deg, #0e241a 0%, #173c2b 52%, #1d4a35 100%);
            box-shadow: var(--shadow-lg);
            min-height: 520px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 46px 46px 34px;
            isolation: isolate;
        }

        /* Ambient animated light orbs */
        .hero-orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(60px);
            pointer-events: none;
            z-index: -1;
            animation: orbDrift 11s ease-in-out infinite alternate;
        }

        .hero-orb--1 {
            width: 320px;
            height: 320px;
            background: rgba(210, 241, 89, 0.16);
            top: -90px;
            left: -60px;
        }

        .hero-orb--2 {
            width: 280px;
            height: 280px;
            background: rgba(47, 122, 78, 0.34);
            bottom: -80px;
            left: 36%;
            animation-delay: -4s;
        }

        @keyframes orbDrift {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(28px, 18px) scale(1.12); }
        }

        /* Right-side photo blended smoothly into deep forest */
        .hero-backdrop {
            position: absolute;
            top: 0;
            right: 0;
            bottom: 0;
            width: 58%;
            z-index: -2;
            overflow: hidden;
        }

        .hero-backdrop img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            transform: scale(1.04);
            animation: slowZoom 22s ease-in-out infinite alternate;
        }

        @keyframes slowZoom {
            0% { transform: scale(1.03); }
            100% { transform: scale(1.11); }
        }

        .hero-backdrop::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(
                90deg,
                #0e241a 0%,
                rgba(14, 36, 26, 0.92) 22%,
                rgba(17, 42, 31, 0.56) 56%,
                rgba(17, 42, 31, 0.34) 100%
            );
            z-index: 1;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1.18fr 0.82fr;
            gap: 36px;
            align-items: center;
        }

        .hero-title {
            font-size: clamp(32px, 4.1vw, 52px);
            font-weight: 800;
            line-height: 1.1;
            letter-spacing: -0.035em;
            color: #ffffff;
            margin-bottom: 16px;
            max-width: 560px;
        }

        .hero-desc {
            font-size: 15px;
            line-height: 1.7;
            color: rgba(235, 245, 238, 0.84);
            max-width: 470px;
            margin-bottom: 28px;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px;
        }

        .hero-actions .btn {
            padding: 12px 22px;
            font-size: 13.5px;
        }

        /* Floating dark-glass cards */
        .hero-float-stack {
            display: flex;
            flex-direction: column;
            gap: 12px;
            align-items: flex-end;
        }

        .float-pill {
            display: flex;
            align-items: center;
            gap: 13px;
            width: 276px;
            padding: 12px 14px;
            border-radius: 16px;
            background: rgba(14, 36, 26, 0.72);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, 0.15);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.24);
            transition: transform 0.35s var(--ease-out-expo), border-color 0.3s ease;
            animation: gentleFloat 5.5s ease-in-out infinite;
        }

        .float-pill:nth-child(2) {
            margin-right: 24px;
            animation-delay: -1.8s;
        }

        .float-pill:nth-child(3) {
            animation-delay: -3.6s;
        }

        .float-pill:hover {
            transform: translateY(-4px) scale(1.03);
            border-color: rgba(210, 241, 89, 0.55);
        }

        .float-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            font-size: 18px;
            flex-shrink: 0;
            background: rgba(210, 241, 89, 0.16);
            color: var(--lime);
        }

        .float-pill strong {
            display: block;
            font-family: "Plus Jakarta Sans", sans-serif;
            font-size: 13px;
            font-weight: 700;
            color: #ffffff;
            line-height: 1.25;
        }

        .float-pill span {
            display: block;
            font-size: 11.5px;
            color: rgba(235, 245, 238, 0.75);
            margin-top: 2px;
            line-height: 1.35;
        }

        @keyframes gentleFloat {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-7px); }
        }

        /* Hero bottom stats strip */
        .hero-stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
            margin-top: 38px;
            position: relative;
            z-index: 2;
        }

        .stat-card {
            padding: 18px 20px;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, 0.14);
            transition: transform 0.3s var(--ease-out-expo), background 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            background: rgba(255, 255, 255, 0.15);
        }

        .stat-value {
            font-family: "Plus Jakarta Sans", sans-serif;
            font-size: clamp(24px, 2.5vw, 32px);
            font-weight: 800;
            line-height: 1.15;
            color: var(--lime);
            font-variant-numeric: tabular-nums;
        }

        .stat-value.is-updated {
            animation: statFlash 0.8s ease;
        }

        @keyframes statFlash {
            0% { color: #ffffff; transform: scale(1.08); }
            100% { color: var(--lime); transform: scale(1); }
        }

        .stat-label {
            margin-top: 4px;
            font-size: 13px;
            font-weight: 600;
            color: #ffffff;
        }

        .stat-note {
            margin-top: 2px;
            font-size: 11px;
            color: rgba(235, 245, 238, 0.68);
        }

        /* =========================================
           LAYANAN SECTION (3-CARD EDITORIAL)
        ========================================= */
        .section {
            padding: 64px 0;
        }

        .mission-layout {
            display: grid;
            grid-template-columns: 0.85fr 1.65fr;
            gap: 40px;
            align-items: center;
        }

        .mission-copy h2 {
            font-size: clamp(26px, 3vw, 36px);
            font-weight: 800;
            line-height: 1.15;
            margin-bottom: 14px;
        }

        .mission-copy p {
            color: var(--ink-secondary);
            font-size: 14.5px;
            line-height: 1.75;
            margin-bottom: 24px;
        }

        .mission-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .mission-cards {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }

        .mission-card {
            position: relative;
            min-height: 280px;
            border-radius: 20px;
            padding: 22px;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            overflow: hidden;
            color: #ffffff;
            isolation: isolate;
            transition: transform 0.4s var(--ease-out-expo), box-shadow 0.4s ease;
            box-shadow: var(--shadow-md);
        }

        .mission-card:hover {
            transform: translateY(-7px);
            box-shadow: var(--shadow-lg);
        }

        .mission-card--1 {
            background: linear-gradient(160deg, #255b3a 0%, #143321 60%, #0d2116 100%);
        }

        .mission-card--2 {
            background: linear-gradient(160deg, #1f5357 0%, #123236 60%, #0b1f22 100%);
        }

        .mission-card--3 {
            background: linear-gradient(160deg, #436028 0%, #263917 60%, #15210d 100%);
        }

        .mission-card::before {
            content: "";
            position: absolute;
            top: -36px;
            right: -36px;
            width: 150px;
            height: 150px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(210, 241, 89, 0.25), transparent 70%);
            z-index: -1;
            transition: transform 0.5s var(--ease-out-expo);
        }

        .mission-card:hover::before {
            transform: scale(1.35);
        }

        .mission-icon {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            display: grid;
            place-items: center;
            font-size: 19px;
            color: var(--lime);
            margin-bottom: auto;
            transition: transform 0.35s var(--ease-out-expo);
        }

        .mission-card:hover .mission-icon {
            transform: scale(1.1) rotate(-6deg);
        }

        .mission-card h3 {
            color: #ffffff;
            font-size: 17px;
            font-weight: 700;
            line-height: 1.25;
            margin-bottom: 8px;
        }

        .mission-card p {
            color: rgba(255, 255, 255, 0.82);
            font-size: 13px;
            line-height: 1.55;
        }

        /* =========================================
           DATA TPS & PETA SECTION
        ========================================= */
        .section-surface {
            background: var(--bg-surface);
            border-top: 1px solid var(--border-soft);
            border-bottom: 1px solid var(--border-soft);
        }

        .section-heading {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 24px;
            flex-wrap: wrap;
        }

        .section-heading h2 {
            font-size: clamp(24px, 2.8vw, 32px);
            font-weight: 800;
            line-height: 1.18;
            margin-bottom: 4px;
        }

        .section-heading p {
            color: var(--ink-secondary);
            font-size: 14px;
        }

        .live-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 13px;
            border-radius: 999px;
            background: var(--bg-card);
            border: 1px solid var(--border-soft);
            color: var(--forest);
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        html[data-theme="dark"] .live-badge {
            color: var(--lime);
        }

        .live-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #22c55e;
            box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.55);
            animation: livePulse 2s infinite;
        }

        .live-badge.is-offline { color: #b45309; }
        .live-badge.is-offline .live-dot { background: #f59e0b; animation: none; }

        @keyframes livePulse {
            0% { box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.55); }
            70% { box-shadow: 0 0 0 8px rgba(34, 197, 94, 0); }
            100% { box-shadow: 0 0 0 0 rgba(34, 197, 94, 0); }
        }

        .search-box {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 6px 6px 6px 16px;
            border-radius: 999px;
            background: var(--bg-card);
            border: 1px solid var(--border-strong);
            margin-bottom: 24px;
            box-shadow: var(--shadow-sm);
            transition: border-color 0.25s ease, box-shadow 0.25s ease;
        }

        .search-box:focus-within {
            border-color: var(--forest);
            box-shadow: 0 0 0 4px rgba(27, 77, 51, 0.12);
        }

        .search-input {
            flex: 1;
            min-width: 0;
            border: 0;
            outline: 0;
            background: transparent;
            color: var(--ink-primary);
            font-size: 14px;
            padding: 7px 4px;
        }

        .peta-sebaran-section {
            margin-bottom: 30px;
            padding: 20px;
            border-radius: 22px;
            background: var(--bg-card);
            border: 1px solid var(--border-soft);
            box-shadow: var(--shadow-sm);
        }

        .peta-sebaran-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 14px;
            flex-wrap: wrap;
        }

        .peta-sebaran-heading h3 {
            font-size: 18px;
            font-weight: 700;
        }

        .peta-sebaran-count {
            font-size: 12.5px;
            font-weight: 600;
            color: var(--forest);
        }

        html[data-theme="dark"] .peta-sebaran-count {
            color: var(--lime);
        }

        .peta-sebaran-card {
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid var(--border-soft);
        }

        .tps-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
        }

        .tps-card {
            display: flex;
            flex-direction: column;
            border-radius: 18px;
            overflow: hidden;
            background: var(--bg-card);
            border: 1px solid var(--border-soft);
            box-shadow: var(--shadow-sm);
            transition: transform 0.35s var(--ease-out-expo), box-shadow 0.35s ease;
        }

        .tps-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-md);
        }

        .tps-image, .tps-visual {
            position: relative;
            height: 156px;
            overflow: hidden;
            background: var(--bg-canvas);
        }

        .tps-visual {
            display: grid;
            place-items: center;
            color: var(--forest);
            font-size: 36px;
        }

        .tps-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.6s var(--ease-out-expo);
        }

        .tps-card:hover .tps-image img {
            transform: scale(1.07);
        }

        .tps-index {
            position: absolute;
            top: 10px;
            left: 10px;
            padding: 3px 9px;
            border-radius: 999px;
            background: rgba(17, 42, 31, 0.78);
            color: #ffffff;
            font-size: 10.5px;
            font-weight: 600;
        }

        .tps-content {
            padding: 16px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .status {
            display: inline-flex;
            align-self: flex-start;
            padding: 3px 9px;
            border-radius: 999px;
            font-size: 10.5px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .status-active {
            background: rgba(34, 197, 94, 0.14);
            color: #166534;
        }

        html[data-theme="dark"] .status-active { color: #86efac; }

        .status-alert {
            background: rgba(239, 68, 68, 0.14);
            color: #b91c1c;
        }

        html[data-theme="dark"] .status-alert { color: #fca5a5; }

        .tps-content h3 {
            font-size: 15px;
            font-weight: 700;
            line-height: 1.3;
            margin-bottom: 6px;
        }

        .tps-location {
            font-size: 12.5px;
            color: var(--ink-muted);
            margin-bottom: 12px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .tps-location i {
            color: var(--moss);
            margin-right: 4px;
        }

        .tps-meta {
            font-size: 11.5px;
            color: #b45309;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .tps-detail {
            margin-top: auto;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 8px 14px;
            border-radius: 999px;
            border: 1px solid var(--border-strong);
            background: var(--bg-surface);
            font-size: 12.5px;
            font-weight: 600;
            color: var(--ink-primary);
            transition: all 0.25s ease;
        }

        .tps-detail:hover {
            background: var(--forest);
            border-color: var(--forest);
            color: #ffffff;
        }

        .load-more-wrap {
            margin-top: 24px;
            text-align: center;
        }

        .empty-result {
            display: none;
            margin-top: 18px;
            padding: 28px;
            border-radius: 16px;
            background: var(--bg-card);
            border: 1px dashed var(--border-strong);
            text-align: center;
            color: var(--ink-muted);
        }

        /* =========================================
           PENGADUAN CTA (LIME ACCENT CARD)
        ========================================= */
        .cta-split {
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            gap: 32px;
            align-items: center;
        }

        .cta-editorial h2 {
            font-size: clamp(26px, 3vw, 38px);
            font-weight: 800;
            line-height: 1.14;
            margin-bottom: 12px;
        }

        .cta-editorial p {
            color: var(--ink-secondary);
            font-size: 14.5px;
            line-height: 1.7;
            max-width: 490px;
        }

        .lime-card {
            padding: 34px;
            border-radius: 24px;
            background: var(--lime);
            color: #112a1f;
            box-shadow: 0 18px 40px rgba(210, 241, 89, 0.3);
            transition: transform 0.35s var(--ease-out-expo);
        }

        .lime-card:hover {
            transform: translateY(-5px);
        }

        .lime-card h3 {
            color: #112a1f;
            font-size: 22px;
            font-weight: 800;
            line-height: 1.22;
            margin-bottom: 10px;
        }

        .lime-card p {
            color: #274233;
            font-size: 14px;
            line-height: 1.65;
            margin-bottom: 22px;
        }

        .lime-card .btn-forest {
            background: #112a1f;
            color: #ffffff;
        }

        .lime-card .btn-forest:hover {
            background: #1b4d33;
        }

        /* =========================================
           FOOTER
        ========================================= */
        .landing-footer {
            background: #112a1f;
            color: rgba(235, 245, 238, 0.82);
            padding: 56px 0 28px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 1.3fr 0.7fr 1.2fr 0.8fr;
            gap: 32px;
            padding-bottom: 36px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .footer-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 12px;
        }

        .footer-brand img {
            width: 38px;
            height: 38px;
            object-fit: contain;
        }

        .footer-brand strong {
            display: block;
            font-family: "Plus Jakarta Sans", sans-serif;
            font-size: 15px;
            font-weight: 800;
            color: #ffffff;
        }

        .footer-brand small {
            display: block;
            font-size: 11.5px;
            color: rgba(235, 245, 238, 0.65);
        }

        .footer-col p {
            font-size: 13px;
            color: rgba(235, 245, 238, 0.74);
            line-height: 1.65;
        }

        .footer-title {
            font-size: 12.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--lime);
            margin-bottom: 14px;
        }

        .footer-links {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 9px;
        }

        .footer-links a {
            font-size: 13px;
            color: rgba(235, 245, 238, 0.78);
            transition: color 0.2s ease, transform 0.2s ease;
            display: inline-block;
        }

        .footer-links a:hover {
            color: var(--lime);
            transform: translateX(3px);
        }

        .contact-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 9px;
            margin-bottom: 12px;
        }

        .contact-list li, .contact-list a {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            font-size: 12.5px;
            color: rgba(235, 245, 238, 0.78);
        }

        .contact-list i {
            color: var(--lime);
            margin-top: 2px;
        }

        .col-map-box {
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.12);
            height: 120px;
            margin-bottom: 10px;
        }

        .col-map-box iframe {
            width: 100%;
            height: 100%;
            border: 0;
            display: block;
        }

        .route-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--lime);
        }

        .social-media-icons {
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
            margin-top: 12px;
        }

        .social-icon {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.18);
            background: rgba(255, 255, 255, 0.06);
            display: grid;
            place-items: center;
            color: #ffffff;
            font-size: 15px;
            transition: all 0.25s var(--ease-out-expo);
        }

        .social-icon:hover {
            background: var(--lime);
            border-color: var(--lime);
            color: #112a1f;
            transform: translateY(-3px);
        }

        .footer-bottom {
            padding-top: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            font-size: 12px;
            color: rgba(235, 245, 238, 0.58);
        }

        /* =========================================
           SCROLL REVEAL ANIMATIONS
        ========================================= */
        .js-reveal .reveal {
            opacity: 0;
            transform: translateY(24px);
            transition: opacity 0.8s var(--ease-out-expo),
                        transform 0.8s var(--ease-out-expo);
        }

        .js-reveal .reveal.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        .reveal-delay-1 { transition-delay: 0.09s; }
        .reveal-delay-2 { transition-delay: 0.18s; }
        .reveal-delay-3 { transition-delay: 0.27s; }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
            .js-reveal .reveal { opacity: 1; transform: none; }
        }

        @media (max-width: 1024px) {
            .hero-shell { padding: 32px 24px 26px; }
            .hero-grid { grid-template-columns: 1fr; }
            .hero-backdrop { width: 100%; opacity: 0.35; }
            .hero-float-stack { flex-direction: row; flex-wrap: wrap; align-items: stretch; }
            .float-pill { width: calc(50% - 6px); margin-right: 0 !important; }
            .hero-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .mission-layout { grid-template-columns: 1fr; }
            .tps-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .cta-split { grid-template-columns: 1fr; }
            .footer-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 768px) {
            .mobile-menu-toggle { display: inline-flex; }
            .mobile-menu {
                display: none;
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                flex-direction: column;
                align-items: stretch;
                padding: 18px 22px 22px;
                background: var(--bg-card);
                border-bottom: 1px solid var(--border-soft);
                box-shadow: var(--shadow-md);
            }
            .navbar-content.menu-open .mobile-menu { display: flex; }
            .nav-links { flex-direction: column; align-items: flex-start; gap: 14px; margin-inline: 0; }
            .nav-actions { flex-direction: column; align-items: stretch; padding-top: 12px; border-top: 1px solid var(--border-soft); }
            .theme-toggle { width: auto; padding: 0 14px; }
            .theme-label { display: inline; }
            .float-pill { width: 100%; }
            .mission-cards { grid-template-columns: 1fr; }
            .mission-card { min-height: 200px; }
            .tps-grid { grid-template-columns: 1fr; }
            .footer-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <!-- SLIM NAVBAR -->
    <header class="navbar" id="mainNavbar">
        <div class="container navbar-content">
            <a href="{{ route('landing') }}" class="brand">
                <img src="{{ asset('images/logo-sipantau-tps.png') }}" alt="Logo SI Pantau TPS">
                <div class="brand-text">
                    <h2>SI PANTAU TPS</h2>
                    <p>DLH Kabupaten Indramayu</p>
                </div>
            </a>

            <button type="button"
                class="mobile-menu-toggle"
                id="mobileMenuToggle"
                aria-label="Buka menu navigasi"
                aria-expanded="false"
                aria-controls="mobileMenu">
                <span></span>
                <span></span>
                <span></span>
            </button>

            <div class="mobile-menu" id="mobileMenu">
                <nav class="nav-links" aria-label="Navigasi utama">
                    <a href="#beranda">Beranda</a>
                    <a href="#informasi">Layanan</a>
                    <a href="#data-tps">Data &amp; Peta TPS</a>
                    <a href="#pengaduan">Pengaduan</a>
                </nav>

                <div class="nav-actions">
                    <button type="button"
                        class="theme-toggle"
                        data-theme-toggle
                        aria-label="Ubah tema tampilan"
                        title="Ubah tema tampilan">
                        <i class="bi bi-moon-stars"></i>
                        <span class="theme-label">Ubah tema</span>
                    </button>

                    <a href="{{ route('login') }}" class="btn btn-nav-masuk">
                        Masuk
                    </a>

                    <a href="{{ route('register') }}" class="btn btn-nav-daftar">
                        Daftar
                    </a>
                </div>
            </div>
        </div>
    </header>

    <main>
        <!-- HERO SECTION -->
        <section class="hero-wrap" id="beranda">
            <div class="container">
                <div class="hero-shell" id="heroShell">
                    <div class="hero-orb hero-orb--1" aria-hidden="true"></div>
                    <div class="hero-orb hero-orb--2" aria-hidden="true"></div>

                    <div class="hero-backdrop" aria-hidden="true">
                        <img
                            src="{{ asset('images/hero-dlh-indramayu.jpg') }}"
                            alt="Dokumentasi Dinas Lingkungan Hidup Kabupaten Indramayu"
                        >
                    </div>

                    <div class="hero-grid">
                        <div class="hero-copy reveal">
                            <h1 class="hero-title">
                                {{ $pengaturanLanding['judul_hero'] }}
                            </h1>

                            <p class="hero-desc">
                                {{ $pengaturanLanding['deskripsi_hero'] }}
                            </p>

                            <div class="hero-actions">
                                <a href="#data-tps" class="btn btn-lime">
                                    <span>{{ $pengaturanLanding['judul_tombol_tps'] }}</span>
                                    <i class="bi bi-arrow-right arrow-move"></i>
                                </a>

                                <a href="{{ route('login') }}" class="btn btn-nav-ghost">
                                    <i class="bi bi-file-earmark-text"></i>
                                    <span>{{ $pengaturanLanding['judul_tombol_laporan'] }}</span>
                                </a>
                            </div>
                        </div>

                        <div class="hero-float-stack reveal reveal-delay-1" id="heroFloatStack">
                            <div class="float-pill">
                                <div class="float-icon">
                                    <i class="bi bi-geo-alt-fill"></i>
                                </div>
                                <div>
                                    <strong>Pemetaan TPS Akurat</strong>
                                    <span>Titik lokasi dan status kebersihan terpantau realtime.</span>
                                </div>
                            </div>

                            <div class="float-pill">
                                <div class="float-icon">
                                    <i class="bi bi-camera-fill"></i>
                                </div>
                                <div>
                                    <strong>Pengaduan Berbasis Bukti</strong>
                                    <span>Lampirkan foto dan koordinat langsung dari lokasi.</span>
                                </div>
                            </div>

                            <div class="float-pill">
                                <div class="float-icon">
                                    <i class="bi bi-truck"></i>
                                </div>
                                <div>
                                    <strong>Tindak Lanjut UPTD</strong>
                                    <span>Terhubung langsung ke armada pengangkut wilayah.</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- STATISTIK REALTIME -->
                    <div class="hero-stats">
                        <div class="stat-card reveal">
                            <div class="stat-value" id="statTotal">--</div>
                            <div class="stat-label">Total TPS</div>
                            <div class="stat-note">Terdaftar di sistem</div>
                        </div>

                        <div class="stat-card reveal reveal-delay-1">
                            <div class="stat-value" id="statBersih">--</div>
                            <div class="stat-label">TPS Bersih</div>
                            <div class="stat-note">Kondisi terpantau baik</div>
                        </div>

                        <div class="stat-card reveal reveal-delay-2">
                            <div class="stat-value" id="statTerlapor">--</div>
                            <div class="stat-label">TPS Terlapor</div>
                            <div class="stat-note">Perlu perhatian petugas</div>
                        </div>

                        <div class="stat-card reveal reveal-delay-3">
                            <div class="stat-value" id="statSelesai">--</div>
                            <div class="stat-label">Pengaduan Selesai</div>
                            <div class="stat-note">Telah ditindaklanjuti</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- LAYANAN SECTION -->
        <section class="section" id="informasi">
            <div class="container">
                <div class="mission-layout">
                    <div class="mission-copy reveal">
                        <h2>{{ $pengaturanLanding['judul_layanan'] }}</h2>
                        <p>{{ $pengaturanLanding['deskripsi_layanan'] }}</p>

                        <div class="mission-actions">
                            <a href="#data-tps" class="btn btn-forest">
                                <span>Jelajahi Data TPS</span>
                                <i class="bi bi-arrow-right arrow-move"></i>
                            </a>

                            <a href="{{ route('login') }}" class="btn btn-outline">
                                Masuk Portal
                            </a>
                        </div>
                    </div>

                    <div class="mission-cards">
                        <article class="mission-card mission-card--1 reveal">
                            <div class="mission-icon">
                                <i class="bi bi-map"></i>
                            </div>
                            <h3>Informasi Lokasi TPS</h3>
                            <p>
                                Lihat sebaran TPS aktif, alamat lengkap, dan status kebersihan
                                di seluruh kecamatan Kabupaten Indramayu.
                            </p>
                        </article>

                        <article class="mission-card mission-card--2 reveal reveal-delay-1">
                            <div class="mission-icon">
                                <i class="bi bi-clipboard-check"></i>
                            </div>
                            <h3>Pengaduan Masyarakat</h3>
                            <p>
                                Sampaikan laporan sampah menumpuk di dalam maupun luar TPS
                                lengkap dengan foto dan deteksi lokasi otomatis.
                            </p>
                        </article>

                        <article class="mission-card mission-card--3 reveal reveal-delay-2">
                            <div class="mission-icon">
                                <i class="bi bi-graph-up-arrow"></i>
                            </div>
                            <h3>Transparansi Penanganan</h3>
                            <p>
                                Pantau progres verifikasi UPTD hingga bukti penanganan selesai
                                secara terbuka dari akun Anda.
                            </p>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <!-- DATA TPS & PETA INTERAKTIF -->
        <section class="section section-surface" id="data-tps">
            <div class="container">
                <div class="section-heading reveal">
                    <div>
                        <h2>Informasi Tempat Penampungan Sementara</h2>
                        <p>Cari nama TPS, kecamatan, atau telusuri langsung melalui peta interaktif.</p>
                    </div>

                    <span class="live-badge" id="liveBadge" title="Data diperbarui otomatis">
                        <span class="live-dot"></span>
                        <span id="liveText">Memuat data...</span>
                    </span>
                </div>

                <div class="search-box reveal">
                    <i class="bi bi-search" style="color: var(--ink-muted);"></i>
                    <input
                        type="text"
                        id="searchTPS"
                        class="search-input"
                        placeholder="Cari nama TPS, wilayah UPTD, atau alamat..."
                        aria-label="Cari nama TPS atau lokasi"
                    >
                    <button type="button" class="btn btn-forest" id="searchButton">
                        Cari TPS
                    </button>
                </div>

                <div class="peta-sebaran-section reveal">
                    <div class="peta-sebaran-heading">
                        <h3>Sebaran Lokasi TPS Kabupaten Indramayu</h3>
                        <span class="peta-sebaran-count" id="jumlahMarkerTPS">
                            0 lokasi terpetakan
                        </span>
                    </div>

                    <div class="peta-sebaran-card">
                        <x-peta
                            :markers="$landing['map_markers'] ?? []"
                            mode="view"
                            filterable
                            height="440"
                            class="peta-sebaran"
                        />
                    </div>
                </div>

                <div class="tps-grid" id="tpsGrid"></div>

                <div class="load-more-wrap" id="loadMoreWrap" style="display:none">
                    <button type="button" class="btn btn-outline" id="loadMoreBtn"></button>
                </div>

                <div class="empty-result" id="emptyResult">
                    Data TPS yang dicari tidak ditemukan.
                </div>
            </div>
        </section>

        <!-- PENGADUAN CTA -->
        <section class="section" id="pengaduan">
            <div class="container">
                <div class="cta-split">
                    <div class="cta-editorial reveal">
                        <h2>Aksi Nyata. Lingkungan Terjaga. Indramayu Lebih Bersih.</h2>
                        <p>
                            Setiap laporan yang Anda kirim membantu Dinas Lingkungan Hidup dan UPTD
                            memprioritaskan pengangkutan sampah secara cepat dan tepat sasaran.
                        </p>
                    </div>

                    <div class="lime-card reveal reveal-delay-1">
                        <h3>Menemukan masalah pada TPS?</h3>
                        <p>
                            Laporkan kondisi TPS penuh atau tumpukan sampah di luar TPS dengan
                            menyertakan foto dan titik lokasi agar segera ditindaklanjuti petugas.
                        </p>
                        <a href="{{ route('login') }}" class="btn btn-forest">
                            <span>Mulai Pengaduan</span>
                            <i class="bi bi-arrow-right arrow-move"></i>
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- FOOTER -->
    <footer class="landing-footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <div class="footer-brand">
                        <img src="{{ asset('images/logo-sipantau-tps.png') }}" alt="Logo SI Pantau TPS">
                        <div>
                            <strong>SI PANTAU TPS</strong>
                            <small>DLH Kabupaten Indramayu</small>
                        </div>
                    </div>
                    <p>{{ $pengaturanLanding['teks_footer'] }}</p>
                </div>

                <div class="footer-col">
                    <h4 class="footer-title">Navigasi</h4>
                    <ul class="footer-links">
                        <li><a href="#beranda">Beranda</a></li>
                        <li><a href="#informasi">Layanan</a></li>
                        <li><a href="#data-tps">Data TPS</a></li>
                        <li><a href="{{ route('login') }}">Masuk</a></li>
                        <li><a href="{{ route('register') }}">Daftar</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h4 class="footer-title">Kontak &amp; Lokasi</h4>
                    <ul class="contact-list">
                        <li>
                            <i class="bi bi-geo-alt-fill"></i>
                            <span>Jl. Pahlawan No. 49, Lemahabang, Kec. Indramayu, Kab. Indramayu</span>
                        </li>
                        <li>
                            <a href="mailto:dlh@indramayukab.go.id">
                                <i class="bi bi-envelope-fill"></i>
                                <span>dlh@indramayukab.go.id</span>
                            </a>
                        </li>
                    </ul>

                    <div class="col-map-box">
                        <iframe
                            src="https://www.google.com/maps?q=-6.3261452,108.3204815&z=17&output=embed"
                            title="Peta lokasi Dinas Lingkungan Hidup Kabupaten Indramayu"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            allowfullscreen>
                        </iframe>
                    </div>

                    <a
                        href="https://www.google.com/maps/dir/?api=1&destination=-6.3261452%2C108.3204815"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="route-link"
                    >
                        <i class="bi bi-sign-turn-right-fill"></i>
                        Lihat Rute ke Kantor DLH
                    </a>
                </div>

                <div class="footer-col">
                    <h4 class="footer-title">Ikuti Kami</h4>
                    <p>Dapatkan informasi terbaru seputar kebersihan lingkungan Indramayu.</p>
                    <div class="social-media-icons">
                        <a href="https://www.tiktok.com/@dlh.indramayu" target="_blank" rel="noopener noreferrer" title="TikTok DLH Indramayu" class="social-icon">
                            <i class="bi bi-tiktok"></i>
                        </a>
                        <a href="https://www.instagram.com/dlh.indramayu" target="_blank" rel="noopener noreferrer" title="Instagram DLH Indramayu" class="social-icon">
                            <i class="bi bi-instagram"></i>
                        </a>
                        <a href="https://www.facebook.com/dlh.indramayu" target="_blank" rel="noopener noreferrer" title="Facebook DLH Indramayu" class="social-icon">
                            <i class="bi bi-facebook"></i>
                        </a>
                        <a href="https://www.youtube.com/@dlhindramayu" target="_blank" rel="noopener noreferrer" title="YouTube DLH Indramayu" class="social-icon">
                            <i class="bi bi-youtube"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; {{ date('Y') }} SI Pantau TPS &mdash; Dinas Lingkungan Hidup Kabupaten Indramayu</p>
                <p>Layanan Pemantauan &amp; Pelaporan Kebersihan Lingkungan</p>
            </div>
        </div>
    </footer>

    <!-- DATA REALTIME + COUNT-UP + PENCARIAN TPS -->
    <script>
        window.LANDING_DATA = @json($landing);

        (function () {
            const ENDPOINT = @json(route('landing.data'));
            const INTERVAL_MS = 10000;
            const BATAS_AWAL = 8;

            const grid = document.getElementById('tpsGrid');
            const emptyResult = document.getElementById('emptyResult');
            const searchInput = document.getElementById('searchTPS');
            const searchButton = document.getElementById('searchButton');
            const loadMoreWrap = document.getElementById('loadMoreWrap');
            const loadMoreBtn = document.getElementById('loadMoreBtn');
            const liveBadge = document.getElementById('liveBadge');
            const liveText = document.getElementById('liveText');
            const loginUrl = @json(route('login'));

            let data = window.LANDING_DATA;
            let tampilSemua = false;
            let lastSignature = '';
            let timer = null;

            const nf = new Intl.NumberFormat('id-ID');

            function animateNumber(el, target) {
                const start = 0;
                const duration = 700;
                const startTime = performance.now();
                function frame(now) {
                    const progress = Math.min((now - startTime) / duration, 1);
                    const eased = 1 - Math.pow(1 - progress, 3);
                    el.textContent = nf.format(Math.round(start + (target - start) * eased));
                    if (progress < 1) requestAnimationFrame(frame);
                }
                requestAnimationFrame(frame);
            }

            function setStat(id, value) {
                const el = document.getElementById(id);
                if (!el) return;
                const text = nf.format(value);
                if (el.textContent === '--') {
                    animateNumber(el, Number(value) || 0);
                } else if (el.textContent !== text) {
                    el.textContent = text;
                    el.classList.remove('is-updated');
                    void el.offsetWidth;
                    el.classList.add('is-updated');
                }
            }

            function renderStats() {
                setStat('statTotal', data.stats.total_tps);
                setStat('statBersih', data.stats.tps_bersih);
                setStat('statTerlapor', data.stats.tps_terlapor);
                setStat('statSelesai', data.stats.pengaduan_selesai);

                const jumlahPeta = document.getElementById('jumlahMarkerTPS');
                if (jumlahPeta) {
                    const jumlah = Array.isArray(data.map_markers) ? data.map_markers.length : 0;
                    jumlahPeta.textContent = nf.format(jumlah) + ' lokasi terpetakan';
                }
            }

            function el(tag, className, text) {
                const node = document.createElement(tag);
                if (className) node.className = className;
                if (text !== undefined) node.textContent = text;
                return node;
            }

            function buatKartu(t, index) {
                const card = el('article', 'tps-card');
                const visual = el('div', t.foto ? 'tps-image' : 'tps-visual');
                const number = el('span', 'tps-index', 'TPS ' + String(index + 1).padStart(2, '0'));

                if (t.foto) {
                    const img = el('img');
                    img.src = t.foto;
                    img.alt = 'Foto ' + (t.nama || 'TPS');
                    img.loading = 'lazy';
                    img.onerror = function () {
                        visual.className = 'tps-visual';
                        img.remove();
                        const symbol = el('i', 'bi bi-recycle');
                        visual.insertBefore(symbol, number);
                    };
                    visual.appendChild(img);
                } else {
                    visual.appendChild(el('i', 'bi bi-recycle'));
                }

                visual.appendChild(number);

                const body = el('div', 'tps-content');
                const terlapor = t.status === 'terlapor';

                body.appendChild(el(
                    'span',
                    'status ' + (terlapor ? 'status-alert' : 'status-active'),
                    terlapor ? 'Perlu Perhatian' : 'Kondisi Bersih'
                ));

                body.appendChild(el('h3', '', t.nama));

                const loc = el('p', 'tps-location');
                loc.title = t.alamat || '';
                loc.appendChild(el('i', 'bi bi-geo-alt'));
                loc.appendChild(document.createTextNode(t.wilayah || t.alamat || '-'));
                body.appendChild(loc);

                if (t.laporan_berjalan > 0) {
                    body.appendChild(el('p', 'tps-meta', t.laporan_berjalan + ' laporan masih berjalan'));
                }

                const link = el('a', 'tps-detail', 'Informasi TPS');
                link.href = loginUrl;
                body.appendChild(link);

                card.appendChild(visual);
                card.appendChild(body);
                return card;
            }

            function render() {
                const keyword = searchInput.value.toLowerCase().trim();
                const hasil = data.tps.filter(function (t) {
                    if (!keyword) return true;
                    return [t.nama, t.wilayah, t.alamat].join(' ').toLowerCase().includes(keyword);
                });

                const batasi = !keyword && !tampilSemua && hasil.length > BATAS_AWAL;
                const tampil = batasi ? hasil.slice(0, BATAS_AWAL) : hasil;

                grid.replaceChildren.apply(grid, tampil.map(buatKartu));

                emptyResult.style.display = hasil.length === 0 ? 'block' : 'none';
                emptyResult.textContent = data.tps.length === 0
                    ? 'Belum ada data TPS yang terdaftar.'
                    : 'Data TPS yang dicari tidak ditemukan.';

                if (batasi) {
                    loadMoreWrap.style.display = '';
                    loadMoreBtn.textContent = 'Tampilkan semua (' + hasil.length + ' TPS)';
                } else if (!keyword && tampilSemua && hasil.length > BATAS_AWAL) {
                    loadMoreWrap.style.display = '';
                    loadMoreBtn.textContent = 'Tampilkan lebih sedikit';
                } else {
                    loadMoreWrap.style.display = 'none';
                }
            }

            function setLive(online) {
                liveBadge.classList.toggle('is-offline', !online);
                if (online) {
                    const jam = new Date(data.updated_at).toLocaleTimeString('id-ID', {
                        hour: '2-digit', minute: '2-digit', second: '2-digit'
                    });
                    liveText.textContent = 'Realtime \u2022 diperbarui ' + jam;
                } else {
                    liveText.textContent = 'Koneksi terputus, mencoba lagi...';
                }
            }

            function terapkan(baru) {
                data = baru;
                window.dispatchEvent(new CustomEvent('landing:tps-updated', {
                    detail: Array.isArray(data.map_markers) ? data.map_markers : []
                }));
                renderStats();

                const signature = JSON.stringify([data.stats, data.tps]);
                if (signature !== lastSignature) {
                    lastSignature = signature;
                    render();
                }
                setLive(true);
            }

            async function ambilData() {
                try {
                    const res = await fetch(ENDPOINT, {
                        headers: { 'Accept': 'application/json' },
                        cache: 'no-store'
                    });
                    if (!res.ok) throw new Error('HTTP ' + res.status);
                    terapkan(await res.json());
                } catch (e) {
                    setLive(false);
                }
            }

            function mulaiPolling() {
                if (timer) return;
                timer = setInterval(ambilData, INTERVAL_MS);
            }

            function hentikanPolling() {
                clearInterval(timer);
                timer = null;
            }

            document.addEventListener('visibilitychange', function () {
                if (document.hidden) {
                    hentikanPolling();
                } else {
                    ambilData();
                    mulaiPolling();
                }
            });

            searchInput.addEventListener('input', render);
            searchButton.addEventListener('click', render);
            searchInput.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') render();
            });
            loadMoreBtn.addEventListener('click', function () {
                tampilSemua = !tampilSemua;
                render();
            });

            terapkan(data);
            mulaiPolling();
        })();
    </script>

    <!-- SCROLL REVEAL, PARALLAX & NAVBAR -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const navbar = document.getElementById('mainNavbar');
            window.addEventListener('scroll', function () {
                if (navbar) navbar.classList.toggle('is-scrolled', window.scrollY > 12);
            }, { passive: true });

            // Subtle mouse parallax on hero floating cards (desktop)
            const heroShell = document.getElementById('heroShell');
            const floatStack = document.getElementById('heroFloatStack');
            if (heroShell && floatStack && window.matchMedia('(pointer: fine)').matches) {
                heroShell.addEventListener('mousemove', function (e) {
                    const rect = heroShell.getBoundingClientRect();
                    const x = (e.clientX - rect.left) / rect.width - 0.5;
                    const y = (e.clientY - rect.top) / rect.height - 0.5;
                    floatStack.style.transform = `translate3d(${x * -10}px, ${y * -8}px, 0)`;
                });
                heroShell.addEventListener('mouseleave', function () {
                    floatStack.style.transform = 'translate3d(0, 0, 0)';
                });
            }

            document.body.classList.add('js-reveal');
            const revealItems = document.querySelectorAll('.reveal');

            if ('IntersectionObserver' in window) {
                const observer = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            observer.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.1, rootMargin: '0px 0px -30px 0px' });

                revealItems.forEach(function (item) { observer.observe(item); });
            } else {
                revealItems.forEach(function (item) { item.classList.add('is-visible'); });
            }

            // Mobile menu
            const navbarContent = document.querySelector('.navbar-content');
            const menuToggle = document.getElementById('mobileMenuToggle');
            const mobileMenu = document.getElementById('mobileMenu');
            if (!navbarContent || !menuToggle || !mobileMenu) return;

            function tutupMenu() {
                navbarContent.classList.remove('menu-open');
                menuToggle.setAttribute('aria-expanded', 'false');
            }

            menuToggle.addEventListener('click', function () {
                const open = navbarContent.classList.toggle('menu-open');
                menuToggle.setAttribute('aria-expanded', String(open));
            });

            mobileMenu.querySelectorAll('.nav-links a').forEach(function (link) {
                link.addEventListener('click', tutupMenu);
            });

            document.addEventListener('click', function (event) {
                if (!navbarContent.contains(event.target)) tutupMenu();
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') tutupMenu();
            });

            window.addEventListener('resize', function () {
                if (window.innerWidth > 768) tutupMenu();
            });
        });
    </script>
    <script src="{{ asset('js/tema-global.js') }}?v=6" defer></script>
</body>
</html>
