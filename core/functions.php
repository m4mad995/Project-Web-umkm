<?php
// File: core/functions.php

function autoLogout() {
    // 1. Tentukan durasi timeout (dalam detik)
    // Contoh: 1800 detik = 30 Menit
    $timeout_duration = 1800; 

    // 2. Cek apakah ada session 'last_activity'
    if (isset($_SESSION['last_activity'])) {
        // Hitung selisih waktu sekarang dengan aktivitas terakhir
        $duration = time() - $_SESSION['last_activity'];

        // 3. Jika sudah melewati batas waktu
        if ($duration > $timeout_duration) {
            // Hapus semua session
            session_unset();
            session_destroy();
            
            // Redirect ke halaman login dengan pesan
            // Gunakan path absolute atau relatif sesuai struktur folder
            header("Location: ../login.php?pesan=timeout"); 
            exit;
        }
    }

    // 4. Update waktu aktivitas terakhir menjadi SEKARANG
    $_SESSION['last_activity'] = time();
}
?>