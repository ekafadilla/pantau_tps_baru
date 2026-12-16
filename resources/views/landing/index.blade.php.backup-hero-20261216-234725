<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="icon" type="image/png" href="{{ asset('images/logo-sipantau-tps.png') }}?v=1">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-sipantau-tps.png') }}">

    <title>SI Pantau TPS | DLH Kabupaten Indramayu</title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="{{ asset('css/tema-global.css') }}?v=4">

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
    --forest: #123d2b;
    --forest-2: #18583b;
    --green: #218653;
    --lime: #c7ef65;
    --mint: #eaf5e9;
    --paper: #f7f9f4;
    --white: #ffffff;
    --ink: #183528;
    --muted: #738078;
    --line: #e5ece5;
    --shadow: 0 16px 40px rgba(18,61,43,.09);
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

html {
    scroll-behavior: smooth;
    scroll-padding-top: 85px;
}

body {
    font-family: "Inter", "Segoe UI", Arial, sans-serif;
    background: var(--paper);
    color: var(--ink);
    line-height: 1.65;
    font-size: 14px;
    overflow-x: hidden;
}

a {
    text-decoration: none;
    color: inherit;
}

button, input {
    font: inherit;
}

.container {
    width: min(90%, 1200px);
    margin: auto;
}

/* NAVBAR */
.navbar {
    position: sticky;
    top: 0;
    z-index: 999;
    background: rgba(255,255,255,.88);
    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);
    border-bottom: 1px solid rgba(18,61,43,.08);
    transition: box-shadow .3s ease, background .3s ease;
}

.navbar-content {
    min-height: 72px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 25px;
}

.brand {
    display: flex;
    align-items: center;
    gap: 11px;
    flex-shrink: 0;
}

.brand-icon {
    width: 42px;
    height: 42px;
    display: grid;
    place-items: center;
    border-radius: 13px;
    color: white;
    font-size: 21px;
    background: linear-gradient(145deg, #2ba66a, #124b32);
    box-shadow: 0 7px 17px rgba(33,134,83,.22);
    transition: transform .3s ease;
}

.brand:hover .brand-icon {
    transform: rotate(-9deg) scale(1.06);
}

.brand h2 {
    color: var(--forest);
    font-size: 16px;
    font-weight: 850;
    line-height: 1.3;
    letter-spacing: -.4px;
}

.brand p {
    color: var(--muted);
    font-size: 10px;
}

.nav-links {
    display: flex;
    align-items: center;
    gap: 31px;
}

.nav-links a {
    position: relative;
    color: #52645a;
    font-size: 13px;
    font-weight: 600;
    transition: color .25s ease;
}

.nav-links a::after {
    content: "";
    position: absolute;
    left: 0;
    bottom: -8px;
    width: 0;
    height: 2px;
    border-radius: 5px;
    background: var(--green);
    transition: width .3s ease;
}

.nav-links a:hover {
    color: var(--green);
}

.nav-links a:hover::after {
    width: 100%;
}

.nav-actions {
    display: flex;
    align-items: center;
    gap: 9px;
}

/* BUTTON */
.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 10px 17px;
    border: 1px solid transparent;
    border-radius: 9px;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    transition: transform .25s ease, box-shadow .25s ease,
                background .25s ease, color .25s ease;
}

.btn:hover {
    transform: translateY(-3px);
}

.btn-primary {
    color: white;
    background: linear-gradient(135deg, #25945b, #176b43);
    box-shadow: 0 7px 18px rgba(33,134,83,.2);
}

.btn-primary:hover {
    background: linear-gradient(135deg, #2da96a, #155b39);
    box-shadow: 0 11px 23px rgba(33,134,83,.28);
}

.btn-outline {
    color: var(--forest-2);
    border-color: #b8d2bf;
    background: white;
}

.btn-outline:hover {
    color: var(--green);
    border-color: var(--green);
    background: #f0f8f0;
}

.btn-white {
    color: var(--forest);
    background: white;
    white-space: nowrap;
}

.btn-white:hover {
    background: var(--lime);
}

/* HERO */
.hero {
    position: relative;
    isolation: isolate;
    overflow: hidden;
    padding: 75px 0 88px;
    background:
        radial-gradient(ellipse at 85% 15%, rgba(199,239,101,.22), transparent 29%),
        radial-gradient(ellipse at 0% 100%, rgba(33,134,83,.10), transparent 35%),
        linear-gradient(120deg, #f0f7ed 0%, #f8faf5 52%, #e8f3e8 100%);
}

.hero::before,
.hero::after {
    content: "";
    position: absolute;
    z-index: -1;
    border-radius: 50%;
    pointer-events: none;
}

.hero::before {
    width: 420px;
    height: 420px;
    right: -180px;
    top: -210px;
    border: 1px solid rgba(33,134,83,.13);
    box-shadow: 0 0 0 35px rgba(33,134,83,.025),
                0 0 0 75px rgba(33,134,83,.02);
}

.hero::after {
    width: 180px;
    height: 180px;
    left: -100px;
    bottom: -100px;
    background: rgba(199,239,101,.15);
    filter: blur(8px);
}

.hero-content {
    display: grid;
    grid-template-columns: 1.03fr .97fr;
    align-items: center;
    gap: 65px;
}

.eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 7px 12px;
    margin-bottom: 20px;
    border: 1px solid #d5e9d5;
    border-radius: 30px;
    color: #176b43;
    background: rgba(255,255,255,.72);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1px;
}

.eyebrow::before {
    content: "";
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #8ccf46;
    box-shadow: 0 0 0 4px rgba(140,207,70,.15);
}

.hero h1 {
    max-width: 560px;
    margin-bottom: 19px;
    color: var(--forest);
    font-size: clamp(34px, 4.2vw, 51px);
    font-weight: 850;
    line-height: 1.13;
    letter-spacing: -1.8px;
}

.hero-description {
    max-width: 490px;
    margin-bottom: 26px;
    color: #687a6e;
    font-size: 14px;
    line-height: 1.9;
}

.hero-buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 11px;
}

.hero-buttons .btn {
    padding: 12px 18px;
}

.hero-visual {
    position: relative;
    min-height: 335px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    overflow: hidden;
    padding: 34px;
    border: 1px solid rgba(255,255,255,.8);
    border-radius: 24px;
    color: white;
    background:
        radial-gradient(circle at 85% 20%, rgba(199,239,101,.3), transparent 30%),
        linear-gradient(145deg, #174d35, #0d3025);
    box-shadow: 0 24px 55px rgba(18,61,43,.18);
}

.hero-visual::after {
    content: "";
    position: absolute;
    width: 240px;
    height: 240px;
    right: -85px;
    bottom: -105px;
    border: 1px solid rgba(255,255,255,.16);
    border-radius: 50%;
    box-shadow: 0 0 0 25px rgba(255,255,255,.035),
                0 0 0 55px rgba(255,255,255,.025);
}

.visual-topline {
    display: flex;
    align-items: center;
    gap: 9px;
    color: #d5e9d5;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.4px;
}

.visual-indicator {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: var(--lime);
    box-shadow: 0 0 0 5px rgba(199,239,101,.12);
}

.visual-symbol {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 94px;
    height: 94px;
    margin: 35px 0 23px;
    border: 1px solid rgba(255,255,255,.2);
    border-radius: 27px;
    color: var(--lime);
    background: rgba(255,255,255,.09);
    font-size: 48px;
}

.visual-title {
    position: relative;
    z-index: 1;
    font-size: clamp(25px, 3vw, 36px);
    font-weight: 850;
    letter-spacing: -1px;
}

.hero-visual p {
    position: relative;
    z-index: 1;
    max-width: 340px;
    margin-top: 10px;
    color: #d5e4d8;
    font-size: 13px;
    line-height: 1.8;
}

.visual-bottom {
    position: relative;
    z-index: 1;
    display: flex;
    justify-content: space-between;
    gap: 12px;
    margin-top: 30px;
    padding-top: 17px;
    border-top: 1px solid rgba(255,255,255,.17);
    color: #d5e4d8;
    font-size: 10px;
    font-weight: 700;
}

/* STATISTIK */
.stats-grid {
    position: relative;
    z-index: 2;
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 17px;
    margin-top: -28px;
}

.stat-card {
    position: relative;
    overflow: hidden;
    padding: 22px 23px;
    border: 1px solid rgba(220,232,220,.9);
    border-radius: 15px;
    background: white;
    box-shadow: 0 10px 28px rgba(18,61,43,.055);
    transition: transform .3s ease, box-shadow .3s ease;
}

.stat-card::before {
    content: "";
    position: absolute;
    width: 4px;
    left: 0;
    top: 18px;
    bottom: 18px;
    border-radius: 0 5px 5px 0;
    background: var(--green);
}

.stat-card:nth-child(2)::before {
    background: #8dbd43;
}

.stat-card:nth-child(3)::before {
    background: #e2aa48;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow);
}

.stat-label {
    color: #78867d;
    font-size: 12px;
    font-weight: 600;
}

.stat-value {
    margin-top: 5px;
    color: var(--forest);
    font-size: 31px;
    font-weight: 850;
    letter-spacing: -1px;
    line-height: 1.4;
}

.stat-note {
    margin-top: 4px;
    color: #96a198;
    font-size: 11px;
}

/* SECTION */
.section {
    padding: 76px 0;
}

.section-heading {
    display: flex;
    justify-content: space-between;
    align-items: end;
    gap: 20px;
    margin-bottom: 27px;
}

.section-heading h2 {
    margin-bottom: 5px;
    color: var(--forest);
    font-size: 27px;
    font-weight: 850;
    letter-spacing: -.8px;
}

.section-heading p {
    color: var(--muted);
    font-size: 13px;
}

/* SEARCH */
.search-box {
    display: flex;
    gap: 9px;
    margin-bottom: 23px;
    padding: 6px;
    border: 1px solid var(--line);
    border-radius: 12px;
    background: white;
    box-shadow: 0 5px 18px rgba(18,61,43,.035);
    transition: border-color .25s, box-shadow .25s;
}

.search-box:focus-within {
    border-color: #8dbd9b;
    box-shadow: 0 0 0 4px rgba(33,134,83,.08);
}

.search-input {
    flex: 1;
    min-width: 0;
    padding: 11px 13px;
    border: 0;
    outline: 0;
    color: var(--ink);
    background: transparent;
    font-size: 13px;
}

.search-input:focus {
    border: 0;
    box-shadow: none;
}

/* TPS CARDS */
.tps-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0,1fr));
    gap: 17px;
}

