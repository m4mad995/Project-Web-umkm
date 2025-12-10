<?php
require_once __DIR__ . '/core/init.php';

// ==============================================
// TAMBAHKAN "SATPAM TERBALIK" INI
// ==============================================
if (isUserLoggedIn()) {
    // Jika user SUDAH login, "tendang" dia ke home.
    header('Location: home.php');
    exit;
}
// ==============================================

// DEBUG CEK
if (!isset($koneksi)) {
  die("⚠️ variabel \\$koneksi tidak tersedia di login.php");
}

if (!($koneksi instanceof PDO)) {
    die("⚠️ Variabel \\$koneksi bukan objek PDO");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($email === '' || $password === '') {
        $error = "Email dan password harus diisi.";
    } else {
        // Gunakan PDO
        $stmt = $koneksi->prepare("SELECT id, nama, email, password, role FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            // 1. Panggil fungsi login inti Anda
            loginUser($user['id'], $user['nama']); // fungsi di session.php
            
            // 2. [PENTING] Simpan ROLE ke dalam SESSION
            $_SESSION['role'] = $user['role'];

            // 3. [PENTING] Cek ROLE dan arahkan (redirect)
            if ($user['role'] === 'admin') {
                // Jika dia admin, lempar ke dashboard
                header('Location: admin/dashboard.php');
                exit; // Pastikan exit ada di sini
            } else {
                // Jika user biasa, lempar ke home
                header('Location: home.php');
                exit; // Pastikan exit ada di sini juga
            }

        } else {
            $error = "Email atau password salah.";
        }
    }
}
?>



