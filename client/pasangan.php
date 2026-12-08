<?php
session_start();
if (!isset($_SESSION['id_mahasiswa'])) {
    header("Location: login.php");
    exit;
}

include "Client.php";
$client = new Client();

// id_jenis dikirim lewat URL ?id=1 (DEMA) / ?id=2 (SEMA)
$id_jenis  = isset($_GET['id']) ? $_GET['id'] : 1;
$pasangan  = $client->pasangan($id_jenis);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Daftar Pasangan Calon</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="page">
    <!-- HEADER -->
    <div class="header">
        <div class="header-title">Sistem Informasi Pemilihan Mahasiswa</div>
        <div>
            <?php echo htmlspecialchars($_SESSION['nama']); ?>
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <!-- KONTEN -->
    <div class="container">
        <a class="link-back" href="jenis.php">← Kembali ke jenis pemilihan</a>

        <h2 class="section-title">Pasangan calon</h2>
        <p class="section-subtitle">
            Silakan pilih salah satu pasangan calon yang menurut Anda paling layak.
        </p>

        <div class="candidate-grid">
            <?php foreach ($pasangan as $p): ?>
                <?php
                    // gambar diambil dari folder ../img (karena posisi file ini di /client)
                    $img = "../img/" . $p['foto'];
                ?>
                <div class="candidate-card">
                    <div class="candidate-image-wrapper">
                        <img src="<?php echo htmlspecialchars($img); ?>"
                             alt="Foto <?php echo htmlspecialchars($p['nama_pasangan']); ?>"
                             class="candidate-image">
                        <div class="candidate-tag">
                            ID Pasangan: <?php echo $p['id_pasangan']; ?>
                        </div>
                    </div>

                    <div class="candidate-body">
                        <div class="candidate-name">
                            <?php echo htmlspecialchars($p['nama_pasangan']); ?>
                        </div>

                        <?php if (!empty($p['visi'])): ?>
                            <p class="candidate-text">
                                <strong>Visi:</strong> <?php echo htmlspecialchars($p['visi']); ?>
                            </p>
                        <?php endif; ?>

                        <?php if (!empty($p['misi'])): ?>
                            <p class="candidate-text">
                                <strong>Misi:</strong> <?php echo htmlspecialchars($p['misi']); ?>
                            </p>
                        <?php endif; ?>

                        <div class="candidate-actions">
                            <a class="button"
                               href="vote.php?id_pasangan=<?php echo $p['id_pasangan']; ?>&id_jenis=<?php echo $id_jenis; ?>">
                                Pilih pasangan ini
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    </div>
</div>
</body>
</html>