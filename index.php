<?php
session_start();
include "koneksi.php";

// Cek login — kalau belum login, paksa ke halaman login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Menentukan halaman default
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

// Whitelist halaman yang boleh diakses
$allowed = ['dashboard', 'user', 'berita'];

// Kalau halaman tidak ada di whitelist, paksa ke dashboard
if (!in_array($page, $allowed)) {
    $page = 'dashboard';
}
?>

<?php include 'templates/header.php'; ?>
<?php include 'templates/sidebar.php'; ?>

<div class="main">
    <div class="content">
        <?php include "pages/$page.php"; ?>
    </div>
    <?php include 'templates/footer.php'; ?>
</div>