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

$namaUser  = $_SESSION['nama'] ?? 'Mahasiswa';
$initial   = strtoupper(substr(trim($namaUser), 0, 1));
$jenisList = $client->jenis_pemilihan();
if (!is_array($jenisList)) {
    $jenisList = [];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Jenis Pemilihan: SIMAHAS</title>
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
            <div class="page-head">
                <a class="link-back" href="index.php">← Kembali ke beranda</a>
                <h1 class="page-title" style="margin-top:10px;">Pilih jenis pemilihan</h1>
                <p class="page-desc">Silakan pilih pemilihan yang ingin Anda ikuti atau lihat rekap suaranya.</p>
            </div>

            <?php if (empty($jenisList)): ?>
                <div class="card">
                    <div class="empty-state">
                        <h3>Belum ada pemilihan</h3>
                        <p>Jenis pemilihan akan tampil di sini setelah dibuka oleh panitia.</p>
                    </div>
                </div>
            <?php else: ?>
                <div class="pemilihan-grid">
                    <?php foreach ($jenisList as $j):
                        if (!is_array($j) || !isset($j['id_jenis'])) { continue; }
                        $idJenis = $j['id_jenis'];
                        $h       = $client->hasil($idJenis, $_SESSION['id_mahasiswa']);
                        $pilihan = (is_array($h) && !empty($h['pilihan_saya']) && is_array($h['pilihan_saya'])) ? $h['pilihan_saya'] : null;
                    ?>
                        <div class="card pemilihan-card">
                            <div class="pemilihan-head">
                                <div>
                                    <div class="pemilihan-title"><?php echo e($j['nama_jenis']); ?></div>
                                    <div class="pemilihan-desc">
                                        <?php echo e(!empty($j['deskripsi']) ? $j['deskripsi'] : 'Pemilihan pengurus organisasi mahasiswa.'); ?>
                                    </div>
                                </div>
                                <?php if ($pilihan): ?>
                                    <span class="status-badge done">✓ Sudah Memilih: <?php echo e($pilihan['nama_pasangan']); ?></span>
                                <?php else: ?>
                                    <span class="status-badge pending">● Belum Memilih</span>
                                <?php endif; ?>
                            </div>

                            <?php if ($pilihan): ?>
                                <div class="pemilihan-info">Pilihan Anda: <strong><?php echo e($pilihan['nama_pasangan']); ?></strong></div>
                                <div class="pemilihan-actions">
                                    <a class="btn btn-primary btn-block" href="hasil.php?id=<?php echo $idJenis; ?>">Lihat Rekap Hasil</a>
                                    <a class="btn btn-secondary btn-block" href="pasangan.php?id=<?php echo $idJenis; ?>">Ubah Pilihan</a>
                                </div>
                            <?php else: ?>
                                <div class="pemilihan-info">Anda belum memberikan suara pada pemilihan ini.</div>
                                <div class="pemilihan-actions">
                                    <a class="btn btn-primary btn-block" href="pasangan.php?id=<?php echo $idJenis; ?>">Pilih Pasangan →</a>
                                    <a class="btn btn-secondary btn-block" href="hasil.php?id=<?php echo $idJenis; ?>">Lihat Rekap Suara</a>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>
</div>
</body>
</html>
