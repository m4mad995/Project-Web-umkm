<?php
// ==========================================
// BAGIAN 1: LOGIKA PHP (Backend)
// ==========================================
require_once __DIR__ . '/core/init.php';

// Fitur Auto Logout (Jika ada)
if (function_exists('autoLogout')) {
    autoLogout();
}

// Inisialisasi variabel nama agar tidak error (default kosong)
$nama_user = "";

// Logika mengambil nama user
if (isUserLoggedIn()) {
    // Pastikan fungsi getUserName() tidak melakukan echo/var_dump di dalamnya!
    $nama_user = getUserName();
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Etnapraya - Where Heritage Becomes Elegance</title>
    <link rel="icon" href="logo-300-x-300.png" type="image/png">
    <style>
        /* ==================== RESET & GLOBAL ==================== */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'arial', serif; color: #333; }

        /* ==================== HEADER ==================== */
        header {
            display: flex; justify-content: space-between; align-items: center;
            padding: 15px 60px; background: #f8f8f8; border-bottom: 1px solid #e0e0e0;
            position: fixed; top: 0; left: 0; right: 0; z-index: 1000; height: 70px;
        }

        /* Header Left */
        .header-left { display: flex; align-items: center; gap: 20px; order: 1; }
        
        /* Hamburger */
        .hamburger {
            display: none; flex-direction: column; gap: 5px; background: none;
            border: none; cursor: pointer; padding: 8px; z-index: 1002;
            position: relative; transition: all 0.4s ease;
        }
        .hamburger span {
            width: 26px; height: 2.5px; background-color: #333; border-radius: 3px;
            transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55); transform-origin: center;
        }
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

        /* Buttons */
        .btn-login, .btn-logout {
            padding: 8px 20px; background: transparent; border: 1.5px solid #b8927d;
            border-radius: 7.5px; transition: all 0.3s ease; height: 1.9rem; min-width: 4rem;
        }
        .btn-login a, .btn-logout a {
            text-decoration: none; color: #333; font-size: 14px; font-weight: 600; display: block;
        }
        .btn-login:hover {
            background: rgba(184, 146, 125, 0.08); transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(184, 146, 125, 0.2);
        }
        .btn-register {
            padding: 8px 20px; background: #b8927d; border: 1.5px solid #b8927d;
            border-radius: 7.5px; transition: all 0.3s ease; height: 1.9rem; width: 4rem;
        }
        .btn-register a {
            text-decoration: none; color: #333; font-size: 14px; font-weight: 600; display: block;
        }
        .btn-register:hover {
            background: #a07a69; border-color: #a07a69; transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(184, 146, 125, 0.3);
        }
        .btn-logout { background: #b8927d; }
        .btn-logout a { color: white; } /* Fix text color for logout */
        .btn-logout:hover {
            background: #a07a69; border-color: #a07a69; transform: translateY(-2px);
        }

        /* Cart */
        .cart {
            position: relative; display: flex; align-items: center; justify-content: center;
            cursor: pointer; padding: 4px;
        }
        .cart a { display: flex; align-items: center; justify-content: center; }
        .cart img { width: 24px; height: 24px; }
        .cart:hover img {
            filter: brightness(0) saturate(100%) invert(71%) sepia(12%) saturate(1200%) hue-rotate(338deg) brightness(100%) contrast(90%);
            transform: scale(1.1);
        }
        .cart-badge {
            position: absolute; top: -4px; right: -6px; background-color: #d65745;
            color: #fff; font-size: 10px; font-weight: 600; min-width: 16px; height: 16px;
            border-radius: 50%; display: none; align-items: center; justify-content: center;
            padding: 0 4px; border: 2px solid #f8f8f8; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.15);
            pointer-events: none; z-index: 1;
        }
        .cart-badge.show { display: flex; }

        /* Overlay */
        .nav-overlay {
            display: none; position: fixed; top: 70px; left: 0; width: 100%; height: calc(100vh - 70px);
            background: rgba(0, 0, 0, 0.4); z-index: 998; opacity: 0; transition: opacity 0.3s ease;
        }
        .nav-overlay.active { display: block; opacity: 1; }

        /* Responsive */
        @media (max-width: 768px) {
            header { padding: 12px 30px; }
            .hamburger { display: flex; }
            .header-left { gap: 15px; }
            nav {
                order: 4; position: fixed; top: 70px; left: -100%; width: 260px;
                height: calc(100vh - 70px); background: #f8f8f8; flex-direction: column;
                gap: 0; padding: 20px; box-shadow: 2px 0 15px rgba(0, 0, 0, 0.1);
                transition: left 0.3s ease; border-right: 1px solid #e0e0e0;
                align-items: flex-start; z-index: 999;
            }
            nav.active { left: 0; }
            nav a { padding: 15px 10px; border-bottom: 1px solid #e0e0e0; width: 100%; font-size: 16px !important; }
            nav a::after { display: none; }
            .header-right { order: 3; gap: 10px; }
            .btn-login, .btn-register { padding: 7px 14px; }
            .btn-login a, .btn-register a { font-size: 13px; }
            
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

        /* PAGE SPECIFIC STYLES (Cerita) */
        .hero {
            background: #fff;
            padding: 0; 
            margin-top: 72px; 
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

        .main-content { background: #fff; padding: 4rem 8%; }
        .content-wrapper { display: grid; grid-template-columns: 400px 1fr; gap: 3rem; max-width: 1400px; margin: 0 auto; align-items: stretch; }
        .content-image { position: relative; background: #f5f5f5; border-radius: 80px 0 80px 0; overflow: hidden; display: flex; align-items: center; justify-content: center; min-height: 400px; }
        .content-image img { width: 100%; height: 100%; object-fit: cover; }
        .content-text { display: flex; flex-direction: column; justify-content: space-between; padding: 1rem 0; }
        .content-text h2 { font-size: 1.8rem; margin-bottom: 1.5rem; color: #333; line-height: 1.4; font-weight: 600; }
        .content-text p { margin-bottom: 1.2rem; color: #666; text-align: justify; font-size: 0.95rem; line-height: 1.7; }
        
        .cta-button { background: #c99a6e; color: white; padding: 0.7rem 2rem; border: none; border-radius: 20px; cursor: pointer; font-size: 0.9rem; transition: all 0.3s; text-decoration: none; display: inline-block; align-self: flex-start; margin-top: 1rem; }
        .cta-button:hover { background: #b58758; }

        .vision-mission { padding: 4rem 8%; background: #fff; }
        .vm-container { display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; max-width: 1400px; margin: 0 auto; }
        .vm-box { background: #f8f4f0; padding: 2.5rem; border-radius: 15px; display: flex; flex-direction: column; align-items: center; text-align: center; }
        .vm-icon { width: 50px; height: 50px; margin-bottom: 1.5rem; border: 2px solid #2c2c2c; border-radius: 50%; display: flex; align-items: center; justify-content: center; background: #fff; }
        .vm-icon svg { width: 24px; height: 24px; }
        .vm-box h3 { font-size: 1.1rem; margin-bottom: 1rem; text-transform: uppercase; letter-spacing: 2px; font-weight: bolder; }
        .vm-box p { color: #666; line-height: 1.8; font-size: 0.9rem; }

        .product-gallery-section { background-color: #f8f8f8; padding: 80px 20px; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .gallery-container { max-width: 1400px; width: 100%; margin: 0 auto; }
        .gallery-grid { display: grid; grid-template-columns: repeat(4, 1fr); grid-template-rows: repeat(3, 280px); gap: 20px; width: 100%; }
        .gallery-item.item-1 { grid-column: 1 / 3; grid-row: 1 / 2; }
        .gallery-item.item-2 { grid-column: 3 / 4; grid-row: 1 / 3; }
        .gallery-item.item-3 { grid-column: 4 / 5; grid-row: 1 / 2; }
        .gallery-item.item-4 { grid-column: 1 / 3; grid-row: 2 / 4; }
        .gallery-item.item-5 { grid-column: 3 / 4; grid-row: 3 / 4; }
        .gallery-item.item-6 { grid-column: 4 / 5; grid-row: 2 / 4; }
        .gallery-item { position: relative; overflow: hidden; border-radius: 16px; background-color: #ffffff; cursor: pointer; transition: box-shadow 0.4s, transform 0.3s; }
        .image-wrapper { width: 100%; height: 100%; overflow: hidden; border-radius: 16px; }
        .image-wrapper img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.4s; }
        .gallery-item:hover .image-wrapper img { transform: scale(1.08); }
        .gallery-item:hover { box-shadow: 0 12px 40px rgba(184, 146, 125, 0.25); transform: translateY(-2px); }

        /* Footer */
        footer { background: #e8e3dd; padding: 3rem 8%; color: #2c2c2c; margin-top: 4rem; }
        .footer-content { display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; max-width: 1400px; margin: 0 auto 2rem; }
        .footer-address { font-size: 13px; line-height: 1.8; margin-bottom: 20px; }
        .footer-section .logo img { max-width: 150px; margin-bottom: 1rem; }
        .footer-section p { margin-bottom: 0.3rem; font-size: 0.9rem; }
        .footer-section-menu { display: flex; flex-direction: row; justify-content: flex-start; gap: 2rem; align-items: center; height: fit-content; }
        .footer-section-menu a { color: #666; text-decoration: none; font-size: 0.9rem; transition: color 0.3s; }
        .footer-section-menu a:hover { color: #b8927d; }
        .footer-bottom { display: flex; flex-direction: column; align-items: center; gap: 1.5rem; padding-top: 2rem; border-top: 1px solid #ccc; }
        .social-icons { display: flex; gap: 1rem; }
        .social-icon { width: 35px; height: 35px; background: #2c2c2c; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.3s; }
        .social-icon:hover { background: #b8927d; transform: scale(1.1); }
        .social-icon img { width: 18px; height: 18px; filter: invert(1); }

        @media (max-width: 1024px) {
            .hero-gallery { grid-template-columns: repeat(3, 1fr); }
            .vm-container { grid-template-columns: 1fr; }
            .footer-content { grid-template-columns: 1fr; gap: 2rem; }
            .gallery-grid { grid-template-rows: repeat(3, 220px); gap: 16px; }
        }
        @media (max-width: 768px) {
            header { padding: 10px 5%; }
            nav { gap: 20px; }
            nav a { font-size: 12px; }
            .hero, .main-content, .vision-mission, footer { padding-left: 5%; padding-right: 5%; }
            .hero-title { font-size: 2rem; }
            .hero-gallery { grid-template-columns: repeat(2, 1fr); }
            .content-wrapper { grid-template-columns: 1fr; gap: 2rem; }
            .content-image { width: 100%; max-width: 400px; aspect-ratio: 1 / 1; margin: 0 auto; border-radius: 50px 0 50px 0; }
            footer { padding: 2rem 5%; }
            .footer-content { grid-template-columns: 1fr; text-align: center; }
            .footer-section .logo { margin: 0 auto; }
            .footer-section-menu { justify-content: center; flex-wrap: wrap; }
            .product-gallery-section { padding: 40px 16px; }
            .gallery-grid { display: grid; grid-template-columns: repeat(2, 1fr); grid-template-rows: 280px 320px 200px 280px; gap: 12px; }
            .gallery-item.item-1 { grid-column: 1 / 3; grid-row: 1 / 2; height: 280px; }
            .gallery-item.item-2 { grid-column: 1 / 2; grid-row: 2 / 3; height: 320px; }
            .gallery-item.item-3 { grid-column: 2 / 3; grid-row: 2 / 3; height: 200px; align-self: start; }
            .gallery-item.item-4 { grid-column: 1 / 2; grid-row: 3 / 4; height: 200px; }
            .gallery-item.item-5 { grid-column: 2 / 3; grid-row: 3 / 4; height: 320px; align-self: end; }
            .gallery-item.item-6 { grid-column: 1 / 3; grid-row: 4 / 5; height: 280px; }
        }
    </style>
</head>

<body>
    <!-- Header -->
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
            <a href="produk.php">Produk</a>
            <a href="cerita.php" class="ber-ber">Cerita Kami</a>
            <a href="kontak.php">Kontak Kami</a>
        </nav>

        <div class="header-right">
            <?php if (isUserLoggedIn()): ?>
                
                <!-- Jika User Login -->
                <?php if (!empty($nama_user)): ?>
                    <span>Halo, <?= htmlspecialchars($nama_user) ?>!</span>
                <?php else: ?>
                    <span>Halo, Kak!</span>
                <?php endif; ?>

                <button class="btn-logout"><a href="logout.php">Logout</a></button>

            <?php else: ?>
                
                <!-- Jika Tamu (Belum Login) -->
                <button class="btn-login"><a href="login.php">Login</a></button>
                <button class="btn-register"><a href="register.php">Daftar</a></button>

            <?php endif; ?>

            <!-- Cart -->
            <div class="cart">
                <a href="keranjang.php">
                    <img src="aset/shopping-cart.png" alt="Keranjang">
                </a>
                <span class="cart-badge show">3</span>
            </div>
        </div>
    </header>

    <div class="nav-overlay"></div>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <img src="aset/cerita-hero.png" alt="">
    </section>

    <!-- Main Content -->
    <section id="cerita" class="main-content">
        <div class="content-wrapper">
            <div class="content-image">
                <img src="aset/proses-cerita.jpg" alt="Proses Pembuatan">
            </div>
            <div class="content-text">
                <div>
                    <h2 class="h2r">Etnapraya, Tas Kulit Indonesia Yang Memadukan Keanggunan Dan Budaya</h2>
                    <p>Etnapraya adalah merek tas kulit premium yang menggabungkan keahlian tradisional Indonesia dengan desain kontemporer. Setiap tas dibuat dengan cermat dari kulit berkualitas tinggi, mencerminkan kekayaan 
                       warisan budaya Indonesia sambil memenuhi standar fashion modern.</p>
                    <p>Kami percaya bahwa setiap produk harus menceritakan sebuah kisah - kisah tentang keanggunan, kualitas, dan kebanggaan akan warisan 
                        Indonesia. Dengan perhatian terhadap detail dan komitmen terhadap keunggulan, Etnapraya menciptakan aksesori yang tidak hanya indah, tetapi juga tahan lama dan fungsional.</p>
                </div>
                <a href="kontak.php" class="cta-button">Hubungi Kami</a>
            </div>
        </div>
    </section>

    <!-- Vision Mission -->
    <section class="vision-mission">
        <div class="vm-container">
            <div class="vm-box">
                <div class="vm-icon"><img src="aset/compass.svg" alt=""></div>
                <h3>Visi Kita</h3>
                <p>Untuk menjadi merek tas kulit terkemuka di Indonesia yang dikenal karena kualitas, desain yang elegan, dan komitmen terhadap pelestarian warisan budaya Indonesia. Kami bercita-cita membawa keindahan dan keahlian Indonesia ke panggung dunia, sambil tetap
                   mempertahankan nilai-nilai tradisional yang menjadi fondasi kami.</p>
            </div>
            <div class="vm-box">
                <div class="vm-icon"><img src="aset/gear.svg" alt=""></div>
                <h3>Misi Kita</h3>
                <p>Untuk menghasilkan tas kulit berkualitas tinggi yang memadukan tradisi dengan inovasi, memberikan kepuasan pelanggan melalui produk yang tahan lama dan bergaya, serta mendukung pengrajin lokal dan melestarikan teknik kerajinan tradisional Indonesia. Setiap produk kami dibuat dengan cinta 
                   dan dedikasi untuk mencerminkan kebanggaan akan warisan budaya kita.</p>
            </div>
        </div>
    </section>

    <!-- Products Gallery -->
    <section class="product-gallery-section">
        <div class="gallery-container">
            <div class="gallery-grid">
                <div class="gallery-item item-1"><div class="image-wrapper"><img src="aset/horizontal-1.png" alt="Product 1"></div></div>
                <div class="gallery-item item-2"><div class="image-wrapper"><img src="aset/vertikal-1.jpg" alt="Product 2"></div></div>
                <div class="gallery-item item-3"><div class="image-wrapper"><img src="aset/kotak-1.png" alt="Product 3"></div></div>
                <div class="gallery-item item-4"><div class="image-wrapper"><img src="aset/kotak-2.png" alt="Product 4"></div></div>
                <div class="gallery-item item-5"><div class="image-wrapper"><img src="aset/kotak-3.png" alt="Product 5"></div></div>
                <div class="gallery-item item-6"><div class="image-wrapper"><img src="aset/vertikal-2.jpg   " alt="Product 6"></div></div>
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
                <p class="footer-address">Jl. Darmo Permai Timur VII No.32,<br>Sonokwijenan, Sukomanunggal,<br>Surabaya, Jawa Timur</p>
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
                <a href="https://wa.me/6282338191372" class="social-icon" target="_blank"><img src="https://simpleicons.org/icons/whatsapp.svg" alt="WA"></a>
                <a href="https://instagram.com/etnapraya" class="social-icon" target="_blank"><img src="https://simpleicons.org/icons/instagram.svg" alt="IG"></a>
                <a href="mailto:etnapraya@gmail.com" class="social-icon" target="_blank"><img src="https://simpleicons.org/icons/gmail.svg" alt="Email"></a>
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

            if (hamburger) hamburger.addEventListener('click', toggleMenu);
            if (navOverlay) navOverlay.addEventListener('click', closeMenu);
            document.querySelectorAll('nav a').forEach(link => link.addEventListener('click', closeMenu));

            // Cart Badge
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

            // Move Buttons Responsive
            function moveButtons() {
                if (window.innerWidth <= 768) {
                    if (!nav.querySelector('.mobile-auth')) {
                        const wrapper = document.createElement('div');
                        wrapper.className = 'mobile-auth';
                        if(loginBtn) wrapper.appendChild(loginBtn);
                        if(registerBtn) wrapper.appendChild(registerBtn);
                        nav.appendChild(wrapper);
                    }
                } else {
                    const wrapper = document.querySelector('.mobile-auth');
                    if (wrapper) wrapper.remove();
                    if (headerRight && loginBtn && !headerRight.contains(loginBtn)) headerRight.prepend(loginBtn);
                    if (headerRight && registerBtn && !headerRight.contains(registerBtn)) headerRight.insertBefore(registerBtn, headerRight.firstChild.nextSibling);
                }
            }
            moveButtons();
            window.addEventListener('resize', moveButtons);
        });
    </script>
</body>
</html>
<?php ob_end_flush(); ?>