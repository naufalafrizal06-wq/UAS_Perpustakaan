<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

// --- Flash message ---
$flash = ['type' => '', 'message' => ''];

// Proses Tambah
if (isset($_POST['tambah'])) {
    $errors = [];
    if (empty($_POST['nama'])) $errors[] = "Nama harus diisi";
    if (empty($_POST['alamat'])) $errors[] = "Alamat harus diisi";
    if (empty($_POST['telp'])) $errors[] = "Telepon harus diisi";
    if (empty($_POST['email']) || !filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) $errors[] = "Email tidak valid";
    
    if (count($errors) > 0) {
        $flash['type'] = 'error';
        $flash['message'] = implode('<br>', $errors);
    } else {
        $id = generateIdAnggota();
        $nama = escape($_POST['nama']);
        $jk = $_POST['jk'];
        $alamat = escape($_POST['alamat']);
        $telp = escape($_POST['telp']);
        $email = escape($_POST['email']);
        $tgl = date('Y-m-d');
        $status = 'Aktif';
        $sql = "INSERT INTO anggota_perpustakaan VALUES ('$id','$nama','$jk','$alamat','$telp','$email','$tgl','$status')";
        if (query($sql)) {
            $flash['type'] = 'success';
            $flash['message'] = "Anggota <strong>$nama</strong> berhasil ditambahkan!";
        } else {
            $flash['type'] = 'error';
            $flash['message'] = "Gagal menambahkan anggota: " . mysqli_error($conn);
        }
    }
}

// Proses Edit
if (isset($_POST['edit'])) {
    $errors = [];
    if (empty($_POST['nama'])) $errors[] = "Nama harus diisi";
    if (empty($_POST['alamat'])) $errors[] = "Alamat harus diisi";
    if (empty($_POST['telp'])) $errors[] = "Telepon harus diisi";
    if (empty($_POST['email']) || !filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) $errors[] = "Email tidak valid";
    
    if (count($errors) > 0) {
        $flash['type'] = 'error';
        $flash['message'] = implode('<br>', $errors);
    } else {
        $id = $_POST['id'];
        $nama = escape($_POST['nama']);
        $jk = $_POST['jk'];
        $alamat = escape($_POST['alamat']);
        $telp = escape($_POST['telp']);
        $email = escape($_POST['email']);
        $status = $_POST['status'];
        $sql = "UPDATE anggota_perpustakaan SET nama_anggota='$nama', jenis_kelamin='$jk', alamat='$alamat', no_telepon='$telp', email='$email', status_anggota='$status' WHERE id_anggota='$id'";
        if (query($sql)) {
            $flash['type'] = 'success';
            $flash['message'] = "Anggota <strong>$nama</strong> berhasil diperbarui!";
        } else {
            $flash['type'] = 'error';
            $flash['message'] = "Gagal memperbarui anggota: " . mysqli_error($conn);
        }
    }
}

// Proses Hapus
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $check = query("SELECT COUNT(*) as total FROM pinjaman_buku WHERE id_anggota='$id' AND status_pinjaman='Dipinjam'");
    $row = fetchOne($check);
    if ($row['total'] > 0) {
        $flash['type'] = 'error';
        $flash['message'] = "Anggota sedang memiliki pinjaman aktif, tidak dapat dihapus!";
    } else {
        $sql = "DELETE FROM anggota_perpustakaan WHERE id_anggota='$id'";
        if (query($sql)) {
            $flash['type'] = 'success';
            $flash['message'] = "Anggota berhasil dihapus!";
        } else {
            $flash['type'] = 'error';
            $flash['message'] = "Gagal menghapus anggota: " . mysqli_error($conn);
        }
    }
}

