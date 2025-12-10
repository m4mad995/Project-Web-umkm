<?php
// =======================================================
// "SATPAM" + "INISIALISASI" VERSI BARU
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

// =======================================================
// Variabel Global
// =======================================================
$namaAdmin = getUserName();
if ($namaAdmin === '') {
    $namaAdmin = 'Admin';
}
$pesan = ''; // Variabel untuk pesan sukses/error

// ==============================================
// LOGIKA 1: HAPUS KATEGORI (DELETE)
// ==============================================
if (isset($_GET['action']) && $_GET['action'] === 'hapus' && isset($_GET['id'])) {
    $id_hapus = $_GET['id'];

    // Validasi sederhana (opsional: cek ketergantungan produk)
    try {
        $stmt_hapus = $koneksi->prepare("DELETE FROM kategori WHERE id = ?");
        $stmt_hapus->execute([$id_hapus]);
        header("Location: kategori-pdk.php?pesan=sukses_hapus");
        exit;
    } catch (PDOException $e) {
        $pesan = "<div class='pesan-error'>Gagal menghapus kategori. Mungkin sedang digunakan oleh produk. Error: " . $e->getMessage() . "</div>";
    }
}

// ==============================================
// LOGIKA 2: TAMBAH KATEGORI (CREATE)
// ==============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah_kategori'])) {
    $nama_kategori = trim($_POST['nama_kategori']);

    if (empty($nama_kategori)) {
        $pesan = "<div class='pesan-error'>Nama kategori tidak boleh kosong.</div>";
    } else {
        // Cek duplikat
        $stmt_cek = $koneksi->prepare("SELECT id FROM kategori WHERE nama_kategori = ?");
        $stmt_cek->execute([$nama_kategori]);

        if ($stmt_cek->fetch()) {
            $pesan = "<div class='pesan-error'>Nama kategori '$nama_kategori' sudah ada.</div>";
        } else {
            // Simpan ke database
            $stmt_simpan = $koneksi->prepare("INSERT INTO kategori (nama_kategori) VALUES (?)");
            if ($stmt_simpan->execute([$nama_kategori])) {
                header("Location: kategori-pdk.php?pesan=sukses_tambah");
                exit;
            } else {
                $pesan = "<div class='pesan-error'>Gagal menyimpan ke database.</div>";
            }
        }
    }
}

// ==============================================
// LOGIKA 3: PESAN NOTIFIKASI (REDIRECT)
// ==============================================
if (isset($_GET['pesan'])) {
    if ($_GET['pesan'] === 'sukses_tambah') {
        $pesan = "<div class='pesan-sukses'>Kategori baru berhasil ditambahkan!</div>";
    } elseif ($_GET['pesan'] === 'sukses_hapus') {
        $pesan = "<div class='pesan-sukses'>Kategori berhasil dihapus.</div>";
    }
}

