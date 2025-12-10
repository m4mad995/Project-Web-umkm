<?php
// ==========================================
// BAGIAN 1: LOGIKA PHP (Backend)
// ==========================================
require_once __DIR__ . '/core/init.php';

// Inisialisasi variabel nama (Default kosong)
$nama_user = "";

// Cek User Login
if (isUserLoggedIn()) {
    $nama_user = getUserName();
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ETNARPRAYA</title>
    <link rel="icon" href="logo-transparan.png" type="image/png">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'arial', serif;
            color: #333;
            background-color: #f5f5f5;
        }

        /* ==================== HEADER ==================== */
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 60px;
            background: #f8f8f8;
            border-bottom: 1px solid #e0e0e0;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            height: 70px;
        }

        /* ==================== LEFT SECTION (Hamburger + Logo) ==================== */
        .header-left {
            display: flex;
            align-items: center;
            gap: 20px;
            order: 1;
        }

        /* ==================== HAMBURGER (KIRI LOGO) ==================== */
        .hamburger {
            display: none;
            flex-direction: column;
            gap: 5px;
            background: none;
            border: none;
            cursor: pointer;
            padding: 8px;
            z-index: 1002;
            position: relative;
            transition: all 0.4s ease;
        }

        .hamburger span {
            width: 26px;
            height: 2.5px;
            background-color: #333;
            border-radius: 3px;
            transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            transform-origin: center;
        }

        .hamburger.active span:nth-child(1) {
            transform: rotate(45deg) translateY(8px) translateX(3px);
            width: 25px;
        }

        .hamburger.active span:nth-child(2) {
            opacity: 0;
        }

        .hamburger.active span:nth-child(3) {
            transform: rotate(-45deg) translateY(-8px) translateX(3px);
            width: 25px;
        }

        /* Hover effect */
        .hamburger:hover span {
            background-color: #b8927d;
        }

        .logo>a>img {
            height: 45px;
            margin-top: 5px;
        }

        .logo>a {
            cursor: pointer;
            display: block;
        }

        /* ==================== NAVIGATION ==================== */
        nav {
            display: flex;
            gap: 35px;
            align-items: center;
            order: 2;
        }

        nav a {
            text-decoration: none;
            color: #333;
            font-size: 16.5px;
            transition: color 0.3s;
            position: relative;
        }

        nav a:hover {
            color: #b8927d;
        }

        nav a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 100%;
            height: 2px;
            background: #b8927d;
            transform: scaleX(0);
            transition: transform 0.2s linear;
        }

        nav a:hover::after {
            transform: scaleX(0.5);
        }

        .ber-ber {
            color: #b8927d;
        }

        .nav-active {
            color: #b8927d;
        }

        /* ==================== HEADER RIGHT ==================== */
        .header-right {
            display: flex;
            align-items: center;
            gap: 12px;
            order: 3;
        }

        .header-right button {
            padding: 0;
            cursor: pointer;
            font-family: Arial, sans-serif;
        }

        /* Login Button */
        .btn-login {
            padding: 8px 20px;
            background: transparent;
            border: 1.5px solid #b8927d;
            border-radius: 7.5px;
            transition: all 0.3s ease;
            height: 1.9rem;
            width: 4rem;
        }

        .btn-login a {
            text-decoration: none;
            color: #333;
            font-size: 14px;
            font-weight: 600;
            display: block;
        }

        .btn-login:hover {
            background: rgba(184, 146, 125, 0.08);
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(184, 146, 125, 0.2);
        }

        /* Register Button */
        .btn-register {
            padding: 8px 20px;
            background: #b8927d;
            border: 1.5px solid #b8927d;
            border-radius: 7.5px;
            transition: all 0.3s ease;
            height: 1.9rem;
            width: 4rem;
        }

        .btn-register a {
            text-decoration: none;
            color: #333;
            font-size: 14px;
            font-weight: 600;
            display: block;
        }

        .btn-register:hover {
            background: #a07a69;
            border-color: #a07a69;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(184, 146, 125, 0.3);
        }

        /* Logout Button */
        .btn-logout {
            padding: 8px 20px;
            background: #b8927d;
            border: 1.5px solid #b8927d;
            border-radius: 7.5px;
            transition: all 0.3s ease;
            height: 1.9rem;
            width: 4rem;
            /* Auto width untuk "Logout" */
        }

        .btn-logout a {
            text-decoration: none;
            color: #f5f5f5;
            font-size: 14px;
            font-weight: 600;
            display: block;
        }

        .btn-logout:hover {
            background: #a07a69;
            border-color: #a07a69;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(184, 146, 125, 0.3);
        }

        /* ==================== CART (FIXED!) ==================== */
        .cart {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            padding: 4px;
        }

        .cart a {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .cart img {
            width: 24px;
            height: 24px;
        }

        .cart:hover img {
            filter: brightness(0) saturate(100%) invert(71%) sepia(12%) saturate(1200%) hue-rotate(338deg) brightness(100%) contrast(90%);
            transform: scale(1.1);
        }

        /* ✅ CART BADGE - NOW INSIDE CART CONTAINER */
        .cart-badge {
            position: absolute;
            top: -4px;
            right: -6px;
            background-color: #d65745;
            color: #fff;
            font-size: 10px;
            font-weight: 600;
            min-width: 16px;
            height: 16px;
            border-radius: 50%;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 0 4px;
            border: 2px solid #f8f8f8;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.15);
            pointer-events: none;
            z-index: 1;
        }

        .cart-badge.show {
            display: flex;
        }

        /* ==================== OVERLAY ==================== */
        .nav-overlay {
            display: none;
            position: fixed;
            top: 70px;
            left: 0;
            width: 100%;
            height: calc(100vh - 70px);
            background: rgba(0, 0, 0, 0.4);
            z-index: 998;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .nav-overlay.active {
            display: block;
            opacity: 1;
        }

        /* ==================== RESPONSIVE ==================== */
        @media (max-width: 768px) {
            header {
                padding: 12px 30px;
            }

            /* ✨ SHOW HAMBURGER di MOBILE */
            .hamburger {
                display: flex;
            }

            /* Keep header-left intact */
            .header-left {
                gap: 15px;
            }

            nav {
                order: 4;
                position: fixed;
                top: 70px;
                left: -100%;
                width: 260px;
                height: calc(100vh - 70px);
                background: #f8f8f8;
                flex-direction: column;
                gap: 0;
                padding: 20px;
                box-shadow: 2px 0 15px rgba(0, 0, 0, 0.1);
                transition: left 0.3s ease;
                border-right: 1px solid #e0e0e0;
                align-items: flex-start;
                z-index: 999;
            }

            nav.active {
                left: 0;
            }

            nav a {
                padding: 15px 10px;
                border-bottom: 1px solid #e0e0e0;
                width: 100%;
            }

            nav a::after {
                display: none;
            }

            .header-right {
                order: 3;
                gap: 10px;
            }

            .btn-login,
            .btn-register {
                padding: 7px 14px;
            }

            .btn-login a,
            .btn-register a {
                font-size: 13px;
            }

            /* responsif nav kanan */
            .mobile-auth {
                display: flex;
                flex-direction: column;
                width: 100%;

                gap: 12px;
                border-top: 1px solid #e0e0e0;
                padding-top: 18px;
            }

            .mobile-auth .btn-login,
            .mobile-auth .btn-register {
                width: 100%;
                height: 2.3rem;
                border-radius: 8px;
                font-size: 14px;
                font-weight: 600;
                box-shadow: none;
                transition: all 0.3s ease;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 0;
            }

            .mobile-auth .btn-login {
                background: transparent;
                border: 1.6px solid #b8927d;
            }

            .mobile-auth .btn-register {
                background: #b8927d;
                border: 1.6px solid #b8927d;
            }

            .mobile-auth .btn-login a,
            .mobile-auth .btn-register a {
                color: #3e2f26;
                font-size: 14px;
                display: block;
                text-align: center;
                width: 100%;
            }

            .mobile-auth .btn-login:hover {
                background: rgba(184, 146, 125, 0.08);
                box-shadow: 0 3px 8px rgba(184, 146, 125, 0.2);
            }

            .mobile-auth .btn-register:hover {
                background: #a07a69;
                border-color: #a07a69;
                box-shadow: 0 3px 10px rgba(184, 146, 125, 0.25);
            }
        }

        @media (max-width: 480px) {
            header {
                padding: 12px 20px;
            }

            .header-left {
                gap: 12px;
            }

            .logo>a>img {
                height: 38px;
            }

            .hamburger span {
                width: 24px;
            }

            .btn-login,
            .btn-register {
                padding: 6px 12px;
            }

            .btn-login a,
            .btn-register a {
                font-size: 12px;
            }

            .cart img {
                width: 22px;
                height: 22px;
            }

            .cart-badge {
                font-size: 9px;
                min-width: 14px;
                height: 14px;
                top: -3px;
                right: -5px;
            }
        }

        @media (min-width: 769px) {
            .nav-overlay {
                display: none !important;
            }
        }

        /* ============================================ */

        /* Hero Section - Slider */
        .hero {
            background: #f8f8f8;
            padding: 60px;
            text-align: center;
            position: relative;
        }

        .hero-slider {
            width: 85vw;
            /* aspect-ratio: 16 / 9; */
            max-width: 1200px;
            height: 40vw;
            max-height: 450px;
            margin: 0 auto;
            margin-top: 2rem;
            position: relative;
            overflow: hidden;
            border-radius: 21px;
            box-shadow: 0 4px 15px rgba(186, 129, 118, 0.15);
        }


        /* Setiap slide */
        .hero-slide {
            width: 100%;
            height: 100%;
            background: #f5f5f5;
            display: none;
            align-items: center;
            justify-content: center;
            color: #999;
            font-size: 14px;
            position: absolute;
            top: 0;
            left: 0;
            animation: fadeIn 3.5s;
        }

        /* Gambar di dalam slide */
        .hero-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 10px;
        }

        /* Slide aktif */
        .hero-slide.active {
            display: flex;
        }

        /* Animasi transisi */
        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        /* Navigasi dots */
        .slider-dots {
            position: absolute;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 10px;
            z-index: 10;
        }

        .dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.6);
            cursor: pointer;
            transition: all 0.3s;
        }

        .dot.active {
            background: #272727;
            width: 34px;
            height: 7px;
            border-radius: 5px;
        }

        @media (max-width: 768px) {
            .hero {
                margin-top: 2rem;
            }
        }


        /* Kualitas Section */
        .kualitas-section {
            padding: 100px 60px;
            text-align: center;
            background: #F8F8F8;
        }

        .kualitas-section h1 {
            font-size: 36px;
            margin-bottom: 100px;
            font-weight: normal;
            color: #000;
        }

        .kualitas-section h1 span {
            color: #BA8176;
            font-weight: bold;
        }

        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 40px;
            max-width: 1100px;
            margin: 0 auto;
        }

        .feature-box {
            background: #F6ECEA;
            padding: 50px 25px;
            border-radius: 12px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(186, 129, 118, 0.15);
            border: 1px solid #EADCD7;
        }

        .feature-box:hover {
            transform: translateY(-8px);
            box-shadow: 0 8px 20px rgba(186, 129, 118, 0.25);
        }

        .feature-icon {
            width: 60px;
            height: 60px;
            margin: 0 auto 25px;
            background: #BA8176;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .feature-icon img {
            width: 28px;
            height: 28px;
            filter: brightness(0) invert(1);
        }

        .feature-box h3 {
            font-size: 18px;
            font-weight: 600;
            color: #000;
            margin-bottom: 12px;
        }

        .feature-box p {
            font-size: 14px;
            color: #555;
            line-height: 1.6;
        }

        /* koleksi section */
        .koleksi-section {
            text-align: center;
            background: #f8f8f8;
            padding: 60px 20px;
        }

        .koleksi-section h1 {
            font-size: 36px;
            font-weight: normal;
            margin-bottom: 100px;
            color: #000000;
        }

        .koleksi-section h1 span {
            color: #BA8176;
            font-weight: bold;
        }

        /* Container utama */
        .koleksi-container {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            flex-wrap: nowrap;
            gap: 0;
            max-width: 1200px;
            margin: 0 auto;
        }

        /* Item gambar */
        .koleksi-item {
            position: relative;
            flex: 0 0 auto;
            width: 220px;
            transition: transform 0.4s ease, box-shadow 0.4s ease;
            z-index: 1;
        }

        .koleksi-item:nth-child(odd) {
            transform: translateY(-25px);
        }

        .koleksi-item:nth-child(even) {
            transform: translateY(25px);
        }

        .koleksi-item img {
            width: 100%;
            height: auto;
            /* border-radius: 5px; */
            outline: 8px solid #f8f8f8;
            outline-offset: -2px;
            box-shadow: 0 6px 14px rgba(0, 0, 0, 0.1);
            transition: transform 0.4s ease, box-shadow 0.4s ease;

        }

        /* Efek hover */
        .koleksi-item:hover {
            transform: scale(1.01);
            z-index: 2;
        }

        .koleksi-item:hover img {
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.2);
        }

        /* Responsif */
        @media (max-width: 992px) {
            .koleksi-item {
                width: 180px;
            }
        }

        @media (max-width: 768px) {
            .koleksi-item {
                width: 110px;
            }
        }

        @media (max-width: 576px) {
            .koleksi-container {
                overflow-x: auto;
                justify-content: center;
                padding-bottom: 10px;
            }

            .koleksi-item {
                width: 120px;
                margin-right: -60px;
            }
        }

        /* Kategori Section */
        .kategori-section {
            padding: 100px 60px;
            background: #f5f5f5;
        }

        .kategori-section>h1 {
            text-align: center;
            font-size: 36px;
            margin-bottom: 80px;
            font-weight: normal;
            color: #000;
        }

        .kategori-section>h1>span {
            color: #BA8176;
            font-weight: bold;
        }

        /* Grid */
        .kategori-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 35px;
            max-width: 1100px;
            margin: 0 auto;
        }

        /* Item */
        .kategori-item {
            text-align: center;
            transition: all 0.3s ease;
        }

        /* Gambar kategori */
        .kategori-image {
            width: 100%;
            height: 280px;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(186, 129, 118, 0.15);
            background: #F5F5F5;
            position: relative;
        }

        .kategori-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        /* Efek hover */
        .kategori-item:hover .kategori-image img {
            transform: scale(1.08);
        }

        .kategori-item:hover {
            transform: translateY(-6px);
        }

        /* Nama kategori */
        .kategori-item h3 {
            margin-top: 18px;
            font-size: 17px;
            font-weight: 500;
            color: #333;
            letter-spacing: 0.5px;
            transition: color 0.3s ease;
        }

        .kategori-item:hover h3 {
            color: #BA8176;
        }


        /* Footer */
        footer {
            background: #e8e3dd;
            padding: 3rem 8%;
            color: #2c2c2c;
            margin-top: 4rem;
        }

        .footer-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            max-width: 1400px;
            margin: 0 auto 2rem;
        }

        .footer-address {
            font-size: 13px;
            line-height: 1.8;
            margin-bottom: 20px;
        }

        .footer-section .logo img {
            max-width: 150px;
            margin-bottom: 1rem;
        }

        .footer-section p {
            margin-bottom: 0.3rem;
            font-size: 0.9rem;
        }

        .footer-section-menu {
            display: flex;
            flex-direction: row;
            justify-content: flex-start;
            gap: 2rem;
            align-items: center;
            height: fit-content;
        }

        .footer-section-menu a {
            color: #666;
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.3s;
        }

        .footer-section-menu a:hover {
            color: #b8927d;
        }

        .footer-section-menu a::after {
            content: '';
            display: block;
            padding-bottom: 0.5rem;
            border-bottom: 0.1rem solid #b8927d;
            transform: scaleX(0);
            transition: 0.2s linear;
        }

        .footer-section-menu a:hover::after {
            transform: scaleX(0.5);
        }

        .footer-bottom {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1.5rem;
            padding-top: 2rem;
            border-top: 1px solid #ccc;
        }

        .social-icons {
            display: flex;
            gap: 1rem;
        }

        .social-icons a {
            text-decoration: none;
        }

        .social-icon {
            width: 35px;
            height: 35px;
            background: #2c2c2c;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 0.9rem;
        }

        .social-icon:hover {
            background: #b8927d;
            transform: scale(1.1);
        }

        .social-icon img {
            width: 18px;
            height: 18px;
            filter: invert(1);
        }

        .footer-bottom p {
            transform: scale(1.1);
        }

        @media (max-width: 768px) {
            footer {
                padding: 2rem 5%;
            }

            .footer-content {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .footer-section .logo {
                margin: 0 auto;
            }

            .footer-section-menu {
                justify-content: center;
                flex-wrap: wrap;
            }
        }
    </style>
</head>

<body>
    <!-- Header -->
    <header>
        <div class="header-left">
            <!-- Hamburger Button (Paling Kiri) -->
            <button class="hamburger" aria-label="Toggle menu">
                <span></span>
                <span></span>
                <span></span>
            </button>

            <!-- Logo (Sebelah Kanan Hamburger) -->
            <div class="logo">
                <a href="#" onclick="window.location.reload();">
                    <img src="aset/logo-paperbag2.png" alt="Etnapraya Logo">
                </a>
            </div>
        </div>

        <nav>
            <a href="home.php" class="ber-ber">Beranda</a>
            <a href="produk.php">Produk</a>
            <a href="cerita.php">Cerita Kami</a>
            <a href="kontak.php">Kontak Kami</a>
        </nav>


        <div class="header-right">
    <?php if (isUserLoggedIn()): ?>
        
        <span class="welcome-user">Halo, <?= htmlspecialchars($nama_user) ?>!</span>
        
        <button class="btn-logout"><a href="logout.php">Logout</a></button>

    <?php else: ?>
        
        <button class="btn-login"><a href="login.php">Login</a></button>
        <button class="btn-register"><a href="register.php">Daftar</a></button>

    <?php endif; ?>

    <div class="cart">
        <a href="keranjang.php">
            <img src="aset/shopping-cart.png" alt="Keranjang">
        </a>
        <span class="cart-badge show">3</span>
    </div>
</div>
    </header>

    <!-- Hero Section - Slider -->
    <section class="hero">
        <div class="hero-slider">
            <div class="hero-slide active">
                <img src="aset/home-hero-1.png" alt="">
            </div>
            <div class="hero-slide">
                <img src="aset/home-hero-2.png" alt="">
            </div>
            <div class="hero-slide">
                <img src="aset/home-hero-1.png  " alt="">
            </div>
            <div class="slider-dots">
                <span class="dot active" onclick="currentSlide(0)"></span>
                <span class="dot" onclick="currentSlide(1)"></span>
                <span class="dot" onclick="currentSlide(2)"></span>
            </div>
        </div>
    </section>

    <!-- Kualitas Section -->
    <section class="kualitas-section">
        <h1>Kualitas Terbaik <br><span>dari Kami</span></h1>

        <div class="features">
            <div class="feature-box">
                <div class="feature-icon">
                    <img src="aset/gem.svg" alt="Bahan Berkualitas">
                </div>
                <h3>Bahan Berkualitas</h3>
                <p>Kami menggunakan bahan pilihan terbaik agar setiap produk memiliki daya tahan dan keindahan jangka
                    panjang.</p>
            </div>

            <div class="feature-box">
                <div class="feature-icon">
                    <img src="scissors.svg" alt="Handmade Premium">
                </div>
                <h3>Handmade Premium</h3>
                <p>Setiap produk dibuat dengan sentuhan tangan ahli, memberikan nilai eksklusif di setiap detailnya.</p>
            </div>

            <div class="feature-box">
                <div class="feature-icon">
                    <img src="aset/palette.svg" alt="Design Eksklusif">
                </div>
                <h3>Design Eksklusif</h3>
                <p>Tampilan unik dan modern dirancang secara khusus agar menghadirkan kesan elegan dan berkelas.</p>
            </div>

            <div class="feature-box">
                <div class="feature-icon">
                    <img src="aset/shield-check.svg" alt="Pengiriman Aman">
                </div>
                <h3>Pengiriman Aman</h3>
                <p>Produk dikemas dengan rapi dan aman, memastikan pesanan Anda sampai dalam kondisi sempurna.</p>
            </div>
        </div>
    </section>


    <!-- Koleksi Section -->
    <section class="koleksi-section">
        <h1>Koleksi <span>Produk</span></h1>
        <div class="koleksi-container">
            <a href="product.php#kategori1" class="koleksi-item"><img src="aset/vertikal-1.jpg" alt="Produk 1"></a>
            <a href="product.php#kategori2" class="koleksi-item"><img src="aset/vertikal-4.jpg" alt="Produk 2"></a>
            <a href="product.php#kategori3" class="koleksi-item"><img src="aset/vertikal-2.jpg" alt="Produk 3"></a>
            <a href="product.php#kategori4" class="koleksi-item"><img src="aset/vertikal-5.jpg" alt="Produk 4"></a>
            <a href="product.php#kategori5" class="koleksi-item"><img src="aset/vertikal-3.jpg" alt="Produk 5"></a>
            <a href="product.php#kategori6" class="koleksi-item"><img src="aset/vertikal-6.jpg" alt="Produk 6"></a>
        </div>
    </section>


    <!-- Kategori Section -->
    <section class="kategori-section">
        <h1>Kategori <span>Produk</span></h1>

        <div class="kategori-grid">
            <div class="kategori-item">
                <div class="kategori-image">
                    <img src="aset/women bag.png" alt="Women Bags">
                </div>
                <h3>Women Bags</h3>
            </div>
            <div class="kategori-item">
                <div class="kategori-image">
                    <img src="aset/kyomi (1).png" alt="Kyomi Surabaya">
                </div>
                <h3>Kyomi Surabaya</h3>
            </div>
            <div class="kategori-item">
                <div class="kategori-image">
                    <img src="aset/lanyard-2.png" alt="Lanyard Etna">
                </div>
                <h3>Lanyard Etna</h3>
            </div>
            <div class="kategori-item">
                <div class="kategori-image">
                    <img src="aset/nala series.png" alt="Nala Series">
                </div>
                <h3>Nala Series</h3>
            </div>
            <div class="kategori-item">
                <div class="kategori-image">
                    <img src="aset/nyra.png" alt="Nyra Series">
                </div>
                <h3>Nyra Series</h3>
            </div>
            <div class="kategori-item">
                <div class="kategori-image">
                    <img src="aset/pouch.png" alt="Pouch Bag">
                </div>
                <h3>Pouch Bag</h3>
            </div>
        </div>
    </section>


    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <div class="logo">
                    <a href="#" onclick="window.location.reload();">
                        <img src="aset/logo-paperbag2.png" alt="Etnapraya Logo">
                    </a>
                </div>
                <p class="footer-address">
                    Jl. Darmo Permai Timur VII No.32,<br>
                    Sonokwijenan, Sukomanunggal,<br>
                    Surabaya, Jawa Timur
                </p>
            </div>

            <div class="footer-section-menu">
                <a href="home.php">Home</a>
                <a href="produk.php">Produk</a>
                <a href="cerita.php">Tentang Kami</a>
                <a href="kontak.php">Kontak Kami</a>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="social-icons">
                <!-- Membungkus semua icon dengan <a> dan <div> yang konsisten -->
                <a href="https://wa.me/6282338191372" class="social-icon" aria-label="WhatsApp" target="_blank">
                    <img src="https://simpleicons.org/icons/whatsapp.svg" alt="WhatsApp">
                </a>
                <a href="https://instagram.com/etnapraya" class="social-icon" aria-label="Instagram" target="_blank">
                    <img src="https://simpleicons.org/icons/instagram.svg" alt="Instagram">
                </a>
                <a href="mailto:etnapraya@gmail.com" class="social-icon" aria-label="email" target="_blank">
                    <img src="https://simpleicons.org/icons/gmail.svg" alt="email">
                </a>
            </div>
            <p>© 2025 Etnapraya - Official Website</p>
        </div>
    </footer>

    <script>
        // Hamburger Menu Toggle & Cart Badge
        document.addEventListener('DOMContentLoaded', function () {
            const hamburger = document.querySelector('.hamburger');
            const nav = document.querySelector('nav');
            let navOverlay = document.querySelector('.nav-overlay');

            // Create overlay if not exists
            if (!navOverlay) {
                navOverlay = document.createElement('div');
                navOverlay.className = 'nav-overlay';
                document.body.appendChild(navOverlay);
            }

            // Toggle menu function
            function toggleMenu() {
                hamburger.classList.toggle('active');
                nav.classList.toggle('active');
                navOverlay.classList.toggle('active');
                document.body.style.overflow = nav.classList.contains('active') ? 'hidden' : '';
            }

            // Close menu function
            function closeMenu() {
                hamburger.classList.remove('active');
                nav.classList.remove('active');
                navOverlay.classList.remove('active');
                document.body.style.overflow = '';
            }

            // Event listeners
            if (hamburger) {
                hamburger.addEventListener('click', toggleMenu);
            }

            if (navOverlay) {
                navOverlay.addEventListener('click', closeMenu);
            }

            // Close menu when clicking nav link
            const navLinks = document.querySelectorAll('nav a');
            navLinks.forEach(link => {
                link.addEventListener('click', closeMenu);
            });

            // ===== CART BADGE MANAGEMENT =====
            // Function to update cart badge
            function updateCartBadge(count) {
                const badge = document.querySelector('.cart-badge');
                if (badge) {
                    if (count > 0) {
                        badge.textContent = count > 99 ? '99+' : count;
                        badge.classList.add('show');
                    } else {
                        badge.classList.remove('show');
                    }
                }
            }

            // Initialize cart badge (get from localStorage or default to 0)
            function initCartBadge() {
                const cartCount = parseInt(localStorage.getItem('cartItemCount')) || 0;
                updateCartBadge(cartCount);
            }

            // Call on page load
            initCartBadge();

            // Example: Function to add item to cart
            window.addToCart = function () {
                let cartCount = parseInt(localStorage.getItem('cartItemCount')) || 0;
                cartCount++;
                localStorage.setItem('cartItemCount', cartCount);
                updateCartBadge(cartCount);
            };

            // Example: Function to remove item from cart
            window.removeFromCart = function () {
                let cartCount = parseInt(localStorage.getItem('cartItemCount')) || 0;
                if (cartCount > 0) {
                    cartCount--;
                    localStorage.setItem('cartItemCount', cartCount);
                    updateCartBadge(cartCount);
                }
            };

            // Example: Function to clear cart
            window.clearCart = function () {
                localStorage.setItem('cartItemCount', 0);
                updateCartBadge(0);
            };
        });

        // responsif untuk nav kanan
        document.addEventListener('DOMContentLoaded', function () {
            const nav = document.querySelector('nav');
            const headerRight = document.querySelector('.header-right');
            const loginBtn = document.querySelector('.btn-login');
            const registerBtn = document.querySelector('.btn-register');

            function moveButtons() {
                if (window.innerWidth <= 768) {
                    if (!nav.querySelector('.btn-login')) {
                        const wrapper = document.createElement('div');
                        wrapper.className = 'mobile-auth';
                        wrapper.appendChild(loginBtn);
                        wrapper.appendChild(registerBtn);
                        nav.appendChild(wrapper);
                    }
                } else {
                    if (headerRight && !headerRight.querySelector('.btn-login')) {
                        headerRight.insertBefore(loginBtn, headerRight.firstChild);
                        headerRight.insertBefore(registerBtn, headerRight.firstChild.nextSibling);
                        const wrapper = document.querySelector('.mobile-auth');
                        if (wrapper) wrapper.remove();
                    }
                }
            }

            moveButtons();
            window.addEventListener('resize', moveButtons);
        });

        // Hero Slider
        let slideIndex = 0;
        let slideTimer;

        function showSlides() {
            const slides = document.getElementsByClassName("hero-slide");
            const dots = document.getElementsByClassName("dot");

            // Hide all slides
            for (let i = 0; i < slides.length; i++) {
                slides[i].classList.remove("active");
            }

            // Remove active from all dots
            for (let i = 0; i < dots.length; i++) {
                dots[i].classList.remove("active");
            }

            // Show current slide
            slideIndex++;
            if (slideIndex > slides.length) {
                slideIndex = 1;
            }

            slides[slideIndex - 1].classList.add("active");
            dots[slideIndex - 1].classList.add("active");

            // Auto change slide every 2 seconds
            slideTimer = setTimeout(showSlides, 3500);
        }

        function currentSlide(n) {
            clearTimeout(slideTimer);
            slideIndex = n;

            const slides = document.getElementsByClassName("hero-slide");
            const dots = document.getElementsByClassName("dot");

            // Hide all slides
            for (let i = 0; i < slides.length; i++) {
                slides[i].classList.remove("active");
            }

            // Remove active from all dots
            for (let i = 0; i < dots.length; i++) {
                dots[i].classList.remove("active");
            }

            // Show selected slide
            slides[slideIndex].classList.add("active");
            dots[slideIndex].classList.add("active");

            // Restart auto slide
            slideTimer = setTimeout(showSlides, 2000);
        }

        // Start slider when page loads
        document.addEventListener('DOMContentLoaded', function () {
            showSlides();
        });

    </script>
</body>

</html>
<?php
ob_end_flush(); // tuang semua buffer ke browser, di akhir sistem
?>