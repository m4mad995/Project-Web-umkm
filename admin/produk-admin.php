<?php
// =======================================================
// BAGIAN 1: "OTAK" PHP (BACKEND)
// =======================================================

// 1. Panggil file init
require_once __DIR__ . '/../core/init.php';

// 2. SATPAM LEVEL 1: Cek login
if (!isUserLoggedIn()) {
    header('Location: ../login.php');
    exit;
}

// 3. SATPAM LEVEL 2: Cek role admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../home.php');
    exit;
}

// Ambil nama admin
$namaAdmin = getUserName();
if ($namaAdmin === '') {
    $namaAdmin = 'Admin';
}

$pesan = ''; // Variabel untuk pesan notifikasi

// ==============================================
// LOGIKA 1: HAPUS PRODUK (DELETE)
// ==============================================
if (isset($_GET['action']) && $_GET['action'] === 'hapus' && isset($_GET['id'])) {
    $id_hapus = $_GET['id'];

    try {
        // Ambil nama file gambar dulu untuk dihapus dari folder
        $stmt_img = $koneksi->prepare("SELECT gambar FROM products WHERE id = ?");
        $stmt_img->execute([$id_hapus]);
        $data_img = $stmt_img->fetch(PDO::FETCH_ASSOC);

        // Hapus data dari database
        $stmt_hapus = $koneksi->prepare("DELETE FROM products WHERE id = ?");
        $stmt_hapus->execute([$id_hapus]);

        // Hapus file fisik jika ada
        if ($data_img && !empty($data_img['gambar'])) {
            $path_file = __DIR__ . '/../aset/uploads/' . $data_img['gambar'];
            if (file_exists($path_file)) {
                unlink($path_file);
            }
        }

        header("Location: produk-admin.php?pesan=sukses_hapus");
        exit;
    } catch (PDOException $e) {
        $pesan = "<div class='pesan-error'>Gagal menghapus produk. Error: " . $e->getMessage() . "</div>";
    }
}

// ==============================================
// LOGIKA 2: TAMBAH PRODUK (CREATE)
// ==============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah_produk'])) {

    // 1. Ambil data dari form
    $nama_produk = trim($_POST['nama_produk']);
    $deskripsi_singkat = trim($_POST['deskripsi_singkat']);
    $id_kategori = trim($_POST['kategori_produk']);
    $harga = trim($_POST['harga_produk']);
    $deskripsi = trim($_POST['deskripsi_produk']);
    $stok = trim($_POST['stok_produk']);
    $detail_ukuran = trim($_POST['detail_ukuran']);
    $cara_penyimpanan = trim($_POST['cara_penyimpanan']);

    // Ambil data 'warna' (array -> JSON)
    $warna_array = $_POST['warna'] ?? [];
    $warna_json = json_encode($warna_array);

    // Tangkap Checkbox Label (1 atau 0)
    $is_new = isset($_POST['is_new']) ? 1 : 0;
    $is_best_seller = isset($_POST['is_best_seller']) ? 1 : 0;
    $is_discount = isset($_POST['is_discount']) ? 1 : 0;

    // 2. Validasi data dasar
    if (empty($nama_produk) || empty($id_kategori) || empty($harga) || empty($deskripsi) || empty($stok)) {
        $pesan = "<div class='pesan-error'>Semua field wajib diisi.</div>";
    } elseif (empty($warna_array)) {
        $pesan = "<div class='pesan-error'>Minimal pilih satu warna.</div>";
    } else {

        // 3. Proses Upload Gambar Utama
        $nama_file_utama = '';
        $base_unique_id = uniqid(); // ID unik untuk semua gambar produk ini

        if (isset($_FILES['gambar_utama']) && $_FILES['gambar_utama']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['gambar_utama'];
            $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $allowed_ext = ['jpg', 'jpeg', 'png', 'webp'];

            if (in_array($file_ext, $allowed_ext)) {
                if ($file['size'] <= 2000000) { // Max 2MB
                    $nama_file_utama = "produk_" . $base_unique_id . "." . $file_ext;
                    $upload_path = __DIR__ . '/../aset/uploads/' . $nama_file_utama;

                    // Buat folder jika belum ada
                    if (!is_dir(__DIR__ . '/../aset/uploads/')) {
                        mkdir(__DIR__ . '/../aset/uploads/', 0755, true);
                    }

                    if (!move_uploaded_file($file['tmp_name'], $upload_path)) {
                        $pesan = "<div class='pesan-error'>Gagal memindahkan file gambar utama.</div>";
                        $nama_file_utama = '';
                    }
                } else {
                    $pesan = "<div class='pesan-error'>Ukuran file gambar utama terlalu besar (Max 2MB).</div>";
                }
            } else {
                $pesan = "<div class='pesan-error'>Tipe file gambar tidak diizinkan (Hanya JPG, JPEG, PNG, WEBP).</div>";
            }
        }

        // 3b. Proses Upload Gambar Tambahan (Multiple)
        $gambar_tambahan_uploaded = [];

        if (isset($_FILES['gambar_tambahan']) && !empty($_FILES['gambar_tambahan']['name'][0])) {

            $total_tambahan = count($_FILES['gambar_tambahan']['name']);

            for ($i = 0; $i < $total_tambahan; $i++) {

                // abaikan jika file kosong
                if ($_FILES['gambar_tambahan']['error'][$i] !== 0) {
                    continue;
                }

                $file_tmp = $_FILES['gambar_tambahan']['tmp_name'][$i];
                $file_name = $_FILES['gambar_tambahan']['name'][$i];
                $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

                // Validasi ukuran & extensi
                if ($_FILES['gambar_tambahan']['size'][$i] > 2000000) continue;
                if (!in_array($file_ext, ['jpg','jpeg','png','webp'])) continue;

                // nama baru file
                $nama_file_tambahan = "produk_" . $base_unique_id . "_". ($i+1) .".". $file_ext;

                // Path penyimpanan yang benar
                $upload_path_tambahan = __DIR__ . '/../aset/uploads/' . $nama_file_tambahan;

                // pindah file
                if (move_uploaded_file($file_tmp, $upload_path_tambahan)) {
                    $gambar_tambahan_uploaded[] = $nama_file_tambahan;
                }
            }

            // convert array -> JSON untuk disimpan di database
            $gambar_tambahan_json = json_encode($gambar_tambahan_uploaded);

        } else {
            //jika tidak ada upload, simpan array kosong
            $gambar_tambahan_json = json_encode([]);
        }


        // 4. Simpan ke Database
        if (empty($pesan)) {
            try {
                $stmt_simpan = $koneksi->prepare(
                    "INSERT INTO products (nama_produk, deskripsi_singkat, kategori_id, harga, deskripsi, gambar, gambar_tambahan, warna, stok, detail_ukuran, cara_penyimpanan, is_new, is_best_seller, is_discount) 
                    VALUES (:nama, :deskripsi_singkat, :kategori, :harga, :deskripsi, :gambar, :gambar_tambahan, :warna, :stok, :ukuran, :penyimpanan, :is_new, :is_best, :is_disc)"
                );

                $sukses = $stmt_simpan->execute([
                    ':nama' => $nama_produk,
                    ':deskripsi_singkat' => $deskripsi_singkat,
                    ':kategori' => $id_kategori,
                    ':harga' => $harga,
                    ':deskripsi' => $deskripsi,
                    ':gambar' => $nama_file_utama,
                    ':gambar_tambahan' => $gambar_tambahan_json,
                    ':warna' => $warna_json,
                    ':stok' => $stok,
                    ':ukuran' => $detail_ukuran,
                    ':penyimpanan' => $cara_penyimpanan,
                    ':is_new' => $is_new,
                    ':is_best' => $is_best_seller,
                    ':is_disc' => $is_discount
                ]);

                if ($sukses) {
                    header("Location: produk-admin.php?pesan=sukses_tambah");
                    exit;
                } else {
                    $pesan = "<div class='pesan-error'>Gagal menyimpan data produk.</div>";
                }
            } catch (PDOException $e) {
                $pesan = "<div class='pesan-error'>Error Database: " . $e->getMessage() . "</div>";
            }
        }
    }
}

