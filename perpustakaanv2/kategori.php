<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

// Proses Tambah
if (isset($_POST['tambah'])) {
    $nama = escape($_POST['nama']);
    $deskripsi = escape($_POST['deskripsi']);
    $lokasi = escape($_POST['lokasi']);
    $jumlah = (int)$_POST['jumlah'];
    $kode = escape($_POST['kode']);
    $tgl = date('Y-m-d');
    $status = 'Aktif';
    $sql = "INSERT INTO kategori_buku (nama_kategori, deskripsi, lokasi_rak, jumlah_buku, kode_kategori, tanggal_dibuat, status_kategori) VALUES ('$nama','$deskripsi','$lokasi','$jumlah','$kode','$tgl','$status')";
    query($sql);
    header('Location: kategori.php');
    exit;
}

// Proses Edit
if (isset($_POST['edit'])) {
    $id = (int)$_POST['id'];
    $nama = escape($_POST['nama']);
    $deskripsi = escape($_POST['deskripsi']);
    $lokasi = escape($_POST['lokasi']);
    $jumlah = (int)$_POST['jumlah'];
    $kode = escape($_POST['kode']);
    $status = $_POST['status'];
    $sql = "UPDATE kategori_buku SET nama_kategori='$nama', deskripsi='$deskripsi', lokasi_rak='$lokasi', jumlah_buku='$jumlah', kode_kategori='$kode', status_kategori='$status' WHERE id_kategori=$id";
    query($sql);
    header('Location: kategori.php');
    exit;
}

// Proses Hapus
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    query("DELETE FROM kategori_buku WHERE id_kategori=$id");
    header('Location: kategori.php');
    exit;
}

