<?php
// ================================================
// BAGIAN 1: "OTAK" PHP (DIGABUNGKAN)
// ================================================
require_once __DIR__ . '/core/init.php';

// 1. Ambil Nama User (untuk Navbar)
$nama = '';
if (isUserLoggedIn()) {
    $nama = getUserName();
}

// 2. Ambil Data Wajib dari URL dan Session
$order_id = isset($_GET['order_id']) ? htmlspecialchars($_GET['order_id']) : 'TIDAK DIKETAHUI';
$total_bayar = 0;
if (isset($_SESSION['total_akhir'])) {
    $total_bayar = (int)$_SESSION['total_akhir'];
}

// 3. MEMBERSIHKAN SEMUANYA! (Langkah Paling Kritis)
// Keranjang HARUS dikosongkan.
unset($_SESSION['cart']);
unset($_SESSION['total_akhir']);

?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Sukses - Etnapraya</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- (Ini adalah CSS dari prototype-mu, 100% utuh) -->
    <style>
        /* CSS Variables */
        :root {
            --brand-color: #b8927d;
            --brand-dark: #a07a69;
            --success-color: #388e3c;
            --success-light: #e8f5e9;
            --success-medium: #c8e6c9;
            --bg-gradient-start: #f9fafb;
            --bg-gradient-end: #f3f4f6;
            --white: #ffffff;
            --text-primary: #111827;
            --text-secondary: #4b5563;
            --text-muted: #6b7280;
            --border-light: #e5e7eb;
            --border-medium: #d1d5db;
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 10px 40px rgba(0, 0, 0, 0.1);
            --shadow-xl: 0 12px 30px rgba(184, 146, 125, 0.4);
        }

        /* ... (SEMUA CSS LAINNYA DARI PROTOTYPE-MU TETAP DI SINI) ... */
        /* ... (CSS Reset, Header, Nav, Main, Success Card, Footer, etc) ... */
        /* ... (Saya tidak akan menampilkannya lagi di sini agar ringkas) ... */
        
        /* Pastikan CSS dari prototype-mu ada di sini */
        /* Reset & Base */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, var(--bg-gradient-start) 0%, var(--bg-gradient-end) 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            color: var(--text-primary);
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

        .header-left {
            display: flex;
            align-items: center;
            gap: 20px;
            order: 1;
        }

        .hamburger {
            display: none; /* Akan diaktifkan oleh @media */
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

        .nav-active {
            color: #b8927d;
        }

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
        
        /* Tombol Logout (Style Baru) */
        .btn-logout {
            padding: 8px 20px;
            background: var(--brand-color);
            border: 1.5px solid var(--brand-color);
            border-radius: 7.5px;
            transition: all 0.3s ease;
            height: 1.9rem;
            min-width: 4rem; /* Lebar minimal */
        }
        .btn-logout a {
            text-decoration: none;
            color: white;
            font-size: 14px;
            font-weight: 600;
            display: block;
        }
        .btn-logout:hover {
            background: var(--brand-dark);
            border-color: var(--brand-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(184, 146, 125, 0.3);
        }
        /* (Style .btn-register tetap di sini) */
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
        
        /* ... (Semua CSS Animasi, Header, Main, Card, Footer, Responsive) ... */
        /* ... (Saya tempel CSS lengkap dari prototype-mu di sini) ... */
        
        /* Animations */
        @keyframes slideUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes scaleIn { 0% { transform: scale(0) rotate(-180deg); opacity: 0; } 50% { transform: scale(1.1) rotate(10deg); } 100% { transform: scale(1) rotate(0deg); opacity: 1; } }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes drawCheck { to { stroke-dashoffset: 0; } }
        @keyframes shimmer { 0% { left: -100%; } 100% { left: 100%; } }

        /* Header Navbar */
        header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--border-light);
            box-shadow: var(--shadow-sm);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .header-container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 1.25rem 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .logo img {
            height: 64px;
            object-fit: contain;
        }

        nav {
            display: flex;
            gap: 2rem;
        }

        nav a {
            color: var(--text-secondary);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.875rem;
            position: relative;
            transition: color 0.3s ease;
        }

        nav a::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--brand-color);
            transition: width 0.3s ease;
        }

        nav a:hover {
            color: var(--brand-color);
        }

        nav a:hover::after {
            width: 100%;
        }

        /* Main Container */
        main {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3rem 1rem;
        }

        /* Success Card */
        .sukses-container {
            max-width: 672px;
            width: 100%;
            background: var(--white);
            border-radius: 1rem;
            box-shadow: var(--shadow-lg);
            padding: 3rem 2rem;
            animation: slideUp 0.6s ease-out;
        }

        /* Success Icon Container */
        .icon-wrapper {
            display: flex;
            justify-content: center;
            margin-bottom: 2rem;
        }

        .sukses-icon {
            width: 96px;
            height: 96px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--success-light) 0%, var(--success-medium) 100%);
            box-shadow: 0 8px 25px rgba(56, 142, 60, 0.25);
            display: flex;
            align-items: center;
            justify-content: center;
            animation: scaleIn 0.8s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }

        .sukses-icon svg {
            width: 48px;
            height: 48px;
        }

        .checkmark {
            stroke: var(--success-color);
            stroke-width: 3;
            stroke-linecap: round;
            stroke-linejoin: round;
            fill: none;
            stroke-dasharray: 50;
            stroke-dashoffset: 50;
            animation: drawCheck 0.6s ease-out 0.3s forwards;
        }

        /* Title Section */
        .title-section {
            text-align: center;
            margin-bottom: 2.5rem;
            animation: fadeIn 0.6s ease-out 0.2s both;
        }

        .sukses-container h1 {
            color: var(--success-color);
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.75rem;
            line-height: 1.2;
        }

        .subtitle {
            color: var(--text-muted);
            font-size: 1rem;
            line-height: 1.625;
            max-width: 448px;
            margin: 0 auto;
        }

        /* Order Summary Box */
        .ringkasan-sukses {
            background: linear-gradient(135deg, #f9fafb 0%, var(--white) 100%);
            border: 2px solid var(--border-light);
            border-radius: 0.75rem;
            padding: 1.5rem 2rem;
            margin-bottom: 2rem;
            position: relative;
            overflow: hidden;
            animation: fadeIn 0.6s ease-out 0.4s both;
        }

        .ringkasan-sukses::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            animation: shimmer 3s infinite;
        }

        .ringkasan-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 1rem;
            padding: 0.75rem 0;
        }

        .ringkasan-row:not(:last-child) {
            border-bottom: 2px solid var(--border-light);
            margin-bottom: 1.25rem;
            padding-bottom: 1.25rem;
        }

        .ringkasan-row span {
            color: var(--text-muted);
            font-weight: 500;
        }

        .order-id {
            font-weight: 700;
            color: var(--brand-color);
            background: linear-gradient(135deg, rgba(184, 146, 125, 0.15) 0%, rgba(184, 146, 125, 0.05) 100%);
            border: 2px solid rgba(184, 146, 125, 0.3);
            padding: 0.625rem 1.25rem;
            border-radius: 0.5rem;
            font-size: 0.875rem;
            letter-spacing: 0.5px;
        }

        .total-amount {
            font-size: 1.875rem;
            font-weight: 700;
            color: var(--success-color);
        }

        /* Action Button */
        .button-wrapper {
            text-align: center;
            animation: fadeIn 0.6s ease-out 0.6s both;
        }

        .tombol-kembali {
            display: inline-block;
            padding: 1rem 2.5rem;
            font-size: 1rem;
            font-weight: 600;
            color: var(--white);
            background: linear-gradient(135deg, var(--brand-color) 0%, var(--brand-dark) 100%);
            border: none;
            border-radius: 0.75rem;
            text-decoration: none;
            box-shadow: 0 4px 12px rgba(184, 146, 125, 0.3);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
        }

        .tombol-kembali:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-xl);
        }

        /* Additional Info */
        .additional-info {
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid var(--border-light);
            text-align: center;
            animation: fadeIn 0.6s ease-out 0.6s both;
        }

        .additional-info p {
            color: var(--text-muted);
            font-size: 0.875rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .additional-info svg {
            width: 20px;
            height: 20px;
            color: #10b981;
            flex-shrink: 0;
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

        /* Responsive Design */
        @media (max-width: 768px) {
            /* (CSS responsif-mu tetap di sini) */
            header {
                padding: 15px 20px;
                height: auto; /* Adjust height for mobile */
            }
            .hamburger {
                display: flex; /* Tampilkan hamburger di mobile */
            }
            nav {
                display: none; /* Sembunyikan nav utama */
                position: fixed;
                top: 70px; /* Di bawah header */
                left: -100%; /* Sembunyi di kiri */
                width: 70%;
                height: calc(100vh - 70px);
                background: #fff;
                flex-direction: column;
                padding: 2rem;
                gap: 1.5rem;
                transition: left 0.4s ease;
                z-index: 999;
                box-shadow: 4px 0px 15px rgba(0,0,0,0.1);
            }
            nav.active {
                display: flex;
                left: 0; /* Tampilkan saat aktif */
            }
            .header-right {
                /* Tombol auth akan dipindah oleh JS */
            }
            .mobile-auth {
                display: flex;
                gap: 10px;
                margin-top: 1rem;
                padding-top: 1rem;
                border-top: 1px solid var(--border-light);
            }
            .mobile-auth .btn-login, .mobile-auth .btn-register {
                width: 100%;
                text-align: center;
            }
            .mobile-auth .btn-login a, .mobile-auth .btn-register a {
                padding: 5px; /* Padding internal untuk link */
            }
            
            .header-container {
                flex-direction: column;
                gap: 1rem;
                padding: 1.25rem 1rem;
            }

            nav a {
                font-size: 1.1rem; /* Perbesar font di menu mobile */
            }

            main {
                padding: 2.5rem 1rem;
            }

            .sukses-container {
                padding: 2rem 1.5rem;
            }

            .sukses-container h1 {
                font-size: 1.5rem;
            }

            .subtitle {
                font-size: 0.875rem;
            }

            .ringkasan-sukses {
                padding: 1.25rem 1.5rem;
                /* justify-content: center; */ /* Hapus agar rata kiri-kanan */
                /* align-items: center; */ /* Hapus agar rata kiri-kanan */
            }

            .ringkasan-row {
                /* Biarkan flex-direction: row, tapi ratakan */
                flex-wrap: wrap; /* Biarkan wrap jika perlu */
                gap: 0.5rem; /* Kurangi gap */
                /* justify-content: center; */ /* Hapus */
            }
            
            .ringkasan-row span {
                font-size: 0.9rem;
            }
            .order-id {
                font-size: 0.8rem;
                padding: 0.5rem 0.75rem;
            }

            .total-amount {
                font-size: 1.5rem;
            }

            .tombol-kembali {
                width: 100%;
                padding: 0.875rem 2rem;
            }

            .additional-info p {
                font-size: 0.8125rem;
            }
            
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

        @media (min-width: 769px) {
            nav a {
                font-size: 1rem;
            }

            .sukses-container {
                padding: 3rem;
            }

            .sukses-container h1 {
                font-size: 2.25rem;
            }

            .subtitle {
                font-size: 1.125rem;
            }

            .tombol-kembali {
                font-size: 1.125rem;
            }
        }
    </style>
</head>

<body>
    <!-- ======================================= -->
    <!-- PERBAIKAN 1: TAMBAHKAN OTAK PHP DI SINI -->
    <!-- ======================================= -->
    <?php
    // (Kode 'Otak' PHP kita akan ditaruh di sini)
    // ...
    ?>

    <!-- ======================================= -->
    <!-- PERBAIKAN 2: HEADER DINAMIS -->
    <!-- ======================================= -->
    <header>
        <div class="header-left">
            <button class="hamburger" aria-label="Toggle menu">
                <span></span>
                <span></span>
                <span></span>
            </button>
            <div class="logo">
                <a href="home.php">
                    <img src="aset/logo-paperbag2.png" alt="Etnapraya Logo">
                </a>
            </div>
        </div>

        <nav>
            <a href="home.php">Beranda</a>
            <a href="produk.php">Produk</a>
            <a href="cerita.php">Cerita Kami</a>
            <a href="kontak.php">Kontak Kami</a>
        </nav>

        <div class="header-right">
            <?php if (isUserLoggedIn()): ?>
                <!-- Tampilan jika SUDAH LOGIN -->
                <span class="welcome-user">Halo, <?php echo htmlspecialchars($nama); ?>!</span>
                <button class="btn-logout"><a href="logout.php">Logout</a></button>
            <?php else: ?>
                <!-- Tampilan jika BELUM LOGIN (Default) -->
                <button class="btn-login"><a href="login.php">Login</a></button>
                <button class="btn-register"><a href="register.php">Daftar</a></button>
            <?php endif; ?>
            
            <div class="cart">
                <a href="keranjang.php">
                    <img src="aset/shopping-cart.png" alt="Cart">
                </a>
                <span class="cart-badge">3</span> <!-- Ini masih dummy -->
            </div>
        </div>
    </header>

    <!-- Overlay untuk menu mobile -->
    <div class="nav-overlay"></div>


    <!-- Main Content -->
    <main>
        <div class="sukses-container">

            <!-- Success Icon -->
            <div class="icon-wrapper">
                <div class="sukses-icon">
                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path class="checkmark" d="M20 6L9 17L4 12" />
                    </svg>
                </div>
            </div>

            <!-- Title -->
            <div class="title-section">
                <h1>Pembayaran Berhasil!</h1>
                <p class="subtitle">Terima kasih atas kepercayaan Anda. Pesanan Anda telah kami terima dan akan segera
                    diproses.</p>
            </div>

            <!-- ======================================= -->
            <!-- PERBAIKAN 3: DATA DINAMIS -->
            <!-- ======================================= -->
            <div class="ringkasan-sukses">
                <div class="ringkasan-row">
                    <span>Nomor Pesanan</span>
                    <!-- Hapus data dummy, ganti dengan echo PHP -->
                    <span class="order-id"><?php echo $order_id; ?></span>
                </div>
                <div class="ringkasan-row">
                    <span>Total Pembayaran</span>
                    <!-- Hapus data dummy, ganti dengan echo PHP -->
                    <div class="total-amount">Rp <?php echo number_format($total_bayar, 0, ',', '.'); ?></div>
                </div>
            </div>

            <!-- Action Button -->
            <div class="button-wrapper">
                <a href="produk.php" class="tombol-kembali">Kembali ke Beranda</a>
            </div>

            <!-- Additional Info -->
            <div class="additional-info">
                <p>
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Kami telah mengirimkan konfirmasi ke email Anda
                </p>
            </div>

        </div>

    </main>

    <!-- (Footer - Kode HTML utuh dari prototype-mu) -->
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

    <!-- ======================================= -->
    <!-- PERBAIKAN 4: PENYESUAIAN JAVASCRIPT -->
    <!-- ======================================= -->
    <script>
        // Hamburger Menu Toggle & Cart Badge
        document.addEventListener('DOMContentLoaded', function () {
            const hamburger = document.querySelector('.hamburger');
            const nav = document.querySelector('nav');
            let navOverlay = document.querySelector('.nav-overlay');

            if (!navOverlay) {
                navOverlay = document.createElement('div');
                navOverlay.className = 'nav-overlay';
                document.body.appendChild(navOverlay);
            }

            function toggleMenu() {
                hamburger.classList.toggle('active');
                nav.classList.toggle('active');
                navOverlay.classList.toggle('active');
                document.body.style.overflow = nav.classList.contains('active') ? 'hidden' : '';
            }

            function closeMenu() {
                hamburger.classList.remove('active');
                nav.classList.remove('active');
                navOverlay.classList.remove('active');
                document.body.style.overflow = '';
            }

            if (hamburger) {
                hamburger.addEventListener('click', toggleMenu);
            }

            if (navOverlay) {
                navOverlay.addEventListener('click', closeMenu);
            }

            const navLinks = document.querySelectorAll('nav a');
            navLinks.forEach(link => {
                link.addEventListener('click', closeMenu);
            });

            // Cart Badge Management
            // (Kita akan buat ini dinamis nanti, untuk sekarang kita biarkan)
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
            
            // KARENA KITA SUDAH unset($_SESSION['cart']), BADGE AKAN OTOMATIS 0
            updateCartBadge(0); 

            // responsif untuk nav kanan
            // PERBAIKAN: Kita hanya jalankan JS ini jika user TIDAK LOGIN
            // (karena tombol .btn-login tidak ada jika user sudah login)
            <?php if (!isUserLoggedIn()): ?>
            
            const headerRight = document.querySelector('.header-right');
            const loginBtn = document.querySelector('.btn-login');
            const registerBtn = document.querySelector('.btn-register');

            if (headerRight && loginBtn && registerBtn) { // Cek null
                function moveButtons() {
                    if (window.innerWidth <= 768) {
                        if (!nav.querySelector('.mobile-auth')) {
                            const wrapper = document.createElement('div');
                            wrapper.className = 'mobile-auth';
                            // Cek lagi sebelum menambah
                            if (loginBtn) wrapper.appendChild(loginBtn);
                            if (registerBtn) wrapper.appendChild(registerBtn);
                            nav.appendChild(wrapper);
                        }
                    } else {
                        const wrapper = document.querySelector('.mobile-auth');
                        if (wrapper) wrapper.remove();
                        // Cek lagi sebelum menambah
                        if (headerRight && !headerRight.contains(loginBtn)) headerRight.prepend(loginBtn);
                        if (headerRight && !headerRight.contains(registerBtn)) headerRight.insertBefore(registerBtn, headerRight.firstChild.nextSibling);
                    }
                }
                moveButtons();
                window.addEventListener('resize', moveButtons);
            }
            
            <?php endif; ?>
            
            // HAPUS SEMUA JS DUMMY UNTUK ORDER ID DAN TOTAL
            // (Kita sudah ganti dengan PHP)
        });
    </script>

</body>

</html>