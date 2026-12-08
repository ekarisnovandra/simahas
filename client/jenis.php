<?php
session_start();
if (!isset($_SESSION['id_mahasiswa'])) {
    header("Location: login.php");
    exit;
}

include "Client.php";
$client = new Client();
$jenis = $client->get("jenis_pemilihan");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Pilih Jenis Pemilihan</title>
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
        <a class="link-back" href="index.php">← Kembali ke beranda</a>

        <h2 class="section-title" style="margin-top:12px;">Pilih jenis pemilihan</h2>
        <p class="section-subtitle">
            Silakan pilih pemilihan yang ingin Anda ikuti atau lihat hasilnya.
        </p>

        <div class="grid">
            <?php foreach ($jenis as $j) { ?>
                <div class="card">
                    <div class="card-header">
                        <div class="card-title"><?php echo $j['nama_jenis']; ?></div>
                        <div class="card-desc">
                            <?php echo !empty($j['deskripsi']) ? $j['deskripsi'] : 'Pemilihan pengurus organisasi mahasiswa.'; ?>
                        </div>
                    </div>
                    <div class="card-actions">
                        <a class="button" href="pasangan.php?id=<?php echo $j['id_jenis']; ?>">
                            Pilih pasangan
                        </a>
                        <a class="button secondary" href="hasil.php?id=<?php echo $j['id_jenis']; ?>">
                            Lihat hasil
                        </a>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</div>
</body>
</html>