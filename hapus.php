<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $cek = mysqli_query($koneksi, "SELECT id FROM mahasiswa WHERE id = $id");
    if (mysqli_num_rows($cek) > 0) {
        mysqli_query($koneksi, "DELETE FROM mahasiswa WHERE id = $id");
    }
}

header("Location: index.php");
exit;
?>
