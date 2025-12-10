<?php
// ==========================================
// BAGIAN 1: LOGIKA PENYIMPANAN PESAN
// ==========================================
require_once __DIR__ . '/core/init.php';

// 1. Siapkan variabel kosong dulu (untuk Tamu)
$nama_user = "";

// 2. Cek pelan-pelan: "Apakah kamu sudah login?"
if (isUserLoggedIn()) {
    // "Oh sudah, oke saya ambil namanya"
    $nama_user = getUserName();
}

// Variabel pesan notifikasi
$success_msg = "";
$error_msg = "";

// LOGIKA FORM SUBMIT
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 1. Ambil data dari form & bersihkan
    $nama_pengirim = htmlspecialchars(trim($_POST['nama']));
    $email_pengirim = htmlspecialchars(trim($_POST['email']));
    $isi_pesan = htmlspecialchars(trim($_POST['pesan']));

    // 2. Validasi sederhana
    if (!empty($nama_pengirim) && !empty($email_pengirim) && !empty($isi_pesan)) {
        try {
            // 3. Query Insert ke Tabel 'pesan_kontak'
            $stmt = $koneksi->prepare("INSERT INTO pesan_kontak (nama, email, pesan) VALUES (?, ?, ?)");
            $stmt->execute([$nama_pengirim, $email_pengirim, $isi_pesan]);
            
            $success_msg = "Terima kasih! Pesan Anda telah berhasil dikirim.";
            
            // Kosongkan form setelah sukses (optional, tapi bagus untuk UX)
            // Kita biarkan variabel POST terisi agar value tidak hilang jika error, 
            // tapi karena sukses kita bisa redirect atau biarkan saja.
        } catch (PDOException $e) {
            $error_msg = "Maaf, terjadi kesalahan sistem: " . $e->getMessage();
        }
    } else {
        $error_msg = "Harap lengkapi semua kolom (Nama, Email, dan Pesan).";
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hubungi Kami - Etnapraya</title>
    <link rel="icon" href="logo-300-x-300.png" type="image/png">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'arial', serif; color: #333; }

        /* ==================== HEADER ==================== */
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 60px;
            background: #f8f8f8;
            border-bottom: 1px solid #e0e0e0;
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 1000;
            height: 70px;
        }

        .header-left { display: flex; align-items: center; gap: 20px; order: 1; }

        /* HAMBURGER */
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
            width: 26px; height: 2.5px;
            background-color: #333;
            border-radius: 3px;
            transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            transform-origin: center;
        }
        .hamburger.active span:nth-child(1) { transform: rotate(45deg) translateY(8px) translateX(3px); width: 25px; }
        .hamburger.active span:nth-child(2) { opacity: 0; }
        .hamburger.active span:nth-child(3) { transform: rotate(-45deg) translateY(-8px) translateX(3px); width: 25px; }
        .hamburger:hover span { background-color: #b8927d; }

        .logo>a>img { height: 45px; margin-top: 5px; }
        .logo>a { cursor: pointer; display: block; }

        /* NAVIGATION */
        nav { display: flex; gap: 35px; align-items: center; order: 2; }
        nav a {
            text-decoration: none; color: #333; font-size: 16.5px;
            transition: color 0.3s; position: relative;
        }
        nav a:hover { color: #b8927d; }
        nav a::after {
            content: ''; position: absolute; bottom: -5px; left: 0;
            width: 100%; height: 2px; background: #b8927d;
            transform: scaleX(0); transition: transform 0.2s linear;
        }
        nav a:hover::after { transform: scaleX(0.5); }
        .ber-ber { color: #b8927d; }

        /* HEADER RIGHT */
        .header-right { display: flex; align-items: center; gap: 12px; order: 3; }
        .header-right button { padding: 0; cursor: pointer; font-family: Arial, sans-serif; }

        /* Buttons */
        .btn-login, .btn-logout {
            padding: 8px 20px; background: transparent;
            border: 1.5px solid #b8927d; border-radius: 7.5px;
            transition: all 0.3s ease; height: 1.9rem; min-width: 4rem;
        }
        .btn-login a, .btn-logout a { text-decoration: none; color: #333; font-size: 14px; font-weight: 600; display: block; }
        .btn-login:hover { background: rgba(184, 146, 125, 0.08); transform: translateY(-2px); }
        
        .btn-register {
            padding: 8px 20px; background: #b8927d;
            border: 1.5px solid #b8927d; border-radius: 7.5px;
            transition: all 0.3s ease; height: 1.9rem; width: 4rem;
        }
        .btn-register a { text-decoration: none; color: #333; font-size: 14px; font-weight: 600; display: block; }
        .btn-register:hover { background: #a07a69; border-color: #a07a69; transform: translateY(-2px); }

        .btn-logout { background: #b8927d; }
        .btn-logout a { color: white; }
        .btn-logout:hover { background: #a07a69; border-color: #a07a69; }

        /* CART */
        .cart { position: relative; display: flex; align-items: center; justify-content: center; cursor: pointer; padding: 4px; }
        .cart a { display: flex; align-items: center; justify-content: center; }
        .cart img { width: 24px; height: 24px; }
        .cart:hover img { filter: brightness(0) saturate(100%) invert(71%) sepia(12%) saturate(1200%) hue-rotate(338deg) brightness(100%) contrast(90%); transform: scale(1.1); }
        .cart-badge {
            position: absolute; top: -4px; right: -6px;
            background-color: #d65745; color: #fff;
            font-size: 10px; font-weight: 600; min-width: 16px; height: 16px;
            border-radius: 50%; display: none; align-items: center; justify-content: center;
            padding: 0 4px; border: 2px solid #f8f8f8; pointer-events: none; z-index: 1;
        }
        .cart-badge.show { display: flex; }

        /* Overlay & Responsive */
        .nav-overlay { display: none; position: fixed; top: 70px; left: 0; width: 100%; height: calc(100vh - 70px); background: rgba(0, 0, 0, 0.4); z-index: 998; opacity: 0; transition: opacity 0.3s ease; }
        .nav-overlay.active { display: block; opacity: 1; }

        @media (max-width: 768px) {
            header { padding: 12px 30px; }
            .hamburger { display: flex; }
            nav {
                order: 4; position: fixed; top: 70px; left: -100%;
                width: 260px; height: calc(100vh - 70px); background: #f8f8f8;
                flex-direction: column; gap: 0; padding: 20px;
                transition: left 0.3s ease; border-right: 1px solid #e0e0e0;
                align-items: flex-start; z-index: 999;
            }
            nav.active { left: 0; }
            nav a { padding: 15px 10px; border-bottom: 1px solid #e0e0e0; width: 100%; }
            nav a::after { display: none; }
            .header-right { order: 3; gap: 10px; }
            
            .mobile-auth { display: flex; flex-direction: column; width: 100%; gap: 12px; border-top: 1px solid #e0e0e0; padding-top: 18px; }
            .mobile-auth .btn-login, .mobile-auth .btn-register { width: 100%; height: 2.3rem; display: flex; align-items: center; justify-content: center; padding: 0; }
            .mobile-auth .btn-login a, .mobile-auth .btn-register a { text-align: center; width: 100%; }
        }
        
        /* CONTACT SECTION STYLES */
        .contact-section { padding: 4rem 0; background: #fff; margin-top: 5rem; }
        .contact-title { text-align: center; font-size: 2.8rem; margin-bottom: 3rem; font-weight: bold; letter-spacing: 2px; padding: 0 8%; }
        .contact-title span { color: #c99a6e; }
        .wrapper { background-color: #F6ECEA; padding: 3rem 8%; }
        .contact-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; max-width: 1400px; margin: 0 auto; }
        
        /* Left Column */
        .contact-left { display: flex; flex-direction: column; gap: 1.5rem; }
        .map-container { width: 100%; height: 500px; border-radius: 15px; overflow: hidden; box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1); }
        .contact-buttons { display: flex; flex-direction: column; gap: 1rem; }
        .contact-btn { display: flex; align-items: center; gap: 1.2rem; padding: 1.2rem 1.5rem; border-radius: 12px; text-decoration: none; transition: all 0.3s; background: #d4b5a0; color: #2c2c2c; }
        .contact-btn:hover { transform: translateX(5px); box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15); }
        .btn-icon { width: 45px; height: 45px; background: #CB9388; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; flex-shrink: 0; }
        .btn-text-wrapper { display: flex; flex-direction: column; gap: 0.1rem; }
        .btn-text-label { font-weight: bold; font-size: 1rem; color: #2c2c2c; }
        .btn-text-value { font-weight: normal; font-size: 0.95rem; color: #4a4a4a; }

        /* Right Column - Form */
        .contact-right { background: #f5e6e0; border-radius: 20px; padding: 3rem; box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08); }
        .form-container { display: flex; flex-direction: column; gap: 2rem; }
        .form-header { border-bottom: 2px solid #b1b1b1; padding-bottom: 1.5rem; }
        .form-label-small { font-size: 0.85rem; font-weight: bold; color: #875E56; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.5rem; }
        .form-title { font-size: 2.4rem; margin-bottom: 0.8rem; color: #2c2c2c; font-weight: bold; line-height: 1.3; }
        .form-subtitle { color: #666; font-size: 0.95rem; line-height: 1.6; }
        
        .contact-form { display: flex; flex-direction: column; gap: 1.5rem; }
        .form-group { display: flex; flex-direction: column; gap: 0.5rem; }
        .form-group label { font-size: 0.95rem; color: #2c2c2c; font-weight: 600; }
        .form-group input, .form-group textarea { padding: 0.9rem 1.2rem; border: none; border-radius: 10px; background: #e8d5cc; font-family: 'Arial', sans-serif; font-size: 0.95rem; color: #2c2c2c; transition: all 0.3s; }
        .form-group input:focus, .form-group textarea:focus { outline: none; background: #dcc4b8; box-shadow: 0 0 0 3px rgba(201, 154, 110, 0.2); }
        .form-group textarea { resize: vertical; min-height: 120px; }
        
        .submit-btn { background: #c99a6e; color: white; padding: 0.9rem 2.5rem; border: none; border-radius: 10px; cursor: pointer; font-size: 1.05rem; transition: all 0.3s; align-self: center; width: 220px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; }
        .submit-btn:hover { background: #b58758; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(201, 154, 110, 0.4); }

        /* ALERT BOX STYLES */
        .alert { padding: 15px; margin-bottom: 20px; border-radius: 8px; font-size: 0.95rem; }
        .alert-success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-danger { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }

        /* FOOTER */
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
            .contact-grid { grid-template-columns: 1fr; }
            .map-container { height: 350px; }
        }
        @media (max-width: 768px) {
            .contact-title { font-size: 2rem; }
            .contact-grid { gap: 2rem; }
            .contact-right { padding: 2rem; }
            .map-container { height: 300px; }
            .footer-content { grid-template-columns: 1fr; text-align: center; }
            .footer-section .logo { margin: 0 auto; }
            .footer-section-menu { justify-content: center; flex-wrap: wrap; }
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
            <a href="produk.php">Produk</a>
            <a href="cerita.php">Cerita Kami</a>
            <a href="kontak.php" class="ber-ber">Kontak Kami</a>
        </nav>

        <div class="header-right">
            <?php if (isset($_SESSION['is_logged_in']) && $_SESSION['is_logged_in'] === true): ?>
                <?php if (!empty($nama_user)): ?>
                    <span>Halo, <?= htmlspecialchars($nama_user) ?>!</span>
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
                <span class="cart-badge show">3</span>
            </div>
        </div>
    </header>

    <div class="nav-overlay"></div>

    <section class="contact-section">
        <h2 class="contact-title">HUBUNGI <span>KAMI</span></h2>

        <div class="wrapper">
            <div class="contact-grid">
                <div class="contact-left">
                    <div class="map-container">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.640794642952!2d112.69461547504716!3d-7.281648392725599!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7fd86edbd2051%3A0xbccae291d7949896!2sEtnapraya!5e0!3m2!1sen!2sid!4v1759674301801!5m2!1sen!2sid"
                            width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>

                    <div class="contact-buttons">
                        <a href="https://wa.me/6282338191372" class="contact-btn whatsapp" target="_blank">
                            <div class="btn-icon"><img src="aset/brand-whatsapp.svg" alt=""></div>
                            <div class="btn-text-wrapper">
                                <span class="btn-text-label">WhatsApp</span>
                                <span class="btn-text-value">082338191372</span>
                            </div>
                        </a>
                        <a href="mailto:etnapraya@gmail.com" class="contact-btn email" target="_blank">
                            <div class="btn-icon"><img src="aset/mail.svg" alt=""></div>
                            <div class="btn-text-wrapper">
                                <span class="btn-text-label">Email</span>
                                <span class="btn-text-value">Etnapraya@Gmail.Com</span>
                            </div>
                        </a>
                        <a href="https://instagram.com/etnapraya" class="contact-btn instagram" target="_blank">
                            <div class="btn-icon"><img src="aset/instagram (1).svg" alt=""></div>
                            <div class="btn-text-wrapper">
                                <span class="btn-text-label">Instagram</span>
                                <span class="btn-text-value">@Etnapraya</span>
                            </div>
                        </a>
                    </div>
                </div>

                <div class="contact-right">
                    <div class="form-container">
                        <div class="form-header">
                            <div class="form-label-small">Jangkau Kami</div>
                            <h3 class="form-title">Satu Pesan, Ribuan Kesempatan</h3>
                            <p class="form-subtitle">Anda Punya Keluhan Atau Saran? Anda Bisa Kirim Pesan Ke Kami Dan Kami Akan Meresponnya Dalam 24 Jam.</p>
                        </div>

                        <?php if (!empty($success_msg)): ?>
                            <div class="alert alert-success"><?= $success_msg; ?></div>
                        <?php endif; ?>

                        <?php if (!empty($error_msg)): ?>
                            <div class="alert alert-danger"><?= $error_msg; ?></div>
                        <?php endif; ?>

                        <form class="contact-form" action="" method="POST">
                            <div class="form-group">
                                <label for="nama">Nama</label>
                                <input type="text" id="nama" name="nama" placeholder="Nama" required value="<?= isUserLoggedIn() ? htmlspecialchars(getUserName()) : ''; ?>">
                            </div>

                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" id="email" name="email" placeholder="Email" required>
                            </div>

                            <div class="form-group">
                                <label for="pesan">Pesan</label>
                                <textarea id="pesan" name="pesan" rows="5" placeholder="Pesan" required></textarea>
                            </div>

                            <button type="submit" class="submit-btn">Kirim</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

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
                <a href="https://wa.me/6282338191372" class="social-icon" aria-label="WhatsApp" target="_blank"><img src="https://simpleicons.org/icons/whatsapp.svg" alt="WhatsApp"></a>
                <a href="https://instagram.com/etnapraya" class="social-icon" aria-label="Instagram" target="_blank"><img src="https://simpleicons.org/icons/instagram.svg" alt="Instagram"></a>
                <a href="mailto:etnapraya@gmail.com" class="social-icon" aria-label="email" target="_blank"><img src="https://simpleicons.org/icons/gmail.svg" alt="email"></a>
            </div>
            <p>© 2025 Etnapraya - Official Website</p>
        </div>
    </footer>

    <script>
        // ===================== HAMBURGER MENU & CART BADGE =====================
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

            document.querySelectorAll('nav a').forEach(link => {
                link.addEventListener('click', closeMenu);
            });

            // ===== CART BADGE MANAGEMENT =====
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

            function initCartBadge() {
                const cartCount = parseInt(localStorage.getItem('cartItemCount')) || 0;
                updateCartBadge(cartCount);
            }
            initCartBadge();

            // ===== RESPONSIF UNTUK NAV KANAN (LOGIN & REGISTER DALAM HAMBURGER) =====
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
                    if (headerRight && registerBtn && !headerRight.contains(registerBtn))
                        headerRight.insertBefore(registerBtn, headerRight.firstChild.nextSibling);
                }
            }

            moveButtons();
            window.addEventListener('resize', moveButtons);
        });
    </script>

</body>
</html>
<?php
// Hapus ob_end_flush() di sini jika tidak perlu buffer.
?>