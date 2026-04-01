<?php
$host     = "localhost";   // Nama server 
$user     = "root";        // Username MySQL 
$password = "";            // Password MySQL 
$database = "praktikum_crud"; // Nama database

// Membuat koneksi menggunakan mysqli
$koneksi = mysqli_connect($host, $user, $password, $database);

// Cek apakah koneksi berhasil
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

mysqli_set_charset($koneksi, "utf8");
?>
