<?php
session_start();
if (!isset($_SESSION['id_mahasiswa'])) {
    header("Location: login.php");
    exit;
}

include "Client.php";
$client = new Client();

$id_pasangan = intval($_GET['id_pasangan']);
$id_jenis    = intval($_GET['id_jenis']);

$pesan  = "";
$status = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $data = [
        "id_jenis"     => $id_jenis,
        "id_mahasiswa" => $_SESSION['id_mahasiswa'],
        "id_pasangan"  => $id_pasangan
    ];

    if (isset($_POST['ubah'])) {
        $result = $client->ubah_suara($data);
    } else {
        $result = $client->kirim_suara($data);
    }

    $pesan  = $result['pesan'];
    $status = $result['status'];
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Konfirmasi Pilihan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="page page-center">
    <div class="header">
        <div class="header-title">Sistem Pemilihan Mahasiswa</div>
        <div>
            <?php echo htmlspecialchars($_SESSION['nama']); ?>
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <div class="container">
        <div class="form-card">
            <h2>Konfirmasi Pilihan</h2>

            <?php if (!empty($pesan)) { ?>
                <div class="alert <?php echo ($status == 'berhasil') ? 'success' : 'error'; ?>">
                    <?php echo htmlspecialchars($pesan); ?>
                </div>
            <?php } ?>

            <p style="margin-bottom:16px;">
                Anda memilih pasangan calon dengan ID:
                <strong><?php echo $id_pasangan; ?></strong>
            </p>

            <form method="POST" style="display:flex; gap:10px; flex-wrap:wrap; align-items:center;">
                <button type="submit" name="simpan" class="button">
                    Kirim Suara Baru
                </button>
                <button type="submit" name="ubah" class="button secondary" style="border-color:#facc15; color:#facc15;">
                    Ubah Pilihan Sebelumnya
                </button>
                <a href="hasil.php?id=<?php echo $id_jenis; ?>" class="button secondary">
                    Lihat Hasil
                </a>
                <a href="pasangan.php?id=<?php echo $id_jenis; ?>" class="button secondary">
                    &larr; Kembali
                </a>
            </form>
        </div>
    </div>
</div>
</body>
</html>
