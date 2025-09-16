<?php
$host     = "localhost";   // default host XAMPP
$user     = "root";        // default user XAMPP
$password = "";            // default password XAMPP (kosong)
$database = "arsip";       // nama database

// Membuat koneksi
$koneksi = mysqli_connect($host, $user, $password, $database);

// Mengecek koneksi
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
