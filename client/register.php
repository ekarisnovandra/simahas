<?php
session_start();
include "Client.php";
$client = new Client();

if (!function_exists('e')) {
    function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
}

if (isset($_SESSION['id_mahasiswa'])) {
    header("Location: index.php");
    exit;
}

$pesan = "";

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $data = [
        "nim"      => $_POST['nim'] ?? '',
        "nama"     => $_POST['nama'] ?? '',
        "prodi"    => $_POST['prodi'] ?? '',
        "angkatan" => $_POST['angkatan'] ?? '',
        "password" => $_POST['password'] ?? '',
    ];

    $result = $client->post("register", $data);

    if (isset($result['status']) && $result['status'] === "ok") {
        $_SESSION['id_mahasiswa'] = $result['id_mahasiswa'];
        $_SESSION['nama']         = $result['nama'];
        header("Location: index.php");
        exit;
    }

    $pesan = $result['pesan'] ?? "Terjadi kesalahan saat menghubungi server.";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registrasi: SIMAHAS</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="auth-shell">
    <main class="auth-main">
        <div class="auth-card">
            <div class="auth-brand">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="4" y="4" width="16" height="16" rx="4"/>
                        <path d="M8.5 12.4l2.3 2.3 4.7-5"/>
                    </svg>
                </span>
                <div>
                    <h1 class="auth-title">Daftar sebagai Pemilih</h1>
                    <p class="auth-sub">Sistem Pemilihan Mahasiswa</p>
                </div>
            </div>

            <?php if ($pesan !== ""): ?>
                <div class="alert alert-error" role="alert"><?php echo e($pesan); ?></div>
            <?php endif; ?>

            <form method="POST" class="form-body">
                <div class="field">
                    <label for="nim">NIM</label>
                    <input type="text" id="nim" name="nim" placeholder="Masukkan NIM Anda" autocomplete="username" value="<?php echo e($_POST['nim'] ?? ''); ?>" required>
                </div>

                <div class="field">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama" placeholder="Nama lengkap" autocomplete="name" value="<?php echo e($_POST['nama'] ?? ''); ?>" required>
                </div>

                <div class="field">
                    <label for="prodi">Program Studi</label>
                    <input type="text" id="prodi" name="prodi" placeholder="misal: Teknik Informatika" value="<?php echo e($_POST['prodi'] ?? ''); ?>">
                </div>

                <div class="field">
                    <label for="angkatan">Angkatan</label>
                    <input type="number" id="angkatan" name="angkatan" placeholder="misal: 2023" value="<?php echo e($_POST['angkatan'] ?? ''); ?>">
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Buat password" autocomplete="new-password" required>
                </div>

                <button type="submit" class="btn btn-primary btn-block btn-lg" style="margin-top:6px;">Daftar</button>
            </form>

            <p class="auth-foot">
                Sudah punya akun? <a href="login.php">Masuk di sini</a>
            </p>
        </div>
    </main>
</div>
<script src="app.js" defer></script>
</body>
</html>
