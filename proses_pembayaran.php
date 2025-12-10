<?php
// ==========================================
// CONFIG: SILENT MODE (Wajib Paling Atas)
// ==========================================
ini_set('display_errors', 0);
error_reporting(E_ALL); 
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/php_error.log');

ob_start();
header('Content-Type: application/json');

$response = []; 

try {
    // 1. Panggil Init
    require_once __DIR__ . '/core/init.php';

    if (!isUserLoggedIn()) {
        throw new Exception("Sesi habis. Silakan login ulang.");
    }

    // 2. Cek Path Midtrans
    $path_manual = __DIR__ . '/vendor/midtrans/midtrans-php/Midtrans.php';
    $path_composer = __DIR__ . '/vendor/autoload.php';

    if (file_exists($path_manual)) {
        require_once $path_manual;
    } elseif (file_exists($path_composer)) {
        require_once $path_composer;
    } else {
        throw new Exception("Library Midtrans tidak ditemukan!");
    }

    // 3. Konfigurasi Midtrans (JANGAN LUPA GANTI KEY ASLI!)
\Midtrans\Config::$serverKey = 'GANTI_DENGAN_SERVER_KEY_ANDA';
    \Midtrans\Config::$isProduction = false;
    \Midtrans\Config::$isSanitized = true;
    \Midtrans\Config::$is3ds = true;

    // ==================================================
    // PERBAIKAN 1: GANTI FORMAT ID JADI "ETNA-"
    // ==================================================
    // Format: ETNA-TIMESTAMP-RANDOM
    $order_id = "ETNA-" . time() . "-" . rand(100, 999);
    
    $gross_amount = isset($_SESSION['total_akhir']) ? (int)$_SESSION['total_akhir'] : 10000;

    // Persiapan Parameter Midtrans
    $transaction_details = [
        'order_id' => $order_id,
        'gross_amount' => $gross_amount,
    ];

    $customer_details = [
        'first_name' => $_POST['nama_lengkap'] ?? 'Guest',
        'email' => $_POST['email'] ?? 'guest@email.com',
        'phone' => $_POST['no_telp'] ?? '08123456789',
    ];

    // 4. Siapkan Item Details untuk Midtrans (Looping Keranjang)
    $item_details = [];
    foreach ($_SESSION['cart'] as $id_produk => $item) {
        $item_details[] = [
            'id' => $id_produk, // ID Produk
            'price' => (int) $item['harga'],
            'quantity' => (int) $item['quantity'],
            'name' => substr($item['nama'], 0, 50) 
        ];
    }
    // Tambah Ongkir
    $item_details[] = [
        'id' => 'ONGKIR', 'price' => 20000, 'quantity' => 1, 'name' => 'Ongkos Kirim'
    ];

    $params = [
        'transaction_details' => $transaction_details,
        'customer_details'    => $customer_details,
        'item_details'        => $item_details
    ];

    // 5. SIMPAN KE DATABASE (TABEL ORDERS)
    // Pastikan kolom 'total_price' sudah benar sesuai perbaikan kita sebelumnya
    $stmt = $koneksi->prepare("INSERT INTO orders (order_id_midtrans, user_id, total_price, order_status, created_at) VALUES (?, ?, ?, 'pending', NOW())");
    $stmt->execute([$order_id, $_SESSION['user_id'], $gross_amount]);

    // ==================================================
    // PERBAIKAN 2: SIMPAN ITEM KE TABEL 'ORDER_ITEMS'
    // ==================================================
    // Ini agar Riwayat Transaksi bisa mengambil gambar produk!
    
    // Ambil ID Auto-Increment dari tabel orders barusan (jika tabel rincian pakai relasi ID angka)
    $id_order_baru = $koneksi->lastInsertId();

    foreach ($_SESSION['cart'] as $id_produk => $item) {
        // Cek dulu apakah $id_produk itu angka murni atau gabungan (misal "12-Merah")
        // Kalau di keranjang kamu key-nya aneh, ambil ID asli dari array $item kalau ada.
        // Asumsi: $id_produk adalah ID produk yang benar.
        
        // Query Insert Rincian
        // Sesuaikan nama tabel: 'order_items' atau 'order_details' atau 'transaksi_detail'
        // Sesuaikan nama kolom: order_id, product_id, quantity, price
        
        $stmt_detail = $koneksi->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        
        // Kita pakai $id_order_baru (Angka ID Order) sebagai penghubung
        $stmt_detail->execute([
            $id_order_baru, 
            $id_produk, 
            $item['quantity'], 
            $item['harga']
        ]);
    }

    // 6. Request Token
    $snapToken = \Midtrans\Snap::getSnapToken($params);

    // 7. Respon Sukses
    $response = [
        'status' => 'success',
        'token' => $snapToken,
        'order_id' => $order_id
    ];

} catch (Exception $e) {
    http_response_code(500);
    $response = ['status' => 'error', 'error' => $e->getMessage()];
    error_log("Midtrans Error: " . $e->getMessage());
}

ob_clean(); 
echo json_encode($response);
exit;
?>