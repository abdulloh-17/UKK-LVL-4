<?php
session_start();
include __DIR__ . '/../koneksi.php';
if ($_SESSION['role'] != "admin") {
    header("Location: ./auth/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Manajemen Data Alumni</title>
    <!-- Menghubungkan file CSS eksternal -->
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <nav class="navbar">
            <div class="container-max navbar-container">
                <div class="brand-wrapper">
                    <h1 class="brand-title">Manajemen Data Alumni</h1>
                    <span class="badge-admin">Admin Panel</span>
                </div>

                <div class="nav-menu">
                    <div class="nav-links">
                        <a href="./dashboard.php" class="nav-link-active">Dashboard</a>
                        <a href="./create.php" class="nav-link-inactive">Tambah</a>
                    </div>

                    <div class="user-actions">
                        <div class="user-badge">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                                <circle cx="12" cy="7" r="4" />
                            </svg>
                            <p><?= htmlspecialchars($_SESSION['username']) ?></p>
                        </div>
                        <a href="../logout.php" class="btn-logout">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m16 17 5-5-5-5" />
                                <path d="M21 12H9" />
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                            </svg>
                            <p>Logout</p>
                        </a>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <main class="container-max main-dashboard">

        <div id="content"></div>

        <!-- Toolbar Panel (Pencarian & Tombol Tambah) -->
        <div class="toolbar-panel">
            <div class="search-container">
                <form method="GET" class="search-form">
                    <div class="search-box-wrapper">
                        <div class="search-icon-inside">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="8" />
                                <path d="m21 21-4.3-4.3" />
                            </svg>
                        </div>
                        <input type="text" name="cari" placeholder="Cari Nama / Tahun Lulus / Jurusan..."
                            value="<?= isset($_GET['cari']) ? htmlspecialchars($_GET['cari']) : '' ?>"
                            class="search-input">
                    </div>
                    <button type="submit" class="btn-search">Cari</button>

                    <?php if (isset($_GET['cari']) && $_GET['cari'] != ''): ?>
                        <a href="dashboard.php" class="btn-reset-search" title="Reset Pencarian">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
                                <path d="M3 3v5h5" />
                            </svg>
                        </a>
                    <?php endif; ?>
                </form>
            </div>

            <div class="action-add-container">
                <a href="./create.php" class="btn-add-alumni">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14" />
                        <path d="M12 5v14" />
                    </svg>
                    <span>Tambah Alumni</span>
                </a>
            </div>
        </div>

        <!-- Tabel Dashboard -->
        <div class="table-card">
            <div class="table-responsive">
                <table class="table-data">
                    <thead>
                        <tr class="table-thead-row">
                            <th class="text-center w-20">No</th>
                            <th>Nama Lengkap</th>
                            <th>Tahun Lulus</th>
                            <th>Jurusan/Program Studi</th>
                            <th class="text-center w-40">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="table-tbody">

                        <?php
                        if (isset($_GET['cari']) && $_GET['cari'] != '') {
                            $cari = mysqli_real_escape_string($koneksi, $_GET['cari']);
                            $result = mysqli_query($koneksi, "SELECT * FROM alumni 
                                WHERE nama LIKE '%$cari%' 
                                OR angkatan LIKE '%$cari%' 
                                OR jurusan LIKE '%$cari%'");
                        } else {
                            $result = mysqli_query($koneksi, "SELECT * FROM alumni");
                        }

                        while ($data = mysqli_fetch_assoc($result)) {
                            echo "<tr>
                                <td class='text-center td-id'>{$data['id_alumni']}</td>
                                <td class='td-nama'>[" . htmlspecialchars($data['nama']) . "]</td>
                                <td>
                                    <span class='badge-angkatan'>
                                        {$data['angkatan']}
                                    </span>
                                </td>
                                <td class='td-jurusan'>{$data['jurusan']}</td>
                                <td>
                                    <div class='action-cell-group'>
                                        <a href='./update.php?id={$data['id_alumni']}' class='btn-action-edit'>Edit</a>
                                        <a href='./delete.php?id={$data['id_alumni']}' onclick=\"return confirm('Yakin ingin hapus?')\" class='btn-action-delete'>Hapus</a>
                                    </div>
                                </td>
                            </tr>";
                        }
                        ?>

                    </tbody>
                </table>
            </div>

            <?php if (mysqli_num_rows($result) == 0): ?>
                <div class="empty-state">
                    <p>Tidak ada data alumni yang ditemukan.</p>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <footer class="footer-dashboard">
        <div class="footer-top">
            <div class="container-max footer-brand-container">
                <h1 class="footer-title">Manajemen Data Alumni</h1>
                <p class="footer-desc">Platform penelusuran data alumni untuk memetakan perkembangan karir, <br> mempererat jejaring komunikasi, dan berbagi inspirasi antar angkatan.</p>
            </div>
        </div>

        <hr class="footer-line" />

        <div class="footer-bottom">
            <p class="copyright-year">&copy; 2026 <span class="author-team">Tim rasyid_ux</span></p>
        </div>
    </footer>

</body>
</html>