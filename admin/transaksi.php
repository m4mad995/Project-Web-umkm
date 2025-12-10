<?php
// =======================================================
// "SATPAM" + "INISIALISASI" VERSI BARU
// =======================================================

// 1. Panggil file init (dari 'admin' naik ke 'pjbl' lalu masuk 'core')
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

// =======================================================
// LOGIKA KHUSUS HALAMAN TRANSAKSI
// =======================================================

// Ambil data transaksi dari tabel 'orders'
try {
    // COMMAND: Mengambil data dari database
    $stmt = $koneksi->query("SELECT * FROM orders ORDER BY created_at DESC");
    $daftar_transaksi = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Gagal mengambil data transaksi: " . $e->getMessage());
}

// COMMAND: Konversi data PHP ke JSON agar bisa dibaca JavaScript
$json_transaksi = json_encode($daftar_transaksi);

?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi - Etnapraya</title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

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

        /* Basic reset */
        * { box-sizing: border-box; margin: 0; padding: 0; }
        html, body { height: 100%; }
        
        body { 
            font-family: var(--font-sans); 
            background: var(--bg); 
            display: flex; 
            overflow: hidden; 
        }

        /* Wrapper Utama */
        .wrapper { display: flex; width: 100%; height: 100vh; }

        /* ================= SIDEBAR ================= */
        .sidebar { width: var(--sidebar-width); background: #fff; border-right: 1px solid #ddd; display: flex; flex-direction: column; padding: 20px 16px; transition: width .3s ease; height: 100%; flex-shrink: 0; }
        .sidebar.collapsed { width: var(--sidebar-collapsed); padding: 18px 8px; }
        
        .sidebar-top { display: flex; align-items: center; justify-content: flex-start; gap: 12px; margin-bottom: 4px !important; transition: all 0.25s ease; }
        .toggle-btn { background: transparent; border: none; cursor: pointer; padding: 6px; display: inline-flex; align-items: center; justify-content: center; order: 0; }
        .toggle-btn .material-symbols-outlined { font-size: 26px; color: #222; }

        .brand { display: flex; align-items: center; justify-content: center; width: calc(var(--sidebar-width) - 80px); height: 80px; overflow: hidden; border-radius: 10px; }
        .brand img { width: 100%; height: 100%; object-fit: contain; }

        .sidebar.collapsed .sidebar-top { flex-direction: column; gap: 12px; margin-bottom: 10px; }
        .sidebar.collapsed .brand { width: calc(var(--sidebar-collapsed) - 8px); height: 56px; margin-top: 8px; order: 0; }
        .sidebar.collapsed .toggle-btn { order: 1; margin-top: 12px; }

        .menu { margin-top: 2.5rem !important; list-style: none; width: 100%; display: flex; flex-direction: column; gap: 6px; }
        .menu li { display: flex; align-items: center; border-radius: 6px; cursor: pointer; font-size: 13px; font-weight: 500; transition: background 0.3s; }
        .menu li a { display: flex; align-items: center; gap: 10px; color: #222; text-decoration: none; width: 100%; padding: 7px 10px; border-radius: 6px; transition: background 0.3s ease; }
        .menu li a:hover { background: #eee; }
        .menu li.active a { background: var(--sidebar-active); color: #2b1f18; }
        .menu li .material-symbols-outlined { font-size: 20px; flex-shrink: 0; }

        .menu .label { white-space: nowrap; opacity: 1; transition: opacity 0.2s; }
        .sidebar.collapsed .menu .label { display: none; opacity: 0; }
        .sidebar.collapsed .menu li a { justify-content: center; padding: 8px; }
        .sidebar.collapsed .menu li { justify-content: center; padding: 10px 6px; }

        .logout-wrap { margin-top: auto; width: 100%; display: flex; justify-content: center; align-items: center; }
        .logout-btn { position: relative; width: 170px; height: 40px; background: var(--logout-color); color: #fff; border-radius: 8px; text-decoration: none; display: flex; align-items: center; justify-content: center; font-weight: 600; overflow: hidden; }
        .logout-btn .logout-text { position: absolute; left: 55%; bottom: 11.5px; transform: translateX(-50%); white-space: nowrap; font-size: 14px; }
        .logout-btn .logout-icon { font-size: 18px; position: absolute; left: 14px; transform: scaleX(-1); }
        .sidebar.collapsed .logout-btn { width: 48px; height: 48px; }
        .sidebar.collapsed .logout-text { display: none; }
        .sidebar.collapsed .logout-icon { position: static; margin: 0; }

        /* ================= MAIN CONTENT ================= */
        .main-content { flex: 1; padding: 28px 40px 10px 30px; display: flex; flex-direction: column; gap: 24px; overflow-y: auto; }
        .page-title h1 { font-size: 40px; color: #666; font-weight: 600; margin-bottom: 0; }
        .page-title p { font-size: 16px; color: #888; margin-top: 4px; }

        /* Controls */
        .search-filter-controls { display: flex; gap: 12px; align-items: center; }
        .search-wrapper { position: relative; }
        .search-wrapper .icon { position: absolute; left: 10px; top: 50%; transform: translateY(-50%); color: #888; font-size: 20px; }
        .search-wrapper input { padding: 8px 12px 8px 36px; border-radius: 8px; border: 2px solid #ddd; width: 300px; }
        .search-wrapper input:focus { border-color: var(--sidebar-active); outline: none; }
        
        /* 1. Wrapper agar tombol dan select bisa menumpuk */
    .filter-wrapper {
        position: relative;
        display: inline-block;
    }

    /* 2. Select Transparan (Ini triknya) */
    .overlay-select {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        opacity: 0; /* TRANSPARAN: Tidak terlihat tapi bisa diklik */
        cursor: pointer;
        z-index: 10; /* Pastikan dia di lapisan paling atas */
    }

    /* 3. Tombol Filter (Style lama kamu + sedikit tambahan) */
    .btn-filter { 
        /* TAMBAHAN PENTING AGAR TUMPUKAN BENAR */
        position: relative;
        z-index: 1; /* Di bawah select */
        
        /* Style asli kamu (Tetap) */
        display: flex; 
        align-items: center; 
        gap: 5px; 
        padding: 8px 16px; 
        border: 1px solid #ddd; 
        background: #fff; 
        border-radius: 8px; 
        cursor: pointer; 
        color: #555; 
        font-family: inherit; 
    }
    
    .btn-filter:hover { background: #f9f9f9; }

        /* Table Styling */
        .table-wrapper { background: #fff; border-radius: var(--card-radius); box-shadow: 0 4px 12px rgba(0,0,0,0.06); overflow-x: auto; }
        table.main-table { width: 100%; border-collapse: collapse; }
        table.main-table th { padding: 14px 16px; text-align: left; font-size: 12px; font-weight: 600; color: #666; text-transform: uppercase; border-bottom: 2px solid #eee; background: #fcfcfc; }
        table.main-table td { padding: 14px 16px; border-bottom: 1px solid #eee; font-size: 14px; color: #333; vertical-align: middle; }
        
        .status-badge { padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; display: inline-block; }
        .status-paid { background: #e0f8e9; color: #1a9347; }
        .status-pending { background: #fff7e0; color: #f57c00; }
        .status-failed { background: #ffebeb; color: #d32f2f; }
        
        .action-btn { padding: 6px 12px; border: 1px solid #ccc; border-radius: 6px; font-size: 13px; text-decoration: none; color: #333; transition: all 0.2s; }
        .action-btn:hover { background: #eee; }
        
        /* --- CARI BAGIAN .pagination LAMA, GANTI DENGAN INI --- */

.pagination {
    display: flex; /* Mengaktifkan tampilan flex agar tombol berjejer */
    justify-content: center;
    gap: 8px;
    padding-top: 20px;
    align-items: center;
    position: relative;
}

.pagination button {
    padding: 6px 12px;
    border: 1px solid #ddd;
    background: #fff;
    cursor: pointer;
    border-radius: 6px;
    color: #555;
    transition: all 0.2s;
    font-family: var(--font-sans); /* Mengikut font website kamu */
}

.pagination button:hover {
    background: #f0f0f0;
}

.pagination button.active {
    background: var(--sidebar-active); /* Mengikut warna tema coklat kamu */
    color: #fff;
    border-color: var(--sidebar-active);
}

.pagination button:disabled {
    background: #eee;
    color: #aaa;
    cursor: not-allowed;
}

.pagination-info {
    margin-right: 15px;
    font-size: 13px;
    color: #888;
}

/* Style Tambahan untuk Dropdown Filter Baru */
.select-filter {
    padding: 8px 12px;
    border-radius: 8px;
    border: 2px solid #ddd;
    background: #fff;
    color: #555;
    cursor: pointer;
    outline: none;
    font-family: var(--font-sans);
    height: 40px; /* Samakan tinggi dengan input search */
}

.select-filter:focus {
    border-color: var(--sidebar-active);
}

        /* Style untuk pesan tidak ditemukan */
        .no-data-msg { text-align: center; padding: 30px; color: #888; font-style: italic; }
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
                <li class="active">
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
                <a href="../logout.php" class="logout-btn" onclick="return confirm('Apakah Anda yakin ingin logout?')">
                    <span class="material-symbols-outlined logout-icon">logout</span>
                    <span class="logout-text">Logout</span>
                </a>
            </div>
        </aside>

        <main class="main-content">
            <div class="page-title">
                <h1>Manajemen Transaksi</h1>
                <p>Halaman Khusus Untuk Transaksi</p>
            </div>

            <div class="search-filter-controls">
                <div class="search-wrapper">
                    <span class="material-symbols-outlined icon">search</span>
                    <input type="search" id="searchInput" placeholder="Cari ID Order, Nama, Status...">
                </div>
                <div class="filter-wrapper">
        <button class="btn-filter" id="btnVisual">
            <span class="material-symbols-outlined" style="font-size:20px;">filter_list</span>
            <span id="labelFilter">Filter</span> 
        </button>

        <select id="filterStatus" class="overlay-select">
            <option value="all">Semua Status</option>
            <option value="paid">Paid / Sukses</option>
            <option value="pending">Pending</option>
            <option value="failed">Failed / Cancel</option>
        </select>
    </div>
            </div>

            <div class="table-wrapper">
                <table class="main-table">
                    <thead>
                        <tr>
                            <th>ID Order</th>
                            <th>Customer</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tabelBody">
                        </tbody>
                </table>
            </div>

            <div class="pagination" id="paginationControls">
            </div>
        </main>
    </div>

   <script>
    // === 1. TOGGLE SIDEBAR (TETAP) ===
    document.getElementById('toggle-sidebar').addEventListener('click', function () {
        document.querySelector('.sidebar').classList.toggle('collapsed');
    });

    // === 2. DATA UTAMA ===
    const rawData = <?php echo $json_transaksi; ?>;
    
    // State Management
    let state = {
        data: rawData,
        filteredData: rawData,
        currentPage: 1,
        rowsPerPage: 5,        // Limit 5 baris
        filterStatus: 'all',   // Filter aktif
        searchKeyword: ''
    };

    // Elemen HTML
    const elTabelBody = document.getElementById('tabelBody');
    const elPagination = document.getElementById('paginationControls');
    const inpSearch = document.getElementById('searchInput');
    
    // Elemen Filter (Overlay & Visual)
    const inpFilter = document.getElementById('filterStatus'); // Select transparan
    const labelFilter = document.getElementById('labelFilter'); // Teks tombol visual

    // === HELPER FUNCTIONS ===
    const formatRupiah = (angka) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(angka);
    
    const formatDate = (dateString) => {
        const date = new Date(dateString);
        return date.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' }) + ' ' +
               date.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }).replace('.', ':');
    };

    const getStatusBadge = (status) => {
        let cssClass = 'status-pending';
        // Pastikan status ada nilainya untuk menghindari error jika null
        const s = (status || '').toLowerCase(); 
        
        // TAMBAHKAN 'paid' DI SINI
        if (['paid', 'settlement', 'capture', 'success'].includes(s)) {
            cssClass = 'status-paid';
        } else if (['failed', 'deny', 'expire', 'cancel', 'failure'].includes(s)) {
            cssClass = 'status-failed';
        }
        
        return `<span class="status-badge ${cssClass}">${status ? status.toUpperCase() : 'UNKNOWN'}</span>`;
    };

    // === LOGIKA FILTER UTAMA ===
    function applyFilters() {
        state.currentPage = 1; 

        const keyword = state.searchKeyword.toLowerCase();
        const statusFilter = state.filterStatus;

        state.filteredData = state.data.filter(row => {
            // Cek Keyword
            const searchString = `${row.order_id_midtrans} ${row.nama_penerima} ${row.order_status}`.toLowerCase();
            const matchKeyword = searchString.includes(keyword);

            // Cek Status Dropdown
            let matchStatus = true;
            
            // Pastikan row.order_status tidak null
            const s = (row.order_status || '').toLowerCase();
            
            if (statusFilter === 'paid') {
                // PERBAIKAN: Tambahkan 'paid' ke dalam array ini
                matchStatus = ['paid', 'settlement', 'capture', 'success'].includes(s);
            } else if (statusFilter === 'pending') {
                matchStatus = ['pending'].includes(s);
            } else if (statusFilter === 'failed') {
                matchStatus = ['failed', 'deny', 'expire', 'cancel', 'failure'].includes(s);
            }

            return matchKeyword && matchStatus;
        });

        renderTable();
        renderPagination();
    }

    // === RENDER TABEL ===
    function renderTable() {
        elTabelBody.innerHTML = '';
        if (state.filteredData.length === 0) {
            elTabelBody.innerHTML = `<tr><td colspan="6" class="no-data-msg">Data tidak ditemukan.</td></tr>`;
            return;
        }

        const start = (state.currentPage - 1) * state.rowsPerPage;
        const end = start + state.rowsPerPage;
        const paginatedData = state.filteredData.slice(start, end);

        paginatedData.forEach(row => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td><strong>#${row.order_id_midtrans}</strong></td>
                <td>${row.nama_penerima || 'Guest'}</td>
                <td>${formatDate(row.created_at)}</td>
                <td>${formatRupiah(row.total_price)}</td>
                <td>${getStatusBadge(row.order_status)}</td>
                <td><a href="detail_transaksi.php?id=${row.id}" class="action-btn">Detail</a></td>
            `;
            elTabelBody.appendChild(tr);
        });
    }

    // === RENDER PAGINATION ===
    function renderPagination() {
        elPagination.innerHTML = '';
        const totalRows = state.filteredData.length;
        const totalPages = Math.ceil(totalRows / state.rowsPerPage);

        if (totalRows === 0) return;

        const startInfo = ((state.currentPage - 1) * state.rowsPerPage) + 1;
        const endInfo = Math.min(startInfo + state.rowsPerPage - 1, totalRows);
        
        const infoSpan = document.createElement('span');
        infoSpan.className = 'pagination-info';
        infoSpan.textContent = `Menampilkan ${startInfo}-${endInfo} dari ${totalRows} data`;
        elPagination.appendChild(infoSpan);

        const btnContainer = document.createElement('div');
        btnContainer.style.display = 'flex';
        btnContainer.style.gap = '5px';

        const createBtn = (text, onClick, disabled = false, active = false) => {
            const btn = document.createElement('button');
            btn.innerHTML = text;
            btn.disabled = disabled;
            if (active) btn.classList.add('active');
            btn.onclick = onClick;
            return btn;
        };

        btnContainer.appendChild(createBtn('&laquo;', () => {
            if(state.currentPage > 1) { state.currentPage--; renderTable(); renderPagination(); }
        }, state.currentPage === 1));

        for (let i = 1; i <= totalPages; i++) {
            btnContainer.appendChild(createBtn(i, () => {
                state.currentPage = i; renderTable(); renderPagination();
            }, false, i === state.currentPage));
        }

        btnContainer.appendChild(createBtn('&raquo;', () => {
            if(state.currentPage < totalPages) { state.currentPage++; renderTable(); renderPagination(); }
        }, state.currentPage === totalPages));

        elPagination.appendChild(btnContainer);
    }

    // === EVENT LISTENERS ===
    
    // 1. Search Listener
    inpSearch.addEventListener('input', (e) => { 
        state.searchKeyword = e.target.value; 
        applyFilters(); 
    });
    
    // 2. Filter Listener (LOGIKA VISUAL CHANGE)
    inpFilter.addEventListener('change', (e) => { 
        // A. Set logic filter
        state.filterStatus = e.target.value; 
        
        // B. Ubah Teks di Tombol Visual agar sesuai pilihan
        //    (Opsional: kamu bisa tetap biarkan tulisan 'Filter' saja jika mau)
        const selectedText = e.target.options[e.target.selectedIndex].text;
        
        // Kalau pilih 'Semua Status', balikkan teks jadi 'Filter'
        // Kalau pilih lain, ganti jadi nama statusnya (Misal: 'Paid / Sukses')
        if (state.filterStatus === 'all') {
            labelFilter.innerText = "Filter";
        } else {
            // Kita potong biar gak kepanjangan, misal ambil kata depannya saja
            if(state.filterStatus === 'paid') labelFilter.innerText = "Paid";
            else if(state.filterStatus === 'pending') labelFilter.innerText = "Pending";
            else if(state.filterStatus === 'failed') labelFilter.innerText = "Failed";
        }

        applyFilters(); 
    });

    // Jalankan Pertama Kali
    applyFilters();
</script>
</body>

</html>
<?php
ob_end_flush(); 
?>