// Ambil data kategori
$result = query("SELECT * FROM kategori_buku ORDER BY tanggal_dibuat DESC");
$kategori = fetchAll($result);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Kategori - Perpustakaan</title>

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
        }
        .table-glass thead {
            background: rgba(106, 130, 251, 0.15);
            backdrop-filter: blur(8px);
        }
        .table-glass th {
            color: #ff0000;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 0.85rem;
            padding: 16px 12px;
            border-bottom: 2px solid rgba(255,255,255,0.05);
        }
        .table-glass td {
            padding: 14px 12px;
            vertical-align: middle;
            color: rgba(255, 0, 0, 0.85);
            border-bottom: 1px solid rgba(255,255,255,0.04);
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

        /* ===== BADGE STATUS ===== */
        .badge-status {
            padding: 6px 14px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.75rem;
            letter-spacing: 0.3px;
            text-transform: uppercase;
        }
        .badge-status.aktif {
            background: rgba(28, 200, 138, 0.2);
            color: #1cc88a;
            border: 1px solid rgba(28, 200, 138, 0.3);
        }
        .badge-status.nonaktif {
            background: rgba(231, 74, 59, 0.2);
            color: #e74a3b;
            border: 1px solid rgba(231, 74, 59, 0.3);
        }

        /* ===== TOMBOL AKSI ===== */
        .btn-action {
            border-radius: 50px;
            padding: 6px 14px;
            font-size: 0.8rem;
            transition: all 0.3s ease;
            border: none;
        }
        .btn-action:hover {
            transform: translateY(-2px) scale(1.05);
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
            padding: 12px 16px;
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
            font-size: 0.9rem;
            margin-bottom: 6px;
        }

        /* ===== RESPONSIF ===== */
        @media (max-width: 991.98px) {
            .main-content { padding: 15px; }
            .page-title { font-size: 1.8rem; }
            .table-glass { font-size: 0.85rem; }
            .table-glass th, .table-glass td { padding: 10px 8px; }
            .btn-glass { padding: 8px 16px; font-size: 0.9rem; }
        }
        @media (max-width: 576px) {
            .page-title { font-size: 1.5rem; }
            .table-glass th, .table-glass td { font-size: 0.75rem; padding: 6px 4px; }
            .btn-action { padding: 4px 10px; font-size: 0.7rem; }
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
            <i class="fas fa-tags"></i> Manajemen Kategori
        </div>

        <!-- TOMBOL TAMBAH & KARTU TABEL -->
        <div data-aos="fade-up" data-aos-delay="100">
            <div class="glass-card">
                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
                    <div>
                        <span class="text-muted" style="opacity:0.7;">
                            <i class="fas fa-layer-group me-1"></i> Total Kategori: <strong><?= count($kategori) ?></strong>
                        </span>
                    </div>
                    <button class="btn btn-glass" data-bs-toggle="modal" data-bs-target="#modalKategori" onclick="resetForm()">
                        <i class="fas fa-plus-circle"></i> Tambah Kategori
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table table-glass" data-aos="fade-up" data-aos-delay="200">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>Deskripsi</th>
                                <th>Lokasi Rak</th>
                                <th>Jumlah</th>
                                <th>Kode</th>
                                <th>Tgl Dibuat</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($kategori) > 0): ?>
                                <?php foreach ($kategori as $k): ?>
                                <tr data-aos="fade-up" data-aos-delay="50">
                                    <td><strong>#<?= $k['id_kategori'] ?></strong></td>
                                    <td><span style="color:#fda085;"><?= $k['nama_kategori'] ?></span></td>
                                    <td><?= $k['deskripsi'] ?></td>
                                    <td><i class="fas fa-map-pin me-1" style="color:#6a82fb;"></i> <?= $k['lokasi_rak'] ?></td>
                                    <td><span class="badge bg-primary bg-opacity-25 text-white"><?= $k['jumlah_buku'] ?></span></td>
                                    <td><code style="background:rgba(255,255,255,0.05); padding:2px 10px; border-radius:6px;"><?= $k['kode_kategori'] ?></code></td>
                                    <td><i class="far fa-calendar-alt me-1" style="opacity:0.5;"></i> <?= $k['tanggal_dibuat'] ?></td>
                                    <td>
                                        <span class="badge-status <?= strtolower($k['status_kategori']) ?>">
                                            <?= $k['status_kategori'] ?>
                                        </span>
                                    </td>
                                    <td>
                                        <button class="btn-action warning me-1" data-bs-toggle="modal" data-bs-target="#modalKategori" 
                                            onclick="editKategori(
                                                <?= $k['id_kategori'] ?>,
                                                '<?= addslashes($k['nama_kategori']) ?>',
                                                '<?= addslashes($k['deskripsi']) ?>',
                                                '<?= $k['lokasi_rak'] ?>',
                                                <?= $k['jumlah_buku'] ?>,
                                                '<?= $k['kode_kategori'] ?>',
                                                '<?= $k['status_kategori'] ?>'
                                            )">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <a href="?hapus=<?= $k['id_kategori'] ?>" class="btn-action danger" onclick="return confirm('Yakin ingin menghapus kategori ini?')">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="9" class="text-center py-4" style="opacity:0.6;">
                                        <i class="fas fa-inbox fa-2x d-block mb-2"></i>
                                        Belum ada kategori. Silakan tambahkan!
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <!-- === MODAL KATEGORI === -->
    <div class="modal fade" id="modalKategori" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle"><i class="fas fa-tag me-2"></i>Tambah Kategori</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="id" id="editId">
                        <div class="mb-3">
                            <label for="nama">Nama Kategori</label>
                            <input type="text" name="nama" id="nama" class="form-control" placeholder="Contoh: Fiksi Ilmiah" required>
                        </div>
                        <div class="mb-3">
                            <label for="deskripsi">Deskripsi</label>
                            <textarea name="deskripsi" id="deskripsi" class="form-control" rows="2" placeholder="Deskripsi singkat" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="lokasi">Lokasi Rak</label>
                            <input type="text" name="lokasi" id="lokasi" class="form-control" placeholder="Contoh: Rak A-12" required>
                        </div>
                        <div class="mb-3">
                            <label for="jumlah">Jumlah Buku</label>
                            <input type="number" name="jumlah" id="jumlah" class="form-control" min="0" value="0" required>
                        </div>
                        <div class="mb-3">
                            <label for="kode">Kode Kategori</label>
                            <input type="text" name="kode" id="kode" class="form-control" placeholder="Contoh: SCI-FI" required>
                        </div>
                        <div class="mb-3" id="statusGroup" style="display:none;">
                            <label for="status">Status</label>
                            <select name="status" id="status" class="form-select">
                                <option value="Aktif">Aktif</option>
                                <option value="Nonaktif">Nonaktif</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1);">Batal</button>
                        <button type="submit" name="tambah" id="submitBtn" class="btn btn-glass">Simpan</button>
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

        // ===== FUNGSI FORM =====
        function resetForm() {
            document.getElementById('modalTitle').innerHTML = '<i class="fas fa-tag me-2"></i>Tambah Kategori';
            document.getElementById('editId').value = '';
            document.getElementById('nama').value = '';
            document.getElementById('deskripsi').value = '';
            document.getElementById('lokasi').value = '';
            document.getElementById('jumlah').value = '0';
            document.getElementById('kode').value = '';
            document.getElementById('statusGroup').style.display = 'none';
            document.getElementById('submitBtn').name = 'tambah';
            document.getElementById('submitBtn').innerHTML = 'Simpan';
        }

        function editKategori(id, nama, deskripsi, lokasi, jumlah, kode, status) {
            document.getElementById('modalTitle').innerHTML = '<i class="fas fa-edit me-2"></i>Edit Kategori';
            document.getElementById('editId').value = id;
            document.getElementById('nama').value = nama;
            document.getElementById('deskripsi').value = deskripsi;
            document.getElementById('lokasi').value = lokasi;
            document.getElementById('jumlah').value = jumlah;
            document.getElementById('kode').value = kode;
            document.getElementById('status').value = status;
            document.getElementById('statusGroup').style.display = 'block';
            document.getElementById('submitBtn').name = 'edit';
            document.getElementById('submitBtn').innerHTML = 'Update';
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