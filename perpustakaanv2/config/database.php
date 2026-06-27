<?php
session_start();

$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'perpustakaan';

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Set timezone ke WIB (opsional)
date_default_timezone_set('Asia/Jakarta');
?>