<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

// Ambil data anggota aktif dan buku tersedia
$anggotaResult = query("SELECT id_anggota, nama_anggota FROM anggota_perpustakaan WHERE status_anggota='Aktif'");
$anggotaList = fetchAll($anggotaResult);
$bukuResult = query("SELECT id_buku, judul_buku, stok_buku FROM nama_buku WHERE stok_buku > 0");
$bukuList = fetchAll($bukuResult);

// Proses Tambah Pinjaman
if (isset($_POST['tambah'])) {
    $idAnggota = escape($_POST['anggota']);
    $idBuku = (int)$_POST['buku'];
    $tglPinjam = $_POST['tgl_pinjam'];
    $tglKembali = $_POST['tgl_kembali'];
    $jumlah = (int)$_POST['jumlah'];
    $idPetugas = 3; // default petugas, sesuaikan dengan id petugas yang ada
    $status = 'Dipinjam';
    
    // Cek stok
    $cekStok = query("SELECT stok_buku FROM nama_buku WHERE id_buku=$idBuku");
    $stok = fetchOne($cekStok)['stok_buku'];
    if ($stok < $jumlah) {
        echo "<script>alert('Stok tidak mencukupi!'); window.location='pinjaman.php';</script>";
        exit;
    }
    
    $sql = "INSERT INTO pinjaman_buku (id_anggota, id_petugas, id_buku, tanggal_pinjam, tanggal_kembali, jumlah_buku, status_pinjaman) VALUES ('$idAnggota','$idPetugas','$idBuku','$tglPinjam','$tglKembali','$jumlah','$status')";
    query($sql);
    // Kurangi stok
    query("UPDATE nama_buku SET stok_buku = stok_buku - $jumlah WHERE id_buku=$idBuku");
    header('Location: pinjaman.php');
    exit;
}

// PROSES PENGEMBALIAN (dengan perhitungan denda otomatis)
if (isset($_GET['kembalikan'])) {
    $idPinjam = (int)$_GET['kembalikan'];
    $pinjam = fetchOne(query("SELECT * FROM pinjaman_buku WHERE id_pinjaman=$idPinjam"));
    if ($pinjam && $pinjam['status_pinjaman'] == 'Dipinjam') {
        $tglJatuhTempo = $pinjam['tanggal_kembali'];
        $tglSekarang = date('Y-m-d');
        $hariTerlambat = (strtotime($tglSekarang) - strtotime($tglJatuhTempo)) / (60*60*24);
        if ($hariTerlambat < 0) $hariTerlambat = 0;
        $denda = hitungDenda($hariTerlambat);
        
        // Insert ke denda jika ada denda
        if ($denda > 0) {
            $idAnggota = $pinjam['id_anggota'];
            $idPetugas = 3; // petugas yg memproses
            $sqlDenda = "INSERT INTO denda (id_peminjam, id_anggota, id_petugas, tanggal_jatuh_tempo, tanggal_pengembalian, hari_terlambat, jumlah_denda, status_pembayaran) VALUES ($idPinjam, '$idAnggota', '$idPetugas', '$tglJatuhTempo', '$tglSekarang', $hariTerlambat, $denda, 'Belum Lunas')";
            query($sqlDenda);
        }
        
        // Update status pinjaman
        query("UPDATE pinjaman_buku SET status_pinjaman='Dikembalikan' WHERE id_pinjaman=$idPinjam");
        // Tambah stok
        $idBuku = $pinjam['id_buku'];
        $jml = $pinjam['jumlah_buku'];
        query("UPDATE nama_buku SET stok_buku = stok_buku + $jml WHERE id_buku=$idBuku");
        
        // Insert ke pengembalian_buku (opsional)
        $statusPengembalian = ($hariTerlambat > 0) ? 'Terlambat' : 'Tepat Waktu';
        $sqlPengembalian = "INSERT INTO pengembalian_buku (id_pinjaman, id_anggota, id_petugas, tanggal_pengembaliian, kondisi_buku, jumlah_buku, status_pengembaliian) VALUES ($idPinjam, '{$pinjam['id_anggota']}', 3, '$tglSekarang', 'Baik', $jml, '$statusPengembalian')";
        query($sqlPengembalian);
        
        echo "<script>alert('Buku berhasil dikembalikan! " . ($denda > 0 ? "Denda: Rp " . number_format($denda,0,',','.') : "Tepat waktu") . "'); window.location='pinjaman.php';</script>";
        exit;
    } else {
        echo "<script>alert('Data pinjaman tidak valid!'); window.location='pinjaman.php';</script>";
        exit;
    }
}

