<?php
// 1. Panggil init.php (untuk memulai session)
require_once __DIR__ . '/core/init.php';

// Inisialisasi variabel nama (Default kosong)
$nama_user = "";

// Cek User Login
if (isUserLoggedIn()) {
    $nama_user = getUserName();
}

// 2. Siapkan data keranjang untuk JavaScript
$data_keranjang_php = []; // Siapkan array kosong

if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    // Loop semua item di session
    foreach ($_SESSION['cart'] as $cart_item_id => $item) {

        // (Kita bisa tambahkan query di sini untuk ambil harga/gambar terbaru,
        // tapi untuk sekarang, kita ambil data yg sudah disimpan di session)

        // Terjemahkan nama agar sesuai dengan JS
        $data_keranjang_php[] = [
            'id' => $cart_item_id, // product id warna id
            'name' => $item['nama'],
            'subtitle' => $item['subtitle'],
            'color' => $item['nama_warna'],
            'price' => (int) $item['harga'], // Pastikan ini angka
            'quantity' => (int) $item['quantity'], // Pastikan ini angka
            'image' => $item['gambar']
        ];
    }
}

// 3. Konversi ke JSON untuk disuntikkan
$data_keranjang_json = json_encode($data_keranjang_php);

?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Keranjang Belanja</title>
    <style>
        :root {
            --accent: #b8927d;
            --accent-dark: #a07a69;
            --card-bg: #f8f8f8;
            --text: #222;
            --muted: #666;
            --radius: 12px;
            --mobile-summary-height: 90px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Segoe UI", Roboto, Arial;
            background: #f5f5f5;
            color: var(--text);
            margin: 0;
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

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 28px 20px calc(var(--mobile-summary-height) + 30px);
        }

        h1.page-title {
            font-size: 28px;
            margin: 0 0 9px;
            font-weight: 700;
        }

        a.back-belanja {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 1px;
            background: transparent;
            color: var(--text);
            border: 2px solid var(--accent);
            border-radius: var(--radius);
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.3);
            transition: transform 0.5s ease, box-shadow 0.5s ease;
            padding: 8px 10px 8.9px 5px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            margin-bottom: 25px;
        }

        .back-belanja svg {
            fill: currentColor;
        }

        .back-belanja span {
            line-height: 1;
        }

        .back-belanja:hover {
            background: var(--accent);
            color: #fff;
            transform: translateY(-3px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.5);
        }

        /* Layout */
        .cart-layout {
            display: flex;
            gap: 24px;
            align-items: flex-start;
        }

        .cart-items-col {
            flex: 1;
        }

        .summary-col {
            width: 320px;
        }

        /* Select all bar */
        .select-all-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
            background: var(--card-bg);
            padding: 12px 16px;
            border-radius: var(--radius);
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.05);
        }

        .select-actions {
            display: flex;
            gap: 10px;
        }

        .btn-small {
            padding: 6px 10px;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
        }

        .btn-edit {
            background: var(--accent);
            color: white;
        }

        .btn-edit:hover {
            background: var(--accent-dark);
        }

        .btn-delete {
            background: #c94b4b;
            color: white;
            display: none;
        }

        .btn-delete:hover {
            background: #a83636;
        }

        /* Cart items */
        .cart-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .cart-item {
            display: grid;
            grid-template-columns: 40px 90px 1fr 130px;
            align-items: center;
            gap: 14px;
            padding: 14px;
            background: var(--card-bg);
            border-radius: var(--radius);
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.05);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .cart-item:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.07);
        }

        .item-thumb {
            width: 80px;
            height: 80px;
            border-radius: 10px;
            object-fit: cover;
            display: block;
        }

        .item-info {
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 5px;
        }

        .title {
            font-size: 18px;
            font-weight: 700;
            color: var(--text);
        }

        .meta {
            color: var(--muted);
            font-size: 14px;
        }

        .item-price {
            color: var(--accent-dark);
            font-size: 18px;
            font-weight: 700;
            margin-top: 4px;
        }

        .qty-control {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 6px;
        }

        .qty-box {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 110px;
            height: 36px;
            border: 2px solid var(--accent);
            border-radius: 20px;
            background: #fff;
        }

        .qty-box button {
            border: none;
            background: transparent;
            font-size: 18px;
            cursor: pointer;
            width: 30px;
            height: 30px;
            transition: filter 0.3s ease;
        }

        .qty-box button:hover {
            filter: brightness(0.9);
        }

        .qty-num {
            min-width: 28px;
            text-align: center;
            font-weight: 600;
        }

        /* Desktop summary */
        .summary-col {
            position: sticky;
            top: 20px;
        }

        .summary-card {
            background: var(--card-bg);
            border-radius: var(--radius);
            padding: 18px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
        }

        .summary-card h3 {
            border-bottom: 2px solid #e0e0e0;
            padding-bottom: 12px;
            margin-bottom: 15px;
        }

        .summary-card h3 {
            margin-top: 0;
            font-size: 18px;
        }

        .summary-line {
            display: flex;
            justify-content: space-between;
            margin: 6px 0;
            color: var(--muted);
        }

        .btn-primary {
            background: var(--accent);
            border: none;
            color: white;
            padding: 10px 16px;
            border-radius: 10px;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.3s ease;
            width: 100%;
            max-width: 20rem;
        }

        .btn-primary {
            margin-top: 20px;
        }

        .summary-line .btn-primary::after {
            content: '';
            display: block;
            height: 2px;
            background: #e0e0e0;
            margin-bottom: 20px;
        }

        .btn-primary:hover {
            background: var(--accent-dark);
        }

        /* Mobile summary (hidden by default) */
        .mobile-summary {
            display: none;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .cart-layout {
                flex-direction: column;
                align-items: center;
            }

            .cart-items-col {
                width: 95%;
                margin: 0 auto;
            }

            .summary-col {
                display: none;
            }

            .mobile-summary {
                display: flex;
                position: fixed;
                left: 0;
                right: 0;
                bottom: 0;
                height: var(--mobile-summary-height);
                background: #fff;
                border-top: 1px solid rgba(0, 0, 0, 0.1);
                box-shadow: 0 -4px 12px rgba(0, 0, 0, 0.05);
                padding: 14px 16px;
                align-items: center;
                justify-content: space-between;
                z-index: 50;
            }

            .mobile-summary label {
                font-weight: 600;
                display: flex;
                align-items: center;
                gap: 6px;
            }

            .mobile-summary input[type="checkbox"] {
                width: 18px;
                height: 18px;
            }

            .mobile-summary strong {
                font-size: 16px;
                color: var(--text);
                margin-left: 8.5rem;
            }
        }

        /* Fade animasi */
        .fade-out {
            animation: fadeOut 0.35s ease forwards;
        }

        @keyframes fadeOut {
            to {
                opacity: 0;
                transform: translateY(-10px);
                height: 0;
                margin: 0;
                padding: 0;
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
        <a href="produk.php" class="ber-ber">Produk</a> <a href="cerita.php">Cerita Kami</a>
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

<br>
<br>
<br>
<br>

<div class="nav-overlay"></div>
    <main class="container">
        <h1 class="page-title">Keranjang Belanja</h1>

        <a href="produk.php" class="back-belanja">
            <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24" fill="currentColor">
                <path d="M15.41 7.41 14 6l-6 6 6 6 1.41-1.41L10.83 12z" />
            </svg>
            <span>Lanjut Belanja</span>
        </a>

        <div class="cart-layout">
            <section class="cart-items-col">
                <div class="select-all-bar">
                    <label>
                        <input type="checkbox" id="select-all" />
                        <span>Pilih Semua (<span id="items-count">0</span>)</span>
                    </label>
                    <div class="select-actions">
                        <button id="edit-toggle" class="btn-small btn-edit">Edit</button>
                        <button id="delete-selected" class="btn-small btn-delete">Hapus</button>
                    </div>
                </div>

                <div id="cart-list" class="cart-list"></div>
                <div id="cart-empty" style="text-align:center; color:var(--muted); display:none;">
                    <p>Belum ada produk di keranjang</p>
                    <br>
                    <a href="produk.php" class="btn-primary" style="width:auto;">Belanja Sekarang</a>
                </div>
            </section>

            <aside class="summary-col">
                <div class="summary-card">
                    <h3>Ringkasan Belanja</h3>
                    <div class="summary-line"><span>Subtotal</span><span id="subtotal">Rp 0</span></div>
                    <div class="summary-line"><span>Ongkir</span><span id="shipping">Rp 0</span></div>
                    <div class="summary-line" style="font-weight:700;"><span>Total</span><span id="grandtotal">Rp
                            0</span></div>
                    <button class="btn-primary" id="checkout-btn">Beli Sekarang</button>
                </div>
            </aside>
        </div>
    </main>

    <div class="mobile-summary">
        <label><input type="checkbox" id="mobile-select-all" /> Semua</label>
        <strong id="mobile-total">Rp 0</strong>
        <button class="btn-primary" id="mobile-checkout">Checkout</button>
    </div>

    <script>
        // function untuk toggle hamburger menu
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
        // Suntik data asli dari PHP
        const CART_DATA = <?php echo $data_keranjang_json; ?>;

        // semua item default checked
        let cart = CART_DATA.map(i => ({ ...i, checked: true }));
        let editMode = false;

        const cartList = document.getElementById("cart-list");
        const selectAll = document.getElementById("select-all");
        const mobileSelectAll = document.getElementById("mobile-select-all");
        const subtotalEl = document.getElementById("subtotal");
        const shippingEl = document.getElementById("shipping");
        const grandtotalEl = document.getElementById("grandtotal");
        const mobileTotalEl = document.getElementById("mobile-total");
        const deleteSelectedBtn = document.getElementById("delete-selected");
        const editToggle = document.getElementById("edit-toggle");
        const checkoutBtn = document.getElementById("checkout-btn");
        const mobileCheckoutBtn = document.getElementById("mobile-checkout");

        function formatRupiah(num) {
            return "Rp " + num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }

        function renderCart() {
            cartList.innerHTML = "";
            if (cart.length === 0) {
                document.getElementById("cart-empty").style.display = "block";
                return;
            } else document.getElementById("cart-empty").style.display = "none";

            cart.forEach(item => {
                const div = document.createElement("div");
                div.className = "cart-item";
                div.dataset.id = item.id;
                div.innerHTML = `
          <input type="checkbox" class="item-check" ${item.checked ? "checked" : ""}>
          <img src="aset/uploads/${item.image}" alt="${item.name}" class="item-thumb">
          <div class="item-info">
            <div class="title">${item.name}</div>
            <div class="meta">${item.color}</div>
            <div class="item-price">${formatRupiah(item.price * item.quantity)}</div>
          </div>
          <div class="qty-control">
            <div class="qty-box">
              <button class="minus">-</button>
              <div class="qty-num">${item.quantity}</div>
              <button class="plus">+</button>
            </div>
          </div>`;
                cartList.appendChild(div);
            });
            document.getElementById("items-count").textContent = cart.length;
            updateTotal();
        }

        function updateTotal() {
            const subtotal = cart.filter(i => i.checked).reduce((a, c) => a + c.price * c.quantity, 0);
            // Flat Rate Rp 20.000 (jika ada barang), atau 0 (jika keranjang kosong)
            const shipping = subtotal > 0 ? 20000 : 0;
            const total = subtotal + shipping;
            subtotalEl.textContent = formatRupiah(subtotal);
            shippingEl.textContent = formatRupiah(shipping);
            grandtotalEl.textContent = formatRupiah(total);
            mobileTotalEl.textContent = formatRupiah(total);
        }

        function changeQty(id, delta) {
            const item = cart.find(i => i.id == id);
            if (!item) return;
            item.quantity = Math.max(1, item.quantity + delta);
            renderCart();
        }

        cartList.addEventListener("click", e => {
            const itemEl = e.target.closest(".cart-item");
            if (!itemEl) return;
            const id = itemEl.dataset.id;
            if (e.target.classList.contains("plus")) changeQty(id, 1);
            if (e.target.classList.contains("minus")) changeQty(id, -1);
        });

        cartList.addEventListener("change", e => {
            if (e.target.classList.contains("item-check")) {
                const id = e.target.closest(".cart-item").dataset.id;
                const item = cart.find(i => i.id == id);
                if (item) item.checked = e.target.checked;
                updateTotal();
            }
        });

        selectAll.addEventListener("change", e => {
            cart.forEach(i => (i.checked = e.target.checked));
            mobileSelectAll.checked = e.target.checked;
            renderCart();
        });
        mobileSelectAll.addEventListener("change", e => {
            cart.forEach(i => (i.checked = e.target.checked));
            selectAll.checked = e.target.checked;
            renderCart();
        });

        editToggle.onclick = () => {
            editMode = !editMode;
            editToggle.textContent = editMode ? "Selesai" : "Edit";
            deleteSelectedBtn.style.display = editMode ? "inline-block" : "none";
        };

        deleteSelectedBtn.onclick = () => {
            const selected = cart.filter(i => i.checked);
            if (selected.length === 0) {
                alert("Tidak ada produk yang dipilih.");
                return;
            }
            if (confirm("Apakah kamu yakin ingin menghapus produk yang dipilih dari keranjang?")) {
                cart = cart.filter(i => !i.checked);
                renderCart();
            }
        };

        checkoutBtn.onclick = mobileCheckoutBtn.onclick = () => {
            const selected = cart.filter(i => i.checked);
            if (selected.length === 0) return alert("Pilih produk terlebih dahulu.");
            window.location.href = 'checkout.php';
        };

        renderCart();
    </script>
</body>

</html>