<?php
// Ini adalah "Satpam" + "Inisialisasi" untuk SEMUA halaman admin

// 1. Panggil 'init' utama (keluar satu folder, masuk ke core)
// Ini akan menjalankan ob_start(), session_start(), dan koneksi.php
require_once __DIR__ . '/../core/init.php';

// 2. JALANKAN SATPAM ADMIN
// Kita gunakan fungsi-fungsi yang sudah ada di 'init.php'

// Cek: Apakah user sudah login?
if (!isUserLoggedIn()) {
    // Jika belum login SAMA SEKALI, tendang ke login
    header('Location: ../login.php');
    exit;
}

// Cek: Apakah user adalah ADMIN?
// (Kita asumsikan kamu punya fungsi isUserAdmin() di file fungsionalmu)
// JIKA BELUM, tambahkan fungsi ini di file fungsionalmu (yang dipanggil init.php):
/*
function isUserAdmin() {
    return (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin');
}
*/

if (!isUserAdmin()) {
    // Jika dia login TAPI BUKAN admin, tendang dia ke home
    // (Biar dia tidak tahu ada halaman admin)
    header('Location: ../home.php');
    exit;
}

// 3. Jika lolos, ambil nama admin (biar bisa dipakai di header admin)
$namaAdmin = getUserName(); 

// Jika lolos, skrip berlanjut...
// Variabel $koneksi dan $namaAdmin sudah siap dipakai
?>