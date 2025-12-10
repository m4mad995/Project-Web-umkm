<?php
// =======================================================
// "SATPAM" + "INISIALISASI"
// =======================================================
require_once __DIR__ . '/../core/init.php';

if (!isUserLoggedIn()) {
    header('Location: ../login.php');
    exit;
}

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../home.php');
    exit;
}

$namaAdmin = getUserName();
if ($namaAdmin === '') $namaAdmin = 'Admin';

// =======================================================
// LOGIKA: AMBIL DATA DETAIL
// =======================================================

// 1. Cek ID di URL
if (!isset($_GET['id'])) {
    header('Location: transaksi.php');
    exit;
}

$id_order = (int)$_GET['id'];

try {
    // 2. Ambil Data Utama Pesanan (Tabel orders)
    $stmt_order = $koneksi->prepare("SELECT * FROM orders WHERE id = ?");
    $stmt_order->execute([$id_order]);
    $order = $stmt_order->fetch(PDO::FETCH_ASSOC);

    if (!$order) {
        die("Pesanan tidak ditemukan.");
    }

    // 3. Ambil Rincian Barang (Join order_items dengan products)
    // Kita ambil nama produk dan gambar dari tabel products
    $query_items = "
        SELECT 
            oi.*, 
            p.nama_produk, 
            p.gambar 
        FROM order_items oi
        LEFT JOIN products p ON oi.product_id = p.id
        WHERE oi.order_id = ?
    ";
    $stmt_items = $koneksi->prepare($query_items);
    $stmt_items->execute([$id_order]);
    $items = $stmt_items->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}

