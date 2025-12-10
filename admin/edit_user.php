<?php
// =======================================================
// "SATPAM" + "INISIALISASI"
// =======================================================
require_once __DIR__ . '/../core/init.php';

if (!isUserLoggedIn()) {
    header('Location: ../login.php');
    exit;
}

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../home.php');
    exit;
}

// =Im=n=a=A=d=m=in=u=n=t=u=k=s=a=p=a=a=n
$namaAdmin = getUserName();
if ($namaAdmin === '')
    $namaAdmin = 'Admin';

// =======================================================
// LOGIKA UTAMA (GET DATA & UPDATE DATA)
// =======================================================

$user = null; // Variabel untuk menampung data user
$error = '';
$user_id = $_GET['id'] ?? null; // Ambil ID dari URL (?id=...)

// --- 1. AMBIL DATA SAAT HALAMAN DIBUKA (METODE GET) ---
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    if (!$user_id) {
        // Jika tidak ada ID di URL, tendang kembali
        header('Location: kelola_user.php');
        exit;
    }

    try {
        // Ambil data user yang spesifik berdasarkan ID
        $stmt = $koneksi->prepare("SELECT id, nama, email, role FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            // Jika ID tidak ditemukan di DB, tendang kembali
            header('Location: kelola_user.php');
            exit;
        }

    } catch (PDOException $e) {
        die("Error mengambil data: " . $e->getMessage());
    }
}

// --- 2. PROSES UPDATE SAAT FORM DISUBMIT (METODE POST) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil data dari form yang disubmit
    $user_id = $_POST['user_id'] ?? null;
    $new_role = $_POST['role'] ?? null;

    if (!$user_id || !$new_role) {
        $error = "Terjadi kesalahan, ID user atau role tidak ditemukan.";
    } else {
        try {
            // Jalankan query UPDATE
            $stmt = $koneksi->prepare("UPDATE users SET role = ? WHERE id = ?");
            $stmt->execute([$new_role, $user_id]);

            // Jika berhasil, JANGAN tampilkan HTML,
            // tapi langsung redirect (arahkan) kembali ke halaman daftar
            header('Location: kelola_user.php');
            exit;

        } catch (PDOException $e) {
            $error = "Gagal memperbarui role: " . $e->getMessage();
            // Jika gagal, kita perlu ambil data user lagi untuk ditampilkan di form
            $stmt = $koneksi->prepare("SELECT id, nama, email, role FROM users WHERE id = ?");
            $stmt->execute([$user_id]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
        }
    }
}

// Jika $user masih null (karena proses POST gagal sebelum $user di-fetch),
// dan $user_id ada, fetch data user
if ($user === null && $user_id) {
    try {
        $stmt = $koneksi->prepare("SELECT id, nama, email, role FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        die("Error mengambil data: " . $e->getMessage());
    }
}

// Jika user tetap tidak ditemukan, kembali
if ($user === null) {
    header('Location: kelola_user.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Role User - Dashboard Admin</title>

    <style>
        body {
            font-family: sans-serif;
            margin: 20px;
        }

        .form-container {
            max-width: 500px;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        .form-group p {
            margin: 0;
            padding: 10px;
            background-color: #f9f9f9;
            border: 1px solid #eee;
            border-radius: 4px;
        }

        .form-group select,
        .form-group button {
            width: 100%;
            padding: 10px;
            font-size: 16px;
            border-radius: 4px;
            border: 1px solid #ccc;
        }

        .form-group button {
            background-color: #007bff;
            color: white;
            cursor: pointer;
            border: none;
        }

        .form-group button:hover {
            background-color: #0056b3;
        }

        .msg-error {
            color: red;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

    <header>
        <h1>Dashboard Admin: Edit Role User</h1>
        <p>Halo, <?php echo htmlspecialchars($namaAdmin); ?>!</p>
        <nav>
            <a href="kelola_user.php">Kembali ke Daftar User</a> |
            <a href="../logout.php">Logout</a>
        </nav>
    </header>

    <hr>

    <main>
        <div class="form-container">
            <h2>Edit Role untuk <?php echo htmlspecialchars($user['nama']); ?></h2>

            <?php if ($error): ?>
                <p class="msg-error"><?php echo $error; ?></p>
            <?php endif; ?>

            <form action="edit_user.php" method="POST">

                <input type="hidden" name="user_id" value="<?php echo htmlspecialchars($user['id']); ?>">

                <div class="form-group">
                    <label>Nama User</label>
                    <p><?php echo htmlspecialchars($user['nama']); ?></p>
                </div>

                <div class="form-group">
                    <label>Email User</label>
                    <p><?php echo htmlspecialchars($user['email']); ?></p>
                </div>

                <div class="form-group">
                    <label for="role">Role Saat Ini</label>
                    <select id="role" name="role">
                        <option value="user" <?php if ($user['role'] === 'user')
                            echo 'selected'; ?>>
                            User
                        </option>
                        <option value="admin" <?php if ($user['role'] === 'admin')
                            echo 'selected'; ?>>
                            Admin
                        </option>
                    </select>
                </div>

                <div class="form-group">
                    <button type="submit">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </main>

</body>

</html>