// Ambil data pinjaman dengan join
$pinjamanResult = query("SELECT p.*, a.nama_anggota, b.judul_buku FROM pinjaman_buku p JOIN anggota_perpustakaan a ON p.id_anggota=a.id_anggota JOIN nama_buku b ON p.id_buku=b.id_buku ORDER BY p.tanggal_pinjam DESC");
$pinjaman = fetchAll($pinjamanResult);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Peminjaman - Perpustakaan</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <!-- AOS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        /* ===== RESET & BASE ===== */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #0f0c29;
            background: linear-gradient(135deg, #0f0c29 0%, #302b63 50%, #24243e 100%);
            background-size: 400% 400%;
            animation: gradientBG 18s ease infinite;
            min-height: 100vh;
            color: #ffffff;
            overflow-x: hidden;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* ===== PARTIKEL CANVAS ===== */
        #particles-canvas {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            pointer-events: none;
        }

        /* ===== MAIN CONTENT ===== */
        .main-content {
            position: relative;
            z-index: 1;
            margin-left: 0;
            padding: 20px 30px;
            min-height: 100vh;
        }
        @media (min-width: 992px) {
            .main-content {
                margin-left: 270px;
                padding: 30px 40px;
            }
        }

        /* ===== JUDUL ===== */
        .page-title {
            font-weight: 700;
            font-size: 2.2rem;
            letter-spacing: 0.5px;
            margin-bottom: 30px;
            background: linear-gradient(90deg, #f6d365, #fda085, #f6d365);
            background-size: 300% 300%;
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            animation: gradientShift 5s ease-in-out infinite;
            text-shadow: 0 0 30px rgba(253, 160, 133, 0.3);
        }
        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        .page-title i {
            color: #6a82fb;
            margin-right: 12px;
            animation: spinSlow 10s linear infinite;
        }
        @keyframes spinSlow {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* ===== KARTU GLASS ===== */
        .glass-card {
            background: rgba(255, 255, 255, 0.06);
            backdrop-filter: blur(16px) saturate(180%);
            -webkit-backdrop-filter: blur(16px) saturate(180%);
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
            padding: 24px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .glass-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 30px 60px rgba(0,0,0,0.6);
        }

        /* ===== TOMBOL ===== */
        .btn-glass {
            background: rgba(106, 130, 251, 0.2);
            border: 1px solid rgba(106, 130, 251, 0.3);
            color: #fff;
            backdrop-filter: blur(8px);
            transition: all 0.3s ease;
            border-radius: 50px;
            padding: 10px 24px;
            font-weight: 600;
            letter-spacing: 0.3px;
        }
        .btn-glass:hover {
            background: rgba(106, 130, 251, 0.4);
            border-color: #6a82fb;
            transform: scale(1.05);
            box-shadow: 0 0 25px rgba(106, 130, 251, 0.3);
            color: #fff;
        }
        .btn-glass i {
            margin-right: 8px;
        }

        /* ===== TABEL ===== */
        .table-glass {
            background: rgba(255, 255, 255, 0.04);
            backdrop-filter: blur(12px);
            border-radius: 20px;
            overflow: hidden;
            border-collapse: separate;
            border-spacing: 0;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            width: 100%;
        }
        .table-glass thead {
            background: rgba(106, 130, 251, 0.15);
            backdrop-filter: blur(8px);
        }
        .table-glass th {
            color: #fda085;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 0.75rem;
            padding: 12px 8px;
            border-bottom: 2px solid rgba(255,255,255,0.05);
            white-space: nowrap;
        }
        .table-glass td {
            padding: 10px 8px;
            vertical-align: middle;
            color: rgba(255, 0, 0, 0.85);
            border-bottom: 1px solid rgba(255,255,255,0.04);
            font-size: 0.9rem;
        }
        .table-glass tbody tr {
            transition: all 0.3s ease;
        }
        .table-glass tbody tr:hover {
            background: rgba(255, 255, 255, 0.06);
            transform: scale(1.01);
        }
        .table-glass tbody tr:last-child td {
            border-bottom: none;
        }

        /* ===== BADGE ===== */
        .badge-status {
            padding: 5px 14px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        .badge-status.dipinjam {
            background: rgba(246, 194, 62, 0.25);
            color: #f6c23e;
            border: 1px solid rgba(246, 194, 62, 0.3);
        }
        .badge-status.dikembalikan {
            background: rgba(28, 200, 138, 0.25);
            color: #1cc88a;
            border: 1px solid rgba(28, 200, 138, 0.3);
        }
        .badge-late {
            padding: 3px 10px;
            border-radius: 50px;
            font-size: 0.6rem;
            font-weight: 700;
            text-transform: uppercase;
            background: rgba(231, 74, 59, 0.25);
            color: #e74a3b;
            border: 1px solid rgba(231, 74, 59, 0.3);
        }
        .badge-ontime {
            padding: 3px 10px;
            border-radius: 50px;
            font-size: 0.6rem;
            font-weight: 700;
            text-transform: uppercase;
            background: rgba(28, 200, 138, 0.25);
            color: #1cc88a;
            border: 1px solid rgba(28, 200, 138, 0.3);
        }

        /* ===== TOMBOL AKSI ===== */
        .btn-action {
            border-radius: 50px;
            padding: 6px 14px;
            font-size: 0.75rem;
            transition: all 0.3s ease;
            border: none;
        }
        .btn-action:hover {
            transform: translateY(-2px) scale(1.05);
        }
        .btn-action.success {
            background: rgba(28, 200, 138, 0.2);
            color: #1cc88a;
            border: 1px solid rgba(28, 200, 138, 0.3);
        }
        .btn-action.success:hover {
            background: rgba(28, 200, 138, 0.4);
            box-shadow: 0 0 20px rgba(28, 200, 138, 0.2);
        }
        .btn-action.warning {
            background: rgba(246, 194, 62, 0.2);
            color: #f6c23e;
            border: 1px solid rgba(246, 194, 62, 0.3);
        }
        .btn-action.warning:hover {
            background: rgba(246, 194, 62, 0.4);
            box-shadow: 0 0 20px rgba(246, 194, 62, 0.2);
        }
        .btn-action.danger {
            background: rgba(231, 74, 59, 0.2);
            color: #e74a3b;
            border: 1px solid rgba(231, 74, 59, 0.3);
        }
        .btn-action.danger:hover {
            background: rgba(231, 74, 59, 0.4);
            box-shadow: 0 0 20px rgba(231, 74, 59, 0.2);
        }

        /* ===== MODAL GLASS ===== */
        .modal-content {
            background: rgba(15, 12, 41, 0.9);
            backdrop-filter: blur(24px) saturate(200%);
            -webkit-backdrop-filter: blur(24px) saturate(200%);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 24px;
            box-shadow: 0 30px 60px rgba(0,0,0,0.6);
            color: #fff;
        }
        .modal-header {
            border-bottom: 1px solid rgba(255,255,255,0.06);
        }
        .modal-header .modal-title {
            background: linear-gradient(90deg, #f6d365, #fda085);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            font-weight: 700;
        }
        .modal-footer {
            border-top: 1px solid rgba(255,255,255,0.06);
        }
        .modal .btn-close {
            filter: invert(1) brightness(2);
        }
        .modal .form-control, .modal .form-select {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            color: #fff;
            border-radius: 12px;
            padding: 10px 16px;
            transition: all 0.3s ease;
        }
        .modal .form-control:focus, .modal .form-select:focus {
            background: rgba(255,255,255,0.08);
            border-color: #6a82fb;
            box-shadow: 0 0 20px rgba(106, 130, 251, 0.15);
            color: #fff;
        }
        .modal .form-control::placeholder {
            color: rgba(255,255,255,0.3);
        }
        .modal label {
            font-weight: 600;
            color: rgba(255,255,255,0.7);
            font-size: 0.85rem;
            margin-bottom: 4px;
        }
        .modal .form-select option {
            background: #1a1a2e;
            color: #fff;
        }

        /* ===== RESPONSIF ===== */
        @media (max-width: 991.98px) {
            .main-content { padding: 15px; }
            .page-title { font-size: 1.8rem; }
            .table-glass { font-size: 0.75rem; }
            .table-glass th, .table-glass td { padding: 6px 4px; }
            .btn-glass { padding: 8px 16px; font-size: 0.85rem; }
        }
        @media (max-width: 576px) {
            .page-title { font-size: 1.4rem; }
            .table-glass th, .table-glass td { font-size: 0.65rem; padding: 4px 2px; }
            .btn-action { padding: 4px 8px; font-size: 0.6rem; }
            .modal .form-control, .modal .form-select { padding: 8px 12px; }
        }

        /* ===== SCROLLBAR ===== */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: rgba(255,255,255,0.05); }
        ::-webkit-scrollbar-thumb { background: rgba(106, 130, 251, 0.4); border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: rgba(106, 130, 251, 0.6); }
    </style>
</head>
<body>

    <!-- === CANVAS PARTIKEL === -->
    <canvas id="particles-canvas"></canvas>

    <!-- === SIDEBAR === -->
    <?php include 'includes/sidebar.php'; ?>

    <!-- === MAIN CONTENT === -->
    <div class="main-content">

        <!-- JUDUL -->
        <div class="page-title animate__animated animate__fadeInDown">
            <i class="fas fa-hand-holding"></i> Manajemen Peminjaman
        </div>

        <!-- TOMBOL TAMBAH & KARTU TABEL -->
        <div data-aos="fade-up" data-aos-delay="100">
            <div class="glass-card">
                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
                    <div>
                        <span class="text-muted" style="opacity:0.7;">
                            <i class="fas fa-layer-group me-1"></i> Total Peminjaman: <strong><?= count($pinjaman) ?></strong>
                        </span>
                    </div>
                    <button class="btn btn-glass" data-bs-toggle="modal" data-bs-target="#modalPinjam" onclick="resetForm()">
                        <i class="fas fa-plus-circle"></i> Tambah Peminjaman
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table table-glass" data-aos="fade-up" data-aos-delay="200">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Anggota</th>
                                <th>Buku</th>
                                <th>Jumlah</th>
                                <th>Tgl Pinjam</th>
                                <th>Jatuh Tempo</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($pinjaman) > 0): ?>
                                <?php foreach ($pinjaman as $p): 
                                    $hariIni = date('Y-m-d');
                                    $terlambat = ($p['tanggal_kembali'] < $hariIni && $p['status_pinjaman'] == 'Dipinjam');
                                    $isDipinjam = ($p['status_pinjaman'] == 'Dipinjam');
                                ?>
                                <tr data-aos="fade-up" data-aos-delay="50">
                                    <td><strong>#<?= $p['id_pinjaman'] ?></strong></td>
                                    <td><span style="color:#fda085;"><?= $p['nama_anggota'] ?></span></td>
                                    <td><?= $p['judul_buku'] ?></td>
                                    <td><span class="badge bg-primary bg-opacity-25 text-white"><?= $p['jumlah_buku'] ?></span></td>
                                    <td><i class="far fa-calendar-alt me-1" style="opacity:0.5;"></i> <?= $p['tanggal_pinjam'] ?></td>
                                    <td>
                                        <?= $p['tanggal_kembali'] ?>
                                        <?php if ($isDipinjam): ?>
                                            <span class="<?= $terlambat ? 'badge-late' : 'badge-ontime' ?> ms-1">
                                                <?= $terlambat ? 'Terlambat' : 'On Time' ?>
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge-status <?= strtolower($p['status_pinjaman']) ?>">
                                            <?= $p['status_pinjaman'] ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($isDipinjam): ?>
                                            <a href="?kembalikan=<?= $p['id_pinjaman'] ?>" class="btn-action success" onclick="return confirm('Kembalikan buku ini?')">
                                                <i class="fas fa-undo-alt"></i> Kembalikan
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted" style="opacity:0.5;">Selesai</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center py-4" style="opacity:0.6;">
                                        <i class="fas fa-inbox fa-2x d-block mb-2"></i>
                                        Belum ada peminjaman.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <!-- === MODAL TAMBAH PINJAMAN === -->
    <div class="modal fade" id="modalPinjam" tabindex="-1" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-hand-holding me-2"></i>Tambah Peminjaman</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="anggota">Anggota</label>
                            <select name="anggota" id="anggota" class="form-select" required>
                                <option value="">Pilih Anggota</option>
                                <?php foreach ($anggotaList as $a): ?>
                                <option value="<?= $a['id_anggota'] ?>"><?= $a['nama_anggota'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="bukuSelect">Buku</label>
                            <select name="buku" id="bukuSelect" class="form-select" required>
                                <option value="">Pilih Buku</option>
                                <?php foreach ($bukuList as $b): ?>
                                <option value="<?= $b['id_buku'] ?>" data-stok="<?= $b['stok_buku'] ?>"><?= $b['judul_buku'] ?> (Stok: <?= $b['stok_buku'] ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="jumlah">Jumlah</label>
                            <input type="number" name="jumlah" id="jumlah" class="form-control" min="1" value="1" required>
                        </div>
                        <div class="mb-3">
                            <label for="tgl_pinjam">Tanggal Pinjam</label>
                            <input type="date" name="tgl_pinjam" id="tgl_pinjam" class="form-control" required value="<?= date('Y-m-d') ?>">
                        </div>
                        <div class="mb-3">
                            <label for="tgl_kembali">Tanggal Kembali (Jatuh Tempo)</label>
                            <input type="date" name="tgl_kembali" id="tgl_kembali" class="form-control" required min="<?= date('Y-m-d', strtotime('+1 day')) ?>">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1);">Batal</button>
                        <button type="submit" name="tambah" class="btn btn-glass">Pinjam</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- === SCRIPTS === -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Inisialisasi AOS
        AOS.init({
            once: true,
            duration: 700,
            easing: 'ease-out-cubic',
        });

        // ===== FUNGSI RESET FORM =====
        function resetForm() {
            document.getElementById('anggota').value = '';
            document.getElementById('bukuSelect').value = '';
            document.getElementById('jumlah').value = '1';
            document.getElementById('tgl_pinjam').value = '<?= date('Y-m-d') ?>';
            document.getElementById('tgl_kembali').value = '';
        }

        // ===== PARTIKEL (SAMA DENGAN DASHBOARD) =====
        (function() {
            const canvas = document.getElementById('particles-canvas');
            const ctx = canvas.getContext('2d');
            let width, height;
            let particles = [];
            const NUM_PARTICLES = 60;

            function resize() {
                width = canvas.width = window.innerWidth;
                height = canvas.height = window.innerHeight;
            }
            window.addEventListener('resize', resize);
            resize();

            class Particle {
                constructor() {
                    this.x = Math.random() * width;
                    this.y = Math.random() * height;
                    this.size = Math.random() * 2 + 0.5;
                    this.speedX = (Math.random() - 0.5) * 0.3;
                    this.speedY = (Math.random() - 0.5) * 0.3;
                    this.opacity = Math.random() * 0.5 + 0.15;
                }
                update() {
                    this.x += this.speedX;
                    this.y += this.speedY;
                    if (this.x < 0 || this.x > width) this.speedX *= -1;
                    if (this.y < 0 || this.y > height) this.speedY *= -1;
                }
                draw() {
                    ctx.beginPath();
                    ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
                    ctx.fillStyle = `rgba(255, 255, 255, ${this.opacity})`;
                    ctx.fill();
                }
            }

            for (let i = 0; i < NUM_PARTICLES; i++) {
                particles.push(new Particle());
            }

            function animate() {
                ctx.clearRect(0, 0, width, height);
                particles.forEach(p => {
                    p.update();
                    p.draw();
                });
                // Garis koneksi
                for (let i = 0; i < particles.length; i++) {
                    for (let j = i + 1; j < particles.length; j++) {
                        const dx = particles[i].x - particles[j].x;
                        const dy = particles[i].y - particles[j].y;
                        const dist = Math.sqrt(dx*dx + dy*dy);
                        if (dist < 120) {
                            ctx.beginPath();
                            ctx.moveTo(particles[i].x, particles[i].y);
                            ctx.lineTo(particles[j].x, particles[j].y);
                            ctx.strokeStyle = `rgba(255, 255, 255, ${0.06 * (1 - dist/120)})`;
                            ctx.lineWidth = 0.6;
                            ctx.stroke();
                        }
                    }
                }
                requestAnimationFrame(animate);
            }
            animate();
        })();
    </script>
</body>
</html>