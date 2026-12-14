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

$namaUser = $_SESSION['nama'] ?? 'Mahasiswa';
$initial  = strtoupper(substr(trim($namaUser), 0, 1));

$id_jenis = isset($_GET['id']) ? intval($_GET['id']) : 1;

$pasangan = $client->pasangan($id_jenis);
if (!is_array($pasangan)) {
    $pasangan = [];
}

$hasilData    = $client->hasil($id_jenis, $_SESSION['id_mahasiswa']);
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
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pasangan Calon: SIMAHAS</title>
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
                <a class="link-back" href="jenis.php">← Kembali ke jenis pemilihan</a>
                <h1 class="page-title" style="margin-top:10px;">Pasangan calon <?php echo e($nama_jenis); ?></h1>
                <p class="page-desc">Silakan pilih salah satu pasangan calon yang menurut Anda paling layak.</p>
            </div>

            <?php if (empty($pasangan)): ?>
                <div class="card">
                    <div class="empty-state">
                        <h3>Belum ada pasangan calon</h3>
                        <p>Data pasangan calon untuk pemilihan ini belum tersedia.</p>
                    </div>
                </div>
            <?php else: ?>
                <div class="candidate-grid">
                    <?php foreach ($pasangan as $index => $p):
                        if (!is_array($p) || !isset($p['id_pasangan'])) { continue; }

                        $foto = paslon_foto($p, $index, $id_jenis);
                        $no   = str_pad((string)($index + 1), 2, '0', STR_PAD_LEFT);

                        $isThis = false;
                        if ($pilihan_saya) {
                            if (isset($pilihan_saya['id_pasangan'])) {
                                $isThis = ((int)$pilihan_saya['id_pasangan'] === (int)$p['id_pasangan']);
                            } else {
                                $isThis = (($pilihan_saya['nama_pasangan'] ?? '') === ($p['nama_pasangan'] ?? ''));
                            }
                        }
                    ?>
                        <div class="candidate-card<?php echo $isThis ? ' is-selected' : ''; ?>">
                            <div class="candidate-media">
                                <?php if ($foto !== ''): ?>
                                    <img src="../img/<?php echo e($foto); ?>"
                                         width="720" height="480"
                                         alt="Foto <?php echo e($p['nama_pasangan']); ?>"
                                         class="candidate-img">
                                <?php else: ?>
                                    <div class="candidate-img candidate-img-empty">Foto belum tersedia</div>
                                <?php endif; ?>
                                <span class="candidate-urut">NOMOR URUT <?php echo $no; ?></span>
                            </div>

                            <div class="candidate-body">
                                <div class="candidate-name"><?php echo e($p['nama_pasangan']); ?></div>

                                <?php if (!empty($p['visi'])): ?>
                                    <div class="vision-box">
                                        <span class="section-label">Visi</span>
                                        <p><?php echo e($p['visi']); ?></p>
                                    </div>
                                <?php endif; ?>

                                <?php if (!empty($p['misi'])): ?>
                                    <div class="misi-block">
                                        <span class="section-label">Misi</span>
                                        <p><?php echo e($p['misi']); ?></p>
                                    </div>
                                <?php endif; ?>

                                <div class="candidate-actions">
                                    <?php if ($isThis): ?>
                                        <span class="selected-badge">✓ Pilihan Anda Saat Ini</span>
                                        <a class="btn btn-secondary btn-block" href="hasil.php?id=<?php echo $id_jenis; ?>">Lihat Rekap Hasil</a>
                                    <?php elseif ($sudahAdaPilihan): ?>
                                        <a class="btn btn-primary btn-block" href="vote.php?id_pasangan=<?php echo $p['id_pasangan']; ?>&amp;id_jenis=<?php echo $id_jenis; ?>">Ganti ke Paslon Ini →</a>
                                    <?php else: ?>
                                        <a class="btn btn-primary btn-block" href="vote.php?id_pasangan=<?php echo $p['id_pasangan']; ?>&amp;id_jenis=<?php echo $id_jenis; ?>">Pilih Pasangan Ini →</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>
</div>
</body>
</html>