// ==============================================
// LOGIKA 2.5: UPDATE PRODUK (EDIT) -- [DIPERBAIKI]
// ==============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_produk'])) {
    
    // 1. Ambil ID & Data Form Dasar
    $id_produk        = $_POST['id_produk']; 
    $nama_produk      = trim($_POST['nama_produk']);
    $deskripsi_singkat= trim($_POST['deskripsi_singkat']);
    $id_kategori      = trim($_POST['kategori_produk']);
    $harga            = trim($_POST['harga_produk']);
    $deskripsi        = trim($_POST['deskripsi_produk']);
    $stok             = trim($_POST['stok_produk']);
    $detail_ukuran    = trim($_POST['detail_ukuran']);
    $cara_penyimpanan = trim($_POST['cara_penyimpanan']);

    // 2. Ambil Checkbox Label
    $is_new           = isset($_POST['is_new']) ? 1 : 0;
    $is_best_seller   = isset($_POST['is_best_seller']) ? 1 : 0;
    $is_discount      = isset($_POST['is_discount']) ? 1 : 0;

    // 3. Ambil Warna (Array -> JSON)
    $warna_array      = $_POST['warna'] ?? [];
    $warna_json       = json_encode($warna_array);

    // --- AMBIL DATA LAMA DULU ---
    $stmt_old = $koneksi->prepare("SELECT gambar, gambar_tambahan FROM products WHERE id = ?");
    $stmt_old->execute([$id_produk]);
    $data_lama = $stmt_old->fetch(PDO::FETCH_ASSOC);

    // 4. Logika Update Gambar UTAMA
    $final_gambar = $data_lama['gambar']; // Default pakai lama

    if (isset($_FILES['gambar_utama']) && $_FILES['gambar_utama']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['gambar_utama'];
        $ext  = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $nama_file_baru = "produk_" . uniqid() . "." . $ext;
        
        move_uploaded_file($file['tmp_name'], __DIR__ . '/../aset/uploads/' . $nama_file_baru);
        
        // Hapus file lama fisik
        if (!empty($data_lama['gambar']) && file_exists(__DIR__ . '/../aset/uploads/' . $data_lama['gambar'])) {
            unlink(__DIR__ . '/../aset/uploads/' . $data_lama['gambar']);
        }
        $final_gambar = $nama_file_baru;
    }

    // 5. Logika Update Gambar TAMBAHAN (BAGIAN INI YANG HILANG SEBELUMNYA)
    $final_gambar_tambahan = $data_lama['gambar_tambahan']; // Default pakai lama (JSON)

    // Cek apakah user mengupload file baru di input gambar tambahan
    if (isset($_FILES['gambar_tambahan']) && !empty($_FILES['gambar_tambahan']['name'][0])) {
        
        $gambar_tambahan_uploaded = [];
        $total_tambahan = count($_FILES['gambar_tambahan']['name']);
        $base_unique_id = uniqid();

        for ($i = 0; $i < $total_tambahan; $i++) {
            if ($_FILES['gambar_tambahan']['error'][$i] !== 0) continue;

            $file_name = $_FILES['gambar_tambahan']['name'][$i];
            $file_tmp  = $_FILES['gambar_tambahan']['tmp_name'][$i];
            $file_ext  = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

            if (in_array($file_ext, ['jpg','jpeg','png','webp'])) {
                $nama_file_tambahan = "produk_" . $base_unique_id . "_add_". ($i+1) .".". $file_ext;
                $upload_path = __DIR__ . '/../aset/uploads/' . $nama_file_tambahan;

                if (move_uploaded_file($file_tmp, $upload_path)) {
                    $gambar_tambahan_uploaded[] = $nama_file_tambahan;
                }
            }
        }

        // Jika ada yang berhasil diupload, update datanya
        // (Ini akan MENIMPA gambar tambahan lama dengan yang baru)
        if (!empty($gambar_tambahan_uploaded)) {
            $final_gambar_tambahan = json_encode($gambar_tambahan_uploaded);
            
            // Opsional: Hapus gambar tambahan lama dari folder agar tidak menumpuk sampah
            /* $old_gallery = json_decode($data_lama['gambar_tambahan'], true);
            if (is_array($old_gallery)) {
                foreach ($old_gallery as $old_img) {
                    if (file_exists(__DIR__ . '/../aset/uploads/' . $old_img)) {
                        unlink(__DIR__ . '/../aset/uploads/' . $old_img);
                    }
                }
            }
            */
        }
    }

    // 6. Eksekusi Update ke Database
    try {
        // Perhatikan penambahan :g_tambahan di query ini
        $sql_update = "UPDATE products SET 
            nama_produk       = :nama,
            deskripsi_singkat = :d_singkat,
            kategori_id       = :kategori,
            harga             = :harga,
            deskripsi         = :deskripsi,
            stok              = :stok,
            detail_ukuran     = :ukuran,
            cara_penyimpanan  = :penyimpanan,
            warna             = :warna,
            is_new            = :new,
            is_best_seller    = :best,
            is_discount       = :disc,
            gambar            = :gambar,
            gambar_tambahan   = :g_tambahan
            WHERE id          = :id";
        
        $stmt_update = $koneksi->prepare($sql_update);
        $berhasil = $stmt_update->execute([
            ':nama'        => $nama_produk,
            ':d_singkat'   => $deskripsi_singkat,
            ':kategori'    => $id_kategori,
            ':harga'       => $harga,
            ':deskripsi'   => $deskripsi,
            ':stok'        => $stok,
            ':ukuran'      => $detail_ukuran,
            ':penyimpanan' => $cara_penyimpanan,
            ':warna'       => $warna_json,
            ':new'         => $is_new,
            ':best'        => $is_best_seller,
            ':disc'        => $is_discount,
            ':gambar'      => $final_gambar,
            ':g_tambahan'  => $final_gambar_tambahan, // <-- Masukkan data baru
            ':id'          => $id_produk
        ]);

        if ($berhasil) {
            header("Location: produk-admin.php?pesan=sukses_update");
            exit;
        }

    } catch (PDOException $e) {
        $pesan = "<div class='pesan-error'>Gagal Update: " . $e->getMessage() . "</div>";
    }
}

