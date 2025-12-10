<?php
// 1. Panggil file init.php
require_once __DIR__ . '/core/init.php';

// =======================================================
// OTAK LOGIKA KERANJANG (VERSI 2.1 - PERBAIKAN TOTAL)
// =======================================================

// 2. Cek apakah ini request POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {

    // 3. Ambil data dari form
    $product_id = (int) $_POST['product_id'];
    $quantity = (int) ($_POST['quantity'] ?? 1);
    $color_id = (int) ($_POST['selected_color'] ?? 0);

    // Validasi dasar
    if ($product_id <= 0 || $quantity <= 0) {
        session_write_close();
        header('Location: produk.php');
        exit;
    }

    // 4. Siapkan keranjang di Session
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // 5. Buat ID unik
    $cart_item_id = $product_id . '-' . $color_id;

    // 6. Logika Tambah/Update
    try {
        // AMBIL SEMUA DATA (TERMASUK HARGA, GAMBAR, SUBTITLE)
        $stmt_stok = $koneksi->prepare("SELECT stok, nama_produk, harga, gambar, deskripsi_singkat FROM products WHERE id = ?");
        $stmt_stok->execute([$product_id]);
        $produk = $stmt_stok->fetch(PDO::FETCH_ASSOC);

        if (!$produk) {
            $_SESSION['pesan_error'] = "Produk tidak ditemukan.";
            session_write_close();
            header('Location: detail_produk.php?id=' . $product_id);
            exit;
        }

        $stok_tersisa = $produk['stok'];

        // Tentukan Kuantitas Baru
        if (isset($_SESSION['cart'][$cart_item_id])) {
            $quantity_baru = $_SESSION['cart'][$cart_item_id]['quantity'] + $quantity;
        } else {
            $quantity_baru = $quantity;
        }

        // Cek Stok
        if ($quantity_baru > $stok_tersisa) {
            $_SESSION['pesan_error'] = "Maaf, stok... hanya tersisa " . $stok_tersisa . ".";
            session_write_close();
            header('Location: detail_produk.php?id=' . $product_id);
            exit;
        }

        // 7. SIMPAN KE SESSION

        // Ambil nama warna (hanya jika item baru)
        if (!isset($_SESSION['cart'][$cart_item_id])) {
            $nama_warna = '';
            if ($color_id > 0) {
                $stmt_warna = $koneksi->prepare("SELECT nama_warna FROM warna WHERE id = ?");
                $stmt_warna->execute([$color_id]);
                $warna = $stmt_warna->fetch(PDO::FETCH_ASSOC);
                $nama_warna = $warna['nama_warna'] ?? '';
            }

            // Buat item baru dengan SEMUA data
            $_SESSION['cart'][$cart_item_id] = [
                'product_id' => $product_id,
                'color_id' => $color_id,
                'quantity' => $quantity_baru, // <-- DATA PENTING 1
                'nama' => $produk['nama_produk'],
                'nama_warna' => $nama_warna,
                'harga' => $produk['harga'],      // <-- DATA PENTING 2
                'gambar' => $produk['gambar'],
                'subtitle' => $produk['deskripsi_singkat']
            ];

        } else {
            // Jika item sudah ada, cukup update quantity-nya
            $_SESSION['cart'][$cart_item_id]['quantity'] = $quantity_baru;
        }

        // 8. Tentukan tujuan redirect

        if (isset($_POST['buy_now'])) {
            session_write_close();
            header('Location: checkout.php');
            exit;
        }

        if (isset($_POST['add_to_cart'])) {
            session_write_close();
            header('Location: keranjang.php');
            exit;
        }

    } catch (PDOException $e) {
        $_SESSION['pesan_error'] = "Terjadi masalah: " . $e->getMessage();
        session_write_close();
        header('Location: detail_produk.php?id=' . $product_id);
        exit;
    }

} else {
    session_write_close();
    header('Location: produk.php');
    exit;
}
?>