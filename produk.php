<?php
require_once __DIR__ . '/core/init.php';
require_once "core/koneksi.php";
autoLogout();

// Tapi kita tetap ambil nama jika user kebetulan login
$nama = '';
if (isUserLoggedIn()) {
    $nama = getUserName();
}

// ======================================
// == INI DIA LOGIKA BARU UNTUK PRODUK ==
// ======================================
try {
    // QUERY 1: AMBIL SEMUA PRODUK
    // Kita pakai alias (AS) supaya nama key di JSON nanti rapi (name, price, image)
    $stmt_produk = $koneksi->query("
        SELECT 
            p.id,
            p.nama_produk AS name,
            k.nama_kategori AS category,
            p.deskripsi_singkat AS description,
            p.harga AS price,
            p.gambar AS image,
            p.stok,
            p.is_new,
            p.is_best_seller,
            p.is_discount
        FROM products p
        LEFT JOIN kategori k ON p.kategori_id = k.id
        ORDER BY p.id DESC
    ");

    $daftar_produk_db = $stmt_produk->fetchAll(PDO::FETCH_ASSOC);

    // QUERY 2: AMBIL DAFTAR KATEGORI UNTUK SIDEBAR
    $stmt_kategori = $koneksi->query("SELECT * FROM kategori ORDER BY nama_kategori ASC");
    $daftar_kategori_sidebar = $stmt_kategori->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $daftar_produk_db = [];
    $daftar_kategori_sidebar = [];
    error_log("Error Database: " . $e->getMessage());
}

// Encode data ke JSON untuk dikirim ke JavaScript
$produk_json = json_encode($daftar_produk_db);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ETNAPRAYA_PRODUK</title>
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
        }

        /* ==================== HEADER (Copy dari cerita.php) ==================== */
header {
    display: flex; justify-content: space-between; align-items: center;
    padding: 15px 60px; background: #f8f8f8; border-bottom: 1px solid #e0e0e0;
    position: fixed; top: 0; left: 0; right: 0; z-index: 1000; height: 70px;
}

/* Header Left */
.header-left { display: flex; align-items: center; gap: 20px; order: 1; }

