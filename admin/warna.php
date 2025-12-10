<?php
// =======================================================
// "SATPAM" + "INISIALISASI"
// =======================================================
require_once __DIR__ . '/../core/init.php';

// Cek login
if (!isUserLoggedIn()) {
    header('Location: ../login.php');
    exit;
}

// Cek role admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../home.php');
    exit;
}

// Ambil nama admin
$namaAdmin = getUserName();
if ($namaAdmin === '') {
    $namaAdmin = 'Admin';
}

// =======================================================
// OTAK HALAMAN (CRUD)
// =======================================================

$pesan = ''; // Variabel untuk pesan sukses/error

// ----------------------------------------------
// OTAK 1: HAPUS WARNA (DELETE)
// ----------------------------------------------
if (isset($_GET['action']) && $_GET['action'] === 'hapus' && isset($_GET['id'])) {
    $id_hapus = $_GET['id'];
    
    // Validasi: Apakah warna ini dipakai di produk? (Opsional tapi disarankan)
    // $stmt_cek = $koneksi->prepare("SELECT COUNT(*) FROM products WHERE JSON_CONTAINS(warna, ?)");
    // $stmt_cek->execute([json_encode($id_hapus)]);
    // $jumlah_produk = $stmt_cek->fetchColumn();
    // if ($jumlah_produk > 0) {
    //     // Sebaiknya jangan dihapus jika masih dipakai
    //     header("Location: warna.php?pesan=gagal_hapus");
    //     exit;
    // }

    // Jika aman, lanjutkan hapus
    try {
        $stmt_hapus = $koneksi->prepare("DELETE FROM warna WHERE id = ?");
        $stmt_hapus->execute([$id_hapus]);
        header("Location: warna.php?pesan=sukses_hapus");
        exit;
    } catch (PDOException $e) {
        $pesan = "<div class='pesan-error'>Gagal menghapus warna. Error: " . $e->getMessage() . "</div>";
    }
}

// ----------------------------------------------
// OTAK 2: TAMBAH WARNA (CREATE)
// ----------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah_warna'])) {
    $nama_warna = trim($_POST['nama_warna']);
    $kode_hex = trim($_POST['kode_hex']);

    // Validasi
    if (empty($nama_warna) || empty($kode_hex)) {
        $pesan = "<div class='pesan-error'>Nama warna dan Kode Hex wajib diisi.</div>";
    } elseif (!preg_match('/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/', $kode_hex)) {
        $pesan = "<div class='pesan-error'>Format Kode Hex salah. Gunakan format #FF0000 atau #F00.</div>";
    } else {
        // Cek duplikat
        try {
            $stmt_cek = $koneksi->prepare("SELECT id FROM warna WHERE nama_warna = ? OR kode_hex = ?");
            $stmt_cek->execute([$nama_warna, $kode_hex]);
            if ($stmt_cek->fetch()) {
                $pesan = "<div class='pesan-error'>Nama warna atau Kode Hex ini sudah ada.</div>";
            } else {
                // Simpan ke database
                $stmt_simpan = $koneksi->prepare("INSERT INTO warna (nama_warna, kode_hex) VALUES (?, ?)");
                $stmt_simpan->execute([$nama_warna, $kode_hex]);
                header("Location: warna.php?pesan=sukses_tambah");
                exit;
            }
        } catch (PDOException $e) {
            $pesan = "<div class='pesan-error'>Error Database: " . $e->getMessage() . "</div>";
        }
    }
}

// ----------------------------------------------
// Logika pesan notifikasi (setelah redirect)
// ----------------------------------------------
if (isset($_GET['pesan'])) {
    if ($_GET['pesan'] === 'sukses_tambah') {
        $pesan = "<div class='pesan-sukses'>Warna baru berhasil ditambahkan!</div>";
    } elseif ($_GET['pesan'] === 'sukses_hapus') {
        $pesan = "<div class='pesan-sukses'>Warna berhasil dihapus.</div>";
    } elseif ($_GET['pesan'] === 'gagal_hapus') {
        $pesan = "<div class='pesan-error'>Gagal menghapus! Warna ini masih digunakan oleh produk.</div>";
    }
}

