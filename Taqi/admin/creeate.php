<?php
session_start();
include __DIR__ . '/../koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data - Manajemen Data Alumni</title>
    <!-- Menghubungkan file CSS eksternal -->
    <link rel="stylesheet" href="style.css">
</head>
<body>
    
    <main class="main-container">
        
        <div>
            <a href="./dashboard.php" class="back-link">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                <span>Kembali ke Dashboard</span>
            </a>
        </div>

        <div class="card">
            
            <div class="card-gradient-top"></div>

            <h2 class="card-title">Tambah Data Alumni</h2>
            
            <form action="create.php" method="post" class="form-layout">
                
                <div class="form-group">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama" placeholder="Masukkan nama lengkap" required class="form-control">
                </div>

                <div class="form-group">
                    <label class="form-label">Tahun Lulus</label>
                    <input type="text" name="angkatan" placeholder="Contoh: 2025" required class="form-control">
                </div>

                <div class="form-group">
                    <label class="form-label">Jurusan / Program Studi</label>
                    <div class="select-wrapper">
                        <select name="jurusan" required class="form-control">
                            <option value="" disabled selected>Pilih Jurusan</option>
                            <option value="Rekayasa Perangkat Lunak">Rekayasa Perangkat Lunak</option>
                            <option value="Teknik Komputer dan Jaringan">Teknik Komputer dan Jaringan</option>
                            <option value="Teknik Jaringan Akses Telekomunikasi">Teknik Jaringan Akses Telekomunikasi</option>
                            <option value="Animasi">Animasi</option>
                        </select>
                        <div class="select-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                        </div>
                    </div>
                </div>

                <div>
                    <button type="submit" name="simpan" class="btn-submit">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                        <span>Simpan Data Alumni</span>
                    </button>
                </div>

                <div class="alert-box">
                    <?php
                    if (isset($_POST['simpan'])) {
                        // Pastikan data di-escape jika ini production untuk menghindari SQL Injection
                        $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
                        $angkatan = mysqli_real_escape_string($koneksi, $_POST['angkatan']);
                        $jurusan = mysqli_real_escape_string($koneksi, $_POST['jurusan']);

                        $sql = "INSERT INTO alumni (nama, angkatan, jurusan) VALUES ('$nama', '$angkatan', '$jurusan')";
                        
                        if(mysqli_query($koneksi, $sql)){
                            echo "<p>Berhasil! <a href='./dashboard.php'>Kembali</a></p>";
                        }
                    }
                    ?>
                </div>

            </form>
        </div>
    </main>
</body>
</html>