// Ambil data anggota
$result = query("SELECT * FROM anggota_perpustakaan ORDER BY tanggal_daftar DESC");
$anggota = fetchAll($result);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Anggota</title>
    
    <!-- Bootstrap 5 Dark Theme -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <!-- AOS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        /* === DARK THEME RESET === */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #05050f;
            background: radial-gradient(ellipse at center, #12122a 0%, #0a0a18 70%, #05050f 100%);
            min-height: 100vh;
            color: #e0e0e0;
            overflow-x: hidden;
        }

        /* === PARTIKEL === */
        #particles-canvas {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            pointer-events: none;
        }

        /* === MAIN CONTENT === */
        .main-content {
            position: relative;
            z-index: 1;
            margin-left: 0;
            padding: 20px 30px;
            min-height: 100vh;
        }
        @media (min-width: 992px) {
            .main-content {
                margin-left: 250px;
                padding: 30px 40px;
            }
        }

        /* === JUDUL === */
        .page-title {
            font-weight: 800;
            font-size: 2.4rem;
            letter-spacing: 0.5px;
            text-shadow: 0 0 30px rgba(0, 212, 255, 0.2);
            margin-bottom: 25px;
            background: linear-gradient(135deg, #00d4ff, #ff6b35);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .page-title i {
            -webkit-text-fill-color: initial;
            color: #ff6b35;
            margin-right: 12px;
            text-shadow: 0 0 20px rgba(255, 107, 53, 0.3);
        }

        /* === TOMBOL NEON === */
        .btn-neon {
            background: transparent;
            border: 2px solid #00d4ff;
            color: #00d4ff;
            border-radius: 16px;
            padding: 12px 28px;
            font-weight: 700;
            font-size: 0.95rem;
            letter-spacing: 0.5px;
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            box-shadow: 0 0 20px rgba(0, 212, 255, 0.1);
            position: relative;
            overflow: hidden;
        }
        .btn-neon::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(0, 212, 255, 0.2) 0%, transparent 60%);
            opacity: 0;
            transition: 0.4s;
        }
        .btn-neon:hover {
            background: rgba(0, 212, 255, 0.1);
            box-shadow: 0 0 40px rgba(0, 212, 255, 0.3), inset 0 0 20px rgba(0, 212, 255, 0.05);
            transform: scale(1.05) translateY(-3px);
            color: #00d4ff;
        }
        .btn-neon:active {
            transform: scale(0.95);
        }

        /* === SEARCH BAR — SOLID DARK === */
        .search-bar {
            display: inline-flex;
            align-items: center;
            background: #0d0d24; /* solid dark */
            border: 1px solid rgba(0, 212, 255, 0.15);
            border-radius: 16px;
            padding: 8px 18px;
            gap: 12px;
            margin-bottom: 20px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        }
        .search-bar:focus-within {
            border-color: #00d4ff;
            box-shadow: 0 0 25px rgba(0, 212, 255, 0.1);
        }
        .search-bar i {
            color: rgba(0, 212, 255, 0.5);
            font-size: 1.1rem;
        }
        .search-bar input {
            background: transparent;
            border: none;
            color: #ffffff;
            outline: none;
            padding: 8px 0;
            width: 220px;
            font-size: 0.95rem;
        }
        .search-bar input::placeholder {
            color: rgba(255, 255, 255, 0.25);
        }

        /* === TABEL DARK SOLID === */
        .table-dark-glass {
            background: #0a0a1a; /* solid hitam pekat */
            border-radius: 24px;
            border: 1px solid rgba(0, 212, 255, 0.12);
            overflow: hidden;
            box-shadow: 0 25px 50px rgba(0,0,0,0.7);
        }
        .table-dark-glass thead {
            background: linear-gradient(135deg, rgba(0, 212, 255, 0.10), rgba(255, 107, 53, 0.05));
            border-bottom: 2px solid rgba(0, 212, 255, 0.12);
        }
        .table-dark-glass thead th {
            color: #90b8f8;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.7rem;
            letter-spacing: 1.5px;
            padding: 18px 16px;
            border-bottom: none;
        }
        .table-dark-glass tbody tr {
            border-bottom: 1px solid rgba(255,255,255,0.04);
            transition: all 0.25s ease;
        }
        .table-dark-glass tbody tr:hover {
            background: rgba(0, 212, 255, 0.06) !important;
            transform: scale(1.002);
        }
        .table-dark-glass tbody td {
            padding: 16px 16px;
            vertical-align: middle;
            font-size: 0.95rem;
            color: #d0d0e0;
        }
        /* Baris bergantian — kontras jelas */
        .table-dark-glass tbody tr:nth-child(odd) {
            background: rgba(255, 255, 255, 0.02);
        }
        .table-dark-glass tbody tr:nth-child(even) {
            background: rgba(0, 212, 255, 0.03);
        }
        .table-dark-glass tbody tr:nth-child(odd):hover {
            background: rgba(0, 212, 255, 0.08) !important;
        }
        .table-dark-glass tbody tr:nth-child(even):hover {
            background: rgba(255, 107, 53, 0.06) !important;
        }

        /* === WARNA TEKS === */
        .text-id {
            color: #000000;
            font-weight: 700;
            text-shadow: 0 0 15px rgba(255, 107, 53, 0.2);
        }
        .text-name {
            color: #000000;
            font-weight: 600;
        }
        .text-gender {
            color: #000000;
            font-weight: 500;
        }
        .text-soft {
            color: rgba(0, 0, 255, 0.8);
        }
        .text-soft-light {
            color: rgba(0, 0, 255, 0.6);
        }
        .text-date {
            color: rgba(0, 51, 255, 0.5);
            font-size: 0.85rem;
        }

        /* === BADGE STATUS === */
        .badge-status {
            padding: 6px 18px;
            border-radius: 30px;
            font-weight: 700;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            border: 1px solid transparent;
        }
        .badge-status.aktif {
            background: rgba(0, 255, 150, 0.12);
            color: #00ff96;
            border-color: rgba(0, 255, 150, 0.2);
            box-shadow: 0 0 15px rgba(0, 255, 150, 0.05);
        }
        .badge-status.nonaktif {
            background: rgba(255, 50, 50, 0.12);
            color: #ff5050;
            border-color: rgba(255, 50, 50, 0.2);
            box-shadow: 0 0 15px rgba(255, 50, 50, 0.05);
        }

        /* === TOMBOL AKSI === */
        .btn-action-neon {
            background: rgba(255,255,255,0.02);
            border: 1px solid rgba(255,255,255,0.06);
            color: rgba(255, 255, 255, 0.6);
            border-radius: 12px;
            padding: 6px 14px;
            transition: all 0.2s ease;
            font-size: 0.9rem;
            font-weight: 600;
        }
        .btn-action-neon:hover {
            transform: scale(1.1);
            box-shadow: 0 0 20px rgba(0,0,0,0.3);
        }
        .btn-action-neon.edit {
            border-color: rgba(255, 200, 50, 0.15);
            color: #f4c542;
        }
        .btn-action-neon.edit:hover {
            background: rgba(255, 200, 50, 0.08);
            border-color: #f4c542;
            box-shadow: 0 0 25px rgba(255, 200, 50, 0.1);
        }
        .btn-action-neon.delete {
            border-color: rgba(255, 50, 50, 0.15);
            color: #ff5050;
        }
        .btn-action-neon.delete:hover {
            background: rgba(255, 50, 50, 0.08);
            border-color: #ff5050;
            box-shadow: 0 0 25px rgba(255, 50, 50, 0.1);
        }

        /* === MODAL DARK SOLID === */
        .modal-content {
            background: #0b0b1e; /* solid dark */
            backdrop-filter: blur(30px);
            -webkit-backdrop-filter: blur(30px);
            border-radius: 32px;
            border: 1px solid rgba(0, 212, 255, 0.12);
            color: #e0e0e0;
            box-shadow: 0 50px 100px rgba(0,0,0,0.8);
        }
        .modal-header {
            border-bottom: 1px solid rgba(0, 212, 255, 0.08);
            padding: 22px 30px;
        }
        .modal-header .btn-close {
            filter: invert(1) brightness(1.5);
            opacity: 0.6;
        }
        .modal-title {
            font-weight: 700;
            font-size: 1.3rem;
            background: linear-gradient(135deg, #00d4ff, #ff6b35);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .modal-title i {
            -webkit-text-fill-color: initial;
            color: #ff6b35;
            margin-right: 10px;
        }
        .modal-body {
            padding: 30px;
        }
        .modal-footer {
            border-top: 1px solid rgba(0, 212, 255, 0.08);
            padding: 20px 30px;
        }
        .modal-footer .btn {
            border-radius: 14px;
            padding: 12px 32px;
            font-weight: 700;
            letter-spacing: 0.5px;
            transition: all 0.2s;
        }
        .modal-footer .btn-secondary {
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.08);
            color: #ccc;
        }
        .modal-footer .btn-secondary:hover {
            background: rgba(255,255,255,0.08);
        }
        .modal-footer .btn-primary {
            background: linear-gradient(135deg, #00d4ff, #ff6b35);
            border: none;
            box-shadow: 0 8px 25px rgba(0, 212, 255, 0.2);
            color: #fff;
        }
        .modal-footer .btn-primary:hover {
            transform: scale(1.02);
            box-shadow: 0 12px 35px rgba(0, 212, 255, 0.3);
        }

        /* === INPUT DARK === */
        .modal-body .form-control, .modal-body .form-select {
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 16px;
            color: #e0e0e0;
            padding: 14px 18px;
            transition: all 0.3s ease;
            font-size: 0.95rem;
        }
        .modal-body .form-control:focus, .modal-body .form-select:focus {
            background: rgba(255,255,255,0.06);
            border-color: #00d4ff;
            box-shadow: 0 0 0 4px rgba(0, 212, 255, 0.1), 0 0 30px rgba(0, 212, 255, 0.02);
            color: #fff;
        }
        .modal-body .form-control::placeholder {
            color: rgba(255,255,255,0.2);
        }
        .modal-body .form-select option {
            background: #0b0b1e;
            color: #e0e0e0;
        }
        .modal-body label {
            font-weight: 700;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: rgba(0, 212, 255, 0.6);
            margin-bottom: 6px;
        }

        /* === RESPONSIF === */
        @media (max-width: 768px) {
            .page-title { font-size: 1.8rem; }
            .table-dark-glass thead th, .table-dark-glass tbody td {
                padding: 10px 8px;
                font-size: 0.8rem;
            }
            .btn-action-neon { padding: 4px 10px; font-size: 0.8rem; }
            .modal-content { margin: 10px; }
            .search-bar input { width: 140px; }
        }
        @media (max-width: 576px) {
            .page-title { font-size: 1.5rem; }
            .btn-neon { padding: 10px 18px; font-size: 0.85rem; }
            .search-bar input { width: 100px; }
        }
    </style>
</head>
<body>

    <!-- === CANVAS PARTIKEL === -->
    <canvas id="particles-canvas"></canvas>

    <!-- === SIDEBAR === -->
    <?php include 'includes/sidebar.php'; ?>

    <!-- === MAIN CONTENT === -->
    <div class="main-content">

        <div class="page-title animate__animated animate__fadeInDown">
            <i class="fas fa-users"></i> Manajemen Anggota
        </div>

        <!-- Tombol Tambah NEON -->
        <div data-aos="fade-right" data-aos-delay="100">
            <button class="btn-neon mb-3" data-bs-toggle="modal" data-bs-target="#modalAnggota" onclick="resetForm()">
                <i class="fas fa-plus-circle"></i> Tambah Anggota
            </button>
        </div>

        <!-- Search Bar -->
        <div class="search-bar" data-aos="fade-left" data-aos-delay="150">
            <i class="fas fa-search"></i>
            <input type="text" id="searchInput" placeholder="Cari anggota..." onkeyup="filterTable()">
        </div>

        <!-- Tabel -->
        <div class="table-dark-glass" data-aos="fade-up" data-aos-delay="200">
            <div class="table-responsive">
                <table class="table table-dark-glass mb-0" id="anggotaTable">
                    <thead>
                        <tr>
                            <th>ID</th><th>Nama</th><th>JK</th><th>Alamat</th><th>Telepon</th><th>Email</th><th>Tgl Daftar</th><th>Status</th><th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($anggota as $a): ?>
                        <tr>
                            <td><span class="text-id"><?= $a['id_anggota'] ?></span></td>
                            <td><span class="text-name"><?= $a['nama_anggota'] ?></span></td>
                            <td><span class="text-gender"><?= $a['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan' ?></span></td>
                            <td><span class="text-soft"><?= $a['alamat'] ?></span></td>
                            <td><span class="text-soft-light"><?= $a['no_telepon'] ?></span></td>
                            <td><span class="text-soft-light"><?= $a['email'] ?></span></td>
                            <td><span class="text-date"><?= $a['tanggal_daftar'] ?></span></td>
                            <td>
                                <span class="badge-status <?= strtolower($a['status_anggota']) ?>">
                                    <?= $a['status_anggota'] ?>
                                </span>
                            </td>
                            <td>
                                <button class="btn-action-neon edit me-1" data-bs-toggle="modal" data-bs-target="#modalAnggota" 
                                        onclick="editAnggota('<?= $a['id_anggota'] ?>','<?= addslashes($a['nama_anggota']) ?>','<?= $a['jenis_kelamin'] ?>','<?= addslashes($a['alamat']) ?>','<?= $a['no_telepon'] ?>','<?= $a['email'] ?>','<?= $a['status_anggota'] ?>')">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <a href="#" class="btn-action-neon delete" onclick="confirmDelete('<?= $a['id_anggota'] ?>')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($anggota)): ?>
                        <tr><td colspan="9" class="text-center py-4" style="color:rgba(255,255,255,0.2);">Belum ada data anggota</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- === MODAL ANGGOTA === -->
    <div class="modal fade" id="modalAnggota" tabindex="-1" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle"><i class="fas fa-user-plus"></i>Tambah Anggota</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form id="formAnggota" method="POST" onsubmit="return validateForm()">
                    <div class="modal-body">
                        <input type="hidden" name="id" id="editId">
                        <div class="mb-3">
                            <label>Nama Lengkap</label>
                            <input type="text" name="nama" id="nama" class="form-control" placeholder="Masukkan nama lengkap" required>
                            <div class="invalid-feedback">Nama harus diisi</div>
                        </div>
                        <div class="mb-3">
                            <label>Jenis Kelamin</label>
                            <select name="jk" id="jk" class="form-select">
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Alamat</label>
                            <textarea name="alamat" id="alamat" class="form-control" rows="2" placeholder="Alamat lengkap" required></textarea>
                            <div class="invalid-feedback">Alamat harus diisi</div>
                        </div>
                        <div class="mb-3">
                            <label>No. Telepon</label>
                            <input type="text" name="telp" id="telp" class="form-control" placeholder="08xx-xxxx-xxxx" required>
                            <div class="invalid-feedback">Telepon harus diisi</div>
                        </div>
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" id="email" class="form-control" placeholder="email@example.com" required>
                            <div class="invalid-feedback">Email tidak valid</div>
                        </div>
                        <div class="mb-3" id="statusGroup" style="display:none;">
                            <label>Status</label>
                            <select name="status" id="status" class="form-select">
                                <option value="Aktif">Aktif</option>
                                <option value="Nonaktif">Nonaktif</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="tambah" id="submitBtn" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- === SCRIPTS === -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ once: true, duration: 800, easing: 'ease-out-cubic' });

        // === SWEETALERT2 NOTIFIKASI ===
        <?php if (!empty($flash['type']) && !empty($flash['message'])): ?>
        Swal.fire({
            icon: '<?= $flash['type'] ?>',
            title: '<?= $flash['type'] === 'success' ? 'Berhasil!' : 'Gagal!' ?>',
            html: '<?= $flash['message'] ?>',
            timer: 3000,
            timerProgressBar: true,
            showConfirmButton: true,
            confirmButtonColor: '#00d4ff',
            background: '#0a0a1a',
            color: '#e0e0e0',
            iconColor: '<?= $flash['type'] === 'success' ? '#00ff96' : '#ff5050' ?>',
        });
        <?php endif; ?>

        // === VALIDASI FORM ===
        function validateForm() {
            let valid = true;
            const nama = document.getElementById('nama');
            const alamat = document.getElementById('alamat');
            const telp = document.getElementById('telp');
            const email = document.getElementById('email');

            [nama, alamat, telp, email].forEach(el => el.classList.remove('is-invalid'));

            if (nama.value.trim() === '') {
                nama.classList.add('is-invalid');
                valid = false;
            }
            if (alamat.value.trim() === '') {
                alamat.classList.add('is-invalid');
                valid = false;
            }
            if (telp.value.trim() === '') {
                telp.classList.add('is-invalid');
                valid = false;
            }
            if (email.value.trim() === '' || !email.value.includes('@')) {
                email.classList.add('is-invalid');
                valid = false;
            }

            if (!valid) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Periksa Kembali',
                    text: 'Semua field wajib diisi dengan benar!',
                    confirmButtonColor: '#ff6b35',
                    background: '#0a0a1a',
                    color: '#e0e0e0',
                });
            }
            return valid;
        }

        // === KONFIRMASI HAPUS ===
        function confirmDelete(id) {
            Swal.fire({
                title: 'Hapus Anggota?',
                text: "Data yang dihapus tidak bisa dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ff5050',
                cancelButtonColor: '#666',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal',
                background: '#0a0a1a',
                color: '#e0e0e0',
                reverseButtons: true,
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '?hapus=' + id;
                }
            });
        }

        // === FUNGSI FORM ===
        function resetForm() {
            document.getElementById('modalTitle').innerHTML = '<i class="fas fa-user-plus"></i>Tambah Anggota';
            document.getElementById('editId').value = '';
            document.getElementById('nama').value = '';
            document.getElementById('jk').value = 'L';
            document.getElementById('alamat').value = '';
            document.getElementById('telp').value = '';
            document.getElementById('email').value = '';
            document.getElementById('statusGroup').style.display = 'none';
            document.getElementById('submitBtn').name = 'tambah';
            document.getElementById('submitBtn').innerHTML = 'Simpan';
            document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
        }

        function editAnggota(id, nama, jk, alamat, telp, email, status) {
            document.getElementById('modalTitle').innerHTML = '<i class="fas fa-user-edit"></i>Edit Anggota';
            document.getElementById('editId').value = id;
            document.getElementById('nama').value = nama;
            document.getElementById('jk').value = jk;
            document.getElementById('alamat').value = alamat;
            document.getElementById('telp').value = telp;
            document.getElementById('email').value = email;
            document.getElementById('status').value = status;
            document.getElementById('statusGroup').style.display = 'block';
            document.getElementById('submitBtn').name = 'edit';
            document.getElementById('submitBtn').innerHTML = 'Perbarui';
            document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
        }

        // === SEARCH ===
        function filterTable() {
            const input = document.getElementById('searchInput');
            const filter = input.value.toUpperCase();
            const table = document.getElementById('anggotaTable');
            const rows = table.getElementsByTagName('tr');
            for (let i = 1; i < rows.length; i++) {
                const cells = rows[i].getElementsByTagName('td');
                let found = false;
                for (let j = 0; j < cells.length - 1; j++) {
                    const txt = cells[j].textContent || cells[j].innerText;
                    if (txt.toUpperCase().indexOf(filter) > -1) {
                        found = true;
                        break;
                    }
                }
                rows[i].style.display = found ? '' : 'none';
            }
        }

        // === PARTIKEL ===
        (function() {
            const canvas = document.getElementById('particles-canvas');
            const ctx = canvas.getContext('2d');
            let width, height;
            let particles = [];
            const NUM = 70;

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
                    this.size = Math.random() * 2.5 + 0.5;
                    this.speedX = (Math.random() - 0.5) * 0.35;
                    this.speedY = (Math.random() - 0.5) * 0.35;
                    this.color = Math.random() > 0.5 ? 
                        `rgba(0, 212, 255, ${Math.random() * 0.4 + 0.1})` : 
                        `rgba(255, 107, 53, ${Math.random() * 0.4 + 0.1})`;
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
                    ctx.fillStyle = this.color;
                    ctx.shadowColor = this.color;
                    ctx.shadowBlur = 8;
                    ctx.fill();
                    ctx.shadowBlur = 0;
                }
            }

            for (let i = 0; i < NUM; i++) particles.push(new Particle());

            function animate() {
                ctx.clearRect(0, 0, width, height);
                particles.forEach(p => { p.update(); p.draw(); });
                for (let i = 0; i < particles.length; i++) {
                    for (let j = i + 1; j < particles.length; j++) {
                        const dx = particles[i].x - particles[j].x;
                        const dy = particles[i].y - particles[j].y;
                        const dist = Math.sqrt(dx*dx + dy*dy);
                        if (dist < 140) {
                            ctx.beginPath();
                            ctx.moveTo(particles[i].x, particles[i].y);
                            ctx.lineTo(particles[j].x, particles[j].y);
                            const gradient = ctx.createLinearGradient(
                                particles[i].x, particles[i].y,
                                particles[j].x, particles[j].y
                            );
                            gradient.addColorStop(0, `rgba(0, 212, 255, ${0.08 * (1 - dist/140)})`);
                            gradient.addColorStop(1, `rgba(255, 107, 53, ${0.08 * (1 - dist/140)})`);
                            ctx.strokeStyle = gradient;
                            ctx.lineWidth = 0.8;
                            ctx.shadowColor = '#00d4ff';
                            ctx.shadowBlur = 4;
                            ctx.stroke();
                            ctx.shadowBlur = 0;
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