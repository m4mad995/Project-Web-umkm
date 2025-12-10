<?php
ob_start(); // mulai penampungan output
// Session akan dimulai di session.php jika belum aktif
require_once __DIR__ . '/koneksi.php';   // koneksi database
require_once __DIR__ . '/session.php';   // fungsi session & start