<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'admin') {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];

// Ambil nama gambar dulu sebelum dihapus
$sql = "SELECT image FROM news WHERE id = '$id'";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

// Hapus file gambar dari folder upload
if (file_exists("upload/" . $row['image'])) {
    unlink("upload/" . $row['image']);
}

// Hapus dari database
$sql = "DELETE FROM news WHERE id = '$id'";
$conn->query($sql);

header("Location: index.php?page=berita");
exit();
?>