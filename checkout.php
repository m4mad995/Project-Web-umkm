<?php
// ================================================
// BAGIAN 1: "OTAK" PHP
// ================================================
require_once __DIR__ . '/core/init.php';

// 1. Keamanan: Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// 2. Keamanan: Cek apakah keranjang ada & tidak kosong
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header('Location: produk.php');
    exit;
}

// 3. (UPGRADE) Ambil data untuk Header
$cart_count = count($_SESSION['cart']);
$nama = ''; // Siapkan variabel nama

// 4. Ambil data user dari DB (untuk isi form otomatis)
try {
    $stmt_user = $koneksi->prepare("SELECT nama, email FROM users WHERE id = ?");
    $stmt_user->execute([$_SESSION['user_id']]);
    $user = $stmt_user->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        session_destroy();
        header('Location: login.php');
        exit;
    }
    
    // 5. (UPGRADE) Simpan nama user untuk header
    $nama_user = ""; 
    // Cek User Login
    if (isUserLoggedIn()) {
        $nama_user = getUserName();
    }

} catch (PDOException $e) {
    die("Gagal mengambil data user: " . $e->getMessage());
}


// 6. Kalkulasi Total Belanja
$subtotal = 0;
foreach ($_SESSION['cart'] as $item) {
    $harga = (int) $item['harga'];
    $quantity = (int) $item['quantity'];
    $subtotal += $harga * $quantity;
}

// 7. Tentukan Ongkir (Flat Rate)
$ongkos_kirim = 20000;

// 8. Tentukan Total Akhir
$total_akhir = $subtotal + $ongkos_kirim;

// Simpan total akhir di session agar aman
$_SESSION['total_akhir'] = $total_akhir;

