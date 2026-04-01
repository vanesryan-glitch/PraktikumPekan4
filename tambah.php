<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$error   = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nim     = trim($_POST['nim']);
    $nama    = trim($_POST['nama']);
    $jurusan = trim($_POST['jurusan']);

    if (empty($nim) || empty($nama) || empty($jurusan)) {
        $error = "Semua field wajib diisi!";
    } else {
        $nim_aman     = mysqli_real_escape_string($koneksi, $nim);
        $nama_aman    = mysqli_real_escape_string($koneksi, $nama);
        $jurusan_aman = mysqli_real_escape_string($koneksi, $jurusan);

        $cek = mysqli_query($koneksi, "SELECT id FROM mahasiswa WHERE nim = '$nim_aman'");
        if (mysqli_num_rows($cek) > 0) {
            $error = "NIM sudah terdaftar!";
        } else {
            $query = "INSERT INTO mahasiswa (nim, nama, jurusan) VALUES ('$nim_aman', '$nama_aman', '$jurusan_aman')";
            if (mysqli_query($koneksi, $query)) {
                header("Location: index.php");
                exit;
            } else {
                $error = "Gagal menyimpan data, coba lagi.";
            }
        }
    }
}

$username = htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mahasiswa - Smart Noted</title>
    <link rel="stylesheet" href="stylee.css">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.7.0/fonts/remixicon.css" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

<!-- NAVBAR -->
<nav>
    <a href="index.php" class="logo">
        <i class="ri-graduation-cap-line"></i>
        <span class="logo-text">Smart Noted</span>
    </a>
    <ul class="navbar">
        <li><a href="index.php">Home</a></li>
        <li><a href="index.php#data">Data Mahasiswa</a></li>
    </ul>
    <div class="main">
        <span class="user"><i class="ri-user-3-fill"></i> <?= $username ?></span>
        <a href="logout.php" class="logout-btn"><i class="ri-logout-box-r-line"></i> Logout</a>
    </div>
</nav>

<!-- FORM SECTION -->
<section class="form-section">
    <div class="form-section-inner">

        <div class="section-header">
            <span class="section-tag">➕ Tambah Data</span>
            <h1 class="section-title">Tambah Mahasiswa Baru</h1>
            <p class="section-sub">Isi form di bawah untuk mendaftarkan mahasiswa baru ke dalam sistem.</p>
        </div>

        <div class="form-card">
            <div class="form-card-header">
                <h3><i class="ri-user-add-line"></i> Form Data Mahasiswa</h3>
                <a href="index.php" class="btn-back-link"><i class="ri-arrow-left-line"></i> Kembali</a>
            </div>

            <?php if ($error): ?>
            <div class="alert-error">
                <i class="ri-error-warning-line"></i> <?= htmlspecialchars($error) ?>
            </div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-grid">
                    <div class="form-group">
                        <label>NIM <span class="req">*</span></label>
                        <div class="input-group">
                            <i class="ri-id-card-line"></i>
                            <input type="text" name="nim" placeholder="Contoh: 2021001"
                                   value="<?= isset($_POST['nim']) ? htmlspecialchars($_POST['nim']) : '' ?>">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Nama Lengkap <span class="req">*</span></label>
                        <div class="input-group">
                            <i class="ri-user-3-line"></i>
                            <input type="text" name="nama" placeholder="Contoh: Budi Santoso"
                                   value="<?= isset($_POST['nama']) ? htmlspecialchars($_POST['nama']) : '' ?>">
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label>Jurusan <span class="req">*</span></label>
                    <div class="input-group">
                        <i class="ri-book-open-line"></i>
                        <input type="text" name="jurusan" placeholder="Contoh: Teknik Informatika"
                               value="<?= isset($_POST['jurusan']) ? htmlspecialchars($_POST['jurusan']) : '' ?>">
                    </div>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn-submit">
                        <i class="ri-save-line"></i> Simpan Data
                    </button>
                    <a href="index.php" class="btn-cancel">
                        <i class="ri-close-line"></i> Batal
                    </a>
                </div>
            </form>
        </div>

    </div>
</section>

<!-- FOOTER -->
<footer class="footer">
    <div class="footer-bottom">
        <p>&copy; 2025 Smart Noted.</p>
    </div>
</footer>

</body>
</html>
