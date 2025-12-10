<?php
// =======================================================
// "SATPAM" + "INISIALISASI"
// =======================================================
require_once __DIR__ . '/../core/init.php';

if (!isUserLoggedIn()) { header('Location: ../login.php'); exit; }
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { header('Location: ../home.php'); exit; }

$namaAdmin = getUserName() ?: 'Admin';

// =======================================================
// OTAK DASHBOARD (PERBAIKAN: ALL TIME DATA)
// =======================================================

// Filter Tanggal (Opsional, hanya jika user memilih bulan di dropdown)
// Jika user tidak pilih bulan, kita set NULL biar query mengambil semua data
$filter_bulan = isset($_GET['start']); 
$start_date   = $_GET['start'] ?? date('Y-m-01');
$end_date     = $_GET['end']   ?? date('Y-m-t');

try {
    // 1. DATA MASTER (Kategori, Produk, Warna)
    $stmt_kat = $koneksi->query("SELECT COUNT(*) FROM kategori");
    $kategori_count = $stmt_kat->fetchColumn();

    $stmt_prod = $koneksi->query("SELECT COUNT(*) FROM products");
    $produk_count = $stmt_prod->fetchColumn();

    $stmt_warna = $koneksi->query("SELECT COUNT(*) FROM warna");
    $warna_count = $stmt_warna->fetchColumn();

    // 2. DATA TRANSAKSI (KEUANGAN)
    // Status yang dianggap SAH jadi duit
    // Perhatikan penulisan: huruf kecil semua, sesuaikan dengan isi database kamu
    $status_sukses = "'paid', 'settlement', 'capture', 'success'";

    if ($filter_bulan) {
        // SKENARIO A: User Memilih Filter Bulan -> Pakai Tanggal
        $sql_pesanan = "SELECT COUNT(*) FROM orders WHERE order_status IN ($status_sukses) AND created_at BETWEEN ? AND ?";
        $sql_uang    = "SELECT SUM(total_price) FROM orders WHERE order_status IN ($status_sukses) AND created_at BETWEEN ? AND ?";
        
        $params = [$start_date . ' 00:00:00', $end_date . ' 23:59:59'];
    } else {
        // SKENARIO B: Default (Baru buka web) -> TAMPILKAN SEMUA (ALL TIME)
        // Kita hapus 'WHERE created_at...' supaya transaksi lama pun muncul
        $sql_pesanan = "SELECT COUNT(*) FROM orders WHERE order_status IN ($status_sukses)";
        $sql_uang    = "SELECT SUM(total_price) FROM orders WHERE order_status IN ($status_sukses)";
        
        $params = []; // Tidak butuh parameter tanggal
    }

    // Eksekusi Query Pesanan
    $stmt_pesanan = $koneksi->prepare($sql_pesanan);
    $stmt_pesanan->execute($params);
    $total_pesanan = $stmt_pesanan->fetchColumn();

    // Eksekusi Query Uang
    $stmt_pendapatan = $koneksi->prepare($sql_uang);
    $stmt_pendapatan->execute($params);
    $total_pendapatan_raw = $stmt_pendapatan->fetchColumn();

    // Format Rupiah
    $total_pendapatan = "Rp " . number_format($total_pendapatan_raw ?? 0, 0, ',', '.');

} catch (PDOException $e) {
    echo "Error DB: " . $e->getMessage();
    $total_pesanan = 0;
    $total_pendapatan = "Rp 0";
}