// Helper untuk warna status badge
$statusClass = 'status-pending';
if (in_array($order['order_status'], ['paid', 'settlement', 'capture'])) {
    $statusClass = 'status-paid';
} elseif (in_array($order['order_status'], ['failed', 'deny', 'expire', 'cancel'])) {
    $statusClass = 'status-failed';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Transaksi #<?php echo $order['order_id_midtrans']; ?></title>
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,400,0,0" />
    
    <!-- Menggunakan CSS yang sama dengan halaman admin lain -->
    <!-- (Saya sisipkan style internal agar file ini mandiri, tapi idealnya pakai admin-style.css) -->
    <style>
        /* --- COPY DARI ADMIN STYLE AGAR TAMPILAN SAMA --- */
        :root {
            --sidebar-width: 200px; --sidebar-collapsed: 64px; --bg: #f5f5f5;
            --sidebar-active: #b8927d; --logout-color: #F04827; --card-radius: 12px;
            --font-sans: "Poppins", sans-serif;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: var(--font-sans); background: var(--bg); color: #222; display: flex; min-height: 100vh; }
        
        /* Main Content Styles */
        .container { flex: 1; padding: 30px 40px; display: flex; flex-direction: column; gap: 24px; }
        
        /* Header Page */
        .page-header { display: flex; justify-content: space-between; align-items: center; }
        .page-header h1 { font-size: 28px; color: #444; }
        .btn-back { text-decoration: none; display: flex; align-items: center; gap: 5px; color: #666; font-weight: 500; border: 1px solid #ccc; padding: 8px 15px; border-radius: 8px; background: #fff; }
        .btn-back:hover { background: #eee; }

        /* Cards */
        .card { background: #fff; border-radius: 12px; padding: 24px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .card h2 { font-size: 18px; margin-bottom: 15px; border-bottom: 1px solid #eee; padding-bottom: 10px; color: #b8927d; }

        /* Grid Info */
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; }
        .info-group { margin-bottom: 15px; }
        .info-group label { display: block; font-size: 13px; color: #888; margin-bottom: 4px; }
        .info-group .value { font-size: 16px; font-weight: 500; color: #333; }

        /* Badge Status */
        .status-badge { padding: 5px 12px; border-radius: 20px; font-size: 13px; font-weight: 600; }
        .status-paid { background: #e0f8e9; color: #1a9347; }
        .status-pending { background: #fff7e0; color: #f57c00; }
        .status-failed { background: #ffebeb; color: #d32f2f; }

        /* Table Items */
        table.items-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table.items-table th { text-align: left; padding: 12px; border-bottom: 2px solid #eee; font-size: 13px; color: #666; }
        table.items-table td { padding: 12px; border-bottom: 1px solid #eee; vertical-align: middle; }
        .item-img { width: 50px; height: 50px; object-fit: cover; border-radius: 6px; border: 1px solid #eee; }
        .item-name { font-weight: 600; }
        
        /* Total Row */
        .total-row td { font-weight: bold; font-size: 16px; border-top: 2px solid #eee; color: var(--sidebar-active); }
    </style>
</head>

<body>

    <!-- MAIN CONTENT -->
    <div class="container">
        
        <!-- Header -->
        <div class="page-header">
            <div>
                <h1>Detail Transaksi</h1>
                <p style="color: #666;">Order ID: <strong>#<?php echo htmlspecialchars($order['order_id_midtrans']); ?></strong></p>
            </div>
            <a href="transaksi.php" class="btn-back">
                <span class="material-symbols-outlined">arrow_back</span> Kembali
            </a>
        </div>

        <!-- Grid Info Pelanggan & Status -->
        <div class="info-grid">
            <!-- Kartu 1: Informasi Pengiriman -->
            <div class="card">
                <h2>Informasi Pengiriman</h2>
                <div class="info-group">
                    <label>Nama Penerima</label>
                    <div class="value"><?php echo htmlspecialchars($order['nama_penerima']); ?></div>
                </div>
                <div class="info-group">
                    <label>Nomor Telepon</label>
                    <div class="value"><?php echo htmlspecialchars($order['no_telp']); ?></div>
                </div>
                <div class="info-group">
                    <label>Alamat Lengkap</label>
                    <div class="value" style="line-height: 1.5;">
                        <?php echo nl2br(htmlspecialchars($order['alamat_pengiriman'])); ?>
                    </div>
                </div>
            </div>

            <!-- Kartu 2: Status & Pembayaran -->
            <div class="card">
                <h2>Status & Pembayaran</h2>
                <div class="info-group">
                    <label>Tanggal Order</label>
                    <div class="value"><?php echo date('d F Y, H:i', strtotime($order['created_at'])); ?> WIB</div>
                </div>
                <div class="info-group">
                    <label>Status Pembayaran</label>
                    <div class="value">
                        <span class="status-badge <?php echo $statusClass; ?>">
                            <?php echo ucfirst($order['order_status']); ?>
                        </span>
                    </div>
                </div>
                <div class="info-group">
                    <label>Metode Pembayaran</label>
                    <div class="value">
                        <?php 
                            // Tampilkan dari database. Jika kosong (transaksi lama), tampilkan default.
                            echo htmlspecialchars($order['payment_method'] ?? 'Midtrans Gateway'); 
                        ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kartu 3: Rincian Barang -->
        <div class="card">
            <h2>Rincian Barang yang Dibeli</h2>
            <table class="items-table">
                <thead>
                    <tr>
                        <th width="80">Gambar</th>
                        <th>Nama Produk</th>
                        <th>Harga Satuan</th>
                        <th>Jumlah</th>
                        <th style="text-align: right;">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                    <tr>
                        <td>
                            <?php if ($item['product_id'] === 'ONGKIR'): ?>
                                <!-- Icon Truk untuk Ongkir -->
                                <span class="material-symbols-outlined" style="font-size: 40px; color: #aaa;">local_shipping</span>
                            <?php else: ?>
                                <!-- Gambar Produk -->
                                <img src="../aset/uploads/<?php echo htmlspecialchars($item['gambar']); ?>" 
                                     class="item-img" 
                                     alt="Produk"
                                     onerror="this.src='https://via.placeholder.com/50?text=IMG'">
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="item-name">
                                <?php 
                                    if ($item['product_id'] === 'ONGKIR') {
                                        echo "Ongkos Kirim (Flat Rate)";
                                    } else {
                                        echo htmlspecialchars($item['nama_produk']); 
                                    }
                                ?>
                            </div>
                            <!-- (Jika nanti ada warna, tampilkan di sini) -->
                        </td>
                        <td>Rp <?php echo number_format($item['price'], 0, ',', '.'); ?></td>
                        <td>x <?php echo $item['quantity']; ?></td>
                        <td style="text-align: right;">
                            Rp <?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    
                    <!-- Baris Total -->
                    <tr class="total-row">
                        <td colspan="4" style="text-align: right; border-bottom: none;">Total Akhir</td>
                        <td style="text-align: right; border-bottom: none;">
                            Rp <?php echo number_format($order['total_price'], 0, ',', '.'); ?>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>
</body>
</html>