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

$namaUser = $_SESSION['nama'] ?? 'Mahasiswa';
$initial  = strtoupper(substr(trim($namaUser), 0, 1));

$jenisList = $client->jenis_pemilihan();
if (!is_array($jenisList)) {
    $jenisList = [];
}

$totalPemilihan = 0;
$sudahMemilih   = 0;
$kartu          = [];

foreach ($jenisList as $j) {
    if (!is_array($j) || !isset($j['id_jenis'])) {
        continue;
    }
    $totalPemilihan++;

    $h       = $client->hasil($j['id_jenis'], $_SESSION['id_mahasiswa']);
    $pilihan = null;
    if (is_array($h) && !empty($h['pilihan_saya']) && is_array($h['pilihan_saya'])) {
        $pilihan = $h['pilihan_saya'];
    }
    if ($pilihan) {
        $sudahMemilih++;
    }

    $kartu[] = ["data" => $j, "pilihan" => $pilihan];
}

$belumMemilih = $totalPemilihan - $sudahMemilih;
$progress     = $totalPemilihan > 0 ? (int)round(($sudahMemilih / $totalPemilihan) * 100) : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Beranda: SIMAHAS</title>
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
            <section class="dash-hero">
                <div class="dash-welcome">
                    <h1>Halo, <?php echo e($namaUser); ?>.</h1>
                    <p>Selamat datang di SIMAHAS. Tinjau status partisipasi Anda, lalu lanjutkan ke pemilihan DEMA atau SEMA.</p>
                </div>

                <div class="card stat-card">
                    <div class="stat-label-top">Status Partisipasi</div>
                    <div class="stat-big">
                        <?php echo $totalPemilihan; ?>
                        <span>Pemilihan Aktif</span>
                    </div>
                    <div class="stat-row">
                        <span class="done"><?php echo $sudahMemilih; ?> sudah memilih</span>
                        <span class="pending"><?php echo $belumMemilih; ?> belum</span>
                    </div>
                    <div class="mini-progress"><span style="width:<?php echo $progress; ?>%"></span></div>
                </div>
            </section>

            <div class="section-head">
                <h2 class="section-title">Pemilihan Anda</h2>
                <a class="section-link" href="jenis.php">Kelola semua pemilihan →</a>
            </div>

            <?php if (empty($kartu)): ?>
                <div class="card">
                    <div class="empty-state">
                        <h3>Belum ada pemilihan aktif</h3>
                        <p>Jenis pemilihan akan muncul di sini setelah panitia membukanya.</p>
                    </div>
                </div>
            <?php else: ?>
                <div class="pemilihan-grid">
                    <?php foreach ($kartu as $k):
                        $j       = $k['data'];
                        $pilihan = $k['pilihan'];
                        $idJenis = $j['id_jenis'];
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
                                <div class="pemilihan-info">Pilihan Anda tercatat pada pemilihan ini.</div>
                                <div class="pemilihan-actions">
                                    <a class="btn btn-primary btn-block" href="hasil.php?id=<?php echo $idJenis; ?>">Lihat Hasil &amp; Kelola Suara</a>
                                </div>
                            <?php else: ?>
                                <div class="pemilihan-info">Gunakan hak suara Anda sekarang.</div>
                                <div class="pemilihan-actions">
                                    <a class="btn btn-primary btn-block" href="pasangan.php?id=<?php echo $idJenis; ?>">Mulai Memilih →</a>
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
