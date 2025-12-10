<?php
// File: core/koneksi.php

// 1. Definisikan Variabel Koneksi
$host     = "localhost";
$dbname   = "etnapraya_umkm"; 
$username = "root";
$password = "";      
$charset  = "utf8mb4"; // Penting biar karakter emoji/simbol aman

// 2. Buat DSN (Data Source Name)
// Kita pakai format standar tanpa ribet setting port manual
$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    // 3. Eksekusi Koneksi
    $koneksi = new PDO($dsn, $username, $password, $options);
    
} catch (\PDOException $e) {
    // Jika gagal, tampilkan pesan error asli
    die("KONEKSI GAGAL: " . $e->getMessage());
}
?>