.tps-card {
    overflow: hidden;
    border: 1px solid var(--line);
    border-radius: 14px;
    background: white;
    box-shadow: 0 5px 18px rgba(18,61,43,.035);
    transition: transform .35s ease, box-shadow .35s ease,
                border-color .35s ease;
}

.tps-card:hover {
    transform: translateY(-7px);
    border-color: #c6dfc8;
    box-shadow: 0 17px 32px rgba(18,61,43,.11);
}

.tps-image {
    height: 155px;
    overflow: hidden;
    background: #e7efe7;
}

.tps-image img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .6s ease;
}

.tps-card:hover .tps-image img {
    transform: scale(1.07);
}

.tps-content {
    padding: 17px;
}

.status {
    display: inline-block;
    padding: 5px 10px;
    margin-bottom: 10px;
    border-radius: 30px;
    font-size: 10px;
    font-weight: 750;
}

.status-active {
    color: #237447;
    background: #e7f5e8;
}

.status-process {
    color: #95651a;
    background: #fff3d9;
}

.tps-content h3 {
    margin-bottom: 7px;
    color: var(--forest);
    font-size: 14px;
    font-weight: 750;
}

.tps-location {
    margin-bottom: 14px;
    color: #849087;
    font-size: 11px;
}

.tps-location i {
    margin-right: 4px;
    color: var(--green);
}

.tps-detail {
    display: block;
    padding: 9px;
    border: 1px solid #c8dfcd;
    border-radius: 8px;
    color: var(--forest-2);
    font-size: 11px;
    font-weight: 700;
    text-align: center;
    transition: all .25s ease;
}

.tps-detail:hover {
    color: white;
    border-color: var(--green);
    background: var(--green);
}

.empty-result {
    display: none;
    margin-top: 15px;
    padding: 25px;
    border: 1px solid var(--line);
    border-radius: 12px;
    color: var(--muted);
    background: white;
    text-align: center;
}

.data-note {
    margin-top: 17px;
    padding: 12px 15px;
    border-left: 3px solid #9acb65;
    border-radius: 5px;
    color: #778579;
    background: #edf5e9;
    font-size: 11px;
    line-height: 1.8;
}

/* REALTIME */
.live-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 7px 13px;
    border: 1px solid #d5e9d5;
    border-radius: 30px;
    color: #176b43;
    background: white;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

.live-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #22c55e;
    box-shadow: 0 0 0 0 rgba(34,197,94,.55);
    animation: livePulse 1.8s infinite;
}

.live-badge.is-offline { color: #95651a; border-color: #f0dca8; }
.live-badge.is-offline .live-dot { background: #e2aa48; animation: none; }

@keyframes livePulse {
    0%   { box-shadow: 0 0 0 0 rgba(34,197,94,.55); }
    70%  { box-shadow: 0 0 0 9px rgba(34,197,94,0); }
    100% { box-shadow: 0 0 0 0 rgba(34,197,94,0); }
}

.stat-value.is-updated { animation: statFlash .9s ease; }

@keyframes statFlash {
    0%   { color: #22a35f; transform: scale(1.08); }
    100% { color: var(--forest); transform: scale(1); }
}

.tps-meta {
    margin: -6px 0 12px;
    color: #96a198;
    font-size: 10.5px;
}

.status-alert {
    color: #a33b2a;
    background: #fdeae6;
}

.load-more-wrap { margin-top: 20px; text-align: center; }

/* BANNER PENGADUAN */
.complaint-banner {
    position: relative;
    isolation: isolate;
    overflow: hidden;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 25px;
    padding: 38px 40px;
    border: 1px solid rgba(255,255,255,.12);
    border-radius: 19px;
    color: white;
    background:
        radial-gradient(circle at 90% 10%, rgba(199,239,101,.23), transparent 28%),
        linear-gradient(120deg, #123d2b, #20774a);
    box-shadow: 0 15px 35px rgba(18,61,43,.16);
}

.complaint-banner::after {
    content: "";
    position: absolute;
    z-index: -1;
    width: 220px;
    height: 220px;
    right: 15%;
    bottom: -165px;
    border: 1px solid rgba(255,255,255,.16);
    border-radius: 50%;
    box-shadow: 0 0 0 25px rgba(255,255,255,.035),
                0 0 0 55px rgba(255,255,255,.025);
}

.complaint-banner h2 {
    margin-bottom: 8px;
    font-size: 24px;
    font-weight: 850;
    letter-spacing: -.5px;
}

.complaint-banner p {
    max-width: 650px;
    color: #d7e9dc;
    font-size: 12px;
    line-height: 1.8;
}

.complaint-banner .btn {
    position: relative;
    z-index: 1;
    padding: 12px 18px;
}

/* INFORMASI */
.information-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 17px;
}

.information-card {
    padding: 24px;
    border: 1px solid var(--line);
    border-radius: 14px;
    background: white;
    box-shadow: 0 5px 18px rgba(18,61,43,.035);
    transition: transform .3s ease, box-shadow .3s ease,
                border-color .3s ease;
}

.information-card:hover {
    transform: translateY(-6px);
    border-color: #c8dfca;
    box-shadow: var(--shadow);
}

.information-card .icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 47px;
    height: 47px;
    margin-bottom: 16px;
    border-radius: 13px;
    color: #20794b;
    background: linear-gradient(145deg, #e8f6e8, #d9eddb);
    font-size: 22px;
    transition: transform .3s ease;
}

.information-card:hover .icon {
    transform: rotate(-7deg) scale(1.08);
}

.information-card h3 {
    margin-bottom: 8px;
    color: var(--forest);
    font-size: 14px;
    font-weight: 800;
}

.information-card p {
    color: var(--muted);
    font-size: 12px;
    line-height: 1.8;
}

/* ANIMASI SCROLL */
.js-reveal .reveal {
    opacity: 0;
    transform: translateY(24px);
    transition: opacity .75s ease, transform .75s cubic-bezier(.2,.7,.2,1);
}

.js-reveal .reveal.is-visible {
    opacity: 1;
    transform: translateY(0);
}

.js-reveal .reveal-delay-1 {
    transition-delay: .12s;
}

.js-reveal .reveal-delay-2 {
    transition-delay: .23s;
}

.js-reveal .reveal-delay-3 {
    transition-delay: .34s;
}

@keyframes heroFloat {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-7px); }
}

.hero-image {
    animation: heroFloat 6s ease-in-out infinite;
}

/* RESPONSIVE */
@media (max-width: 950px) {
    .hero {
        padding: 60px 0 72px;
    }

    .hero-content {
        gap: 32px;
    }

    .hero h1 {
        font-size: clamp(31px, 4vw, 43px);
    }

    .hero-image {
        min-height: 270px;
    }

    .tps-grid {
        grid-template-columns: repeat(2, minmax(0,1fr));
    }
}

@media (max-width: 650px) {
    .container {
        width: 92%;
    }

    .navbar-content {
        min-height: auto;
        flex-wrap: wrap;
        gap: 10px;
        padding: 12px 0;
    }

    .brand h2 {
        font-size: 14px;
    }

    .nav-actions {
        gap: 6px;
    }

    .nav-actions .btn {
        padding: 8px 11px;
        font-size: 11px;
    }

    .nav-links {
        order: 3;
        width: 100%;
        justify-content: flex-start;
        gap: 23px;
        overflow-x: auto;
        padding: 5px 0;
    }

    .nav-links a {
        flex-shrink: 0;
        font-size: 12px;
    }

    .hero {
        padding: 43px 0 55px;
    }

    .hero-content {
        grid-template-columns: 1fr;
        gap: 26px;
    }

    .hero h1 {
        font-size: 34px;
        letter-spacing: -1px;
    }

    .hero-description {
        font-size: 13px;
    }

    .hero-image {
        min-height: 225px;
        border-radius: 15px;
    }

    .hero-buttons .btn {
        padding: 10px 12px;
        font-size: 11px;
    }

    .stats-grid {
        grid-template-columns: 1fr;
        gap: 10px;
        margin-top: 17px;
    }

    .stat-card {
        padding: 15px 19px;
    }

    .stat-value {
        font-size: 25px;
    }

    .section {
        padding: 48px 0;
    }

    .section-heading {
        align-items: flex-start;
        flex-direction: column;
        gap: 10px;
    }

    .section-heading h2 {
        font-size: 23px;
    }

    .search-box {
        flex-direction: column;
    }

    .search-box .btn {
        width: 100%;
    }

    .tps-grid {
        grid-template-columns: repeat(2, minmax(0,1fr));
        gap: 11px;
    }

    .tps-image {
        height: 120px;
    }

    .tps-content {
        padding: 12px;
    }

    .tps-content h3 {
        font-size: 12px;
    }

    .complaint-banner {
        align-items: flex-start;
        flex-direction: column;
        padding: 26px 23px;
    }

    .complaint-banner h2 {
        font-size: 21px;
    }

    .information-grid {
        grid-template-columns: 1fr;
    }

    .information-card {
        padding: 20px;
    }
}

@media (max-width: 380px) {
    .hero h1 {
        font-size: 30px;
    }

    .hero-buttons {
        flex-direction: column;
    }

    .tps-grid {
        grid-template-columns: 1fr;
    }
}

/* AKSESIBILITAS: HORMATI PENGATURAN REDUKSI ANIMASI */
@media (prefers-reduced-motion: reduce) {
    *,
    *::before,
    *::after {
        scroll-behavior: auto !important;
        animation-duration: .01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: .01ms !important;
    }

    .js-reveal .reveal {
        opacity: 1;
        transform: none;
    }
}

/* FOOTER */
body footer.landing-footer {
    display: block;
    width: 100%;
    background-color: #176b43;
    color: #ffffff;
    padding: 45px 0 20px;
    margin-top: 50px;
    box-sizing: border-box;
}

body footer.landing-footer .footer-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 24px;
    display: grid;
    grid-template-columns: 1.3fr 0.8fr 1.3fr 1fr;
    gap: 35px;
    align-items: start;
}

