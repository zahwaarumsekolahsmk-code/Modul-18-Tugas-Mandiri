<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'admin') {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];
$sql = "DELETE FROM users WHERE id = '$id'";
$conn->query($sql);

header("Location: index.php?page=user");
exit();
?>