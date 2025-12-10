<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Fungsi untuk login user
function loginUser($user_id, $user_nama) {
    $_SESSION['is_logged_in'] = true;
    $_SESSION['user_id'] = $user_id;
    $_SESSION['user_nama'] = $user_nama;
    $_SESSION['last_activity'] = time();
}

// Fungsi untuk cek apakah user login
function isUserLoggedIn() {
    return isset($_SESSION['is_logged_in']) && $_SESSION['is_logged_in'] === true;
}

// Fungsi untuk ambil nama user (jika ada)
function getUserName() {
    return isset($_SESSION['user_nama']) && !empty($_SESSION['user_nama']) ? $_SESSION['user_nama'] : '';
}

// Fungsi logout
function logoutUser() {
    session_unset();
    session_destroy();
}

// (Opsional) Auto logout kalau idle lebih dari 30 menit
function autoLogout($timeout = 1800) {
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $timeout) {
        logoutUser();
    }
    $_SESSION['last_activity'] = time();
}

/**
 * Mengecek apakah user yang sedang login adalah 'admin'.
 * * @return bool
 */
function isUserAdmin() {
    // Cek apakah 'user_role' ada di session DAN nilainya 'admin'
    return (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin');
}
?>