<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login | EtnaPraya</title>
  <link rel="icon" href="logo-300-x-300.png" type="image/png" class="logo-web">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap');

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      background: linear-gradient(to bottom right, #fff, #f9f6f1);
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      padding: 90px 20px 20px;
    }

    .logo-web {
      border-radius: 50%;
      background: #f8f8f8;
      padding: 5px;
    }

    /* === CSS BARU UNTUK PESAN ERROR === */
    .msg-error {
      color: #D8000C;
      background-color: #FFD2D2;
      border: 1px solid #D8000C;
      padding: 10px 15px;
      margin-bottom: 20px;
      border-radius: 8px;
      font-size: 14px;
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

    /* ==================== LOGIN CONTAINER ==================== */
    .container {
      background: #fff url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100"><rect fill="%23ffffff" width="100" height="100"/><path d="M0 0 L50 50 L0 100 L50 100 L100 50 L50 0 Z" fill="%23b8927d" opacity="0.06"/><path d="M50 0 L100 50 L100 100 L50 100 Z" fill="%23a07a69" opacity="0.04"/></svg>');
      background-size: auto, 100px 100px;
      background-position: center, center;
      width: 100%;
      max-width: 900px;
      display: flex;
      border-radius: 20px;
      box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
      overflow: hidden;
    }

    /* Left Side - Image Section */
    .image-section {
      flex: 0 0 45%;
      background: linear-gradient(135deg, rgba(199, 167, 122, 0.85), rgba(185, 151, 104, 0.9)),
        url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="120" height="120"><rect fill="%23c7a77a" width="120" height="120"/><circle cx="60" cy="60" r="40" fill="%23b99768" opacity="0.3"/><circle cx="20" cy="20" r="15" fill="%23d4b896" opacity="0.4"/><circle cx="100" cy="100" r="15" fill="%23d4b896" opacity="0.4"/></svg>');
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
      padding: 0;
      background: transparent;
    }

    .product-image {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }

    /* Right Side - Form Section */
    .form-section {
      flex: 0 0 55%;
      padding: 50px 45px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    h1 {
      color: #3e2f26;
      margin-bottom: 10px;
      font-weight: 600;
      text-align: left;
      font-size: 28px;
    }

    .subtitle {
      color: #777;
      font-size: 14px;
      margin-bottom: 30px;
      text-align: left;
    }

    .input-group {
      text-align: left;
      margin-bottom: 20px;
    }

    label {
      font-weight: 500;
      color: #4a3c30;
      display: block;
      margin-bottom: 8px;
      font-size: 14px;
    }

    .password-wrapper {
      position: relative;
      width: 100%;
    }

    input {
      width: 100%;
      padding: 12px 14px;
      border: 1.5px solid #e0e0e0;
      border-radius: 10px;
      font-size: 15px;
      background: #fefefe;
      transition: all 0.3s ease;
    }

    input[type="password"],
    input[type="text"].password-input {
      padding-right: 45px;
    }

    input:focus {
      outline: none;
      border-color: #c7a77a;
      box-shadow: 0 0 0 3px rgba(199, 167, 122, 0.15);
    }

    .toggle-password {
      position: absolute;
      right: 14px;
      top: 50%;
      transform: translateY(-50%);
      background: none;
      border: none;
      cursor: pointer;
      padding: 5px;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: opacity 0.3s ease;
    }

    .toggle-password:hover {
      opacity: 0.7;
    }

    .toggle-password svg {
      width: 20px;
      height: 20px;
      fill: #b8927d;
    }

    .btn {
      width: 100%;
      background: #c7a77a;
      color: #fff;
      border: none;
      padding: 13px;
      border-radius: 10px;
      font-size: 15px;
      font-weight: 500;
      cursor: pointer;
      transition: all 0.3s ease;
      margin-top: 10px;
    }

    .btn:hover {
      background: #b99768;
      transform: translateY(-2px);
      box-shadow: 0 4px 15px rgba(199, 167, 122, 0.3);
    }

    .btn:active {
      transform: translateY(0);
    }

    .switch {
      margin-top: 20px;
      font-size: 14px;
      text-align: center;
      color: #666;
    }

    .switch a {
      color: #b99768;
      text-decoration: none;
      font-weight: 500;
    }

    .switch a:hover {
      text-decoration: underline;
    }

    /* ==================== RESPONSIVE ==================== */
    @media (max-width: 768px) {
      header {
        padding: 12px 30px;
      }

      .hamburger {
        display: flex;
      }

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

      /* Login Container Responsive */
      .container {
        flex-direction: column;
        max-width: 450px;
      }

      .image-section {
        flex: 0 0 250px;
        padding: 30px;
      }

      .form-section {
        padding: 35px 30px;
      }

      h1 {
        font-size: 24px;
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

      /* Login Container Mobile */
      .image-section {
        flex: 0 0 200px;
        padding: 20px;
      }

      .form-section {
        padding: 30px 25px;
      }

      h1 {
        font-size: 22px;
      }

      input {
        padding: 11px 12px;
      }

      input[type="password"],
      input[type="text"].password-input {
        padding-right: 40px;
      }
    }

    @media (min-width: 769px) {
      .nav-overlay {
        display: none !important;
      }
    }
  </style>
</head>

<body>
  <!-- Header -->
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
      <button class="btn-login"><a href="login.php">Login</a></button>
      <button class="btn-register"><a href="register.php">Daftar</a></button>
      <div class="cart">
        <a href="keranjang.php">
          <img src="aset/shopping-cart.png" alt="Cart">
        </a>
        <span class="cart-badge">3</span>
      </div>
    </div>
  </header>

  <!-- Login Container -->
  <div class="container">
    <!-- Left Side - Image Section -->
    <div class="image-section">
      <img src="aset/kotak-1.png" alt="Etnapraya Leather Bags" class="product-image">
    </div>

    <!-- Right Side - Form Section -->
    <div class="form-section">
      <h1>Masuk ke Akun</h1>
      <p class="subtitle">Silakan login untuk melanjutkan</p>

      <?php if (!empty($error)): ?>
        <div class="msg-error">
          <?php echo $error; ?>
        </div>
      <?php endif; ?>
      <form method="POST" action="login.php">
        <div class="input-group">
          <label>Email</label>
          <input type="email" id="email" name="email" placeholder="contoh@email.com" required>
        </div>

        <div class="input-group">
          <label>Password</label>
          <div class="password-wrapper">
            <input type="password" id="password" name="password" class="password-input" placeholder="********" required>
            <button type="button" class="toggle-password" onclick="togglePassword()"
              aria-label="Toggle password visibility">
              <svg id="eye-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                <path
                  d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z" />
              </svg>
            </button>
          </div>
        </div>

        <button type="submit" class="btn" name="login">Login</button>
      </form>

      <p class="switch">
        Belum punya akun? <a href="register.php">Daftar di sini</a>
      </p>
    </div>
  </div>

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

    // Password Toggle Function
    function togglePassword() {
      const passwordInput = document.getElementById('password');
      const eyeIcon = document.getElementById('eye-icon');

      if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        eyeIcon.innerHTML = '<path d="M12 7c2.76 0 5 2.24 5 5 0 .65-.13 1.26-.36 1.83l2.92 2.92c1.51-1.26 2.7-2.89 3.43-4.75-1.73-4.39-6-7.5-11-7.5-1.4 0-2.74.25-3.98.7l2.16 2.16C10.74 7.13 11.35 7 12 7zM2 4.27l2.28 2.28.46.46C3.08 8.3 1.78 10.02 1 12c1.73 4.39 6 7.5 11 7.5 1.55 0 3.03-.3 4.38-.84l.42.42L19.73 22 21 20.73 3.27 3 2 4.27zM7.53 9.8l1.55 1.55c-.05.21-.08.43-.08.65 0 1.66 1.34 3 3 3 .22 0 .44-.03.65-.08l1.55 1.55c-.67.33-1.41.53-2.2.53-2.76 0-5-2.24-5-5 0-.79.2-1.53.53-2.2zm4.31-.78l3.15 3.15.02-.16c0-1.66-1.34-3-3-3l-.17.01z"/>';
      } else {
        passwordInput.type = 'password';
        eyeIcon.innerHTML = '<path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/>';
      }
    }

    // // Login Function
    // function loginUser(event) {
    //   event.preventDefault();
    //   const email = document.getElementById('email').value;
    //   const pass = document.getElementById('password').value;

    //   if (email && pass) {
    //     alert('Login berhasil (simulasi)');
    //     // window.location.href = 'home.php';
    //   } else {
    //     alert('Silakan isi semua kolom!');
    //   }
    // }

    // login sebagai admin
    /* * ======================================
 * LOGIKA LOGIN ADMIN (SEMENTARA)
 * ======================================
 * Letakkan kode ini di dalam tag <script> di file login.php
 */

    // // 1. Tangkap elemen form login
    // //    Sesuaikan '#login-form' jika ID form-mu berbeda
    // const loginForm = document.getElementById('login-form');

    // // 2. Tambahkan event listener saat form di-submit
    // loginForm.addEventListener('submit', function (event) {
    //   // 3. Mencegah form mengirim data (reload halaman)
    //   event.preventDefault();

    //   // 4. Ambil nilai dari input
    //   //    Sesuaikan 'username' jika ID input username-mu berbeda
    //   const usernameInput = document.getElementById('username').value;
    //   const passwordInput = document.getElementById('password').value;

    //   // 5. Tentukan username & password yang benar (hardcoded)
    //   const adminUsername = 'admin@gmail.com';
    //   const adminPassword = 'password123';

    //   // 6. Cek apakah input sesuai
    //   if (usernameInput === adminUsername && passwordInput === adminPassword) {
    //     // JIKA BERHASIL:
    //     // 7. Buat "penanda" di sessionStorage
    //     sessionStorage.setItem('isAdminLoggedIn', 'true');

    //     // 8. Arahkan ke dashboard
    //     alert('Login berhasil. Mengarahkan ke Dashboard...');
    //     window.location.href = 'dashboard.php';

    //   } else {
    //     // JIKA GAGAL:
    //     // 9. Beri peringatan
    //     alert('Username atau password salah. Coba lagi.');
    //   }
    // });
  </script>
</body>

</html>