<?php
session_start();
require_once 'auth.php';
require_once 'config.php';

if (!isset($_GET['nim'])) {
    die("NIM tidak ditemukan");
}

$nim = $_GET['nim'];
$data = mysqli_query($conn, "SELECT gambar FROM mahasiswa WHERE nim='$nim'");
$row  = mysqli_fetch_assoc($data);

if ($row) {
    $foto = "uploads/" . $row['gambar'];
    if (file_exists($foto)) {
        unlink($foto);
    }
    mysqli_query($conn, "DELETE FROM mahasiswa WHERE nim='$nim'");
}

header("Location: index.php");
exit;
?>
