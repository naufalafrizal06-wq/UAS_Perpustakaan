<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

// Proses Tambah
if (isset($_POST['tambah'])) {
    $nama = escape($_POST['nama']);
    $username = escape($_POST['username']);
    $password = escape($_POST['password']);
    $jk = $_POST['jk'];
    $telp = escape($_POST['telp']);
    $email = escape($_POST['email']);
    $jabatan = escape($_POST['jabatan']);
    $sql = "INSERT INTO petugas_perpustakaan (nama_petugas, username, password, jenis_kelamin, no_telepon, email, jabatan) VALUES ('$nama','$username','$password','$jk','$telp','$email','$jabatan')";
    query($sql);
    header('Location: petugas.php');
    exit;
}

// Proses Edit
if (isset($_POST['edit'])) {
    $id = (int)$_POST['id'];
    $nama = escape($_POST['nama']);
    $username = escape($_POST['username']);
    $password = escape($_POST['password']);
    $jk = $_POST['jk'];
    $telp = escape($_POST['telp']);
    $email = escape($_POST['email']);
    $jabatan = escape($_POST['jabatan']);
    $sql = "UPDATE petugas_perpustakaan SET nama_petugas='$nama', username='$username', password='$password', jenis_kelamin='$jk', no_telepon='$telp', email='$email', jabatan='$jabatan' WHERE id_petugas=$id";
    query($sql);
    header('Location: petugas.php');
    exit;
}

// Proses Hapus
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    query("DELETE FROM petugas_perpustakaan WHERE id_petugas=$id");
    header('Location: petugas.php');
    exit;
}

// Ambil data petugas
$result = query("SELECT * FROM petugas_perpustakaan ORDER BY id_petugas");
$petugas = fetchAll($result);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Petugas</title>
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
            <h1 class="mt-4">Manajemen Petugas</h1>
            <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalPetugas" onclick="resetForm()"><i class="fas fa-plus"></i> Tambah Petugas</button>
            <div class="table-responsive" data-aos="fade-up">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr><th>ID</th><th>Nama</th><th>Username</th><th>JK</th><th>Telepon</th><th>Email</th><th>Jabatan</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($petugas as $p): ?>
                        <tr>
                            <td><?= $p['id_petugas'] ?></td>
                            <td><?= $p['nama_petugas'] ?></td>
                            <td><?= $p['username'] ?></td>
                            <td><?= $p['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan' ?></td>
                            <td><?= $p['no_telepon'] ?></td>
                            <td><?= $p['email'] ?></td>
                            <td><?= $p['jabatan'] ?></td>
                            <td>
                                <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalPetugas" onclick="editPetugas(<?= $p['id_petugas'] ?>,'<?= addslashes($p['nama_petugas']) ?>','<?= $p['username'] ?>','<?= $p['password'] ?>','<?= $p['jenis_kelamin'] ?>','<?= $p['no_telepon'] ?>','<?= $p['email'] ?>','<?= addslashes($p['jabatan']) ?>')"><i class="fas fa-edit"></i></button>
                                <a href="?hapus=<?= $p['id_petugas'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Petugas -->
    <div class="modal fade" id="modalPetugas" tabindex="-1" data-bs-backdrop="static">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Tambah Petugas</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="id" id="editId">
                        <div class="mb-3">
                            <label>Nama</label>
                            <input type="text" name="nama" id="nama" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Username</label>
                            <input type="text" name="username" id="username" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Password</label>
                            <input type="text" name="password" id="password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Jenis Kelamin</label>
                            <select name="jk" id="jk" class="form-select">
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Telepon</label>
                            <input type="text" name="telp" id="telp" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" id="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Jabatan</label>
                            <input type="text" name="jabatan" id="jabatan" class="form-control" required>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="assets/js/script.js"></script>
    <script>
        function resetForm() {
            document.getElementById('modalTitle').innerText = 'Tambah Petugas';
            document.getElementById('editId').value = '';
            document.getElementById('nama').value = '';
            document.getElementById('username').value = '';
            document.getElementById('password').value = '';
            document.getElementById('jk').value = 'L';
            document.getElementById('telp').value = '';
            document.getElementById('email').value = '';
            document.getElementById('jabatan').value = '';
            document.getElementById('submitBtn').name = 'tambah';
        }
        function editPetugas(id, nama, username, password, jk, telp, email, jabatan) {
            document.getElementById('modalTitle').innerText = 'Edit Petugas';
            document.getElementById('editId').value = id;
            document.getElementById('nama').value = nama;
            document.getElementById('username').value = username;
            document.getElementById('password').value = password;
            document.getElementById('jk').value = jk;
            document.getElementById('telp').value = telp;
            document.getElementById('email').value = email;
            document.getElementById('jabatan').value = jabatan;
            document.getElementById('submitBtn').name = 'edit';
        }
        AOS.init();
    </script>
</body>
</html>