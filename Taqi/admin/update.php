<?php
session_start();
include __DIR__ . '/../koneksi.php';

// 1. Proteksi Halaman Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("Location: ./auth/login.php");
    exit();
}

// 2. Validasi Parameter ID dari URL
if (!isset($_GET['id'])) {
    header("Location: ./dashboard.php");
    exit();
}

$id = mysqli_real_escape_string($koneksi, $_GET['id']);

// 3. Proses Update Data (Aman dari SQL Injection)
if (isset($_POST['update'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $angkatan = mysqli_real_escape_string($koneksi, $_POST['angkatan']);
    $jurusan = mysqli_real_escape_string($koneksi, $_POST['jurusan']);

    $sql = "UPDATE alumni SET 
            nama='$nama',
            angkatan='$angkatan',
            jurusan='$jurusan'
            WHERE id_alumni='$id'";

    mysqli_query($koneksi, $sql);
    header("Location: ./dashboard.php");
    exit();
}

// 4. Ambil Data Alumni yang Akan Diedit
$query = mysqli_query($koneksi, "SELECT * FROM alumni WHERE id_alumni='$id'");
$data = mysqli_fetch_assoc($query);

// Jika ID tidak ditemukan di database, tendang kembali ke dashboard
if (!$data) {
    header("Location: ./dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update - Manajemen Data Alumni</title>
    <!-- Menghubungkan ke file CSS eksternal yang sama -->
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <main class="main-form-container">

        <!-- Tombol Kembali -->
        <div class="back-link-wrapper">
            <a href="./dashboard.php" class="btn-back">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m15 18-6-6 6-6" />
                </svg>
                <span>Kembali ke Dashboard</span>
            </a>
        </div>

        <!-- Kartu Form -->
        <div class="form-card">
            <!-- Garis dekoratif atas -->
            <div class="card-decorator-line"></div>

            <h2 class="form-title">Update Data Alumni</h2>

            <form action="" method="post" class="form-flex">
                <input type="hidden" name="id" value="<?= htmlspecialchars($data['id_alumni']) ?>">
            
                <!-- Input Nama -->
                <div class="form-group">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama" value="<?= htmlspecialchars($data['nama']) ?>" placeholder="Masukkan nama lengkap" required class="form-input">
                </div>

                <!-- Input Angkatan -->
                <div class="form-group">
                    <label class="form-label">Tahun Lulus</label>
                    <input type="text" name="angkatan" value="<?= htmlspecialchars($data['angkatan']) ?>" placeholder="Contoh: 2025" required class="form-input">
                </div>

                <!-- Input Jurusan -->
                <div class="form-group">
                    <label class="form-label">Jurusan / Program Studi</label>
                    <div class="select-wrapper">
                        <select name="jurusan" required class="form-select">
                            <option value="" disabled>Pilih Jurusan</option>
                            <option value="Rekayasa Perangkat Lunak" <?= ($data['jurusan'] == 'Rekayasa Perangkat Lunak') ? 'selected' : '' ?>>Rekayasa Perangkat Lunak</option>
                            <option value="Teknik Komputer dan Jaringan" <?= ($data['jurusan'] == 'Teknik Komputer dan Jaringan') ? 'selected' : '' ?>>Teknik Komputer dan Jaringan</option>
                            <option value="Teknik Jaringan Akses Telekomunikasi" <?= ($data['jurusan'] == 'Teknik Jaringan Akses Telekomunikasi') ? 'selected' : '' ?>>Teknik Jaringan Akses Telekomunikasi</option>
                            <option value="Animasi" <?= ($data['jurusan'] == 'Animasi') ? 'selected' : '' ?>>Animasi</option>
                        </select>
                        <div class="select-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Tombol Submit -->
                <div class="form-actions">
                    <button type="submit" name="update" class="btn-submit">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" />
                            <polyline points="17 21 17 13 7 13 7 21" />
                            <polyline points="7 3 7 8 15 8" />
                        </svg>
                        <span>Update Data Alumni</span>
                    </button>
                </div>
            </form>
        </div>
    </main>
</body>

</html>