// ----------------------------------------------
// OTAK 3: AMBIL DATA WARNA (READ)
// ----------------------------------------------
$stmt_list = $koneksi->prepare("SELECT * FROM warna ORDER BY id ASC");
$stmt_list->execute();
$daftar_warna = $stmt_list->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Admin - Kelola Warna</title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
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
            font-size: 13.2px;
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
        }

        .sidebar.collapsed .menu .label {
            display: none;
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
        }

        .logout-btn .logout-icon {
            font-size: 18px;
            position: absolute;
            left: 14px;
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

        /* Page Content - 2 Column Layout */
        .page-content {
            display: flex;
            gap: 24px;
            align-items: flex-start;
        }

        .form-container {
            flex: 1;
            min-width: 300px;
        }

        .list-container {
            flex: 2;
            min-width: 500px;
        }

        /* Card Style */
        .card {
            background: #fff;
            border-radius: var(--card-radius);
            padding: var(--card-padding);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
        }

        .card h3 {
            font-size: 18px;
            color: #333;
            margin-bottom: 20px;
            font-weight: 600;
        }

        /* Form Styling */
        .form-wrapper {
            flex: 1;
            min-width: 300px;
            /* height: fit-content; */
            align-self: flex-start;
        }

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
            border-color: var(--sidebar-active);
        }

        /* Color Input Wrapper */
        .color-input-wrapper {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .color-input-wrapper input[type="text"] {
            flex-grow: 1;
        }

        .color-input-wrapper input[type="color"] {
            width: 50px;
            height: 44px;
            padding: 2px;
            border: 2px solid #ddd;
            border-radius: 8px;
            cursor: pointer;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }

        .color-input-wrapper input[type="color"]:hover {
            border-color: var(--sidebar-active);
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.12);
        }

        /* Button Simpan */
        .btn-simpan {
            width: 100%;
            padding: 12px 20px;
            background: var(--button-success);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-family: var(--font-sans);
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s ease;
            margin-top: 10px;
        }

        .btn-simpan:hover {
            background: var(--button-success-hover);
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

        /* Color Preview */
        .color-preview {
            width: 28px;
            height: 28px;
            border-radius: 6px;
            border: 2px solid #ddd;
            display: inline-block;
            vertical-align: middle;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        /* Button Aksi */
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
    transition: all 0.2s;
}

    .action-btn.delete {
        background: var(--btn-hapus-bg);
        color: var(--btn-hapus-color);
        border: 1px solid transparent; /* Opsional, biar rapi */
    }

    .action-btn:hover {
        opacity: 0.8;
    }

        /* Empty State */
        table tbody tr td[colspan] {
            text-align: center;
            color: #999;
            padding: 40px 20px;
            font-style: italic;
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
                <li>
                    <a href="produk-admin.php">
                        <span class="material-symbols-outlined">inventory_2</span>
                        <span class="label">Produk</span>
                    </a>
                </li>
                <li class="active">
                    <a href="warna.php">
                        <span class="material-symbols-outlined">palette</span>
                        <span class="label">Warna</span>
                    </a>
                </li>
            </ul>

            <div class="logout-wrap">
                <a href="../logout.php" class="logout-btn"
                    onclick="return confirm('Apakah Anda yakin ingin logout?')">
                    <span class="material-symbols-outlined logout-icon">logout</span>
                    <span class="logout-text">Logout</span>
                </a>
            </div>
        </aside>

        <main class="main-content">
            <header class="header">
                <div class="header-title">
                    <h1>Kelola Varian Warna</h1>
                </div>
            </header>

            <?php echo $pesan; ?>

            <div class="page-content">

                <div class="form-container card">
                    <div class="form-wrapper">
                        <h3>Tambah Warna Baru</h3>
                        <form action="warna.php" method="POST">
                            <div class="form-group">
                                <label for="nama_warna">Nama Warna</label>
                                <input type="text" id="nama_warna" name="nama_warna" placeholder="Contoh: Biru Navy"
                                    required>
                            </div>
                            <div class="form-group">
                                <label for="kode_hex">Kode Hex</label>
                                <div class="color-input-wrapper">
                                    <input type="text" id="kode_hex" name="kode_hex" placeholder="Contoh: #000080"
                                        required>
                                    <input type="color" id="color_picker" value="#FFFFFF">
                                </div>
                            </div>
                            <button type="submit" class="btn-simpan" name="tambah_warna">Simpan Warna</button>
                        </form>
                    </div>
                </div>

                <div class="list-container card">
                    <h3>List Warna</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama Warna</th>
                                <th>Kode Hex</th>
                                <th>Preview</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($daftar_warna)): ?>
                                <tr>
                                    <td colspan="5">Belum ada data warna.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($daftar_warna as $warna): ?>
                                    <tr>
                                        <td><?php echo $warna['id']; ?></td>
                                        <td><?php echo htmlspecialchars($warna['nama_warna']); ?></td>
                                        <td><?php echo htmlspecialchars($warna['kode_hex']); ?></td>
                                        <td>
                                            <span class="color-preview"
                                                style="background-color: <?php echo htmlspecialchars($warna['kode_hex']); ?>;"></span>
                                        </td>
                                        <td>
                                            <a href="warna.php?action=hapus&id=<?php echo $warna['id']; ?>"
                                                class="action-btn delete"
                                                onclick="return confirm('Yakin ingin menghapus warna ini?');">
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
        </main>
    </div>

    <script>
        // --- Sidebar Toggle ---
        document.getElementById('toggle-sidebar').addEventListener('click', function () {
            document.querySelector('.sidebar').classList.toggle('collapsed');
        });

        // --- Color Picker ---
        const colorPicker = document.getElementById('color_picker');
        const hexInput = document.getElementById('kode_hex');

        // Saat color picker diubah, update input text
        colorPicker.addEventListener('input', function () {
            hexInput.value = this.value.toUpperCase();
        });

        // Saat input text diubah, update color picker
        hexInput.addEventListener('input', function () {
            // Cek jika formatnya valid sebelum di-update
            if (/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/.test(this.value)) {
                colorPicker.value = this.value;
            }
        });
    </script>
</body>

</html>