body footer.landing-footer .footer-col {
    display: flex;
    flex-direction: column;
}

body footer.landing-footer .footer-brand {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 18px;
    font-weight: bold;
    color: #ffffff;
    margin-bottom: 12px;
}

body footer.landing-footer .footer-brand i {
    font-size: 24px;
    color: #86efac;
}

body footer.landing-footer .footer-title {
    color: #ffffff;
    font-size: 15px;
    font-weight: 700;
    margin: 0 0 16px;
}

body footer.landing-footer p {
    font-size: 13px;
    line-height: 1.6;
    color: #d1e4d8;
    margin: 0 0 10px;
}

body footer.landing-footer ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

body footer.landing-footer li {
    margin-bottom: 10px;
    font-size: 13px;
    color: #d1e4d8;
}

body footer.landing-footer a {
    color: #d1e4d8;
    text-decoration: none;
    font-size: 13px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: color 0.2s ease;
}

/* PETA */
body footer.landing-footer .col-map-box {
    width: 100%;
    height: 140px;
    border-radius: 8px;
    overflow: hidden;
    margin-top: 15px;
    border: 1px solid rgba(255, 255, 255, 0.2);
}

body footer.landing-footer .col-map-box iframe {
    width: 100%;
    height: 100%;
    border: 0;
}
/* PETA END */

body footer.landing-footer a:hover {
    color: #86efac;
}

body footer.landing-footer .contact-info i {
    color: #86efac;
    font-size: 15px;
}

/* Style Tombol Sosial Media */
body footer.landing-footer .social-media-icons {
    display: flex;
    gap: 10px;
    margin-top: 5px;
}

body footer.landing-footer .social-icon {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.15);
    color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    text-decoration: none;
    transition: all 0.3s ease;
}

body footer.landing-footer .social-icon:hover {
    transform: translateY(-3px);
}

