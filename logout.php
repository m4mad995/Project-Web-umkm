<?php
// 1. Selalu mulai session
session_start();

// 2. Hapus semua data session (kuncinya)
session_unset();

// 3. Hancurkan session-nya
session_destroy();

// 4. Arahkan user kembali ke halaman login
header("Location: login.php");
exit; // Pastikan tidak ada kode lain yang dieksekusi
?>