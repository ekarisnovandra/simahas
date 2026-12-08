<?php
session_start();
if (!isset($_SESSION['id_mahasiswa'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Beranda Pemilihan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="page">
    <div class="header">
        <div class="header-title">Sistem Pemilihan Mahasiswa</div>
        <div>
            Halo, <?php echo htmlspecialchars($_SESSION['nama']); ?>
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <div class="container">
        <div class="hero">
            <div class="hero-text">
                <div class="hero-badge">
                    <span class="hero-badge-dot"></span>
                    <span>Online</span>
                </div>
                <h1>SIMAHAS</h1>
                <h2>Sistem Informasi Pemilihan Mahasiswa</h2>
                <p>Pilih pasangan calon untuk DEMA dan SEMA secara aman, cepat, dan transparan.</p>
            </div>
            <div>
                <!-- diubah sesuai permintaan -->
                <a class="button" href="jenis.php">
                    Pilih jenis pemilihan
                </a>
            </div>
        </div>
    </div>
</div>
</body>
</html>