body footer.landing-footer .social-icon.tiktok:hover { background: #000000; }
body footer.landing-footer .social-icon.instagram:hover { background: #e1306c; }
body footer.landing-footer .social-icon.facebook:hover { background: #1877f2; }
body footer.landing-footer .social-icon.youtube:hover { background: #ff0000; }

body footer.landing-footer .footer-bottom {
    border-top: 1px solid rgba(255, 255, 255, 0.15);
    margin-top: 35px;
    padding-top: 18px;
    text-align: center;
    font-size: 12px;
    color: #a3c9b1;
}

/* Responsif Layar HP untuk Footer */
@media (max-width: 768px) {
    body footer.landing-footer .footer-container {
        grid-template-columns: 1fr;
        gap: 25px;
    }
}
    
/* ==================================================
   SI PANTAU TPS - REDESIGN STAGE 1
   Modern editorial / emerald and lime
================================================== */

:root {
    --forest: #123d2b;
    --forest-2: #204b38;
    --green: #176b49;
    --lime: #b8f500;
    --paper: #ffffff;
    --ink: #14291f;
    --muted: #78837c;
    --line: #e8ece8;
}

body {
    background: #fff;
    color: var(--ink);
    font-family: "Segoe UI", Arial, sans-serif;
}

.container {
    width: min(90%, 1320px);
}

/* TOPBAR */

.topbar {
    position: relative;
    z-index: 1001;
    background: var(--forest);
    color: #fff;
    font-size: 11px;
}

.topbar-inner {
    min-height: 37px;
    display: flex;
    align-items: center;
    gap: 28px;
}

.topbar-inner span {
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.topbar-inner i {
    color: var(--lime);
}

.topbar-highlight {
    margin-left: auto;
    padding: 0 20px;
    min-height: 37px;
    align-items: center;
    background: var(--lime);
    color: var(--forest);
    font-weight: 800;
}

/* NAVIGATION */

.navbar {
    position: sticky;
    top: 0;
    background: rgba(255,255,255,.97);
    border-bottom: 1px solid #edf0ed;
    box-shadow: 0 4px 18px rgba(18,61,43,.035);
}

.navbar-content {
    min-height: 82px;
}

.brand-icon {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    color: var(--forest);
    background: var(--lime);
    box-shadow: none;
}

.brand h2 {
    font-family: Georgia, serif;
    font-size: 19px;
    letter-spacing: .2px;
    color: var(--forest);
}

.brand p {
    font-size: 10px;
    letter-spacing: .5px;
}

.nav-links {
    gap: 32px;
}

.nav-links a {
    color: #34483c;
    font-size: 12px;
    font-weight: 700;
}

.nav-links a::after {
    background: var(--lime);
    height: 3px;
}

.btn {
    border-radius: 5px;
    font-size: 12px;
    padding: 12px 19px;
}

.btn-primary {
    color: var(--forest);
    background: var(--lime);
    box-shadow: none;
}

.btn-primary:hover {
    color: #fff;
    background: var(--forest);
    box-shadow: none;
}

.btn-outline {
    border-color: #cbd5cd;
    color: var(--forest);
}

.btn-outline:hover {
    color: var(--forest);
    background: #f2f7ed;
}

/* HERO */

.hero {
    padding: 72px 0 75px;
    background: #f7f8f5;
    overflow: hidden;
}

.hero-content {
    grid-template-columns: 1fr 1fr;
    gap: 65px;
    min-height: 440px;
}

.hero-copy {
    position: relative;
    z-index: 2;
}

.eyebrow {
    border: 0;
    border-radius: 3px;
    padding: 0;
    margin-bottom: 23px;
    color: var(--green);
    background: transparent;
    font-size: 11px;
    letter-spacing: 1.2px;
}

.eyebrow::before {
    width: 9px;
    height: 9px;
    background: var(--lime);
    box-shadow: 4px 0 0 var(--forest);
}

.hero h1 {
    max-width: 610px;
    margin-bottom: 20px;
    color: #14291f;
    font-family: "Segoe UI", Arial, sans-serif;
    font-size: clamp(40px, 5vw, 65px);
    font-weight: 800;
    line-height: 1.08;
    letter-spacing: -2.5px;
}

.hero-description {
    max-width: 490px;
    color: #77817a;
    font-size: 14px;
    line-height: 1.9;
}

.hero-buttons {
    gap: 13px;
}

.hero-buttons .btn {
    min-height: 46px;
    padding: 12px 20px;
}

.hero-note {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-top: 27px;
    color: #6d7c72;
    font-size: 11px;
    font-weight: 600;
}

.hero-note-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: var(--lime);
    box-shadow: 0 0 0 4px rgba(184,245,0,.17);
}

/* PHOTO COLLAGE */

.hero-collage {
    position: relative;
    min-height: 405px;
    isolation: isolate;
}

.collage-main {
    position: absolute;
    top: 0;
    right: 0;
    width: 75%;
    height: 88%;
    overflow: hidden;
    border-radius: 8px 48px 8px 48px;
    background: #dce5dc;
}

.collage-main img,
.collage-secondary img {
    width: 100%;
    height: 100%;
    display: block;
    object-fit: cover;
    filter: grayscale(100%);
    transition: filter .5s ease, transform .7s ease;
}

.hero-collage:hover img {
    filter: grayscale(25%);
}

.hero-collage:hover .collage-main img {
    transform: scale(1.04);
}

.collage-secondary {
    position: absolute;
    left: 0;
    bottom: 0;
    width: 49%;
    height: 48%;
    overflow: hidden;
    border: 8px solid #f7f8f5;
    border-radius: 8px 35px 8px 35px;
    background: #dce5dc;
}

.collage-label {
    position: absolute;
    z-index: 3;
    left: 5%;
    top: 14%;
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 13px 17px;
    border-radius: 6px;
    color: #fff;
    background: var(--forest);
    box-shadow: 0 12px 30px rgba(18,61,43,.2);
}

.collage-label-icon {
    display: grid;
    place-items: center;
    width: 38px;
    height: 38px;
    border-radius: 50%;
    color: var(--forest);
    background: var(--lime);
    font-size: 19px;
}

.collage-label strong,
.collage-label small {
    display: block;
}

.collage-label strong {
    font-size: 11px;
    letter-spacing: .5px;
}

.collage-label small {
    margin-top: 2px;
    color: #d5e3d9;
    font-size: 10px;
}

.collage-orbit {
    position: absolute;
    z-index: -1;
    right: -40px;
    bottom: 10px;
    width: 145px;
    height: 145px;
    border: 1px solid rgba(18,61,43,.16);
    border-radius: 50%;
    box-shadow: 0 0 0 18px rgba(18,61,43,.025),
                0 0 0 36px rgba(18,61,43,.02);
}

.collage-spark {
    position: absolute;
    z-index: 3;
    right: 4%;
    bottom: 5%;
    color: var(--lime);
    font-size: 55px;
    line-height: 1;
}

/* RUNNING TEXT */

.ticker-section {
    overflow: hidden;
    background: var(--forest);
    color: #fff;
}

.ticker-track {
    display: flex;
    width: max-content;
    animation: pantauTicker 32s linear infinite;
}

.ticker-section:hover .ticker-track {
    animation-play-state: paused;
}

.ticker-content {
    display: flex;
    align-items: center;
    gap: 34px;
    padding: 16px 18px;
    white-space: nowrap;
    font-size: 17px;
    font-weight: 700;
}

.ticker-content b {
    color: var(--lime);
    font-size: 23px;
}

@keyframes pantauTicker {
    from { transform: translateX(0); }
    to { transform: translateX(-50%); }
}

/* STATISTICS */

.stats-grid {
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 0;
    margin-top: 0;
    padding-top: 55px;
    padding-bottom: 55px;
}

.stat-card {
    position: relative;
    padding: 10px 28px;
    border: 0;
    border-right: 1px solid #dce3dd;
    border-radius: 0;
    background: transparent;
    box-shadow: none;
}

.stat-card:last-child {
    border-right: 0;
}

.stat-card:hover {
    transform: none;
    box-shadow: none;
}

.stat-label {
    color: #77817a;
    font-size: 12px;
    font-weight: 600;
}

.stat-value {
    margin: 4px 0;
    color: var(--forest);
    font-size: clamp(31px, 3.5vw, 45px);
    font-weight: 800;
    line-height: 1.2;
    letter-spacing: -1.5px;
}

.stat-note {
    color: #8a938c;
    font-size: 11px;
}

/* RESPONSIVE */

@media (max-width: 950px) {
    .hero-content {
        gap: 35px;
    }

    .hero h1 {
        font-size: clamp(36px, 5vw, 52px);
    }

    .hero-collage {
        min-height: 340px;
    }

    .stats-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        row-gap: 25px;
    }

    .stat-card:nth-child(2) {
        border-right: 0;
    }
}

@media (max-width: 650px) {
    .topbar-inner {
        min-height: 34px;
        justify-content: center;
        gap: 12px;
        font-size: 9px;
    }

    .topbar-inner span:nth-child(2) {
        display: none;
    }

    .topbar-highlight {
        display: none !important;
    }

    .navbar-content {
        min-height: 68px;
        flex-wrap: wrap;
        gap: 10px;
        padding-top: 10px;
        padding-bottom: 10px;
    }

    .nav-links {
        order: 3;
        width: 100%;
        justify-content: center;
        gap: 24px;
        padding: 8px 0;
    }

    .nav-links a {
        font-size: 11px;
    }

    .brand h2 {
        font-size: 15px;
    }

    .brand-icon {
        width: 39px;
        height: 39px;
    }

    .nav-actions .btn {
        padding: 9px 12px;
        font-size: 10px;
    }

    .hero {
        padding: 48px 0 45px;
    }

    .hero-content {
        grid-template-columns: 1fr;
        gap: 35px;
    }

    .hero h1 {
        font-size: clamp(37px, 10vw, 50px);
        letter-spacing: -1.7px;
    }

    .hero-description {
        font-size: 13px;
    }

    .hero-collage {
        min-height: 310px;
    }

    .collage-main {
        width: 82%;
    }

    .collage-secondary {
        width: 53%;
        height: 43%;
    }

    .ticker-content {
        gap: 20px;
        padding: 13px;
        font-size: 13px;
    }

    .stats-grid {
        padding-top: 35px;
        padding-bottom: 35px;
    }

    .stat-card {
        padding: 8px 15px;
    }

    .stat-value {
        font-size: 34px;
    }
}

@media (max-width: 380px) {
    .hero-buttons {
        flex-direction: column;
        align-items: stretch;
    }

    .hero-collage {
        min-height: 260px;
    }

    .stats-grid {
        grid-template-columns: 1fr 1fr;
    }

    .stat-card {
        border-right: 0;
        border-bottom: 1px solid #e5eae5;
    }
}

@media (prefers-reduced-motion: reduce) {
    .ticker-track {
        animation: none;
    }

    .hero-collage img {
        transition: none;
    }
}

/* =====================================================
   PENYEMPURNAAN VISUAL SI PANTAU TPS
   ===================================================== */

:root {
    --accent-lime: #c7f000;
    --accent-green: #238653;
    --deep-green: #103d2c;
    --soft-green: #e7f1e6;
    --warm-paper: #f5f4ed;
}

/* NAVBAR */

.navbar {
    background: rgba(255,255,255,.94);
    backdrop-filter: blur(16px);
    box-shadow: 0 8px 28px rgba(20,48,34,.07);
    border-bottom: 1px solid rgba(16,61,44,.08);
}

.navbar-content {
    min-height: 86px;
}

.brand {
    gap: 13px;
}

.brand-icon {
    transition: transform .35s ease, box-shadow .35s ease;
}

.brand:hover .brand-icon {
    transform: rotate(-12deg) scale(1.08);
    box-shadow: 0 9px 24px rgba(166,210,0,.25);
}

.brand h2 {
    font-family: "Segoe UI", Arial, sans-serif;
    font-weight: 900;
    letter-spacing: -.7px;
}

.nav-links {
    gap: 35px;
}

.nav-links a {
    font-size: 13px;
    font-weight: 800;
    transition: color .25s ease;
}

.nav-links a:hover {
    color: #6a9900;
}

.nav-links a::after {
    bottom: -11px;
    height: 3px;
    border-radius: 10px;
    background: var(--accent-lime);
}

.nav-actions {
    gap: 11px;
}

.nav-actions .btn {
    min-height: 43px;
    padding: 11px 21px;
    border-radius: 9px;
    font-weight: 800;
    transition: all .3s ease;
}

.nav-actions .btn-primary {
    background: var(--accent-lime);
    color: #18351f;
    box-shadow: 0 6px 16px rgba(166,210,0,.2);
}

.nav-actions .btn-primary:hover {
    background: var(--deep-green);
    color: white;
    transform: translateY(-3px);
}

.nav-actions .btn-outline:hover {
    background: #edf5e8;
    transform: translateY(-3px);
}

/* HERO */

.hero {
    position: relative;
    padding: 86px 0 92px;
    background:
        radial-gradient(ellipse at 8% 90%, rgba(199,240,0,.15), transparent 32%),
        radial-gradient(ellipse at 92% 12%, rgba(35,134,83,.14), transparent 35%),
        linear-gradient(120deg, #f7f8f0 0%, #edf4e9 52%, #e2eddf 100%);
}

.hero::before {
    width: 520px;
    height: 520px;
    right: -220px;
    top: -260px;
    border-color: rgba(35,134,83,.12);
    box-shadow:
        0 0 0 45px rgba(35,134,83,.035),
        0 0 0 95px rgba(35,134,83,.025);
}

.hero-content {
    gap: 58px;
}

.hero h1 {
    color: #153b2b;
    font-size: clamp(42px, 5.2vw, 68px);
    font-weight: 900;
    letter-spacing: -3px;
    line-height: 1.06;
}

.hero-description {
    color: #62746a;
    font-size: 15px;
    line-height: 1.9;
}

.eyebrow {
    color: #347c42;
    font-weight: 900;
    letter-spacing: 1.5px;
}

.hero-buttons {
    gap: 14px;
    margin-top: 29px;
}

.hero-buttons .btn {
    min-height: 51px;
    padding: 14px 22px;
    border-radius: 10px;
    font-size: 12px;
    font-weight: 850;
}

.hero-buttons .btn-primary {
    color: #18351f;
    background: var(--accent-lime);
    box-shadow: 0 10px 22px rgba(166,210,0,.2);
}

.hero-buttons .btn-primary:hover {
    color: white;
    background: var(--deep-green);
    transform: translateY(-4px);
    box-shadow: 0 14px 25px rgba(16,61,44,.2);
}

.hero-buttons .btn-outline {
    color: var(--deep-green);
    border: 1px solid #c5d4c5;
    background: rgba(255,255,255,.82);
}

.hero-buttons .btn-outline:hover {
    color: white;
    border-color: var(--deep-green);
    background: var(--deep-green);
    transform: translateY(-4px);
}

.hero-note {
    margin-top: 30px;
}

/* HERO PHOTO COLLAGE */

.hero-collage {
    min-height: 430px;
}

.collage-main {
    width: 78%;
    height: 86%;
    border-radius: 12px 58px 12px 58px;
    box-shadow: 0 24px 55px rgba(22,58,37,.17);
    background: #cbd9c9;
}

.collage-main img {
    filter: saturate(.78) contrast(1.03);
}

.hero-collage:hover .collage-main img {
    filter: saturate(1.05);
}

.collage-secondary.collage-feature {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    justify-content: center;
    gap: 9px;
    width: 52%;
    height: 43%;
    padding: 22px;
    border: 7px solid #edf4e9;
    border-radius: 9px 34px 9px 34px;
    color: #173d2c;
    background: linear-gradient(145deg, #d8edc9, #b9d8b0);
    box-shadow: 0 15px 35px rgba(20,60,37,.12);
    z-index: 2;
}

.collage-feature-icon {
    display: grid;
    place-items: center;
    width: 43px;
    height: 43px;
    border-radius: 13px;
    color: #173d2c;
    background: var(--accent-lime);
    font-size: 22px;
}

.collage-feature strong {
    font-size: 13px;
    line-height: 1.4;
}

.collage-feature small {
    color: #58725d;
    font-size: 10px;
}

.collage-label {
    border-radius: 13px;
    box-shadow: 0 15px 35px rgba(12,48,32,.2);
}

.collage-label-icon {
    background: var(--accent-lime);
}

.collage-orbit {
    border-color: rgba(35,134,83,.18);
}

.collage-spark {
    color: #9bc900;
}

/* RUNNING INFORMATION STRIP */

.ticker-section {
    overflow: hidden;
    background: var(--deep-green);
}

.ticker-content {
    color: rgba(255,255,255,.9);
}

.ticker-content b {
    color: var(--accent-lime);
}

/* STATISTICS */

.stats-grid {
    position: relative;
    margin-top: -1px;
    padding: 47px 0;
    grid-template-columns: repeat(4, minmax(0,1fr));
    gap: 13px;
}

.stat-card {
    min-height: 145px;
    padding: 23px 25px;
    overflow: hidden;
    border: 1px solid #e3eadf;
    border-radius: 17px;
    background: linear-gradient(145deg, #fff, #f3f7ee);
    box-shadow: 0 9px 25px rgba(23,60,38,.055);
    transition: transform .3s ease, box-shadow .3s ease;
}

.stat-card::before {
    width: 5px;
    border-radius: 0 5px 5px 0;
}

.stat-card:hover {
    transform: translateY(-7px);
    box-shadow: 0 17px 35px rgba(23,60,38,.12);
}

.stat-card:last-child {
    border-right: 1px solid #e3eadf;
}

.stat-label {
    color: #65776a;
    font-weight: 800;
}

.stat-value {
    color: #174b32;
    font-size: clamp(34px, 3.6vw, 47px);
    font-weight: 900;
}

.stat-note {
    color: #829086;
}

/* SECTION HEADINGS */

.section {
    position: relative;
}

.section-heading {
    align-items: flex-end;
    gap: 20px;
    margin-bottom: 30px;
}

.section-heading h2 {
    color: #173d2c;
    font-size: clamp(25px, 3vw, 36px);
    font-weight: 900;
    letter-spacing: -1px;
}

.section-heading p {
    margin-top: 8px;
    color: #758379;
    font-size: 14px;
}

.live-badge {
    padding: 10px 15px;
    border: 1px solid #d8e9d6;
    border-radius: 30px;
    color: #277343;
    background: #eff8e9;
    font-weight: 800;
}

/* TPS SEARCH */

.search-box {
    max-width: 720px;
    margin: 0 auto 30px;
    padding: 8px;
    border: 1px solid #dce8d9;
    border-radius: 14px;
    background: white;
    box-shadow: 0 12px 30px rgba(20,60,37,.07);
}

.search-input {
    padding: 13px 16px;
    font-size: 14px;
}

.search-box .btn {
    min-height: 45px;
    border-radius: 10px;
}

.tps-grid {
    gap: 21px;
}

.tps-card {
    border: 1px solid #e0e9dd;
    border-radius: 17px;
    box-shadow: 0 9px 24px rgba(20,60,37,.055);
}

.tps-card:hover {
    transform: translateY(-8px);
    border-color: #b8d6a9;
    box-shadow: 0 20px 35px rgba(20,60,37,.12);
}

.tps-visual {
    position: relative;
    display: flex;
    min-height: 150px;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    gap: 8px;
    overflow: hidden;
    color: #1b4b32;
    background:
        radial-gradient(circle at 80% 15%, rgba(199,240,0,.35), transparent 35%),
        linear-gradient(145deg, #e3f0dc, #c6dfc2);
}

.tps-visual::before,
.tps-visual::after {
    content: "";
    position: absolute;
    width: 125px;
    height: 125px;
    border: 1px solid rgba(35,100,55,.14);
    border-radius: 50%;
}

.tps-visual::before {
    top: -65px;
    left: -35px;
}

.tps-visual::after {
    right: -55px;
    bottom: -80px;
}

.tps-visual i {
    position: relative;
    z-index: 1;
    font-size: 39px;
    color: #43834b;
}

.tps-visual span {
    position: relative;
    z-index: 1;
    font-size: 10px;
    font-weight: 900;
    letter-spacing: 1.5px;
}

.tps-content {
    padding: 19px;
}

.tps-content h3 {
    font-size: 15px;
    font-weight: 850;
}

/* COMPLAINT BANNER */

.complaint-banner {
    position: relative;
    overflow: hidden;
    padding: 43px 48px;
    border: 1px solid rgba(255,255,255,.15);
    border-radius: 23px;
    background:
        radial-gradient(circle at 88% 15%, rgba(199,240,0,.22), transparent 28%),
        linear-gradient(120deg, #123d2b, #216e45);
    box-shadow: 0 18px 40px rgba(16,61,44,.15);
}

.complaint-banner h2 {
    color: white;
    font-size: clamp(25px, 3vw, 36px);
    font-weight: 900;
}

.complaint-banner p {
    max-width: 650px;
    color: #d7e8d9;
    line-height: 1.8;
}

.complaint-banner .btn-white {
    padding: 14px 22px;
    border-radius: 10px;
    color: #18351f;
    background: var(--accent-lime);
    font-weight: 850;
    transition: all .3s ease;
}

.complaint-banner .btn-white:hover {
    color: white;
    background: #2b8b52;
    transform: translateY(-4px);
}

/* SERVICE CARDS */

.information-grid {
    gap: 20px;
}

.information-card {
    position: relative;
    overflow: hidden;
    padding: 29px 25px;
    border: 1px solid #e1eadc;
    border-radius: 18px;
    background: linear-gradient(150deg, #fff, #f0f6eb);
    box-shadow: 0 9px 24px rgba(20,60,37,.05);
    transition: transform .3s ease, box-shadow .3s ease;
}

.information-card::after {
    content: "";
    position: absolute;
    width: 115px;
    height: 115px;
    right: -55px;
    bottom: -60px;
    border: 17px solid rgba(126,180,85,.10);
    border-radius: 50%;
    pointer-events: none;
}

.information-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 18px 35px rgba(20,60,37,.11);
}

.information-card .icon {
    display: grid;
    place-items: center;
    width: 57px;
    height: 57px;
    margin-bottom: 21px;
    border-radius: 16px;
    color: #214f31;
    background: var(--accent-lime);
    font-size: 25px;
}

.information-card h3 {
    color: #173d2c;
    font-size: 17px;
    font-weight: 850;
}

.information-card p {
    color: #718076;
    line-height: 1.8;
}

/* FOOTER */

body footer.landing-footer {
    position: relative;
    overflow: hidden;
    margin-top: 70px;
    padding-top: 65px;
    color: #e7f0e8;
    background:
        radial-gradient(circle at 90% 0%, rgba(199,240,0,.12), transparent 25%),
        linear-gradient(145deg, #0c3023, #164b32);
}

body footer.landing-footer .footer-container {
    gap: 38px;
}

body footer.landing-footer .footer-title {
    color: var(--accent-lime);
    font-size: 14px;
    font-weight: 900;
    letter-spacing: .3px;
}

body footer.landing-footer p,
body footer.landing-footer li,
body footer.landing-footer a {
    color: #d1dfd4;
    line-height: 1.9;
}

body footer.landing-footer a:hover {
    color: var(--accent-lime);
}

body footer.landing-footer .footer-brand {
    color: white;
    font-size: 19px;
    font-weight: 900;
}

body footer.landing-footer .footer-brand i {
    color: #173d2c;
    background: var(--accent-lime);
}

body footer.landing-footer .social-icon {
    border: 1px solid rgba(255,255,255,.2);
    background: rgba(255,255,255,.08);
    transition: all .3s ease;
}

body footer.landing-footer .social-icon:hover {
    transform: translateY(-5px);
    color: #173d2c;
    background: var(--accent-lime);
}

body footer.landing-footer .footer-bottom {
    margin-top: 45px;
    border-top: 1px solid rgba(255,255,255,.13);
    color: #bdcfc1;
}

/* RESPONSIVE */

@media (max-width: 950px) {
    .stats-grid {
        grid-template-columns: repeat(2, minmax(0,1fr));
    }

    .stat-card:nth-child(2) {
        border-right: 1px solid #e3eadf;
    }

    .stat-card:nth-child(even) {
        border-right: 1px solid #e3eadf;
    }

    .hero-collage {
        min-height: 350px;
    }
}

@media (max-width: 650px) {
    .navbar-content {
        min-height: 70px;
    }

    .nav-links {
        gap: 20px;
    }

    .nav-links a {
        font-size: 11px;
    }

    .hero {
        padding: 52px 0 55px;
    }

    .hero h1 {
        font-size: clamp(38px, 10vw, 49px);
        letter-spacing: -1.8px;
    }

    .hero-collage {
        min-height: 300px;
    }

    .stats-grid {
        padding: 30px 0;
        gap: 10px;
    }

    .stat-card {
        min-height: 125px;
        padding: 17px 14px;
        border: 1px solid #e3eadf;
        border-radius: 13px;
    }

    .stat-value {
        font-size: 32px;
    }

    .section-heading {
        align-items: flex-start;
        flex-direction: column;
    }

    .complaint-banner {
        padding: 30px 23px;
        gap: 20px;
    }

    body footer.landing-footer {
        margin-top: 45px;
        padding-top: 45px;
    }
}

@media (max-width: 380px) {
    .nav-links {
        gap: 13px;
    }

    .nav-actions .btn {
        padding: 8px 10px;
    }

    .collage-label {
        left: 0;
        max-width: 190px;
    }
}

.peta-sebaran-section {
    margin: 34px 0 38px;
}

.peta-sebaran-heading {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    gap: 16px;
    margin-bottom: 16px;
}

.peta-sebaran-eyebrow {
    display: inline-block;
    color: var(--green);
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1.8px;
    margin-bottom: 7px;
}

.peta-sebaran-heading h3 {
    margin: 0 0 6px;
    color: var(--ink);
    font-size: clamp(22px, 3vw, 30px);
    font-weight: 800;
}

.peta-sebaran-heading p {
    margin: 0;
    color: var(--muted);
    font-size: 14px;
}

.peta-sebaran-count {
    flex-shrink: 0;
    padding: 8px 13px;
    border: 1px solid var(--line);
    border-radius: 999px;
    color: var(--forest);
    background: var(--mint);
    font-size: 12px;
    font-weight: 700;
}

.peta-sebaran-card {
    padding: 12px;
    overflow: hidden;
    border: 1px solid var(--line);
    border-radius: 20px;
    background: var(--white);
    box-shadow: var(--shadow);
}

.peta-sebaran .peta-kanvas {
    min-height: 300px;
    border: 0;
    border-radius: 13px;
}

.peta-sebaran-legend {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 14px;
    margin-top: 12px;
    color: var(--muted);
    font-size: 12px;
}

.peta-sebaran-legend span {
    display: inline-flex;
    align-items: center;
    gap: 7px;
}

.legend-dot {
    width: 10px;
    height: 10px;
    display: inline-block;
    border-radius: 50%;
}

.legend-tps {
    background: var(--forest-2);
}

.peta-sebaran-note {
    color: var(--muted);
}

@media (max-width: 600px) {
    .peta-sebaran-heading {
        align-items: flex-start;
        flex-direction: column;
    }

    .peta-sebaran-card {
        padding: 7px;
        border-radius: 14px;
    }

    .peta-sebaran .peta-kanvas {
        min-height: 280px;
    }
}

/* =========================================
   RESPONSIVE NAVBAR SI PANTAU TPS
========================================= */

.brand img {
    width: 52px !important;
    height: 52px !important;
    object-fit: contain;
    flex-shrink: 0;
}

@media (max-width: 950px) {
    .navbar-content {
        gap: 16px;
    }

    .nav-links {
        gap: 20px;
    }

    .nav-actions {
        gap: 8px;
    }
}

@media (max-width: 650px) {
    .navbar-content {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        padding-top: 12px;
        padding-bottom: 10px;
    }

    .brand {
        order: 1;
        flex: 1 1 auto;
        min-width: 0;
        gap: 9px;
    }

    .brand img {
        width: 43px !important;
        height: 43px !important;
    }

    .brand h2 {
        font-size: 14px;
        line-height: 1.25;
    }

    .brand p {
        font-size: 9px;
    }

    .nav-actions {
        order: 2;
        display: flex;
        flex: 0 0 auto;
        align-items: center;
        gap: 6px;
    }

    .nav-actions .theme-toggle {
        min-width: 40px;
        min-height: 40px;
        padding: 8px;
        justify-content: center;
    }

    .nav-actions .theme-label {
        display: none;
    }

    .nav-actions .btn {
        min-height: 40px;
        padding: 8px 12px;
        font-size: 11px;
        white-space: nowrap;
    }

    .nav-links {
        order: 3;
        display: flex;
        flex: 1 0 100%;
        width: 100%;
        justify-content: center;
        align-items: center;
        gap: clamp(16px, 5vw, 25px);
        padding: 10px 0 5px;
        overflow-x: auto;
        white-space: nowrap;
        scrollbar-width: none;
    }

    .nav-links::-webkit-scrollbar {
        display: none;
    }

    .nav-links a {
        flex-shrink: 0;
        font-size: 12px;
    }
}

@media (max-width: 380px) {
    .navbar-content {
        gap: 8px;
    }

    .brand {
        gap: 6px;
    }

    .brand img {
        width: 37px !important;
        height: 37px !important;
    }

    .brand h2 {
        font-size: 12px;
    }

    .brand p {
        font-size: 8px;
    }

    .nav-actions {
        gap: 4px;
    }

    .nav-actions .btn {
        min-height: 36px;
        padding: 7px 9px;
        font-size: 10px;
    }

    .nav-actions .theme-toggle {
        min-width: 36px;
        min-height: 36px;
    }

    .nav-links {
        gap: 15px;
    }

    .nav-links a {
        font-size: 11px;
    }
}

/* =========================================
   RESPONSIVE MOBILE HAMBURGER NAVBAR
========================================= */

.mobile-menu {
    display: contents;
}

.mobile-menu-toggle {
    display: none;
    width: 42px;
    height: 42px;
    padding: 10px;
    border: 1px solid var(--green);
    border-radius: 10px;
    background: transparent;
    cursor: pointer;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    gap: 5px;
}

.mobile-menu-toggle span {
    display: block;
    width: 19px;
    height: 2px;
    border-radius: 5px;
    background: var(--green);
    transition: transform .25s ease, opacity .25s ease;
}

@media (max-width: 650px) {
    .navbar-content {
        position: relative;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
    }

    .navbar-content > .brand {
        order: 1;
        flex: 1 1 auto;
        min-width: 0;
    }

    .mobile-menu-toggle {
        display: flex;
        order: 2;
        flex: 0 0 42px;
    }

    .mobile-menu {
        display: none;
        order: 3;
        flex: 1 0 100%;
        width: 100%;
        padding: 12px;
        border: 1px solid var(--border, rgba(100, 120, 100, .2));
        border-radius: 13px;
        background: var(--card, #ffffff);
        box-shadow: 0 10px 25px rgba(0, 0, 0, .08);
        flex-direction: column;
        align-items: stretch;
        gap: 14px;
    }

    .navbar-content.menu-open .mobile-menu {
        display: flex;
    }

    .mobile-menu .nav-links {
        display: flex;
        width: 100%;
        flex-direction: column;
        align-items: stretch;
        gap: 0;
        overflow: visible;
    }

    .mobile-menu .nav-links a {
        display: block;
        width: 100%;
        padding: 12px 10px;
        border-radius: 8px;
        font-size: 13px;
    }

    .mobile-menu .nav-links a:hover {
        background: rgba(40, 130, 75, .08);
    }

    .mobile-menu .nav-links a::after {
        display: none;
    }

    .mobile-menu .nav-actions {
        display: flex;
        width: 100%;
        flex-wrap: wrap;
        justify-content: flex-start;
        gap: 8px;
        padding-top: 10px;
        border-top: 1px solid var(--border, rgba(100, 120, 100, .2));
    }

    .navbar-content.menu-open .mobile-menu-toggle span:nth-child(1) {
        transform: translateY(7px) rotate(45deg);
    }

    .navbar-content.menu-open .mobile-menu-toggle span:nth-child(2) {
        opacity: 0;
    }

    .navbar-content.menu-open .mobile-menu-toggle span:nth-child(3) {
        transform: translateY(-7px) rotate(-45deg);
    }
}

@media (min-width: 651px) {
    .mobile-menu-toggle {
        display: none !important;
    }

    .mobile-menu {
        display: contents !important;
    }
}

@media (max-width: 650px) {
    html[data-theme="dark"] .mobile-menu {
        background: #173b2c !important;
        border: 1px solid #37664d !important;
        box-shadow: 0 10px 25px rgba(0, 0, 0, .3);
    }

    html[data-theme="dark"] .mobile-menu .nav-links a {
        color: #e5f1e8 !important;
    }

    html[data-theme="dark"] .mobile-menu .nav-links a:hover {
        color: #c7ef65 !important;
        background: rgba(199, 239, 101, .12) !important;
    }

    html[data-theme="dark"] .mobile-menu .nav-actions {
        border-top-color: #37664d !important;
    }

    html[data-theme="dark"] .mobile-menu .btn-outline {
        color: #e5f1e8 !important;
        background: #234c38 !important;
        border-color: #659477 !important;
    }

    html[data-theme="dark"] .mobile-menu .theme-toggle {
        color: #e5f1e8 !important;
        background: #234c38 !important;
        border-color: #659477 !important;
    }
}
</style>
</head>

<body>

    
    <!-- NAVBAR -->
    <header class="navbar">
        <div class="container navbar-content">

            <a href="{{ route('landing') }}" class="brand">
                <img
                    src="{{ asset('images/logo-sipantau-tps.png') }}"
                    alt="Logo SI Pantau TPS"
                    style="width:52px;height:52px;object-fit:contain;flex-shrink:0;"
                >

                <div>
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
                <nav class="nav-links">
                    <a href="#beranda">Beranda</a>
                    <a href="#data-tps">Data TPS</a>
                    <a href="#informasi">Informasi</a>
                </nav>

                <div class="nav-actions">
                    <button type="button"
                        class="theme-toggle"
                        data-theme-toggle
                        aria-label="Aktifkan mode gelap"
                        title="Aktifkan mode gelap">
                        <i class="bi bi-moon-stars"></i>
                        <span class="theme-label">Mode gelap</span>
                    </button>

                    <a href="{{ route('login') }}" class="btn btn-outline">
                        Masuk
                    </a>

                    <a href="{{ route('register') }}" class="btn btn-primary">
                        Daftar
                    </a>
                </div>
            </div>

        </div>
    </header>

    <main>

        <!-- HERO -->
        <section class="hero" id="beranda">
            <div class="container hero-content">

                <div class="hero-copy">
                    <span class="eyebrow">SISTEM INFORMASI LINGKUNGAN INDRAMAYU</span>

                    <h1>{{ $pengaturanLanding['judul_hero'] }}</h1>

                    <p class="hero-description">
                        {{ $pengaturanLanding['deskripsi_hero'] }}
                    </p>

                    <div class="hero-buttons">
                        <a href="#data-tps" class="btn btn-primary">
                            <i class="bi bi-geo-alt"></i>
                            {{ $pengaturanLanding['judul_tombol_tps'] }}
                            <i class="bi bi-arrow-up-right"></i>
                        </a>

                        <a href="{{ route('login') }}" class="btn btn-outline">
                            <i class="bi bi-file-earmark-text"></i>
                            {{ $pengaturanLanding['judul_tombol_laporan'] }}
                        </a>
                    </div>

                    <div class="hero-note">
                        <span class="hero-note-dot"></span>
                        Informasi TPS Kabupaten Indramayu
                    </div>
                </div>

                <div class="hero-collage">
                    <div class="collage-main">
                        <img
                            src="https://images.unsplash.com/photo-1532996122724-e3c354a0b15b?auto=format&fit=crop&w=1000&q=85"
                            alt="Ilustrasi pengelolaan sampah"
                        >
                    </div>

                                        <div class="collage-secondary collage-feature">
                        <span class="collage-feature-icon">
                            <i class="bi bi-recycle"></i>
                        </span>
                        <strong>Lingkungan lebih terpantau</strong>
                        <small>Informasi TPS Kabupaten Indramayu</small>
                    </div>

                    <div class="collage-label">
                        <span class="collage-label-icon">
                            <i class="bi bi-recycle"></i>
                        </span>
                        <span>
                            <strong>SI PANTAU TPS</strong>
                            <small>Indramayu Bersih</small>
                        </span>
                    </div>

                    <div class="collage-orbit"></div>
                    <div class="collage-spark">&#10035;</div>
                </div>

            </div>
        </section>
        <!-- RUNNING TEXT -->
        <section class="ticker-section" aria-label="Informasi layanan">
            <div class="ticker-track">
                <div class="ticker-content">
                    <span>INFORMASI TPS</span><b>&#10035;</b>
                    <span>LINGKUNGAN BERSIH</span><b>&#10035;</b>
                    <span>PANTAU WILAYAH</span><b>&#10035;</b>
                    <span>LAPORAN MASYARAKAT</span><b>&#10035;</b>
                    <span>INDRAMAYU BERSIH</span><b>&#10035;</b>
                </div>
                <div class="ticker-content" aria-hidden="true">
                    <span>INFORMASI TPS</span><b>&#10035;</b>
                    <span>LINGKUNGAN BERSIH</span><b>&#10035;</b>
                    <span>PANTAU WILAYAH</span><b>&#10035;</b>
                    <span>LAPORAN MASYARAKAT</span><b>&#10035;</b>
                    <span>INDRAMAYU BERSIH</span><b>&#10035;</b>
                </div>
            </div>
        </section>
        <!-- STATISTIK -->
        <section class="container">
            <div class="stats-grid">
    <div class="stat-card">
        <p class="stat-label">Total TPS</p>
        <div class="stat-value" id="statTotal">--</div>
        <p class="stat-note">TPS terdaftar dalam sistem</p>
    </div>

    <div class="stat-card">
        <p class="stat-label">TPS Bersih</p>
        <div class="stat-value" id="statBersih">--</div>
        <p class="stat-note">TPS dengan status bersih</p>
    </div>

    <div class="stat-card">
        <p class="stat-label">TPS Terlapor</p>
        <div class="stat-value" id="statTerlapor">--</div>
        <p class="stat-note">TPS yang perlu perhatian</p>
    </div>

    <div class="stat-card">
        <p class="stat-label">Pengaduan Selesai</p>
        <div class="stat-value" id="statSelesai">--</div>
        <p class="stat-note">Laporan berstatus selesai</p>
    </div>
</div>
</section>
<section class="section" id="data-tps">
            <div class="container">

                <div class="section-heading">
                    <div>
                        <h2>Informasi Tempat Penampungan Sementara</h2>
                        <p>Temukan informasi TPS berdasarkan nama atau lokasi.</p>
                    </div>

                    <span class="live-badge" id="liveBadge" title="Data diperbarui otomatis">
                        <span class="live-dot"></span>
                        <span id="liveText">Memuat data...</span>
                    </span>
                </div>

                <div class="search-box">
                    <input
                        type="text"
                        id="searchTPS"
                        class="search-input"
                        placeholder="Cari nama TPS atau lokasi..."
                        aria-label="Cari nama TPS atau lokasi"
                    >

                    <button
                        type="button"
                        class="btn btn-primary"
                        id="searchButton"
                    >
                        <i class="bi bi-search"></i>
                        Cari TPS
                    </button>
                </div>

                <div class="peta-sebaran-section">
                    <div class="peta-sebaran-heading">
                        <div>
                            <span class="peta-sebaran-eyebrow">PETA INTERAKTIF</span>
                            <h3>Sebaran Lokasi TPS</h3>
                            <p>Lihat lokasi tempat penampungan sementara di Kabupaten Indramayu.</p>
                        </div>
                        <span class="peta-sebaran-count" id="jumlahMarkerTPS">
                            0 lokasi terpetakan
                        </span>
                    </div>

                    <div class="peta-sebaran-card">
                        <x-peta
                            :markers="$landing['map_markers'] ?? []"
                            mode="view"
                            filterable
                            height="460"
                            class="peta-sebaran"
                        />
                    </div>

                    <div class="peta-sebaran-legend">
                        <span><i class="legend-dot legend-tps"></i> Lokasi TPS</span>
                        <span class="peta-sebaran-note">
                            Titik hanya ditampilkan jika koordinat TPS tersedia.
                        </span>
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

        <!-- PENGADUAN -->
        <section class="container" id="pengaduan">
            <div class="complaint-banner">

                <div>
                    <h2>Menemukan masalah pada TPS?</h2>

                    <p>
                        Masyarakat dapat menyampaikan laporan mengenai kondisi
                        TPS dengan menyertakan informasi kejadian dan lokasi
                        agar dapat ditindaklanjuti oleh petugas terkait.
                    </p>
                </div>

                <a href="{{ route('login') }}" class="btn btn-white">
                    <i class="bi bi-file-earmark-text"></i>
                    Mulai Pengaduan
                </a>

            </div>
        </section>

        <!-- INFORMASI -->
        <section class="section" id="informasi">
            <div class="container">

                <div class="section-heading">
                    <div>
                        <h2>{{ $pengaturanLanding['judul_layanan'] }}</h2>
                        <p>{{ $pengaturanLanding['deskripsi_layanan'] }}</p>
                    </div>
                </div>

                <div class="information-grid">

                    <div class="information-card">
                        <div class="icon">
                            <i class="bi bi-geo-alt"></i>
                        </div>

                        <h3>Informasi Lokasi TPS</h3>

                        <p>
                            Membantu masyarakat melihat informasi lokasi TPS
                            yang tersedia di wilayah Kabupaten Indramayu.
                        </p>
                    </div>

                    <div class="information-card">
                        <div class="icon">
                            <i class="bi bi-clipboard-check"></i>
                        </div>

                        <h3>Pengaduan Masyarakat</h3>

                        <p>
                            Menyediakan layanan pelaporan masalah TPS dengan
                            menyertakan informasi kejadian, foto, dan lokasi.
                        </p>
                    </div>

                    <div class="information-card">
                        <div class="icon">
                            <i class="bi bi-bar-chart-line"></i>
                        </div>

                        <h3>Informasi Penanganan</h3>

                        <p>
                            Membantu masyarakat mengetahui perkembangan
                            penanganan pengaduan yang telah disampaikan.
                        </p>
                    </div>

                </div>
            </div>
        </section>

    </main>


<!-- FOOTER LANDING PAGE -->
<footer class="landing-footer">
    <div class="footer-container">
        
        <!-- Kolom 1: Profil & Deskripsi  -->
        <div class="footer-col brand-col">
            
        <div class="footer-brand">
            <img
                src="{{ asset('images/logo-sipantau-tps.png') }}"
                alt="Logo SI Pantau TPS"
                style="width: 52px; height: 52px; object-fit: contain;"
            >

            <div style="display: flex; flex-direction: column; line-height: 1.3;">
                <span style="font-weight: 800; font-size: 18px;">
                    SI PANTAU TPS
                </span>
                <small style="font-size: 12px; color: #b9d1c4; font-weight: 600;">
                    DLH Kabupaten Indramayu
                </small>
            </div>
        </div>

        <p>{{ $pengaturanLanding['teks_footer'] }}</p>
        </div>

        <!-- Kolom 2: Menu Navigasi -->
        <div class="footer-col">
            <h4 class="footer-title">Menu</h4>
            <ul class="footer-links">
                <li><a href="#beranda">Beranda</a></li>
                <li><a href="#data-tps">Data TPS</a></li>
                <li><a href="#informasi">Informasi</a></li>

                <li><a href="{{ route('login') }}">Masuk</a></li>
                <li><a href="{{ route('register') }}">Daftar</a></li>
            </ul>
        </div>

        <!-- Kolom 3: Kontak & Alamat + Peta -->
        <div class="footer-col">
            <h4 class="footer-title">Kontak & Lokasi</h4>
            <ul class="contact-info">
                <li>
                    <i class="bi bi-geo-alt-fill"></i>
                    <span>Jl. Pahlawan No. 49, Lemahabang, Kec. Indramayu, Kab. Indramayu</span>
                </li>
            </ul>

            

            <!-- Kontak Lainnya (WhatsApp & Email) -->
            <ul class="contact-info" style="margin-top: 12px;">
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
                style="margin-top: 12px;"
            >
                <i class="bi bi-sign-turn-right-fill"></i>
                Lihat Rute ke Kantor DLH
            </a>
        </div>

        <!-- Kolom 4: Ikon Sosial Media Interaktif -->
        <div class="footer-col">
            <h4 class="footer-title">Ikuti Kami</h4>
            <p>Dapatkan informasi kebersihan lingkungan:</p>
            <div class="social-media-icons">
                <a href="https://www.tiktok.com/@dlh.indramayu" target="_blank" title="TikTok DLH Indramayu" class="social-icon tiktok">
                    <i class="bi bi-tiktok"></i>
                </a>
                <a href="https://www.instagram.com/dlh.indramayu" target="_blank" title="Instagram DLH Indramayu" class="social-icon instagram">
                    <i class="bi bi-instagram"></i>
                </a>
                <a href="https://www.facebook.com/dlh.indramayu" target="_blank" title="Facebook DLH Indramayu" class="social-icon facebook">
                    <i class="bi bi-facebook"></i>
                </a>
                <a href="https://www.youtube.com/@dlhindramayu" target="_blank" title="YouTube DLH Indramayu" class="social-icon youtube">
                    <i class="bi bi-youtube"></i>
                </a>
            </div>
        </div>

    </div>

    <div class="footer-bottom">
        <p>&copy; 2026 SI Pantau TPS Ã¢â‚¬â€ Dinas Lingkungan Hidup Kabupaten Indramayu</p>
    </div>
</footer>
    

    <!-- DATA REALTIME + PENCARIAN TPS -->
    <script>
        window.LANDING_DATA = @json($landing);

        (function () {
            const ENDPOINT = @json(route('landing.data'));
            const INTERVAL_MS = 10000;   // ambil data baru tiap 10 detik
            const BATAS_AWAL = 8;        // jumlah kartu yang tampil awal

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

            function setStat(id, value) {
                const el = document.getElementById(id);
                const text = nf.format(value);
                if (el.textContent !== text) {
                    const pertama = el.textContent === '--';
                    el.textContent = text;
                    if (!pertama) {
                        el.classList.remove('is-updated');
                        void el.offsetWidth;
                        el.classList.add('is-updated');
                    }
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
                const number = el('span', 'tps-index',
                    'TPS ' + String(index + 1).padStart(2, '0'));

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
                    const symbol = el('i', 'bi bi-recycle');
                    visual.appendChild(symbol);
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

                const icon = el('i', 'bi bi-geo-alt');
                loc.appendChild(icon);
                loc.appendChild(document.createTextNode(
                    t.wilayah || t.alamat || '-'
                ));
                body.appendChild(loc);

                if (t.laporan_berjalan > 0) {
                    body.appendChild(el(
                        'p',
                        'tps-meta',
                        t.laporan_berjalan + ' laporan masih berjalan'
                    ));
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
                    return [t.nama, t.wilayah, t.alamat]
                        .join(' ').toLowerCase().includes(keyword);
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

                // Gambar ulang kartu hanya jika datanya berubah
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

            // Hemat kuota: berhenti saat tab tidak terlihat, ambil lagi saat kembali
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

            // Tampilkan data awal dari server, lalu mulai polling
            terapkan(data);
            mulaiPolling();
        })();
    </script>

<!-- LANDING-SCROLL-REVEAL -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.body.classList.add('js-reveal');

    const revealItems = document.querySelectorAll(
        '.hero-content > *, .stat-card, .section-heading, .tps-card, .complaint-banner, .information-card, .footer-content > *'
    );

    revealItems.forEach(function (item, index) {
        item.classList.add('reveal');
        if (index % 4 === 1) item.classList.add('reveal-delay-1');
        if (index % 4 === 2) item.classList.add('reveal-delay-2');
        if (index % 4 === 3) item.classList.add('reveal-delay-3');
    });

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.12,
            rootMargin: '0px 0px -35px 0px'
        });

        revealItems.forEach(function (item) {
            observer.observe(item);
        });
    } else {
        revealItems.forEach(function (item) {
            item.classList.add('is-visible');
        });
    }
});
</script>
<script src="{{ asset('js/tema-global.js') }}?v=4" defer></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const navbarContent = document.querySelector('.navbar-content');
    const menuToggle = document.getElementById('mobileMenuToggle');
    const mobileMenu = document.getElementById('mobileMenu');

    if (!navbarContent || !menuToggle || !mobileMenu) return;

    function tutupMenu() {
        navbarContent.classList.remove('menu-open');
        menuToggle.setAttribute('aria-expanded', 'false');
        menuToggle.setAttribute('aria-label', 'Buka menu navigasi');
    }

    menuToggle.addEventListener('click', function () {
        const sedangTerbuka = navbarContent.classList.toggle('menu-open');

        menuToggle.setAttribute('aria-expanded', String(sedangTerbuka));
        menuToggle.setAttribute(
            'aria-label',
            sedangTerbuka ? 'Tutup menu navigasi' : 'Buka menu navigasi'
        );
    });

    mobileMenu.querySelectorAll('.nav-links a').forEach(function (link) {
        link.addEventListener('click', tutupMenu);
    });

    document.addEventListener('click', function (event) {
        if (!navbarContent.contains(event.target)) {
            tutupMenu();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            tutupMenu();
        }
    });

    window.addEventListener('resize', function () {
        if (window.innerWidth > 650) {
            tutupMenu();
        }
    });
});
</script>
</body>
</html>