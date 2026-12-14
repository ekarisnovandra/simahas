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

$namaUser     = $_SESSION['nama'] ?? 'Mahasiswa';
$initial      = strtoupper(substr(trim($namaUser), 0, 1));
$id_mahasiswa = $_SESSION['id_mahasiswa'];

$id_jenis = isset($_GET['id']) ? intval($_GET['id']) : 1;
$pesan    = "";
$status   = "";

if ($_SERVER['REQUEST_METHOD'] === "POST" && isset($_POST['hapus_suara'])) {
    $res    = $client->hapus_suara([
        "id_jenis"     => $id_jenis,
        "id_mahasiswa" => $id_mahasiswa,
    ]);
    $pesan  = $res['pesan'] ?? "";
    $status = $res['status'] ?? "";
}

if ($pesan === "" && !empty($_GET['pesan'])) {
    $pesan  = $_GET['pesan'];
    $status = "berhasil";
}

$data         = $client->hasil($id_jenis, $id_mahasiswa);
$rekap        = (is_array($data) && isset($data['rekap']) && is_array($data['rekap'])) ? $data['rekap'] : [];
$pilihan_saya = (is_array($data) && !empty($data['pilihan_saya']) && is_array($data['pilihan_saya']))
    ? $data['pilihan_saya'] : null;

$totalSuara = 0;
foreach ($rekap as $h) {
    $totalSuara += (int)($h['total'] ?? 0);
}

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
    <title>Hasil Pemilihan: SIMAHAS</title>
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
                <a class="link-back" href="jenis.php">← Kembali ke daftar pemilihan</a>
                <h1 class="page-title" style="margin-top:10px;">Hasil pemilihan <?php echo e($nama_jenis); ?></h1>
                <p class="page-desc">Rekap suara terkini dan status hak suara Anda pada pemilihan ini.</p>
            </div>

            <?php if ($pesan !== ""): ?>
                <div class="alert <?php echo ($status === 'berhasil') ? 'alert-success' : 'alert-error'; ?>" role="alert"><?php echo e($pesan); ?></div>
            <?php endif; ?>

            <?php if ($pilihan_saya): ?>
                <div class="card status-card is-voted">
                    <div>
                        <div class="status-eyebrow">Status Suara Anda</div>
                        <div class="status-choice"><?php echo e($pilihan_saya['nama_pasangan']); ?></div>
                        <div class="status-meta">
                            Tercatat pada <?php echo e($pilihan_saya['waktu_vote'] ?? '—'); ?>
                        </div>
                    </div>
                    <div class="status-actions">
                        <a class="btn btn-secondary" href="pasangan.php?id=<?php echo $id_jenis; ?>">Ubah Pilihan</a>
                        <form method="POST" onsubmit="return confirm('Yakin ingin membatalkan/menghapus suara Anda?');">
                            <button type="submit" name="hapus_suara" class="btn btn-danger">Batalkan Suara</button>
                        </form>
                    </div>
                </div>
            <?php else: ?>
                <div class="card status-card">
                    <div>
                        <div class="status-eyebrow">Status Suara Anda</div>
                        <div class="status-choice">Belum ada suara tercatat</div>
                        <div class="status-meta">Anda belum memberikan suara pada pemilihan ini.</div>
                    </div>
                    <div class="status-actions">
                        <a class="btn btn-primary" href="pasangan.php?id=<?php echo $id_jenis; ?>">Pilih Pasangan Sekarang →</a>
                    </div>
                </div>
            <?php endif; ?>

            <div class="card panel">
                <div class="panel-head">
                    <h2 class="panel-title">Rekap Perolehan Suara</h2>
                    <p class="panel-sub">Total suara masuk: <strong><?php echo $totalSuara; ?></strong></p>
                </div>

                <?php if (empty($rekap)): ?>
                    <div class="empty-row">Belum ada data suara pada pemilihan ini.</div>
                <?php else: ?>
                    <div class="table-scroll">
                        <table class="result-table">
                            <thead>
                                <tr>
                                    <th>Pasangan Calon</th>
                                    <th class="num">Suara</th>
                                    <th>Persentase</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($rekap as $h):
                                    $total = (int)($h['total'] ?? 0);
                                    $pct   = $totalSuara > 0 ? (int)round(($total / $totalSuara) * 100) : 0;
                                    $mine  = $pilihan_saya && (($h['nama_pasangan'] ?? '') === ($pilihan_saya['nama_pasangan'] ?? ''));
                                ?>
                                    <tr class="<?php echo $mine ? 'is-mine' : ''; ?>">
                                        <td>
                                            <div class="rc-name">
                                                <?php echo e($h['nama_pasangan']); ?>
                                                <?php if ($mine): ?><span class="rc-mine">Pilihan Anda</span><?php endif; ?>
                                            </div>
                                        </td>
                                        <td class="num"><span class="num-cell"><?php echo $total; ?></span></td>
                                        <td>
                                            <div class="pct-row">
                                                <span class="bar"><span class="bar-fill" style="width:<?php echo $pct; ?>%"></span></span>
                                                <span class="pct"><?php echo $pct; ?>%</span>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
</div>
<script src="app.js" defer></script>
</body>
</html>