/* Hamburger Style */
.hamburger {
    display: none; flex-direction: column; gap: 5px; background: none;
    border: none; cursor: pointer; padding: 8px; z-index: 1002;
    position: relative; transition: all 0.4s ease;
}
.hamburger span {
    width: 26px; height: 2.5px; background-color: #333; border-radius: 3px;
    transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55); transform-origin: center;
}
/* Animasi Hamburger jadi X */
.hamburger.active span:nth-child(1) { transform: rotate(45deg) translateY(8px) translateX(3px); width: 25px; }
.hamburger.active span:nth-child(2) { opacity: 0; }
.hamburger.active span:nth-child(3) { transform: rotate(-45deg) translateY(-8px) translateX(3px); width: 25px; }
.hamburger:hover span { background-color: #b8927d; }

.logo>a>img { height: 45px; margin-top: 5px; }
.logo>a { cursor: pointer; display: block; }

/* Navigation */
nav { display: flex; gap: 35px; align-items: center; order: 2; }
nav a {
    text-decoration: none; color: #333; font-size: 16.5px;
    transition: color 0.3s; position: relative;
}
nav a:hover { color: #b8927d; }
nav a::after {
    content: ''; position: absolute; bottom: -5px; left: 0; width: 100%; height: 2px;
    background: #b8927d; transform: scaleX(0); transition: transform 0.2s linear;
}
nav a:hover::after { transform: scaleX(0.5); }
.ber-ber { color: #b8927d; }

/* Header Right */
.header-right { display: flex; align-items: center; gap: 12px; order: 3; }
.header-right button { padding: 0; cursor: pointer; font-family: Arial, sans-serif; }

/* Buttons & Cart Style (Standard) */
.btn-login, .btn-logout {
    padding: 8px 20px; background: transparent; border: 1.5px solid #b8927d;
    border-radius: 7.5px; transition: all 0.3s ease; height: 1.9rem; min-width: 4rem;
}
.btn-login a, .btn-logout a { text-decoration: none; color: #333; font-size: 14px; font-weight: 600; display: block; }
.btn-login:hover { background: rgba(184, 146, 125, 0.08); transform: translateY(-2px); box-shadow: 0 4px 10px rgba(184, 146, 125, 0.2); }
.btn-register {
    padding: 8px 20px; background: #b8927d; border: 1.5px solid #b8927d;
    border-radius: 7.5px; transition: all 0.3s ease; height: 1.9rem; width: 4rem;
}
.btn-register a { text-decoration: none; color: #333; font-size: 14px; font-weight: 600; display: block; }
.btn-register:hover { background: #a07a69; border-color: #a07a69; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(184, 146, 125, 0.3); }
.btn-logout { background: #b8927d; }
.btn-logout a { color: white; }
.btn-logout:hover { background: #a07a69; border-color: #a07a69; transform: translateY(-2px); }

.cart { position: relative; display: flex; align-items: center; justify-content: center; cursor: pointer; padding: 4px; }
.cart a { display: flex; align-items: center; justify-content: center; }
.cart img { width: 24px; height: 24px; }
.cart:hover img { filter: brightness(0) saturate(100%) invert(71%) sepia(12%) saturate(1200%) hue-rotate(338deg) brightness(100%) contrast(90%); transform: scale(1.1); }
.cart-badge {
    position: absolute; top: -4px; right: -6px; background-color: #d65745;
    color: #fff; font-size: 10px; font-weight: 600; min-width: 16px; height: 16px;
    border-radius: 50%; display: none; align-items: center; justify-content: center;
    padding: 0 4px; border: 2px solid #f8f8f8; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.15);
    pointer-events: none; z-index: 1;
}
.cart-badge.show { display: flex; }

/* Overlay (Layar Gelap saat menu buka) */
.nav-overlay {
    display: none; position: fixed; top: 70px; left: 0; width: 100%; height: calc(100vh - 70px);
    background: rgba(0, 0, 0, 0.4); z-index: 998; opacity: 0; transition: opacity 0.3s ease;
}
.nav-overlay.active { display: block; opacity: 1; }

/* Responsive Hamburger Menu Style */
@media (max-width: 768px) {
    header { padding: 12px 30px; }
    .hamburger { display: flex; }
    .header-left { gap: 15px; }
    
    /* MENU GESER (Card Hamburger) */
    nav {
        order: 4; position: fixed; top: 70px; left: -100%; width: 260px;
        height: calc(100vh - 70px); background: #f8f8f8; flex-direction: column;
        gap: 0; padding: 20px; box-shadow: 2px 0 15px rgba(0, 0, 0, 0.1);
        transition: left 0.3s ease; border-right: 1px solid #e0e0e0;
        align-items: flex-start; z-index: 999;
    }
    nav.active { left: 0; } /* Ini yg bikin geser masuk */
    
    nav a { padding: 15px 10px; border-bottom: 1px solid #e0e0e0; width: 100%; font-size: 16px !important; }
    nav a::after { display: none; }
    
    .header-right { order: 3; gap: 10px; }
    .btn-login, .btn-register { padding: 7px 14px; }
    .btn-login a, .btn-register a { font-size: 13px; }
    
    /* Tombol Login/Reg pindah ke dalam menu saat mobile */
    .mobile-auth {
        display: flex; flex-direction: column; width: 100%; gap: 12px;
        border-top: 1px solid #e0e0e0; padding-top: 18px;
    }
    .mobile-auth .btn-login, .mobile-auth .btn-register {
        width: 100%; height: 2.3rem; border-radius: 8px; font-size: 14px;
        font-weight: 600; box-shadow: none; transition: all 0.3s ease;
        display: flex; align-items: center; justify-content: center; padding: 0;
    }
    .mobile-auth .btn-login { background: transparent; border: 1.6px solid #b8927d; }
    .mobile-auth .btn-register { background: #b8927d; border: 1.6px solid #b8927d; }
    .mobile-auth .btn-login a, .mobile-auth .btn-register a {
        color: #3e2f26; font-size: 14px; display: block; text-align: center; width: 100%;
    }
}

        /* ==================== HERO SECTION (PERBAIKAN FULL WIDTH) ==================== */
        .hero {
            background: #fff;
            padding: 0; 
            margin-top: 73px; 
            width: 100%; 
            overflow: hidden; 
            text-align: left; 
        }

        .hero img {
            width: 100%; 
            height: auto; 
            display: block;
            object-fit: cover; 
        }

        .floating-card {
            position: relative;
            margin-top: -150px;
            width: 90%;
            max-width: 1400px;
            margin-left: auto;
            margin-right: auto;
            background-color: #fff;
            border-radius: 30px 30px 0 0;
            box-shadow: 0 -10px 40px rgba(0, 0, 0, 0.1);
            min-height: calc(100vh - 25vh);
            transition: transform 0.1s ease-out;
            will-change: transform;
        }

        .card-content {
            display: flex;
            gap: 2rem;
            padding: 2rem;
            min-height: 600px;
        }

        /* SIDEBAR */
        .sidebar {
            width: 200px;
            flex-shrink: 0;
            position: sticky;
            top: 2rem;
            height: fit-content;
        }

        .filter-title {
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: #333;
        }

        .h3-kami {
            color: #b8927d;
            font-weight: bold;
        }

        .filter-button,
        .category-button,
        .sub-category-button {
            padding: 0.6rem 0.8rem;
            border: none;
            background: transparent;
            text-align: left;
            cursor: pointer;
            border-radius: 8px;
            font-size: 1rem;
            color: #666;
            transition: all 0.2s;
            width: 100%;
            font-family: inherit;
        }

        .filter-button:hover,
        .category-button:hover,
        .sub-category-button:hover {
            background-color: #f5f5f5;
        }

        .filter-button.active,
        .sub-category-button.active {
            background-color: #decdb9;
            color: #666;
            font-weight: 500;
        }

        .category-button {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .category-icon {
            width: 16px;
            height: 16px;
            transition: transform 0.2s;
        }

        .category-icon.expanded {
            transform: rotate(90deg);
        }

        .sub-category-button {
            padding-left: 2rem;
            display: none;
        }

        .sub-category-button.show {
            display: block;
        }

        .divider {
            height: 1px;
            background-color: #e0e0e0;
            margin: 1rem 0;
        }

        /* MAIN CONTENT */
        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 2rem;
        }

        /* SEARCH */
        .search-wrapper {
            position: relative;
            width: 100%;
            max-width: 400px;
            margin-left: auto;
        }

        .search-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
            width: 20px;
            height: 20px;
        }

        .search-input {
            width: 100%;
            padding: 0.75rem 1rem 0.75rem 3rem;
            border: 1px solid #ddd;
            border-radius: 25px;
            font-size: 0.95rem;
            outline: none;
            transition: border-color 0.2s;
            font-family: inherit;
        }

        .search-input:focus {
            border-color: #333;
        }

        /* PRODUCT GRID */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 0.75rem;
        }

        .product-card {
            background-color: #fff;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #f0f0f0;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .product-image-container {
            position: relative;
            width: 100%;
            padding-top: 100%;
            background: #f9f9f9;
            overflow: hidden;
        }

        .product-image {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .badge {
            position: absolute;
            top: 1rem;
            right: 1rem;
            padding: 0.3rem 0.8rem;
            font-size: 0.75rem;
            font-weight: 600;
            border-radius: 20px;
            color: #fff;
        }

        .badge-new {
            background-color: #4CAF50;
        }

        .badge-discount {
            background-color: #f72710;
        }

        .product-info {
            padding: 1.5rem;
        }

        .product-name {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #333;
        }

        .product-category {
            font-size: 0.85rem;
            color: #888;
            margin-bottom: 0.75rem;
        }

        .product-price {
            font-size: 1rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 1rem;
        }

        .product-buttons {
            display: flex;
            gap: 0.5rem;
        }

        .buy-now-button,
        .add-to-cart-button {
            flex: 1;
            padding: 0.77rem;
            text-align: center;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.2s;
            font-family: inherit;
        }

        .buy-now-button {
            background-color: #b8927d;
            color: #fff;
            border: none;
        }

        .buy-now-button:hover {
            background-color: #a07a69;
        }

        .add-to-cart-button {
            background-color: #fff;
            color: #333;
            border: 2px solid #b8927d;
        }

        .add-to-cart-button:hover {
            background-color: rgba(184, 146, 125, 0.1);
        }

        /* LOAD MORE & NO RESULTS */
        .load-more-container {
            display: flex;
            justify-content: center;
            padding: 2rem 0;
        }

        .load-more-button {
            padding: 1rem 3rem;
            background-color: #b8927d;
            color: #fff;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-family: inherit;
        }

        .load-more-button:hover {
            background-color: #a07a69;
        }

        .load-more-button.hidden {
            display: none;
        }

        .no-results {
            text-align: center;
            padding: 4rem 2rem;
            color: #999;
            display: none;
        }

        .no-results.show {
            display: block;
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }

            .card-content {
                flex-direction: column;
                padding: 1.5rem;
            }

            .sidebar {
                width: 100%;
                position: relative;
            }

            .product-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .search-wrapper {
                max-width: 100%;
            }
        }

        @media (max-width: 480px) {
            .hero-title {
                font-size: 2rem;
            }
        }

        /* FOOTER */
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

        .footer-section-menu {
            display: flex;
            gap: 2rem;
            align-items: center;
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

        .social-icon {
            width: 35px;
            height: 35px;
            background: #2c2c2c;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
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

        @media (max-width: 768px) {
            .footer-content {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .footer-section-menu {
                justify-content: center;
                flex-wrap: wrap;
            }
        }
    </style>
</head>

<body>

    <header>
        <div class="header-left">
            <button class="hamburger" aria-label="Toggle menu">
                <span></span><span></span><span></span>
            </button>
            <div class="logo">
                <a href="#" onclick="window.location.reload();">
                    <img src="aset/logo-paperbag2.png" alt="Etnapraya Logo">
                </a>
            </div>
        </div>

        <nav>
            <a href="home.php">Beranda</a>
            <a href="produk.php" class="ber-ber">Produk</a>
            <a href="cerita.php">Cerita Kami</a>
            <a href="kontak.php">Kontak Kami</a>
        </nav>

        <div class="header-right">
            <?php if (isset($_SESSION['is_logged_in']) && $_SESSION['is_logged_in'] === true): ?>
                <?php if (!empty($nama)): ?>
                    <span>Halo, <?= htmlspecialchars($nama) ?>!</span>
                <?php else: ?>
                    <span>Belum daftar</span>
                <?php endif; ?>
                <button class="btn-logout"><a href="logout.php">Logout</a></button>
            <?php else: ?>
                <button class="btn-login"><a href="login.php">Login</a></button>
                <button class="btn-register"><a href="register.php">Daftar</a></button>
            <?php endif; ?>
            <div class="cart">
                <a href="keranjang.php">
                    <img src="aset/shopping-cart.png" alt="">
                </a>
                <span class="cart-badge show">0</span>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <img src="aset/cerita-hero.png" alt="">
    </section>

    <div class="floating-card" id="floatingCard">
        <div class="card-content">
            <aside class="sidebar">
                <div class="filter-section">
                    <h3 class="filter-title">Daftar <span class="h3-kami">Produk Kami</span></h3>

                    <div class="category-group">
                        <button class="category-button" data-category-toggle="all-products">
                            <span>Kategori Produk</span>
                            <svg class="category-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <polyline points="9 18 15 12 9 6"></polyline>
                            </svg>
                        </button>

                        <button class="sub-category-button active" data-filter="all" data-category="all">
                            Semua Kategori
                        </button>

                        <?php foreach ($daftar_kategori_sidebar as $kat): ?>
                            <button class="sub-category-button" data-filter="all"
                                data-category="<?php echo htmlspecialchars($kat['nama_kategori']); ?>">
                                <?php echo htmlspecialchars($kat['nama_kategori']); ?>
                            </button>
                        <?php endforeach; ?>
                    </div>

                    <div class="divider"></div>

                    <button class="filter-button" data-filter="new" data-category="all">Produk Baru</button>
                    <button class="filter-button" data-filter="discount" data-category="all">Diskon</button>
                    <button class="filter-button" data-filter="bestseller" data-category="all">Best Seller</button>
                </div>
            </aside>

            <main class="main-content">
                <div class="search-wrapper">
                    <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="8"></circle>
                        <path d="m21 21-4.35-4.35"></path>
                    </svg>
                    <input type="text" id="searchInput" class="search-input" placeholder="Cari produk atau kategori...">
                </div>

                <div class="product-grid" id="productGrid"></div>

                <div class="load-more-container">
                    <button class="load-more-button" id="loadMoreBtn">
                        Load More (<span id="remainingCount">0</span> produk lagi)
                    </button>
                </div>

                <div class="no-results" id="noResults">
                    Tidak ada produk yang ditemukan
                </div>
            </main>
        </div>
    </div>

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
                <a href="https://wa.me/6282338191372" class="social-icon" target="_blank"><img
                        src="https://simpleicons.org/icons/whatsapp.svg" alt="WhatsApp"></a>
                <a href="https://instagram.com/etnapraya" class="social-icon" target="_blank"><img
                        src="https://simpleicons.org/icons/instagram.svg" alt="Instagram"></a>
                <a href="mailto:etnapraya@gmail.com" class="social-icon" target="_blank"><img
                        src="https://simpleicons.org/icons/gmail.svg" alt="email"></a>
            </div>
            <p>© 2025 Etnapraya - Official Website</p>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
        const hamburger = document.querySelector('.hamburger');
        const nav = document.querySelector('nav');
        const headerRight = document.querySelector('.header-right');
        const loginBtn = document.querySelector('.btn-login');
        const registerBtn = document.querySelector('.btn-register');
        
        // Cek Overlay, kalau belum ada buat baru (safety)
        let navOverlay = document.querySelector('.nav-overlay');
        if (!navOverlay) {
            navOverlay = document.createElement('div');
            navOverlay.className = 'nav-overlay';
            document.body.appendChild(navOverlay);
        }

        // Fungsi Buka/Tutup Menu
        function toggleMenu() {
            hamburger.classList.toggle('active');
            nav.classList.toggle('active');
            navOverlay.classList.toggle('active');
            // Matikan scroll body saat menu terbuka
            document.body.style.overflow = nav.classList.contains('active') ? 'hidden' : '';
        }

        // Fungsi Tutup Menu
        function closeMenu() {
            hamburger.classList.remove('active');
            nav.classList.remove('active');
            navOverlay.classList.remove('active');
            document.body.style.overflow = '';
        }

        if (hamburger) hamburger.addEventListener('click', toggleMenu);
        if (navOverlay) navOverlay.addEventListener('click', closeMenu);
        document.querySelectorAll('nav a').forEach(link => link.addEventListener('click', closeMenu));

        // Cart Badge Logic (Opsional, bawaan dari cerita.php)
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
        updateCartBadge(parseInt(localStorage.getItem('cartItemCount')) || 0);

        // LOGIKA RESPONSIF: Pindahkan Tombol Login ke dalam Hamburger saat Mobile
        function moveButtons() {
            if (window.innerWidth <= 768) {
                // Mobile: Pindah ke dalam Nav
                if (!nav.querySelector('.mobile-auth')) {
                    const wrapper = document.createElement('div');
                    wrapper.className = 'mobile-auth';
                    if(loginBtn) wrapper.appendChild(loginBtn);
                    if(registerBtn) wrapper.appendChild(registerBtn);
                    nav.appendChild(wrapper);
                }
            } else {
                // Desktop: Balikin ke Header Kanan
                const wrapper = document.querySelector('.mobile-auth');
                if (wrapper) wrapper.remove();
                
                // Kembalikan posisi tombol
                if (headerRight && loginBtn && !headerRight.contains(loginBtn)) headerRight.prepend(loginBtn);
                if (headerRight && registerBtn && !headerRight.contains(registerBtn)) {
                    // Masukkan sebelum elemen cart (child terakhir biasanya cart)
                    // Atau gunakan logika insertBefore sederhana
                    headerRight.insertBefore(registerBtn, headerRight.lastElementChild); 
                }
            }
        }
        moveButtons();
        window.addEventListener('resize', moveButtons);
    });

        // ========================================
        // --- 2. CORE PRODUCT LOGIC (THE FIX) ---
        // ========================================

        // Ambil data dari PHP variable $produk_json
        let rawProductsData = <?php echo $produk_json; ?>;

        // Map data agar sesuai format JS
        const PRODUCTS_DATA = rawProductsData.map(product => {
            return {
                ...product,
                isNew: product.is_new == 1,
                isBestSeller: product.is_best_seller == 1,
                isDiscount: product.is_discount == 1,
                price: parseInt(product.price)
            };
        });

        const ITEMS_PER_LOAD = 9;

        let state = {
            searchQuery: '',
            selectedCategory: 'all',
            selectedFilter: 'all',
            displayCount: ITEMS_PER_LOAD
        };

        // --- FUNGSI FILTER (INI YANG SEBELUMNYA HILANG) ---
        function filterProducts() {
            return PRODUCTS_DATA.filter(product => {
                // 1. Search Filter
                const query = state.searchQuery.toLowerCase();
                const matchesSearch = product.name.toLowerCase().includes(query) ||
                    (product.category && product.category.toLowerCase().includes(query));

                // 2. Category Filter
                let matchesCategory = true;
                if (state.selectedCategory !== 'all') {
                    // Gunakan Includes agar lebih fleksibel, atau === untuk exact match
                    matchesCategory = product.category === state.selectedCategory;
                }

                // 3. Special Filter (New/Discount/BestSeller)
                let matchesFilter = true;
                if (state.selectedFilter === 'new') matchesFilter = product.isNew;
                if (state.selectedFilter === 'discount') matchesFilter = product.isDiscount;
                if (state.selectedFilter === 'bestseller') matchesFilter = product.isBestSeller;

                return matchesSearch && matchesCategory && matchesFilter;
            });
        }

        // --- RENDER FUNCTION ---
        function renderProducts() {
            const filteredProducts = filterProducts(); // Sekarang fungsi ini sudah ada!
            const displayedProducts = filteredProducts.slice(0, state.displayCount);

            const productGrid = document.getElementById('productGrid');
            const loadMoreBtn = document.getElementById('loadMoreBtn');
            const remainingCount = document.getElementById('remainingCount');
            const noResults = document.getElementById('noResults');

            productGrid.innerHTML = '';

            if (displayedProducts.length === 0) {
                noResults.classList.add('show');
                loadMoreBtn.classList.add('hidden');
            } else {
                noResults.classList.remove('show');

                displayedProducts.forEach(product => {
                    const productCard = document.createElement('div');
                    productCard.className = 'product-card';

                    // Generate Badge HTML
                    let badgesHtml = '';
                    if (product.isNew) badgesHtml += '<span class="badge badge-new">NEW</span>';
                    if (product.isDiscount) badgesHtml += '<span class="badge badge-discount">SALE</span>';

                    productCard.innerHTML = `
                        <div class="product-image-container"> 
                            <a href="detail_produk.php?id=${product.id}">
                                <div class="product-image">
                                    <img src="aset/uploads/${product.image}" 
                                         alt="${product.name}" 
                                         loading="lazy"
                                         onerror="this.src='https://via.placeholder.com/300?text=No+Image'"
                                         style="width: 100%; height: 100%; object-fit: cover;">
                                </div>
                            </a>
                            ${badgesHtml}
                        </div>
                        <div class="product-info">
                            <a href="detail_produk.php?id=${product.id}" style="text-decoration: none; color: inherit;">
                                <h3 class="product-name">${product.name}</h3>
                            </a>
                            <p class="product-category">${product.category || 'Umum'}</p>
                            <p class="product-price">Rp ${product.price.toLocaleString('id-ID')}</p>
                            <div class="product-buttons">
                                <a href="detail_produk.php?id=${product.id}" class="buy-now-button">Beli Sekarang</a>
                                <a href="detail_produk.php?id=${product.id}" class="add-to-cart-button">Keranjang</a>
                            </div>
                        </div>
                    `;
                    productGrid.appendChild(productCard);
                });

                const remaining = filteredProducts.length - state.displayCount;
                if (remaining > 0) {
                    loadMoreBtn.classList.remove('hidden');
                    remainingCount.textContent = remaining;
                } else {
                    loadMoreBtn.classList.add('hidden');
                }
            }
        }

        // --- EVENT LISTENERS ---

        // Scroll Effect Floating Card
        window.addEventListener('scroll', () => {
            const floatingCard = document.getElementById('floatingCard');
            const scrollY = window.scrollY;
            const cardTransform = Math.min(scrollY * 0.5, 100);
            floatingCard.style.transform = `translateY(-${cardTransform}px)`;
        });

        // Search Input
        document.getElementById('searchInput').addEventListener('input', (e) => {
            state.searchQuery = e.target.value;
            state.displayCount = ITEMS_PER_LOAD; // Reset ke halaman 1 saat search
            renderProducts();
        });

        // Sidebar Filters
        document.querySelectorAll('.filter-button, .sub-category-button').forEach(button => {
            button.addEventListener('click', () => {
                // Update State
                state.selectedFilter = button.dataset.filter || 'all';
                state.selectedCategory = button.dataset.category || 'all';
                state.displayCount = ITEMS_PER_LOAD;

                // Update UI Active State
                document.querySelectorAll('.filter-button, .sub-category-button').forEach(btn => btn.classList.remove('active'));
                button.classList.add('active');

                // Jika sub-kategori diklik, pastikan parent dropdown terbuka (opsional)
                renderProducts();
            });
        });

        // Category Toggle (Accordion)
        document.querySelectorAll('[data-category-toggle]').forEach(button => {
            button.addEventListener('click', (e) => {
                e.stopPropagation();
                const icon = button.querySelector('.category-icon');
                if (icon) icon.classList.toggle('expanded');
                const categoryGroup = button.parentElement;
                const subButtons = categoryGroup.querySelectorAll('.sub-category-button');
                subButtons.forEach(btn => btn.classList.toggle('show'));
            });
        });

        // Load More
        document.getElementById('loadMoreBtn').addEventListener('click', () => {
            state.displayCount += ITEMS_PER_LOAD;
            renderProducts();
        });

        // INITIAL RENDER
        renderProducts();
    </script>
</body>

</html>
<?php ob_end_flush(); ?>