<?php
session_start();
if (!isset($_SESSION['id_mahasiswa'])) {
    header("Location: login.php");
    exit;
}

include "Client.php";
$client = new Client();

$id_jenis     = isset($_GET['id']) ? intval($_GET['id']) : 1;
$id_mahasiswa = $_SESSION['id_mahasiswa'];
$pesan        = "";
$status       = "";

if ($_SERVER['REQUEST_METHOD'] === "POST" && isset($_POST['hapus_suara'])) {
    $res    = $client->hapus_suara([
        "id_jenis"     => $id_jenis,
        "id_mahasiswa" => $id_mahasiswa
    ]);
    $pesan  = $res['pesan'] ?? "";
    $status = $res['status'] ?? "";
}

$data         = $client->hasil($id_jenis, $id_mahasiswa);
$hasil        = $data['rekap'] ?? [];
$pilihan_saya = $data['pilihan_saya'] ?? null;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Hasil Pemilihan</title>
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
        <div class="result-card">
            <h2>Hasil Pemilihan</h2>

            <?php if (!empty($pesan)) { ?>
                <div class="alert <?php echo ($status == 'berhasil') ? 'success' : 'error'; ?>">
                    <?php echo htmlspecialchars($pesan); ?>
                </div>
            <?php } ?>

            <table>
                <tr>
                    <th>Pasangan Calon</th>
                    <th>Total Suara</th>
                </tr>
                <?php foreach ($hasil as $h) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($h['nama_pasangan']); ?></td>
                        <td><?php echo $h['total']; ?></td>
                    </tr>
                <?php } ?>
            </table>

            <div style="margin-top:24px; padding-top:16px; border-top:1px solid rgba(148,163,184,0.3);">
                <h3 style="margin:0 0 8px; font-size:16px;">Status Suara Anda</h3>
                <?php if ($pilihan_saya) { ?>
                    <p style="margin:0 0 12px; font-size:14px; color:#cbd5f5;">
                        Pilihan saat ini: <strong><?php echo htmlspecialchars($pilihan_saya['nama_pasangan']); ?></strong>
                        (tercatat pada <?php echo htmlspecialchars($pilihan_saya['waktu_vote']); ?>)
                    </p>
                    <div style="display:flex; gap:10px; flex-wrap:wrap;">
                        <a class="button" href="pasangan.php?id=<?php echo $id_jenis; ?>">
                            Ubah Pilihan
                        </a>
                        <form method="POST" style="margin:0;" onsubmit="return confirm('Yakin ingin membatalkan/menghapus suara Anda?');">
                            <button type="submit" name="hapus_suara" class="button secondary" style="border-color:#ef4444; color:#fecaca;">
                                Batalkan Suara
                            </button>
                        </form>
                    </div>
                <?php } else { ?>
                    <p style="margin:0 0 12px; font-size:14px; color:#9ca3af;">
                        Anda belum memberikan suara pada pemilihan ini.
                    </p>
                    <a class="button" href="pasangan.php?id=<?php echo $id_jenis; ?>">
                        Pilih Pasangan Sekarang
                    </a>
                <?php } ?>
            </div>

            <a class="button secondary" href="jenis.php" style="margin-top:20px;">
                &larr; Kembali
            </a>
        </div>
    </div>
</div>
</body>
</html>
