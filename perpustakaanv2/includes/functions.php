<?php
function query($query) {
    global $conn;
    return mysqli_query($conn, $query);
}

function fetchAll($result) {
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function fetchOne($result) {
    return mysqli_fetch_assoc($result);
}

function escape($string) {
    global $conn;
    return mysqli_real_escape_string($conn, $string);
}

function getJumlah($table, $where = '') {
    global $conn;
    $sql = "SELECT COUNT(*) as total FROM $table $where";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    return $row['total'];
}

// Fungsi untuk menghasilkan ID anggota otomatis (contoh: AG-001)
function generateIdAnggota() {
    global $conn;
    $query = "SELECT MAX(CAST(SUBSTRING(id_anggota, 4) AS UNSIGNED)) as max_id FROM anggota_perpustakaan";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    $next = ($row['max_id'] ?? 0) + 1;
    return 'AG-' . str_pad($next, 3, '0', STR_PAD_LEFT);
}

// Fungsi untuk menghitung denda (Rp 2.000/hari)
function hitungDenda($hariTerlambat) {
    $dendaPerHari = 2000;
    return $hariTerlambat * $dendaPerHari;
}
?>