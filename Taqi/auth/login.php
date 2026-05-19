<?php
session_start();
include __DIR__ . '/../koneksi.php';

$error = false; 

if (isset($_POST['login'])) {
    // Pengamanan dari SQL Injection
    $username = mysqli_real_escape_string($koneksi, $_POST["username"]);
    $password = $_POST["password"];

    // Mencari user berdasarkan username
    $query = "SELECT * FROM users WHERE username = '$username'";
    $result = mysqli_query($koneksi, $query);

    // Cek apakah username ditemukan
    if (mysqli_num_rows($result) === 1) {
        // Ambil data user dari db
        $data = mysqli_fetch_assoc($result);

        // Verifikasi password
        if (password_verify($password, $data['password'])) {
            // Set session
            $_SESSION['username'] = $username;
            $_SESSION['role'] = $data['role'];
            $_SESSION['login'] = true;

            if ($data['role'] == "admin") {
                header("Location: ../admin/dashboard.php");
                exit();
            } else if ($data['role'] == "user") {
                header("Location: ../user.php");
                exit();
            }
        } else {
            $error = true;
        }
    } else {
        $error = true;
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Manajemen Data Alumni</title>
    <!-- Menghubungkan ke satu file CSS yang sama -->
    <link rel="stylesheet" href="style.css">
</head>

<body class="auth-body">

    <!-- Kontainer Background Slider -->
    <div class="bg-slider-container">
        <div id="bg-slide-1" class="bg-slide slide-visible"></div>
        <div id="bg-slide-2" class="bg-slide slide-hidden"></div>
    </div>

    <!-- Lapisan Gelap & Efek Blur Dekoratif -->
    <div class="auth-overlay"></div>
    <div class="auth-blur-circle"></div>

    <main class="auth-main">
        <form action="login.php" method="post" class="auth-form">

            <!-- Bagian Logo & Judul -->
            <div class="auth-header">
                <div class="logo-wrapper">
                    <div class="logo-glow"></div>
                    <img src="../img/logo.png" alt="Logo SMK Telkom" class="logo-img">
                </div>

                <div class="title-wrapper">
                    <h1 class="auth-title">Manajemen Data Alumni</h1>
                    <div>
                        <span class="auth-subtitle">SMK Telkom Lampung</span>
                    </div>
                </div>
            </div>

            <!-- Pesan Error Gagal Login -->
            <?php if (isset($error) && $error === true) : ?>
                <div class="error-box">
                    <svg xmlns="http://www.w3.org/2000/svg" class="error-icon" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                    </svg>
                    <div class="error-content">
                        <h3 class="error-title">Login Gagal</h3>
                        <p class="error-desc">Username atau Password yang Anda masukkan salah.</p>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Input Username -->
            <div class="form-group">
                <label class="form-label">Username</label>
                <input type="text" name="username" placeholder="Masukkan Username" class="form-input" required>
            </div>

            <!-- Input Password -->
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" placeholder="Masukkan Password" class="form-input" required>
            </div>

            <!-- Tombol Aksi & Navigasi -->
            <div class="auth-actions">
                <button type="submit" name="login" class="btn-auth-submit">
                    Masuk Sekarang
                </button>

                <div class="auth-divider"></div>

                <p class="auth-footer-text">
                    Belum punya akun?
                    <a href="register.php" class="auth-link">Daftar disini</a>
                </p>
            </div>
        </form>
    </main>

    <!-- Animasi pergantian gambar di background -->
    <script>
        const images = [
            '../img/bg3.png',
            '../img/bg1.jpg',
            '../img/bg2.jpg'
        ];

        let currentIndex = 0;
        const slide1 = document.getElementById('bg-slide-1');
        const slide2 = document.getElementById('bg-slide-2');

        slide1.style.backgroundImage = `url('${images[0]}')`;
        slide2.style.backgroundImage = `url('${images[1]}')`;

        let isSlide1Active = true;

        function changeBackground() {
            currentIndex = (currentIndex + 1) % images.length;
            const nextImage = images[currentIndex];

            if (isSlide1Active) {
                slide2.style.backgroundImage = `url('${nextImage}')`;
                slide1.classList.replace('slide-visible', 'slide-hidden');
                slide2.classList.replace('slide-hidden', 'slide-visible');
            } else {
                slide1.style.backgroundImage = `url('${nextImage}')`;
                slide2.classList.replace('slide-visible', 'slide-hidden');
                slide1.classList.replace('slide-hidden', 'slide-visible');
            }
            isSlide1Active = !isSlide1Active;
        }

        setInterval(changeBackground, 4000); 
    </script>
</body>
</html>