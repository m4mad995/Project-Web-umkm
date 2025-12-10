<?php
// Panggil init.php untuk memulai session
require_once __DIR__ . '/core/init.php';

// HANYA HAPUS KERANJANG, JANGAN HAPUS LOGIN
if (isset($_SESSION['cart'])) {
    unset($_SESSION['cart']);
}

// Buka kunci session dan kembali ke produk
session_write_close();
header('Location: produk.php');
exit;
?>