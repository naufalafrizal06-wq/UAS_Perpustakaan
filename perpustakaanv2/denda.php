<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

// Proses bayar denda (update status menjadi Lunas)
if (isset($_GET['bayar'])) {
    $idPinjam = (int)$_GET['bayar'];
    $idAnggota = $_GET['anggota'];
    query("UPDATE denda SET status_pembayaran='Lunas' WHERE id_peminjam=$idPinjam AND id_anggota='$idAnggota'");
    header('Location: denda.php');
    exit;
}

// Ambil semua data denda dengan join
$dendaResult = query("SELECT d.*, a.nama_anggota, p.nama_petugas FROM denda d JOIN anggota_perpustakaan a ON d.id_anggota=a.id_anggota JOIN petugas_perpustakaan p ON d.id_petugas=p.id_petugas ORDER BY d.tanggal_pengembalian DESC");
$denda = fetchAll($dendaResult);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Denda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>
    <div class="main-content">
        <div class="container-fluid">
            <h1 class="mt-4">Manajemen Denda</h1>
            <div class="table-responsive" data-aos="fade-up">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>ID Pinjam</th><th>Anggota</th><th>Petugas</th>
                            <th>Jatuh Tempo</th><th>Tgl Kembali</th><th>Hari Terlambat</th>
                            <th>Jumlah Denda</th><th>Status</th><th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($denda as $d): ?>
                        <tr>
                            <td><?= $d['id_peminjam'] ?></td>
                            <td><?= $d['nama_anggota'] ?></td>
                            <td><?= $d['nama_petugas'] ?></td>
                            <td><?= $d['tanggal_jatuh_tempo'] ?></td>
                            <td><?= $d['tanggal_pengembalian'] ?></td>
                            <td><?= $d['hari_terlambat'] ?> hari</td>
                            <td>Rp <?= number_format($d['jumlah_denda'], 0, ',', '.') ?></td>
                            <td>
                                <span class="badge <?= $d['status_pembayaran'] == 'Lunas' ? 'bg-success' : 'bg-danger' ?>">
                                    <?= $d['status_pembayaran'] ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($d['status_pembayaran'] == 'Belum Lunas'): ?>
                                    <a href="?bayar=<?= $d['id_peminjam'] ?>&anggota=<?= $d['id_anggota'] ?>" class="btn btn-sm btn-success" onclick="return confirm('Tandai denda ini lunas?')"><i class="fas fa-check"></i> Bayar</a>
                                <?php else: ?>
                                    <span class="text-muted">Lunas</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($denda)): ?>
                        <tr><td colspan="9" class="text-center">Belum ada data denda</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="assets/js/script.js"></script>
    <script>AOS.init();</script>
</body>
</html>