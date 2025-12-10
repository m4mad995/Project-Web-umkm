<?php
require_once 'core/init.php';

// 1. Cek ID
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$order_id = $_GET['id'];

// 2. Panggil Konfigurasi Midtrans
// Pastikan path ini benar sesuai struktur foldermu
require_once dirname(__FILE__) . '/vendor/midtrans/midtrans-php/Midtrans.php';

\Midtrans\Config::$serverKey = 'SERVER_KEY_MIDTRANS_KAMU'; // Ganti dengan Server Key kamu
\Midtrans\Config::$isProduction = false;
\Midtrans\Config::$isSanitized = true;
\Midtrans\Config::$is3ds = true;

try {
    // 3. PERINTAH SAKTI: Suruh Midtrans Cancel Transaksi ini
    $response = \Midtrans\Transaction::cancel($order_id);

    // 4. Update Database Lokal jadi 'cancel'
    // (Sebenarnya Midtrans akan kirim notifikasi callback juga, 
    // tapi biar cepat update manual disini juga boleh)
    $stmt = $koneksi->prepare("UPDATE orders SET order_status = 'cancel' WHERE order_id_midtrans = ?");
    $stmt->execute([$order_id]);

    // 5. Kembalikan stok (Opsional, fitur nilai plus)
    // Kalau mau canggih, disini kamu bisa bikin query untuk balikin stok barang.

    echo "<script>
            alert('Pesanan berhasil dibatalkan.');
            window.location.href = 'transaksi.php'; // Atau halaman riwayat
          </script>";

} catch (Exception $e) {
    echo "Gagal membatalkan: " . $e->getMessage();
    // Biasanya gagal kalau statusnya sudah 'settlement' (uang masuk) atau sudah expire.
}
?>