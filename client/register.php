<?php
session_start();
include "Client.php";
$client = new Client();

if (isset($_SESSION['id_mahasiswa'])) {
    header("Location: index.php");
    exit;
}

$pesan = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $data = [
        "nim"      => $_POST['nim'] ?? '',
        "nama"     => $_POST['nama'] ?? '',
        "prodi"    => $_POST['prodi'] ?? '',
        "angkatan" => $_POST['angkatan'] ?? '',
        "password" => $_POST['password'] ?? ''
    ];

    $result = $client->post("register", $data);

    if (isset($result['status']) && $result['status'] == "ok") {
        $_SESSION['id_mahasiswa'] = $result['id_mahasiswa'];
        $_SESSION['nama'] = $result['nama'];
        header("Location: index.php");
        exit;
    } else {
        $pesan = $result['pesan'] ?? "Terjadi kesalahan saat menghubungi server.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Registrasi Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="page page-center">
    <div class="header">
        <div class="header-title">Sistem Pemilihan Mahasiswa</div>
    </div>

    <div class="container">
        <div class="form-card">
            <h2>Registrasi Mahasiswa</h2>

            <?php if (!empty($pesan)) { ?>
                <div class="alert error"><?php echo htmlspecialchars($pesan); ?></div>
            <?php } ?>

            <form method="POST">
                <label>NIM</label>
                <input type="text" name="nim" required>

                <label>Nama Lengkap</label>
                <input type="text" name="nama" required>

                <label>Program Studi</label>
                <input type="text" name="prodi" placeholder="misal: Teknik Informatika">

                <label>Angkatan</label>
                <input type="number" name="angkatan" placeholder="misal: 2023">

                <label>Password</label>
                <input type="password" name="password" required>

                <button type="submit" class="button" style="margin-top:16px;">Daftar</button>
            </form>

            <p style="margin-top:16px; font-size:13px;">
                Sudah punya akun?
                <a href="login.php" style="color:#60a5fa; text-decoration:none;">Masuk di sini</a>
            </p>
        </div>
    </div>
</div>
</body>
</html>
