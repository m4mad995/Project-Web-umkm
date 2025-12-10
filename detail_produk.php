<?php
// 1. Panggil file init.php
require_once __DIR__ . '/core/init.php';

// Ambil nama user (jika login)
$nama = '';
if (isUserLoggedIn()) {
    $nama = getUserName();
}

// =======================================================
// OTAK UNTUK AMBIL DETAIL PRODUK
// =======================================================

// 2. Validasi ID Produk dari URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: produk.php');
    exit;
}

$id_produk = (int)$_GET['id'];
$produk = null;
$daftar_warna_produk = [];

try {
    // 3. Query 1: Ambil data produk utama (termasuk kolom baru)
    $stmt_produk = $koneksi->prepare("
        SELECT 
            p.*, 
            k.nama_kategori 
        FROM products p
        LEFT JOIN kategori k ON p.kategori_id = k.id
        WHERE p.id = ? AND p.stok > 0
    ");
    $stmt_produk->execute([$id_produk]);
    $produk = $stmt_produk->fetch(PDO::FETCH_ASSOC);

    $gambar_tambahan = [];

    if (!empty($produk['gambar_tambahan'])) {
        $gambar_tambahan = json_decode($produk['gambar_tambahan'], true);
    }


    if (!$produk) {
        header('Location: produk.php');
        exit;
    }

    // 4. Query 2: Ambil data warna (sama seperti sebelumnya)
    $id_warna_array = json_decode($produk['warna']);
    
    if (is_array($id_warna_array) && !empty($id_warna_array)) {
        $placeholders = implode(',', array_fill(0, count($id_warna_array), '?'));
        $query_warna = "SELECT * FROM warna WHERE id IN ($placeholders)";
        
        $stmt_warna = $koneksi->prepare($query_warna);
        $stmt_warna->execute($id_warna_array);
        $daftar_warna_produk = $stmt_warna->fetchAll(PDO::FETCH_ASSOC);
    }

} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($produk['nama_produk']); ?> - Etnapraya UMKM</title>
    
    <style>
        :root {
            --brand-color: #b8927d;
            --brand-dark: #a07a69;
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body { font-family: Arial, sans-serif; margin: 0; background-color: #f9f9f9; }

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
      
        /* ===== Detail Produk Container ===== */
        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 20px;
            display: flex;
            gap: 40px;
            align-items: flex-start;
        }

        /* ===== Gambar Produk ===== */
        .container .product-image img {
            width: 380px;
            height: auto;
            border-radius: 12px;
            object-fit: cover;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }

        /* ===== Info Produk ===== */
        .container .product-info {
            flex: 1;
        }

        .container .product-info h1 {
            font-size: 32px;
            margin-bottom: 10px;
        }

        .container .price {
            font-size: 24px;
            font-weight: bold;
            color: #ff5722;
            margin-bottom: 20px;
        }

        .container .description {
            line-height: 1.6;
            margin-bottom: 30px;
            color: #444;
        }
        
        /* Nav/Header/Footer (Sesuai Desain Anda) */
        /* (Saya akan fokus di styling konten produknya) */
        
        .product-main {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            background-color: #fff;
            padding: 24px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
        
        /* Kolom Kiri: Gambar */
        .product-gallery {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        .gallery-main-image img {
            width: 100%;
            height: auto;
            border-radius: 8px;
            border: 1px solid #eee;
        }

        /* galery tumbnail */
        .gallery-thumbnails {
            margin-top: 10px;
            display: flex;
            gap: 10px;
        }

        .gallery-thumbnails img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
            cursor: pointer;
            border: 2px solid transparent;
            transition: 0.2s;
        }

        .gallery-thumbnails img:hover {
            border-color: var(--brand-color);
        }


        /* Kolom Kanan: Info */
        .product-info {
            display: flex;
            flex-direction: column;
        }
        .product-info .brand { /* "ETNAPRAYA INDONESIA" di PDF */
            font-size: 0.9rem;
            color: #888;
            letter-spacing: 1px;
            margin-bottom: 5px;
        }
        .product-info h1 { /* "NALA BASIC" */
            font-size: 2.5rem;
            font-weight: bold;
            margin: 0 0 10px 0;
        }
        .product-info .subtitle { /* "Kulit Sapi Asli Premium" */
            font-size: 1rem;
            color: #555;
            margin-bottom: 20px;
        }
        .product-info .price { /* "Rp 3.500.000" */
            font-size: 2.2rem;
            font-weight: bold;
            color: var(--brand-color);
            margin-bottom: 25px;
        }

        /* Navigasi Tab (Sesuai Prototype) */
        .product-tabs {
            margin-bottom: 25px;
            border-bottom: 2.4px solid #cacacaff;
            display: flex;
            border: none;
            margin-bottom: 15px;
        }
        .tab-button {
            border: none;
            background: none;
            padding: 10px 20px;
            cursor: pointer;
            font-size: 1rem;
            color: #888;
            font-weight: 500;
            border-bottom: 3px solid transparent;
            transition: 0.3s ease-in-out;
            margin-bottom: -2px; /* Trik agar pas dgn garis */
        }
        .tab-button.active {
            color: var(--brand-color);
            font-weight: bold;
            border-bottom-color: var(--brand-color);
        }
        .tab-content {
            display: none; /* Sembunyi by default */
            line-height: 1.6;
            font-size: 0.95rem;
            padding: 10px 0;
            animation: fadeIn 0.5s; /* Efek fade */
            max-height: 250px;     
            overflow-y: auto;      /* munculkan scroll biar teks gak ketutup scroll*/
            padding-right: 10px;   /* biar teks gak ketutup scroll*/
        }

        .tab-button:hover {
            color: var(--brand-dark);
        }

        .tab-content.active {
            display: block; /* Tampil jika aktif */
        }

        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

        /* Varian Warna - Modern & Elegant */
        .color-variant { 
            margin-bottom: 25px;
            padding: 20px 0;
            border-top: 1px solid #f0f0f0;
        }

        .color-variant .label { 
            font-weight: 600;
            font-size: 1rem;
            color: var(--brand-color);
            margin-bottom: 15px;
            display: block;
            letter-spacing: 0.5px;
        }

        .color-options { 
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            align-items: center;
        }

        .color-options input[type="radio"] { 
            display: none;
        }

        .color-options label {
            position: relative;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            border: 3px solid transparent;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        /* Inner circle untuk warna asli */
        .color-options label::before {
            content: '';
            position: absolute;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background-color: inherit;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        /* Checkmark saat dipilih */
        .color-options label::after {
            content: '✓';
            position: absolute;
            font-size: 18px;
            font-weight: bold;
            color: #fff;
            opacity: 0;
            transform: scale(0);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.3);
            z-index: 1;
        }

        /* Hover effect */
        .color-options label:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        /* State saat dipilih */
        .color-options input[type="radio"]:checked + label {
            border-color: var(--brand-color);
            transform: scale(1.1);
            box-shadow: 0 4px 16px rgba(184, 146, 125, 0.4);
        }

        .color-options input[type="radio"]:checked + label::after {
            opacity: 1;
            transform: scale(1);
        }

        /* Efek untuk warna terang (agar checkmark terlihat) */
        .color-options input[type="radio"]:checked + label[style*="#fff"]::after,
        .color-options input[type="radio"]:checked + label[style*="#FFF"]::after,
        .color-options input[type="radio"]:checked + label[style*="white"]::after {
            color: var(--brand-color);
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
        }

        /* Warning text - Modern styling */
        .color-warning {
            font-size: 0.9rem;
            color: #999;
            margin-top: 9px;
            margin-bottom: 25px;
            font-style: italic;
            padding-left: 12px;
            border-left: 3px solid #f0f0f0;
            line-height: 1.5;
        }

        /* Responsive untuk mobile */
        @media (max-width: 768px) {
            .color-options label {
                width: 40px;
                height: 40px;
            }
            
            .color-options label::before {
                width: 32px;
                height: 32px;
            }
        }

        .action-buttons {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 40px;
        }

        .action-buttons .btn {
            padding: 15px;
            font-size: 1rem;
            font-weight: 600; /* Bold */
            border-radius: 8px;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            transition: all 0.3s ease;
            font-family: var(--font-sans);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        /* Tombol Masuk Keranjang */
        .btn-cart { 
            background-color: #FFF;
            color: var(--brand-color);
            border: 2px solid var(--brand-color); /* Border sesuai brand color */
        }

        /* Hover Effect untuk Cart (Darker Brand) */
        .btn-cart:hover {
            border-color: var(--brand-dark);
            color: var(--brand-dark);
            background-color: #fafafa;
        }

        /* Tombol Beli Sekarang */
        .btn-buy { 
            background-color: var(--brand-color);
            color: #FFF;
            border: 2px solid var(--brand-color);
        }

        /* Hover Effect untuk Buy (Darker Brand) */
        .btn-buy:hover {
            background-color: var(--brand-dark);
            border-color: var(--brand-dark);
        }

        /* =========================================
           RESPONSIF (TABLET & HP)
           ========================================= */

        /* --- 1. TABLET VIEW (Layar Sedang: 769px s/d 1024px) --- */
        /* Permintaan: "Diperkecil sehingga muat tampil semua tanpa kepotong" */
        @media (max-width: 1024px) {
            .container {
                width: 95%; /* Pakai % agar fleksibel */
                padding: 10px; /* Kurangi padding container luar */
                margin-top: 20px;
                gap: 20px; /* Rapatkan jarak elemen */
            }

            .product-main {
                /* Tetap 2 Kolom (Berjejer), tapi gap dirapatkan */
                gap: 20px; 
                padding: 20px;
            }

            /* Perkecil font agar muat di layar tablet */
            .product-info h1 { font-size: 2rem; }
            .product-info .price { font-size: 1.8rem; }
            .tab-button { padding: 10px 10px; font-size: 0.9rem; } /* Tab lebih rapat */
        }

        /* --- 2. MOBILE VIEW (HP: Lebar di bawah 768px) --- */
        /* Permintaan: "Turun ke bawah", "Gambar padding", "Tombol scroll" */
        @media (max-width: 768px) {
            
            .container {
                width: 100%;
                padding: 15px; /* Jarak aman dari tepi layar HP */
                margin-top: 10px;
            }

            .product-main {
                /* PERUBAHAN UTAMA: Ubah jadi 1 Kolom (Turun ke Bawah) */
                grid-template-columns: 1fr; 
                gap: 30px;
                padding: 15px; /* Point 2: Gambar tetap punya padding dari sini */
            }

            /* Gambar Utama */
            /* Gambar Utama (Update agar Persegi 1:1) */
            .gallery-main-image img {
                width: 100%;          /* Lebar memenuhi container */
                aspect-ratio: 1 / 1;  /* KUNCI: Memaksa rasio 1 banding 1 (Kotak) */
                object-fit: cover;    /* Gambar dipotong rapi biar gak gepeng */
                border-radius: 8px;   /* Pemanis sudut */
                
                /* Hapus max-height yg tadi, biar gak jadi persegi panjang */
                max-height: none;     
            }

            /* Point 3: Thumbnail tetap berjejer (Default Flexbox) */
            .gallery-thumbnails {
                justify-content: flex-start; /* Mulai dari kiri */
                overflow-x: auto; /* Kalau kebanyakan bisa di-scroll samping */
                padding-bottom: 5px;
            }
            
            .gallery-thumbnails img {
                width: 60px; /* Perkecil dikit thumbnail di HP */
                height: 60px;
                flex-shrink: 0; /* Biar gak gepeng */
            }

            /* Font Size HP */
            .product-info h1 { font-size: 1.8rem; }
            .product-info .subtitle { font-size: 0.9rem; }
            .product-info .price { font-size: 1.6rem; margin-bottom: 15px; }

            /* Navigasi Tab di HP */
            .product-tabs {
                overflow-x: auto; /* Bisa scroll samping kalau tab kepanjangan */
                white-space: nowrap; /* Biar tab gak turun ke bawah */
                padding-bottom: 5px;
            }

            /* Point 4: Tombol Beli & Keranjang (Scroll Flow) */
            /* Saya buat menumpuk vertikal agar area sentuh jari lebih luas */
            .action-buttons {
                grid-template-columns: 1fr; /* Jadi 1 kolom (Atas-Bawah) */
                gap: 10px;
                margin-top: 30px;
            }

            .action-buttons .btn {
                width: 100%; /* Tombol lebar penuh */
                padding: 14px;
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
                <?php if (!empty($nama_user)): ?>
                    <span>Halo, <?= htmlspecialchars($nama_user) ?>!</span>
                <?php else: ?>
                    <span>Halo, Kak!</span>
                <?php endif; ?>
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
    <div class="nav-overlay"></div>

    <main class="container">
        
        <form action="proses_keranjang.php" method="POST">
        
            <input type="hidden" name="product_id" value="<?php echo $produk['id']; ?>">
        
            <div class="product-main">
                
                <div class="product-gallery">
                    <div class="gallery-main-image">
                        <img src="aset/uploads/<?php echo htmlspecialchars($produk['gambar']); ?>" alt="<?php echo htmlspecialchars($produk['nama_produk']); ?>">
                    </div>
                    
                    <?php if (!empty($gambar_tambahan)): ?>
                        <div class="gallery-thumbnails">
                            <?php foreach ($gambar_tambahan as $thumb): ?>
                                <img class="thumb-item"
                                    src="aset/uploads/<?php echo htmlspecialchars($thumb); ?>"
                                    onclick="changeImage(this)"
                                    alt="Thumbnail">
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                </div>
                
                <div class="product-info">
                
                    <span class="brand">ETNAPRAYA INDONESIA</span>
                    <h1><?php echo htmlspecialchars($produk['nama_produk']); ?></h1>
                    
                    <span class="subtitle"><?php echo htmlspecialchars($produk['deskripsi_singkat']); ?></span>
                    
                    <div class="price">
                        Rp <?php echo number_format($produk['harga'], 0, ',', '.'); ?>
                    </div>
                    
                    <div class="product-tabs">
                        <button type="button" class="tab-button active" data-tab="tab-deskripsi">Deskripsi Produk</button>
                        <button type="button" class="tab-button" data-tab="tab-ukuran">Detail Ukuran</button>
                        <button type="button" class="tab-button" data-tab="tab-penyimpanan">Cara Penyimpanan</button>
                    </div>
                    
                    <div id="tab-deskripsi" class="tab-content active">
                        <?php echo nl2br(htmlspecialchars($produk['deskripsi'])); ?>
                    </div>
                    <div id="tab-ukuran" class="tab-content">
                        <?php echo nl2br(htmlspecialchars($produk['detail_ukuran'])); ?>
                    </div>
                    <div id="tab-penyimpanan" class="tab-content">
                        <?php echo nl2br(htmlspecialchars($produk['cara_penyimpanan'])); ?>
                    </div>
                    
                    <?php if (!empty($daftar_warna_produk)): ?>
                        <div class="color-variant">
                            <span class="label">Warna:</span>
                            <div class="color-options">
                                <?php foreach ($daftar_warna_produk as $index => $warna): ?>
                                    <input type="radio" 
                                           name="selected_color" 
                                           id="color-<?php echo $warna['id']; ?>" 
                                           value="<?php echo $warna['id']; ?>"
                                           <?php echo $index === 0 ? 'checked' : ''; // Pilih warna pertama ?>>
                                           
                                    <label title="<?php echo htmlspecialchars($warna['nama_warna']); ?>"
                                           for="color-<?php echo $warna['id']; ?>"
                                           style="background-color: <?php echo htmlspecialchars($warna['kode_hex']); ?>;">
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php else: ?>
                        <input type="hidden" name="selected_color" value="0">
                    <?php endif; ?>
                    
                    <p class="color-warning">
                        Warna Pada Gambar Dapat Sedikit Berbeda Karena Pencahayaan Atau Layar HP.
                    </p>
                    
                    <div class="action-buttons">
                        <button type="submit" name="add_to_cart" class="btn btn-cart">Masuk Keranjang</button>
                        
                        <button type="submit" name="buy_now" class="btn btn-buy">Beli Sekarang</button>
                    </div>
                    
                </div>
            </div>
        </form>
    </main>
    
    <script>
        // function untuk hamburger menu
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
        // JavaScript untuk Tab (Sesuai Prototype)
        const tabButtons = document.querySelectorAll('.tab-button');
        const tabContents = document.querySelectorAll('.tab-content');

        tabButtons.forEach(button => {
            button.addEventListener('click', () => {
                // Nonaktifkan semua
                tabButtons.forEach(btn => btn.classList.remove('active'));
                tabContents.forEach(content => content.classList.remove('active'));

                // Aktifkan yang diklik
                button.classList.add('active');
                document.getElementById(button.dataset.tab).classList.add('active');
            });
        });

        // fungsi untuk mengubah gambar tumbnail jaadi gambar utama
        function changeImage(el) {
            const mainImg = document.querySelector('.gallery-main-image img');
            mainImg.src = el.src;
        }
    </script>
    
</body>
</html>