// ==============================================
// LOGIKA 3: PESAN NOTIFIKASI
// ==============================================
if (isset($_GET['pesan'])) {
    if ($_GET['pesan'] === 'sukses_tambah') {
        $pesan = "<div class='pesan-sukses'>Produk baru berhasil ditambahkan!</div>";
    } elseif ($_GET['pesan'] === 'sukses_hapus') {
        $pesan = "<div class='pesan-sukses'>Produk berhasil dihapus.</div>";
    }
}

// ==============================================
// LOGIKA 4: AMBIL DATA UNTUK TAMPILAN (READ)
// ==============================================

// A. Ambil Kategori (untuk Form)
$stmt_kategori = $koneksi->prepare("SELECT * FROM kategori ORDER BY nama_kategori ASC");
$stmt_kategori->execute();
$daftar_kategori_form = $stmt_kategori->fetchAll(PDO::FETCH_ASSOC);

// B. Ambil Warna (untuk Form)
$stmt_warna_form = $koneksi->prepare("SELECT * FROM warna ORDER BY nama_warna ASC");
$stmt_warna_form->execute();
$daftar_warna_form = $stmt_warna_form->fetchAll(PDO::FETCH_ASSOC);

// C. Ambil List Produk (untuk Tabel)
// Join dengan kategori agar bisa menampilkan nama kategori
$stmt_list = $koneksi->prepare(
    "SELECT p.*, k.nama_kategori 
     FROM products p 
     LEFT JOIN kategori k ON p.kategori_id = k.id 
     ORDER BY p.id ASC" // << menunjukkan urutan id saat tampil di preview
);
$stmt_list->execute();
$daftar_produk = $stmt_list->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Admin - Kelola Produk</title>

    <!-- Tailwind CSS (Required by system rules) -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <!-- Google Fonts & Icons -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <style>
        /* =======================================================
           STYLING SISTEM (SIDEBAR, LAYOUT, ETC) - MATCHING WARNA.PHP
           =======================================================
        */
        :root {
            --sidebar-width: 200px;
            --sidebar-collapsed: 64px;
            --bg: #f5f5f5;
            --sidebar-active: #b8927d;
            --logout-color: #F04827;
            --button-success: #388e3c;
            --button-success-hover: #2e7d32;
            --card-radius: 12px;
            --card-padding: 24px;
            --gap: 17px;
            --font-sans: "Poppins", system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;

            /* Warna Action Buttons */
            --btn-edit-bg: #e0f2fe;
            --btn-edit-color: #0288d1;
            --btn-hapus-bg: #fce8e9;
            --btn-hapus-color: #d32f2f;
        }

        /* Basic reset */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0
        }

        html,
        body {
            height: 100%
        }

        body {
            font-family: var(--font-sans);
            background: var(--bg);
            color: #222;
            display: flex;
            align-items: stretch;
            padding: 0;
        }

        /* ---------------- Sidebar ---------------- */
        .sidebar {
            width: var(--sidebar-width);
            background: #fff;
            border-right: 1px solid #ddd;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            padding: 20px 16px;
            transition: width .3s ease;
            min-height: 100vh;
            flex-shrink: 0;
        }

        .sidebar.collapsed {
            width: var(--sidebar-collapsed);
            padding: 18px 8px;
        }

        /* Bagian atas sidebar */
        .sidebar-top {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 12px;
            margin-bottom: 4px !important;
            transition: all 0.25s ease;
        }

        /* Toggle */
        .toggle-btn {
            background: transparent;
            border: none;
            cursor: pointer;
            padding: 6px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            order: 0;
            transition: transform 0.25s ease;
        }

        .toggle-btn .material-symbols-outlined {
            font-size: 26px;
        }

        /* Brand (logo) */
        .brand {
            display: flex;
            align-items: center;
            justify-content: center;
            width: calc(var(--sidebar-width) - 80px);
            height: 80px;
            overflow: hidden;
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .brand img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.06);
        }

        /* Collapsed mode */
        .sidebar.collapsed .sidebar-top {
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            gap: 12px;
            margin-bottom: 10px;
        }

        .sidebar.collapsed .brand {
            width: calc(var(--sidebar-collapsed) - 8px);
            height: 56px;
            border-radius: 8px;
            margin-top: 8px;
            order: 0;
        }

        .sidebar.collapsed .toggle-btn {
            order: 1;
            margin-top: 12px;
            transform: translateY(0);
        }

        .sidebar.collapsed .toggle-btn .material-symbols-outlined {
            font-size: 25px;
        }

        /* Menu */
        .menu {
            margin-top: 2.5rem !important;
            list-style: none;
            width: 100%;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .menu li {
            display: flex;
            align-items: center;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 500;
            transition: background 0.3s;
        }

        .menu li a {
            display: flex;
            align-items: center;
            gap: 10px;
            color: inherit;
            text-decoration: none;
            width: 100%;
            padding: 7px 10px;
            border-radius: 6px;
            transition: background 0.3s ease;
        }

        .menu li a:hover {
            background: #eee;
        }

        .menu li.active a {
            background: var(--sidebar-active);
            color: #2b1f18;
        }

        .menu li .material-symbols-outlined {
            font-size: 20px;
            flex-shrink: 0;
        }

        .sidebar.collapsed .menu {
            gap: 4px;
        }

        .sidebar.collapsed .menu li a {
            justify-content: center;
            padding: 8px;
        }

        .menu .label {
            display: inline-block;
            white-space: nowrap;
            opacity: 1;
            transition: opacity 0.2s;
        }

        .sidebar.collapsed .menu .label {
            display: none;
            opacity: 0;
        }

        .sidebar.collapsed .menu li {
            justify-content: center;
            padding: 10px 6px;
        }

        /* Logout section */
        .logout-wrap {
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: auto;
        }

        .logout-btn {
            position: relative;
            width: 170px;
            height: 40px;
            background: var(--logout-color);
            color: #fff;
            border: 0;
            border-radius: 8px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            text-decoration: none;
            overflow: hidden;
        }

        .logout-btn .logout-text {
            position: absolute;
            left: 55%;
            bottom: 11.5px;
            transform: translateX(-50%);
            white-space: nowrap;
        }

        /* ROTATED LOGOUT ICON (FACING LEFT) */
        .logout-btn .logout-icon {
            font-size: 18px;
            position: absolute;
            left: 14px;
            transform: scaleX(-1);
            /* Membalikkan icon horizontal */
        }

        .sidebar.collapsed .logout-btn {
            width: 48px;
            height: 48px;
            border-radius: 8px;
            justify-content: center;
        }

        .sidebar.collapsed .logout-text {
            display: none;
        }

        .sidebar.collapsed .logout-icon {
            position: static;
            margin: 0;
            transform: scaleX(-1);
            /* Tetap dibalik saat collapsed */
        }

        /* ---------------- Main Content ---------------- */
        .wrapper {
            display: flex;
            width: 100%;
            min-height: 100vh;
        }

        .main-content {
            flex: 1;
            padding: 28px 40px 10px 30px;
            display: flex;
            flex-direction: column;
            gap: 24px;
            overflow-x: hidden;
        }

        /* Header */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .header-title h1 {
            font-size: 40px;
            color: #666;
            margin: 0;
            font-weight: 600;
        }

        .header-title p {
            font-size: 16px;
            color: #888;
            margin-top: 4px;
        }

        /* Pesan Notifikasi */
        .pesan-sukses {
            background: #e0f8e9;
            color: #1a9347;
            padding: 14px 20px;
            border-radius: 8px;
            border-left: 4px solid #1a9347;
            font-weight: 500;
            margin-bottom: 16px;
        }

        .pesan-error {
            background: #ffebee;
            color: #c62828;
            padding: 14px 20px;
            border-radius: 8px;
            border-left: 4px solid #c62828;
            font-weight: 500;
            margin-bottom: 16px;
        }

        /* Card Style */
        .card {
            background: #fff;
            border-radius: var(--card-radius);
            padding: var(--card-padding);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
        }

        /* =======================================================
           STYLING KHUSUS HALAMAN PRODUK
           =======================================================
        */

        /* Page Toggles (Tabs) */
        .page-toggles {
            display: flex;
            gap: 8px;
            border-bottom: 2px solid #ddd;
            /* FIX: Agar garis tidak 100% */
            align-self: flex-start;
        }

        .page-toggles .toggle-btn {
            padding: 10px 16px;
            border: none;
            background: none;
            font-size: 16px;
            font-weight: 500;
            color: #666;
            cursor: pointer;
            border-bottom: 3px solid transparent;
            margin-bottom: -2px;
            transition: color 0.2s, border-color 0.2s;
        }

        .page-toggles .toggle-btn.active {
            color: var(--sidebar-active);
            border-bottom-color: var(--sidebar-active);
        }

        .page-toggles .toggle-btn:hover {
            color: #333;
        }

        /* Content Views */
        .content-view {
            display: none;
            animation: fadeIn 0.3s ease-in-out;
        }

        .content-view.active {
            display: block;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(5px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Table Styling */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        table thead tr {
            background: #fcfcfc;
        }

        table th {
            padding: 14px 16px;
            text-align: left;
            font-size: 12px;
            font-weight: 600;
            color: #666;
            text-transform: uppercase;
            border-bottom: 2px solid #eee;
        }

        table td {
            padding: 14px 16px;
            border-bottom: 1px solid #eee;
            font-size: 14px;
            color: #333;
            vertical-align: middle;
        }

        table tbody tr:hover {
            background: #fafafa;
        }

        /* Thumbnail Gambar di Tabel */
        .table-product-image {
            width: 60px;
            height: 60px;
            border-radius: 8px;
            object-fit: cover;
            border: 1px solid #eee;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            flex-direction: row;
            gap: 6px;
            align-items: center;
        }

        .action-btn {
            padding: 6px 12px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 500;
            font-family: var(--font-sans);
            font-size: 13px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .action-btn.edit {
            background: var(--btn-edit-bg);
            color: var(--btn-edit-color);
        }

        .action-btn.delete {
            background: var(--btn-hapus-bg);
            color: var(--btn-hapus-color);
        }

        .action-btn:hover {
            opacity: 0.8;
        }

        /* Form Styling */
        .form-wrapper {
            max-width: 100%;
        }

        h3.section-title {
            font-size: 18px;
            color: #333;
            margin-bottom: 20px;
            font-weight: 600;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-weight: 500;
            color: #555;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .form-group input[type="text"],
        .form-group input[type="number"],
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 10px 14px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-family: var(--font-sans);
            font-size: 14px;
            transition: border-color 0.3s ease;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--sidebar-active);
        }

        .form-group textarea {
            min-height: 120px;
            resize: vertical;
        }

        /* Grid 2 Kolom untuk Form */
        .form-grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
        }

        @media (max-width: 768px) {
            .form-grid-2 {
                grid-template-columns: 1fr;
            }
        }

        /* Grid Checkbox Warna */
        .checkbox-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 12px;
        }

        .checkbox-item {
            display: flex;
            align-items: center;
            gap: 8px;
            background: #f9f9f9;
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #eee;
            transition: background 0.2s;
        }

        .checkbox-item:hover {
            background: #f0f0f0;
        }

        .checkbox-item input[type="checkbox"] {
            width: 16px;
            height: 16px;
            accent-color: var(--sidebar-active);
            cursor: pointer;
        }

        .checkbox-item label {
            font-weight: 400;
            color: #333;
            margin-bottom: 0;
            cursor: pointer;
            width: 100%;
        }

        /* Area Upload Gambar */
        .upload-area {
            border: 2px dashed #ccc;
            border-radius: 10px;
            padding: 24px;
            text-align: center;
            background: #fdfdfd;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .upload-area:hover {
            border-color: var(--sidebar-active);
            background: #fafafa;
        }

        .upload-area .icon {
            font-size: 40px;
            color: #aaa;
        }

        .upload-area p {
            font-size: 14px;
            color: #888;
            margin-top: 8px;
        }

        /* Hide default file input */
        #gambar_produk_input {
            display: none;
        }

        /* Preview Gambar */
        .image-preview-wrapper {
            margin-top: 16px;
        }

        .preview-image {
            width: 200px;
            height: 200px;
            border-radius: 10px;
            border: 2px solid #ddd;
            object-fit: cover;
            background: #f9f9f9;
            display: none;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .preview-image.active {
            display: block;
        }

        /* Gallery Preview untuk Multiple Images */
        .preview-gallery {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
            gap: 12px;
            margin-top: 16px;
        }

        .preview-gallery-item {
            position: relative;
            width: 100%;
            aspect-ratio: 1;
            border-radius: 8px;
            overflow: hidden;
            border: 2px solid #ddd;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
        }

        .preview-gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .preview-gallery-item .image-number {
            position: absolute;
            top: 8px;
            right: 8px;
            background: rgba(0, 0, 0, 0.7);
            color: white;
            font-size: 11px;
            font-weight: 600;
            padding: 4px 8px;
            border-radius: 4px;
        }

        .preview-gallery-item .remove-preview {
            position: absolute;
            bottom: 8px;
            right: 8px;
            background: #d32f2f;
            color: white;
            border: none;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 16px;
            opacity: 0;
            transition: opacity 0.3s;
        }

        .preview-gallery-item:hover .remove-preview {
            opacity: 1;
        }

        /* Label Produk Checkboxes */
        .product-labels-group {
            margin-top: 15px;
            background: #f9f9f9;
            padding: 15px;
            border-radius: 8px;
            border: 1px solid #eee;
        }

        .product-labels-container {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .label-checkbox {
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            color: #333;
        }

        .label-checkbox input[type="checkbox"] {
            width: 16px;
            height: 16px;
            accent-color: var(--sidebar-active);
        }

        /* Submit Button */
        .btn-simpan {
            padding: 12px 24px;
            background: var(--button-success);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-family: var(--font-sans);
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s ease;
            display: block;
            width: 100%;
            margin-top: 20px;
        }

        .btn-simpan:hover {
            background: var(--button-success-hover);
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <aside id="sidebar" class="sidebar">
            <div class="sidebar-top">
                <button class="toggle-btn" id="toggle-sidebar">
                    <span class="material-symbols-outlined">menu</span>
                </button>
                <div class="brand">
                    <img src="logo-300-x-300.png" alt="Logo Etnapraya" />
                </div>
            </div>

            <ul class="menu">
                <li>
                    <a href="dashboard.php">
                        <span class="material-symbols-outlined">dashboard</span>
                        <span class="label">Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="transaksi.php">
                        <span class="material-symbols-outlined">receipt_long</span>
                        <span class="label">Transaksi</span>
                    </a>
                </li>
                <li>
                    <a href="kategori-pdk.php">
                        <span class="material-symbols-outlined">category</span>
                        <span class="label">Kategori</span>
                    </a>
                </li>
                <li class="active">
                    <a href="produk-admin.php">
                        <span class="material-symbols-outlined">inventory_2</span>
                        <span class="label">Produk</span>
                    </a>
                </li>
                <li>
                    <a href="warna.php">
                        <span class="material-symbols-outlined">palette</span>
                        <span class="label">Warna</span>
                    </a>
                </li>
            </ul>

            <div class="logout-wrap">
                <a href="../logout.php" class="logout-btn" onclick="return confirm('Apakah Anda yakin ingin logout?')">
                    <span class="material-symbols-outlined logout-icon">logout</span>
                    <span class="logout-text">Logout</span>
                </a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Header -->
            <header class="header">
                <div class="header-title">
                    <h1>Produk</h1>
                    <p>Kelola daftar produk Anda</p>
                </div>
            </header>

            <!-- Notification Area -->
            <div id="notification-area">
                <?php echo $pesan; ?>
            </div>

            <!-- Tab Toggles -->
            <div class="page-toggles">
                <button id="btnListView" class="toggle-btn active">List Produk</button>
                <button id="btnFormView" class="toggle-btn">Tambah Produk Baru</button>
            </div>

            <!-- View: List Produk -->
            <div id="viewList" class="content-view active">
                <div class="card">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Gambar</th>
                                <th>Nama Produk</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th style="width: 150px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="productTableBody">
                            <?php if (empty($daftar_produk)): ?>
                                <tr>
                                    <td colspan="6" style="text-align: center; color: #888; padding: 30px;">Belum ada data
                                        produk.</td>
                                </tr>
                            <?php else: ?>
                                <?php $no = 1; ?>
                                <?php foreach ($daftar_produk as $produk): ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td> <!-- perubahannya disini kan? $no++ -->
                                        <td>
                                            <?php if (!empty($produk['gambar'])): ?>
                                                <img src="../aset/uploads/<?php echo htmlspecialchars($produk['gambar']); ?>"
                                                    class="table-product-image"
                                                    alt="<?php echo htmlspecialchars($produk['nama_produk']); ?>">
                                            <?php else: ?>
                                                <span style="color:#999; font-size:12px;">(No Img)</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($produk['nama_produk']); ?></td>
                                        <td><?php echo htmlspecialchars($produk['nama_kategori'] ?? '-'); ?></td>
                                        <td>Rp <?php echo number_format($produk['harga'], 0, ',', '.'); ?></td>
                                        <td>
                                            <div class="action-buttons">
                                                <button type="button" class="action-btn edit" 
                                                    onclick="editProduct(<?php echo htmlspecialchars(json_encode($produk), ENT_QUOTES, 'UTF-8'); ?>)">
                                                    Edit
                                                </button>

                                                <a href="produk-admin.php?action=hapus&id=<?php echo $produk['id']; ?>"
                                                    class="action-btn delete"
                                                    onclick="return confirm('Yakin ingin menghapus produk ini?');">
                                                    Hapus
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- View: Form Tambah Produk -->
            <div id="viewForm" class="content-view">
    <div class="card">
        <div class="form-wrapper">
            <h3 class="section-title">Tambah Produk Baru</h3>

            <form id="productForm" action="produk-admin.php" method="POST" enctype="multipart/form-data">
                
                <input type="hidden" id="id_produk" name="id_produk">

                <div class="form-group">
                    <label for="nama_produk">Nama Produk</label>
                    <input type="text" id="nama_produk" name="nama_produk"
                        placeholder="Contoh: Kemeja Batik Tulis" required>
                </div>

                <div class="form-group">
                    <label for="deskripsi_singkat">Deskripsi Singkat (Subtitle)</label>
                    <input type="text" id="deskripsi_singkat" name="deskripsi_singkat"
                        placeholder="Contoh: Kulit Sapi Asli Premium" required>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label for="kategori_produk">Kategori</label>
                        <select id="kategori_produk" name="kategori_produk" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach ($daftar_kategori_form as $kat): ?>
                                <option value="<?php echo $kat['id']; ?>">
                                    <?php echo htmlspecialchars($kat['nama_kategori']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="harga_produk">Harga</label>
                        <input type="number" id="harga_produk" name="harga_produk"
                            placeholder="Contoh: 250000" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="deskripsi_produk">Deskripsi Lengkap</label>
                    <textarea id="deskripsi_produk" name="deskripsi_produk"
                        placeholder="Jelaskan detail produk di sini..."></textarea>
                </div>

                <div class="form-group">
                    <label for="detail_ukuran">Detail Ukuran</label>
                    <textarea id="detail_ukuran" name="detail_ukuran"
                        placeholder="Contoh: P: 20cm, L: 10cm, T: 15cm"></textarea>
                </div>

                <div class="form-group">
                    <label for="cara_penyimpanan">Cara Penyimpanan</label>
                    <textarea id="cara_penyimpanan" name="cara_penyimpanan"
                        placeholder="Contoh: 1. Simpan di tempat kering..."></textarea>
                </div>

                <div class="form-group">
                    <label for="stok_produk">Stok</label>
                    <input type="number" id="stok_produk" name="stok_produk" placeholder="Contoh: 10" required>
                </div>

                <div class="form-group">
                    <label style="margin-bottom:10px; display:block;">Warna Tersedia</label>
                    <div class="checkbox-grid">
                        <?php if (empty($daftar_warna_form)): ?>
                            <p style="font-size:13px; color:#888;">Belum ada data warna.</p>
                        <?php else: ?>
                            <?php foreach ($daftar_warna_form as $warna): ?>
                                <div class="checkbox-item">
                                    <input type="checkbox" id="warna-<?php echo $warna['id']; ?>" name="warna[]" value="<?php echo $warna['id']; ?>">
                                    <label for="warna-<?php echo $warna['id']; ?>">
                                        <?php echo htmlspecialchars($warna['nama_warna']); ?>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="form-group">
                    <label>Upload Gambar Utama (Wajib saat Tambah Baru)</label>
                    <label for="gambar_utama_input" class="upload-area">
                        <span class="material-symbols-outlined icon">upload_file</span>
                        <p>Klik untuk memilih gambar utama<br>(Max 2MB)</p>
                    </label>
                    <input type="file" id="gambar_utama_input" name="gambar_utama" accept="image/*">

                    <div class="image-preview-wrapper">
                        <img id="preview-utama" src="#" alt="Preview Utama" class="preview-image">
                    </div>
                </div>

                <div class="form-group">
                    <label>Upload Gambar Tambahan (Opsional)</label>
                    <label for="gambar_tambahan_input" class="upload-area">
                        <span class="material-symbols-outlined icon">add_photo_alternate</span>
                        <p>Klik untuk memilih 1-5 gambar tambahan</p>
                    </label>
                    <input type="file" id="gambar_tambahan_input" name="gambar_tambahan[]" accept="image/*" multiple>
                    <div id="preview-tambahan-container" class="preview-gallery"></div>
                </div>

                <div class="form-group product-labels-group">
                    <label style="font-weight:bold; display:block; margin-bottom:10px;">Label Produk:</label>
                    <div class="product-labels-container">
                        <label class="label-checkbox">
                            <input type="checkbox" id="check_new" name="is_new" value="1"> New Arrival
                        </label>
                        <label class="label-checkbox">
                            <input type="checkbox" id="check_best" name="is_best_seller" value="1"> Best Seller
                        </label>
                        <label class="label-checkbox">
                            <input type="checkbox" id="check_disc" name="is_discount" value="1"> Sedang Diskon
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn-simpan" id="btnSubmit" name="tambah_produk">Simpan Produk</button>
            </form>
        </div>
    </div>
</div>
    <script>
        // --- Sidebar Toggle ---
        document.getElementById('toggle-sidebar').addEventListener('click', function () {
            document.querySelector('.sidebar').classList.toggle('collapsed');
        });

        // --- Tab Toggle Logic ---
        const btnListView = document.getElementById('btnListView');
        const btnFormView = document.getElementById('btnFormView');
        const viewList = document.getElementById('viewList');
        const viewForm = document.getElementById('viewForm');

        btnListView.addEventListener('click', () => {
            viewList.classList.add('active');
            viewForm.classList.remove('active');
            btnListView.classList.add('active');
            btnFormView.classList.remove('active');
        });

        btnFormView.addEventListener('click', () => {
            viewList.classList.remove('active');
            viewForm.classList.add('active');
            btnListView.classList.remove('active');
            btnFormView.classList.add('active');
        });

        /* --- Preview Gambar Utama --- */
        const gambarUtamaInput = document.getElementById('gambar_utama_input');
        const previewUtama = document.getElementById('preview-utama');

        gambarUtamaInput.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    previewUtama.src = e.target.result;
                    previewUtama.classList.add('active');
                }
                reader.readAsDataURL(this.files[0]);
            } else {
                previewUtama.src = '#';
                previewUtama.classList.remove('active');
            }
        });

        /* --- Preview Gambar Tambahan (Multiple) --- */
        const gambarTambahanInput = document.getElementById('gambar_tambahan_input');
        const previewTambahanContainer = document.getElementById('preview-tambahan-container');
        let selectedFiles = [];

        gambarTambahanInput.addEventListener('change', function () {
            const files = Array.from(this.files);

            // Validasi: Max 5 files
            if (files.length > 5) {
                alert('Maksimal 5 gambar tambahan!');
                this.value = ''; // Reset input
                return;
            }

            // Clear previous previews
            previewTambahanContainer.innerHTML = '';
            selectedFiles = files;

            // Create preview for each file
            files.forEach((file, index) => {
                const reader = new FileReader();

                reader.onload = function (e) {
                    const previewItem = document.createElement('div');
                    previewItem.className = 'preview-gallery-item';
                    previewItem.innerHTML = `
                <img src="${e.target.result}" alt="Gambar ${index + 2}">
                <span class="image-number">#${index + 2}</span>
            `;
                    previewTambahanContainer.appendChild(previewItem);
                }

                reader.readAsDataURL(file);
            });

            // Show file count
            if (files.length > 0) {
                const fileInfo = document.createElement('p');
                fileInfo.style.cssText = 'color: #388e3c; font-size: 13px; margin-top: 10px; font-weight: 500;';
                fileInfo.textContent = `✓ ${files.length} gambar tambahan dipilih`;
                previewTambahanContainer.appendChild(fileInfo);
            }
        });

        // --- Form Handling for Add/Edit ---
        function editProduct(data) {
        console.log("Data Produk:", data); // Cek di Console

        // 1. Cek Form & Input ID
        const form = document.getElementById('productForm');
        const inpId = document.getElementById('id_produk');
        
        if (!form) { alert("ERROR: Form dengan id='productForm' tidak ditemukan!"); return; }
        if (!inpId) { alert("ERROR: Input Hidden dengan id='id_produk' tidak ditemukan!"); return; }

        // 2. Reset Form
        form.reset();

        // 3. Isi Data
        try {
            inpId.value = data.id;
            document.getElementById('nama_produk').value = data.nama_produk;
            document.getElementById('deskripsi_singkat').value = data.deskripsi_singkat;
            
            // Cek elemen select kategori
            if(document.getElementById('kategori_produk')) {
                document.getElementById('kategori_produk').value = data.kategori_id;
            }

            document.getElementById('harga_produk').value = data.harga;
            document.getElementById('deskripsi_produk').value = data.deskripsi;
            document.getElementById('stok_produk').value = data.stok;
            
            // Handle textarea (kadang null di db bikin error)
            document.getElementById('detail_ukuran').value = data.detail_ukuran || '';
            document.getElementById('cara_penyimpanan').value = data.cara_penyimpanan || '';

            // 4. Handle Checkbox Label
            if(document.getElementById('check_new')) document.getElementById('check_new').checked = (data.is_new == 1);
            if(document.getElementById('check_best')) document.getElementById('check_best').checked = (data.is_best_seller == 1);
            if(document.getElementById('check_disc')) document.getElementById('check_disc').checked = (data.is_discount == 1);

            // 5. Handle Warna
            try {
                // Pastikan data.warna valid JSON, kalau kosong anggap array kosong
                const warnaSelected = data.warna ? JSON.parse(data.warna) : [];
                if (Array.isArray(warnaSelected)) {
                    warnaSelected.forEach(idWarna => {
                        const el = document.getElementById('warna-' + idWarna);
                        if (el) el.checked = true;
                    });
                }
            } catch (e) {
                console.warn("Skip warna: Format JSON warna error atau kosong");
            }

            // 6. Handle Gambar
            if (data.gambar) {
                const imgPreview = document.getElementById('preview-utama');
                if(imgPreview) {
                    imgPreview.src = '../aset/uploads/' + data.gambar;
                    imgPreview.classList.add('active');
                }
            }

            // 7. Update Judul & Tombol (INI YANG SERING ERROR)
            const judul = document.querySelector('.section-title');
            const tombol = document.getElementById('btnSubmit');

            if (!tombol) { alert("ERROR: Tombol dengan id='btnSubmit' tidak ditemukan!"); return; }

            judul.innerText = "Edit Produk: " + data.nama_produk;
            tombol.innerText = "Update Produk";
            tombol.name = "update_produk";

            // 8. Pindah Tab
            // Pastikan variabel viewList/viewForm sudah didefinisikan di script sebelumnya
            if(typeof viewList !== 'undefined') {
                viewList.classList.remove('active');
                viewForm.classList.add('active');
                btnListView.classList.remove('active');
                btnFormView.classList.add('active');
            } else {
                alert("ERROR: Variabel tab (viewList/viewForm) tidak ditemukan!");
            }

        } catch (err) {
            alert("Terjadi Error JavaScript: " + err.message);
            console.error(err);
        }
    }
    </script>
</body>

</html>