// ==============================================
// LOGIKA 4: AMBIL DATA KATEGORI (READ)
// ==============================================
$stmt_list = $koneksi->prepare("SELECT * FROM kategori ORDER BY nama_kategori ASC");
$stmt_list->execute();
$daftar_kategori = $stmt_list->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Admin - Kelola Kategori</title>

    <!-- <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script> -->

    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        /* =======================================================
           STYLING SISTEM (SIDEBAR, LAYOUT, ETC)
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

            /* Warna Action Buttons Kategori */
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
           STYLING KHUSUS HALAMAN KATEGORI
           =======================================================
        */

        /* =======================================================
           STYLING KHUSUS TAB / TOGGLE (RESTORED STYLE)
           =======================================================
        */

        /* Container Tab */
        .page-toggles {
            display: flex;
            gap: 8px;
            border-bottom: 2px solid #ddd;
            margin-bottom: 20px;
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

        /* Konten View dengan Animasi Fade */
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

        /* Action Buttons in Table */
        .action-btn {
            padding: 6px 12px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 500;
            font-family: var(--font-sans);
            font-size: 13px;
            margin-right: 6px;
            text-decoration: none;
            display: inline-block;
        }

        .action-btn.delete {
            background: var(--btn-hapus-bg);
            color: var(--btn-hapus-color);
        }

        .action-btn:hover {
            opacity: 0.8;
        }

        .action-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        /* Wrapper untuk membatasi lebar form agar enak dilihat */
        .form-wrapper {
            max-width: 600px; /* Tidak terlalu lebar */
        }

        /* Judul Section (H3) */
        .section-title {
            font-size: 18px;
            color: #333;
            margin-bottom: 20px;
            font-weight: 600;
        }

        /* Group Input */
        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            font-weight: 500;
            color: #555;
            margin-bottom: 8px;
            font-size: 14px;
        }

        /* Input Text Styling */
        .form-group input[type="text"] {
            width: 100%;
            padding: 10px 14px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-family: var(--font-sans);
            font-size: 14px;
            transition: border-color 0.3s ease;
        }

        .form-group input[type="text"]:focus {
            outline: none;
            border-color: var(--sidebar-active); /* Warna brand saat fokus */
        }

        /* Tombol Simpan (Hijau) */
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
            margin-top: 10px;
        }

        .btn-simpan:hover {
            background: var(--button-success-hover);
        }

        h3.section-title {
            font-size: 18px;
            color: #333;
            margin-bottom: 20px;
            font-weight: 600;
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <aside class="sidebar">
            <div class="sidebar-top">
                <button class="toggle-btn" id="toggle-sidebar">
                    <span class="material-symbols-outlined">menu</span>
                </button>
                <div class="brand">
                    <img src="logo-300-x-300.png" alt="Logo Perusahaan" />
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
                <li class="active">
                    <a href="kategori-pdk.php">
                        <span class="material-symbols-outlined">category</span>
                        <span class="label">Kategori</span>
                    </a>
                </li>
                <li>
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

        <main class="main-content">
            <header class="header">
                <div class="header-title">
                    <h1>Kategori Produk</h1>
                    <p>Kelola daftar kategori untuk produk Anda</p>
                </div>
            </header>

            <div id="notification-area">
                <?php echo $pesan; ?>
            </div>

            <div class="page-toggles">
                <button id="btnListView" class="toggle-btn active">List Kategori</button>
                <button id="btnFormView" class="toggle-btn">Tambah Kategori Baru</button>
            </div>

            <div id="viewList" class="content-view active">
                <div class="card">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama Kategori</th>
                                <th style="width: 200px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="categoryTableBody">
                            <?php if (empty($daftar_kategori)): ?>
                                <tr>
                                    <td colspan="3" style="text-align: center; font-style: italic; color: #888;">Belum ada
                                        data kategori.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($daftar_kategori as $kategori): ?>
                                    <tr>
                                        <td><?php echo $kategori['id']; ?></td>
                                        <td><?php echo htmlspecialchars($kategori['nama_kategori']); ?></td>
                                        <td>
                                            <a href="kategori-pdk.php?action=hapus&id=<?php echo $kategori['id']; ?>"
                                                class="action-btn delete"
                                                onclick="return confirm('Yakin ingin menghapus kategori ini?');">
                                                Hapus
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- View: Form Tambah (PHP Form) -->
            <div id="viewForm" class="content-view">
                <div class="card">
                    <div class="form-wrapper">
                        
                        <h3 class="section-title">Tambah Kategori Baru</h3>
                        
                        <!-- Form diarahkan ke halaman ini sendiri dengan method POST -->
                        <form id="categoryForm" action="kategori-pdk.php" method="POST">
                            
                            <div class="form-group">
                                <label for="nama_kategori">Nama Kategori</label>
                                <input type="text" id="nama_kategori" name="nama_kategori" placeholder="Contoh: Sportswear" required>
                            </div>
                            
                            <button type="submit" class="btn-simpan" name="tambah_kategori">Simpan Kategori</button>
                        
                        </form>
                    
                    </div>
                </div>
            </div>
        </main>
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
    </script>
</body>

</html>