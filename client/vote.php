<?php
session_start();
if (!isset($_SESSION['id_mahasiswa'])) {
    header("Location: login.php");
    exit;
}

include "Client.php";
$client = new Client();

if (!function_exists('e')) {
    function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
}

if (!function_exists('paslon_foto')) {
    function paslon_foto($p, $index, $id_jenis) {
        $foto = trim((string)($p['foto'] ?? ''));
        $name = basename($foto);
        if ($name !== '' && is_file(__DIR__ . '/../img/' . $name)) {
            return rawurlencode($name);
        }

        $map  = ((int)$id_jenis === 2)
            ? ['Sema 01.png', 'Sema 02.png']
            : ['Dema 01.png', 'Dema 02.png'];
        $pick = $map[$index] ?? $map[0];

        if (is_file(__DIR__ . '/../img/' . $pick)) {
            return rawurlencode($pick);
        }
        return '';
    }
}

$namaUser     = $_SESSION['nama'] ?? 'Mahasiswa';
$initial      = strtoupper(substr(trim($namaUser), 0, 1));
$id_mahasiswa = $_SESSION['id_mahasiswa'];

$id_pasangan = isset($_GET['id_pasangan']) ? intval($_GET['id_pasangan']) : 0;
$id_jenis    = isset($_GET['id_jenis']) ? intval($_GET['id_jenis']) : 0;

$pasanganAll = $client->pasangan($id_jenis);
if (!is_array($pasanganAll)) {
    $pasanganAll = [];
}

$paslon = null;
$paslonIndex = 0;
foreach ($pasanganAll as $idx => $p) {
    if (is_array($p) && isset($p['id_pasangan']) && (int)$p['id_pasangan'] === $id_pasangan) {
        $paslon = $p;
        $paslonIndex = $idx;
        break;
    }
}

$fotoMini = $paslon !== null ? paslon_foto($paslon, $paslonIndex, $id_jenis) : '';

$hasilData    = $client->hasil($id_jenis, $id_mahasiswa);
$pilihan_saya = (is_array($hasilData) && !empty($hasilData['pilihan_saya']) && is_array($hasilData['pilihan_saya']))
    ? $hasilData['pilihan_saya'] : null;
$sudahAdaPilihan = $pilihan_saya !== null;

$nama_jenis = 'Pemilihan';
$jenisList  = $client->jenis_pemilihan();
if (is_array($jenisList)) {
    foreach ($jenisList as $jj) {
        if (is_array($jj) && isset($jj['id_jenis']) && (int)$jj['id_jenis'] === (int)$id_jenis) {
            $nama_jenis = $jj['nama_jenis'];
            break;
        }
    }
}

$pesan = "";

if ($_SERVER['REQUEST_METHOD'] === "POST" && $paslon !== null) {
    $data = [
        "id_jenis"     => $id_jenis,
        "id_mahasiswa" => $id_mahasiswa,
        "id_pasangan"  => $id_pasangan,
    ];

    if ($sudahAdaPilihan) {
        $result = $client->ubah_suara($data);
    } else {
        $result = $client->kirim_suara($data);
    }

    if (isset($result['status']) && $result['status'] === 'berhasil') {
        $pesanRedirect = $result['pesan'] ?? 'Suara berhasil disimpan.';
        header("Location: hasil.php?id=" . $id_jenis . "&pesan=" . urlencode($pesanRedirect));
        exit;
    }

    $pesan = $result['pesan'] ?? 'Terjadi kesalahan saat menyimpan suara.';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Konfirmasi Pilihan: SIMAHAS</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="shell">
    <header class="topbar">
        <div class="topbar-inner">
            <a class="brand" href="index.php">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="4" y="4" width="16" height="16" rx="4"/>
                        <path d="M8.5 12.4l2.3 2.3 4.7-5"/>
                    </svg>
                </span>
                <span class="brand-text">
                    <span class="brand-name">SIMAHAS</span>
                    <span class="brand-sub">Sistem Pemilihan Mahasiswa</span>
                </span>
            </a>
            <div class="topbar-actions">
                <span class="user-chip">
                    <span class="user-avatar"><?php echo e($initial); ?></span>
                    <span class="user-name"><?php echo e($namaUser); ?></span>
                </span>
                <a class="btn btn-secondary btn-sm" href="logout.php">Logout</a>
            </div>
        </div>
    </header>

    <main class="main">
        <div class="container">
            <div class="vote-wrap">
                <div class="page-head">
                    <h1 class="page-title">Konfirmasi Pilihan</h1>
                    <p class="page-desc">Periksa kembali pasangan calon yang Anda pilih sebelum suara dikirim.</p>
                </div>

                <div class="card vote-card">
                    <?php if ($paslon === null): ?>
                        <div class="alert alert-error">Pasangan calon tidak ditemukan. Silakan kembali dan pilih ulang.</div>
                        <div class="vote-cancel">
                            <a class="link-back" href="pasangan.php?id=<?php echo $id_jenis; ?>">← Batal &amp; Kembali</a>
                        </div>
                    <?php else: ?>
                        <?php if (!empty($pesan)): ?>
                            <div class="alert alert-error" role="alert"><?php echo e($pesan); ?></div>
                        <?php endif; ?>

                        <div class="vote-preview">
                            <?php if ($fotoMini !== ''): ?>
                                <img class="vote-mini-img" src="../img/<?php echo e($fotoMini); ?>" width="92" height="92" alt="Foto <?php echo e($paslon['nama_pasangan']); ?>">
                            <?php else: ?>
                                <div class="vote-mini-img vote-mini-img-empty">Foto belum tersedia</div>
                            <?php endif; ?>
                            <div>
                                <div class="vote-preview-jenis"><?php echo e($nama_jenis); ?></div>
                                <div class="vote-preview-name"><?php echo e($paslon['nama_pasangan']); ?></div>
                            </div>
                        </div>

                        <?php if ($sudahAdaPilihan): ?>
                            <div class="vote-compare">
                                Anda akan mengubah pilihan dari
                                <strong><?php echo e($pilihan_saya['nama_pasangan']); ?></strong>
                                menjadi
                                <strong><?php echo e($paslon['nama_pasangan']); ?></strong>.
                            </div>
                            <form method="POST" class="vote-actions">
                                <button type="submit" class="btn btn-amber btn-block btn-lg">Simpan Perubahan Pilihan</button>
                            </form>
                        <?php else: ?>
                            <form method="POST" class="vote-actions">
                                <button type="submit" class="btn btn-primary btn-block btn-lg">Konfirmasi &amp; Kirim Suara</button>
                            </form>
                        <?php endif; ?>

                        <div class="vote-cancel">
                            <a class="link-back" href="pasangan.php?id=<?php echo $id_jenis; ?>">← Batal &amp; Kembali</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>
</div>
<script src="app.js" defer></script>
</body>
</html>
