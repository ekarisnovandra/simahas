<?php
session_start();
include "Client.php";
$client = new Client();

// Kalau sudah login, langsung lempar ke beranda
if (isset($_SESSION['id_mahasiswa'])) {
    header("Location: index.php");
    exit;
}

$pesan  = "";
$status = "";

// HANYA baca $_POST kalau method-nya POST
if ($_SERVER['REQUEST_METHOD'] === "POST") {

    // ambil data POST dengan default string kosong
    $nim      = isset($_POST['nim']) ? $_POST['nim'] : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    $data = [
        "nim"      => $nim,
        "password" => $password
    ];

    $result = $client->post("login", $data);

    if (isset($result['status']) && $result['status'] === "ok") {
        $_SESSION['id_mahasiswa'] = $result['id_mahasiswa'];
        $_SESSION['nama']         = $result['nama'];
        header("Location: index.php");
        exit;
    } else {
        $pesan  = $result['pesan'] ?? "NIM atau password salah";
        $status = "gagal";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="page page-center">
    <div class="header">
        <div class="header-title">Sistem Informasi Pemilihan Mahasiswa</div>
    </div>

    <div class="container">
        <div class="form-card">
            <h2>Login Mahasiswa</h2>

            <?php if (!empty($pesan)) { ?>
                <div class="alert error"><?php echo $pesan; ?></div>
            <?php } ?>

            <form method="POST">
                <label>NIM</label>
                <input type="text" name="nim" required>

                <label>Password</label>
                <input type="password" name="password" required>

                <button type="submit" class="button" style="margin-top:16px;">Masuk</button>
            </form>

            <p style="margin-top:16px; font-size:13px;">
                Belum punya akun?
                <a href="register.php" style="color:#60a5fa; text-decoration:none;">
                    Daftar sebagai pemilih
                </a>
            </p>
        </div>
    </div>
</div>
</body>
</html>