// Untuk tampilan di HTML Input Date
$start = $filter_bulan ? $start_date : '';
$end   = $filter_bulan ? $end_date   : '';
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Dashboard Admin - Etnapraya</title>
  
  <!-- 1. EXTERNAL RESOURCE: Icon & Font (Wajib) -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <style>
    /* ================= VARIABEL & RESET ================= */
    :root {
      --sidebar-width: 200px;
      --sidebar-collapsed: 64px;
      --bg: #f5f5f5;
      --sidebar-active: #b8927d;
      --logout-color: #F04827;
      --font-sans: "Poppins", system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
      --card-radius: 12px;
      --card-padding: 24px;
      --gap: 17px;
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }
    html, body { height: 100%; }
    
    body {
      font-family: var(--font-sans);
      background: var(--bg);
      display: flex;
      overflow: hidden;
    }

    /* Wrapper Utama */
    .wrapper {
        display: flex;
        width: 100%;
        height: 100vh;
    }

    /* ================= SIDEBAR STYLING (BARU & SERAGAM) ================= */
    .sidebar {
        width: var(--sidebar-width);
        background: #fff;
        border-right: 1px solid #ddd;
        display: flex;
        flex-direction: column;
        padding: 20px 16px;
        transition: width .3s ease;
        height: 100%;
        flex-shrink: 0;
    }

    .sidebar.collapsed {
        width: var(--sidebar-collapsed);
        padding: 18px 8px;
    }

    /* Bagian Atas */
    .sidebar-top {
        display: flex;
        align-items: center;
        justify-content: flex-start;
        gap: 12px;
        margin-bottom: 4px !important; /* Jarak rapat sesuai aslinya */
        transition: all 0.25s ease;
    }

    .toggle-btn {
        background: transparent;
        border: none;
        cursor: pointer;
        padding: 6px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        order: 0;
    }

    .toggle-btn .material-symbols-outlined { font-size: 26px; color: #333; }

    .brand {
        display: flex;
        align-items: center;
        justify-content: center;
        width: calc(var(--sidebar-width) - 80px); /* Ukuran dinamis sesuai aslinya */
        height: 80px;
        overflow: hidden;
        border-radius: 10px;
     }

    .brand img { width: 100%; height: 100%; object-fit: contain; }

    /* Mode Collapsed */
    .sidebar.collapsed .sidebar-top { flex-direction: column; gap: 10px; margin-bottom: 20px; }
    .sidebar.collapsed .brand { width: 40px; height: 40px; order: 0; }
    .sidebar.collapsed .toggle-btn { order: 1; }

        /* Menu List */
        .menu {
            margin-top: 2.5rem !important; /* Jarak atas menu sesuai aslinya */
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
            font-size: 13px; /* Font kembali kecil (13px) */
            font-weight: 500;
            transition: background 0.3s;
        }

    .menu li a {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #222; /* Warna asli (hitam pudar) */
            text-decoration: none;
            width: 100%;
            padding: 7px 10px; /* Padding lebih kecil sesuai aslinya */
            border-radius: 6px;
            transition: background 0.3s ease;
        }

    .menu li a:hover { background: #eee; }

    .menu li.active a {
        background: var(--sidebar-active);
        color: #2b1f18; 
    }

    .menu li .material-symbols-outlined { font-size: 20px; flex-shrink: 0; }
     /* Hide Label saat Collapsed */
        .menu .label { white-space: nowrap; opacity: 1; transition: opacity 0.2s; }
        .sidebar.collapsed .menu .label { display: none; opacity: 0; }
        .sidebar.collapsed .menu li a { justify-content: center; padding: 8px; }
        .sidebar.collapsed .menu li { justify-content: center; padding: 10px 6px; }

    /* Logout */
    .logout-wrap { margin-top: auto; width: 100%; display: flex; justify-content: center; }
    .logout-btn {
            position: relative;
            width: 170px; /* Lebar fix sesuai aslinya */
            height: 40px;
            background: var(--logout-color);
            color: #fff;
            border-radius: 8px;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            overflow: hidden;
        }
    .logout-btn .logout-text { 
            position: absolute; left: 55%; bottom: 11.5px; transform: translateX(-50%); white-space: nowrap; font-size: 14px; 
        }
        
        .logout-btn .logout-icon { 
            font-size: 18px; position: absolute; left: 14px; transform: scaleX(-1); 
        }

        .sidebar.collapsed .logout-btn { width: 48px; height: 48px; }
        .sidebar.collapsed .logout-text { display: none; }
        .sidebar.collapsed .logout-icon { position: static; margin: 0; }

    /* ================= MAIN CONTENT (DASHBOARD SPECIFIC) ================= */
    .main-content {
      flex: 1;
      padding: 30px 40px;
      overflow-y: auto;
      display: flex;
      flex-direction: column;
      gap: 20px;
    }

     /* Header */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

    .page-title h1 {
      font-size: 40px;
      color: #666;
      margin: 0;
      font-weight: 600;
      margin-bottom: 4px;
    }

    .page-title p {
      font-size: 16px;
      color: #888;
    }

    /* Controls (Month Picker) */
    .controls {
      display: flex;
      gap: 16px;
      align-items: center;
      background: #fff;
      padding: 12px 20px;
      border-radius: 10px;
      width: fit-content;
      box-shadow: 0 2px 5px rgba(0,0,0,0.03);
    }

    .month-picker {
      display: flex;
      gap: 10px;
      align-items: center;
    }
    
    .month-picker label { font-weight: 500; font-size: 14px; color: #555; }

    input[type="month"] {
      padding: 6px 12px;
      border-radius: 6px;
      border: 1px solid #ccc;
      font-family: var(--font-sans);
      color: #333;
    }

    .btn-apply {
      padding: 7px 16px;
      border-radius: 6px;
      border: none;
      background: var(--sidebar-active);
      color: #fff;
      cursor: pointer;
      font-weight: 500;
      transition: opacity 0.2s;
    }
    .btn-apply:hover { opacity: 0.9; }

    /* Grid Layout for Cards */
    .grid-row-1 {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: var(--gap);
    }

    .grid-row-2 {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: var(--gap);
    }

    /* Card Styles */
    .card {
      background: #fff;
      padding: var(--card-padding);
      border-radius: var(--card-radius);
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
      display: flex;
      align-items: flex-start; /* Supaya icon di atas */
      gap: 16px;
      position: relative;
      transition: transform 0.2s;
    }

    .card:hover { transform: translateY(-3px); }

    .card .icon-wrap {
      width: 50px;
      height: 50px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 10px;
      background: #f0e7e4; /* Warna background icon */
      flex-shrink: 0;
      color: #b8927d;
    }

    .card .content {
      display: flex;
      flex-direction: column;
      width: 100%;
    }

    .card .big-number {
      font-size: 28px;
      font-weight: 700;
      color: #222;
      margin-bottom: 2px;
    }

    .card .label {
      font-size: 14px;
      color: #777;
      margin-bottom: 12px;
    }

    .detail-link {
      font-size: 13px;
      text-decoration: none;
      color: var(--sidebar-active);
      font-weight: 500;
      align-self: flex-end; /* Link di kanan bawah */
      margin-top: auto;
    }
    .detail-link:hover { text-decoration: underline; }

  </style>
</head>

<body>
  <div class="wrapper">
    
    <!-- SIDEBAR BARU -->
    <aside class="sidebar">
      <div class="sidebar-top">
        <button class="toggle-btn" id="toggle-sidebar">
          <span class="material-symbols-outlined">menu</span>
        </button>
        <div class="brand">
          <img src="logo-300-x-300.png" alt="Logo Perusahaan">
        </div>
      </div>

      <ul class="menu">
        <li class="active">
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
        <li>
          <a href="warna.php">
            <span class="material-symbols-outlined">palette</span>
            <span class="label">Warna</span>
          </a>
        </li>
      </ul>

      <div class="logout-wrap">
        <a href="../logout.php" class="logout-btn" onclick="return confirm('Yakin ingin logout?')">
          <span class="material-symbols-outlined logout-icon">logout</span>
          <span class="logout-text">Logout</span>
        </a>
      </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">
      <header class="header">
        <div class="page-title">
          <h1>Dashboard Admin</h1>
          <p>Ringkasan statistik toko Anda</p>  
        </div>
      </header>

      <div class="controls">
        <div class="month-picker">
          <label for="month">Filter Bulan:</label>
          <input id="month" type="month" />
          <button id="applyMonth" class="btn-apply">Terapkan</button>
        </div>
        
        <div id="currentRange" style="font-size: 13px; color: #666;">
          <?php if ($start && $end): ?>
            Periode: <strong><?php echo date('d M Y', strtotime($start)) . ' - ' . date('d M Y', strtotime($end)); ?></strong>
          <?php else: ?>
            Periode: <strong>Bulan Ini</strong>
          <?php endif; ?>
        </div>
      </div>

      <!-- Baris 1: Statistik Produk -->
      <div class="grid-row-1">
        <!-- Kategori -->
        <div class="card">
          <div class="icon-wrap">
            <span class="material-symbols-outlined">category</span>
          </div>
          <div class="content">
            <div class="big-number"><?php echo $kategori_count; ?></div>
            <div class="label">Total Kategori</div>
            <a class="detail-link" href="kategori-pdk.php">Lihat Detail &gt;</a>
          </div>
        </div>

        <!-- Produk -->
        <div class="card">
          <div class="icon-wrap">
            <span class="material-symbols-outlined">inventory_2</span>
          </div>
          <div class="content">
            <div class="big-number"><?php echo $produk_count; ?></div>
            <div class="label">Total Produk</div>
            <a class="detail-link" href="produk-admin.php">Lihat Detail &gt;</a>
          </div>
        </div>

        <!-- Warna -->
        <div class="card">
          <div class="icon-wrap">
            <span class="material-symbols-outlined">palette</span>
          </div>
          <div class="content">
            <div class="big-number"><?php echo $warna_count; ?></div>
            <div class="label">Varian Warna</div>
            <a class="detail-link" href="warna.php">Lihat Detail &gt;</a>
          </div>
        </div>
      </div>

      <!-- Baris 2: Statistik Keuangan & Transaksi -->
      <div class="grid-row-2">
        <!-- Total Pesanan -->
        <div class="card">
          <div class="icon-wrap" style="background: #e0f2fe; color: #0288d1;">
            <span class="material-symbols-outlined">list_alt</span>
          </div>
          <div class="content">
            <div class="big-number"><?php echo $total_pesanan; ?></div>
            <div class="label">Total Pesanan Masuk</div>
            <a class="detail-link" href="transaksi.php">Lihat Transaksi &gt;</a>
          </div>
        </div>

        <!-- Total Pendapatan -->
        <div class="card">
          <div class="icon-wrap" style="background: #e0f8e9; color: #2e7d32;">
            <span class="material-symbols-outlined">payments</span>
          </div>
          <div class="content">
            <!-- Menampilkan Total Pendapatan (Bisa diganti $total_bulan_ini jika mau yg difilter) -->
            <div class="big-number"><?php echo $total_pendapatan; ?></div>
            <div class="label">Total Pendapatan (Paid)</div>
            <a class="detail-link" href="transaksi.php">Lihat Laporan &gt;</a>
          </div>
        </div>
      </div>

    </main>
  </div>

  <script>
    // --- 1. Logic Toggle Sidebar ---
    document.getElementById('toggle-sidebar').addEventListener('click', function () {
      document.querySelector('.sidebar').classList.toggle('collapsed');
    });

    // --- 2. Logic Date Picker (Bulan) ---
    const monthInput = document.getElementById('month');
    const applyBtn = document.getElementById('applyMonth');

    // Fungsi untuk format angka 2 digit (01, 02, dst)
    function pad(n) { return n < 10 ? '0' + n : n; }

    // Set default value input month saat halaman diload
    (function setDefaultMonth() {
      const urlParams = new URLSearchParams(window.location.search);
      const startParam = urlParams.get('start');
      
      if (startParam) {
        const parts = startParam.split('-');
        if (parts.length >= 2) monthInput.value = parts[0] + '-' + parts[1];
      } else {
        const now = new Date();
        const mm = pad(now.getMonth() + 1);
        const yyyy = now.getFullYear();
        monthInput.value = yyyy + '-' + mm;
      }
    })();

    // Event saat tombol Apply diklik
    applyBtn.addEventListener('click', () => {
      if (!monthInput.value) return;
      
      const [yyyy, mm] = monthInput.value.split('-').map(x => parseInt(x, 10));
      
      // Hitung tanggal awal dan akhir bulan
      const start = `${yyyy}-${pad(mm)}-01`;
      const lastDay = new Date(yyyy, mm, 0).getDate(); // trik dapat tanggal terakhir
      const end = `${yyyy}-${pad(mm)}-${pad(lastDay)}`;
      
      // Reload halaman dengan parameter GET baru
      const url = new URL(window.location.href);
      url.searchParams.set('start', start);
      url.searchParams.set('end', end);
      window.location.href = url.toString();
    });
  </script>
</body>

</html>
<?php
ob_end_flush(); 
?>