?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout Pembayaran - Etnapraya</title>
    <script type="text/javascript" src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="Mid-client-pxTDU_k6lyHbdAQ4"></script>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /* CSS Variables */
        :root {
            --brand-color: #b8927d;
            --brand-dark: #a07a69;
            --cancel: #ca1313;
            --cancel-dark: #962222ff;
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
            
            /* Variabel dari CSS Checkout Asli */
            --text: #333;
            --text-light: #666;
            --border: #e0e0e0;
            --bg: #f5f5f5;
            --card-bg: #fff;
            --radius: 12px;
            --font-sans: "Poppins", system-ui, -apple-system, "Segoe UI", Roboto, Arial;
        }

        /* Reset & Base */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: var(--font-sans);
            background: var(--bg);
            color: var(--text);
            padding-top: 70px; /* (PENTING) Beri ruang untuk header fixed */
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
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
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
        .hamburger.active span:nth-child(2) { opacity: 0; }
        .hamburger.active span:nth-child(3) {
            transform: rotate(-45deg) translateY(-8px) translateX(3px);
            width: 25px;
        }
        .hamburger:hover span { background-color: #b8927d; }
        
        .logo>a>img { height: 45px; margin-top: 5px; }
        .logo>a { cursor: pointer; display: block; }
        
        nav {
            display: flex;
            gap: 35px;
            align-items: center;
            order: 2;
        }

        nav a {
            text-decoration: none;
            color: var(--text-secondary);
            font-size: 1rem;
            font-weight: 500;
            transition: color 0.3s;
            position: relative;
        }

        nav a:hover { color: var(--brand-color); }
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
        nav a:hover::after { width: 100%; }
        .nav-active { color: #b8927d; }
        
        .header-right {
            display: flex;
            align-items: center;
            gap: 12px;
            order: 3;
        }
        
        .header-right button { padding: 0; cursor: pointer; }
        .welcome-user {
             font-size: 0.9rem;
             font-weight: 500;
             color: var(--text-secondary);
             white-space: nowrap;
        }
        
        .btn-login, .btn-logout {
            padding: 8px 20px;
            background: transparent;
            border: 1.5px solid #b8927d;
            border-radius: 7.5px;
            transition: all 0.3s ease;
            height: 1.9rem;
            min-width: 4rem;
        }
        .btn-login a, .btn-logout a {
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
        .btn-logout a { color: white; }
        .btn-logout { background: var(--brand-color); }
        .btn-logout:hover {
            background: var(--brand-dark);
            border-color: var(--brand-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(184, 146, 125, 0.3);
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

        .cart { position: relative; display: flex; align-items: center; justify-content: center; cursor: pointer; padding: 4px; }
        .cart a { display: flex; align-items: center; justify-content: center; }
        .cart img { width: 24px; height: 24px; }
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
            display: none; /* Akan di-show oleh class 'show' */
            align-items: center;
            justify-content: center;
            padding: 0 4px;
            border: 2px solid #f8f8f8;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.15);
            pointer-events: none;
            z-index: 1;
        }
        .cart-badge.show { display: flex; }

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
        .nav-overlay.active { display: block; opacity: 1; }
        
        /* ==================== STYLING CHECKOUT (DARI KODE ASLI) ==================== */
        
        /* Main Container */
        .checkout-container {
            display: grid;
            grid-template-columns: 1fr;
            gap: 30px;
            padding: 40px;
            max-width: 1200px;
            margin: 20px auto;
        }

        @media (min-width: 768px) {
            .checkout-container {
                grid-template-columns: 1.2fr 1fr;
            }
        }

        /* Card Styling */
        .data-diri,
        .ringkasan-pembelian {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .data-diri h2,
        .ringkasan-pembelian h2 {
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--brand-dark); /* (Diganti) */
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }

        /* Form Groups */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--brand-color);
            font-size: 0.95rem;
        }

        .form-group input {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid var(--border);
            border-radius: 8px;
            font-family: var(--font-sans);
            font-size: 0.95rem;
            transition: border-color 0.3s ease;
        }

        .form-group input:focus {
            outline: none;
            border-color: var(--brand-color);
        }

        .form-group input::placeholder {
            color: #bbb;
        }

        /* Two Column Layout untuk Alamat & Kode Pos */
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        /* Ringkasan Pembelian */
        .ringkasan-pembelian h2 {
            color: var(--brand-dark); /* (Diganti) */
        }

        .ringkasan-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            font-size: 1rem;
            color: var(--text);
            border-bottom: 1px solid #f5f5f5;
        }

        .ringkasan-row span:first-child {
            color: var(--text-light);
            font-weight: 500;
        }

        .ringkasan-row span:last-child {
            font-weight: 600;
            color: var(--text);
        }

        /* Rincian Barang Section */
        .rincian-barang {
            margin: 20px 0;
            padding: 15px 0;
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
        }

        .rincian-barang h3 {
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 15px;
            color: var(--text);
        }

        .item-checkout {
            display: flex;
            gap: 12px;
            align-items: center;
            padding: 12px;
            background: #fafafa;
            border-radius: 8px;
            margin-bottom: 10px;
        }

        .item-checkout img {
            width: 60px;
            height: 60px;
            border-radius: 6px;
            object-fit: cover;
            border: 1px solid var(--border);
        }

        .item-info-checkout {
            flex: 1;
        }

        .item-info-checkout .item-name {
            font-weight: 600;
            color: var(--text);
            font-size: 0.9rem;
            margin-bottom: 4px;
        }

        .item-info-checkout .item-meta {
            font-size: 0.85rem;
            color: var(--text-light);
        }

        .item-checkout .item-price {
            font-weight: 600;
            color: var(--text);
            font-size: 0.95rem;
        }

        .item-checkout .item-change {
            color: var(--brand-color); /* (Diganti) */
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 500;
            cursor: pointer;
        }

        /* Total Section */
        .ringkasan-row.total {
            font-weight: 700;
            font-size: 1.15rem;
            color: var(--text);
            padding-top: 20px;
            margin-top: 15px;
            border-top: 2px solid var(--border);
            border-bottom: none;
        }

        .ringkasan-row.total span:last-child {
            color: var(--brand-color); /* (Diganti) */
            font-size: 1.25rem;
        }

        /* Button Container */
        .button-group {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-top: 20px;
        }

        /* Button Batalkan */
        #batalkan-pembelian {
            width: 100%;
            padding: 15px;
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--cancel); /* (Diganti) */
            background: var(--card-bg);
            border: 2px solid var(--cancel ); /* (Diganti) */
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        #batalkan-pembelian:hover {
            border-color: var(--cancel-dark); /* (Diganti) */
            background: var(--bg);
        }

        /* Button Bayar Sekarang */
        #bayar-sekarang {
            width: 100%;
            padding: 15px;
            font-size: 1.1rem;
            font-weight: 700;
            color: #fff;
            background: #388e3c;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(56, 142, 60, 0.3);
        }

        #bayar-sekarang:hover {
            background: #2e7d32;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(56, 142, 60, 0.4);
        }

        /* Responsive */
        @media (max-width: 768px) {
            body {
                padding-top: 60px; /* Sesuaikan untuk header mobile */
            }
            header {
                padding: 10px 20px; /* Padding header mobile */
                height: 60px;
            }
            .hamburger {
                display: flex; /* Tampilkan hamburger di mobile */
            }
            nav {
                display: none; /* Sembunyikan nav utama */
                position: fixed;
                top: 60px; /* Di bawah header */
                left: -100%; /* Sembunyi di kiri */
                width: 70%;
                height: calc(100vh - 60px);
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
            .mobile-auth .btn-login, 
            .mobile-auth .btn-register,
            .mobile-auth .btn-logout {
                width: 100%;
                text-align: center;
            }
            .mobile-auth .btn-login a, 
            .mobile-auth .btn-register a,
            .mobile-auth .btn-logout a {
                padding: 5px; /* Padding internal untuk link */
            }
            
            .checkout-container {
                padding: 20px;
                gap: 20px;
            }

            .data-diri,
            .ringkasan-pembelian {
                padding: 20px;
            }

            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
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
                <span class="welcome-user">Halo, <?php echo htmlspecialchars($nama_user); ?>!</span>
                <button class="btn-logout"><a href="logout.php">Logout</a></button>
            <?php else: ?>
                <button class="btn-login"><a href="login.php">Login</a></button>
                <button class="btn-register"><a href="register.php">Daftar</a></button>
            <?php endif; ?>
            
            <div class="cart">
                <a href="keranjang.php">
                    <img src="aset/shopping-cart.png" alt="Cart">
                </a>
                <span class="cart-badge <?php if ($cart_count > 0) echo 'show'; ?>">
                    <?php echo $cart_count; ?>
                </span>
            </div>
        </div>
    </header>
    <div class="nav-overlay"></div>

    <main class="checkout-container">

        <div class="data-diri">
            <h2>Data Diri</h2>

            <form id="payment-form">
                <div class="form-group">
                    <label for="nama_lengkap">Nama Lengkap</label>
                    <input type="text" id="nama_lengkap" name="nama_lengkap"
       value="<?php echo htmlspecialchars($nama_user); ?>" required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>"
                        required>
                </div>

                <div class="form-group">
                    <label for="no_telp">No. Telp</label>
                    <input type="text" id="no_telp" name="no_telp" placeholder="08xxxxxxxxxx" required>
                </div>

                <div class="form-group">
                    <label for="alamat">Alamat Lengkap</label>
                    <input type="text" id="alamat" name="alamat"
                        placeholder="Contoh: Jl. Mawar Merah gang 2 no 34 RT 5 RW 4" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="provinsi">Provinsi</label>
                        <input type="text" id="provinsi" name="provinsi" placeholder="Jawa Timur" required>
                    </div>

                    <div class="form-group">
                        <label for="kode_pos">Kode Pos</label>
                        <input type="text" id="kode_pos" name="kode_pos" placeholder="60222" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="kota">Kota / Kabupaten</label>
                    <input type="text" id="kota" name="kota" placeholder="Surabaya" required>
                </div>
            </form>
        </div>

        <div class="ringkasan-pembelian">
            <h2>Rincian Pembelian</h2>

            <div class="ringkasan-row">
                <span>Harga Barang</span>
                <span>Rp. <?php echo number_format($subtotal, 0, ',', '.'); ?></span>
            </div>

            <div class="ringkasan-row">
                <span>Ongkos Kirim</span>
                <span>Rp. <?php echo number_format($ongkos_kirim, 0, ',', '.'); ?></span>
            </div>

            <div class="rincian-barang">
                <h3>Rincian Barang</h3>
                <?php foreach ($_SESSION['cart'] as $cart_item_id => $item): ?>
                    <div class="item-checkout">
                        <img src="aset/uploads/<?php echo htmlspecialchars($item['gambar']); ?>" 
                             alt="<?php echo htmlspecialchars($item['nama']); ?>"
                             onerror="this.src='https://via.placeholder.com/60?text=No+Image'">
                        <div class="item-info-checkout">
                            <div class="item-name"><?php echo htmlspecialchars($item['nama']); ?></div>
                            <div class="item-meta">
                                <?php echo htmlspecialchars($item['nama_warna']); ?> |
                                <?php echo $item['quantity']; ?>x
                            </div>
                        </div>
                        <div class="item-price">
                            Rp. <?php echo number_format($item['harga'] * $item['quantity'], 0, ',', '.'); ?>
                        </div>
                        <a href="keranjang.php" class="item-change">Ubah</a>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="ringkasan-row total">
                <span>Total Harga</span>
                <span>Rp. <?php echo number_format($total_akhir, 0, ',', '.'); ?></span>
            </div>

            <div class="button-group">
                <button id="batalkan-pembelian" onclick="window.location.href='keranjang.php'">
                    Batalkan Pembelian
                </button>
                <button id="bayar-sekarang">Beli Sekarang</button>
            </div>

        </div>

    </main>

    <script type="text/javascript">
        var payButton = document.getElementById('bayar-sekarang');
        
        payButton.addEventListener('click', function (e) {
            e.preventDefault(); // Mencegah reload halaman

            // Ubah tombol jadi "Loading..." biar user tau proses jalan
            payButton.innerText = "Memproses...";
            payButton.disabled = true;

            var form = document.getElementById('payment-form');
            var formData = new FormData(form);

            fetch('proses_pembayaran.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text()) // Ambil teks dulu
            .then(text => {
                // Kembalikan tombol
                payButton.innerText = "Beli Sekarang";
                payButton.disabled = false;

                try {
                    // .trim() adalah OBAT KUAT untuk menghapus spasi bandel
                    const data = JSON.parse(text.trim()); 

                    if (data.token) {
                        // --- SUKSES! Munculkan Pop-up Midtrans ---
                        window.snap.pay(data.token, {
                            onSuccess: function (result) {
                                window.location.href = 'order_sukses.php?order_id=' + result.order_id;
                            },
                            onPending: function (result) {
                                // Redirect ke halaman pending atau riwayat
                                window.location.href = 'produk.php?pesan=pending';
                            },
                            onError: function (result) {
                                alert("Pembayaran gagal!");
                            },
                            onClose: function () {
                                alert('Anda menutup popup. Pesanan dibatalkan.');
                                // Redirect ke pembatalan jika order_id ada
                                if(data.order_id) {
                                    window.location.href = 'batalkan_pesanan.php?order_id=' + data.order_id;
                                } else {
                                    window.location.href = 'keranjang.php';
                                }
                            }
                        });
                    } else if (data.error) {
                        alert("Gagal: " + data.error);
                    } else {
                        console.log("Respon aneh:", text);
                        alert("Terjadi kesalahan respon server.");
                    }
                } catch (err) {
                    console.error("Error parsing:", err);
                    console.log("Raw Text:", text);
                    alert("Terjadi kesalahan sistem (JSON Error). Cek Console.");
                }
            })
            .catch(error => {
                payButton.innerText = "Beli Sekarang";
                payButton.disabled = false;
                console.error('Error:', error);
                alert("Gagal menghubungi server.");
            });
        });
    </script>

    <script>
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

            // (Badge sudah di-handle oleh PHP, jadi JS Badge tidak perlu)

            // responsif untuk nav kanan
            const headerRight = document.querySelector('.header-right');
            const loginBtn = document.querySelector('.btn-login');
            const registerBtn = document.querySelector('.btn-register');
            const logoutBtn = document.querySelector('.btn-logout'); // Ambil tombol logout

            function moveButtons() {
                if (window.innerWidth <= 768) {
                    if (!nav.querySelector('.mobile-auth')) {
                        const wrapper = document.createElement('div');
                        wrapper.className = 'mobile-auth';
                        
                        // Logika dinamis: pindahkan tombol yg ada
                        if(loginBtn) wrapper.appendChild(loginBtn);
                        if(registerBtn) wrapper.appendChild(registerBtn);
                        if(logoutBtn) wrapper.appendChild(logoutBtn);

                        nav.appendChild(wrapper);
                    }
                } else {
                    const wrapper = document.querySelector('.mobile-auth');
                    
                    // Pindahkan kembali ke header-right
                    if (loginBtn && headerRight && !headerRight.contains(loginBtn)) headerRight.prepend(loginBtn);
                    if (registerBtn && headerRight && !headerRight.contains(registerBtn)) headerRight.insertBefore(registerBtn, headerRight.firstChild.nextSibling);
                    if (logoutBtn && headerRight && !headerRight.contains(logoutBtn)) headerRight.insertBefore(logoutBtn, headerRight.firstChild.nextSibling);

                    if (wrapper) wrapper.remove();
                }
            }
            
            // Hanya jalankan moveButtons jika ada tombol-tombolnya
            if(headerRight && (loginBtn || registerBtn || logoutBtn)) {
                moveButtons();
                window.addEventListener('resize', moveButtons);
            }
        });
    </script>

</body>

</html>