<div class="sidebar">
    <h2>Admin</h2>

    <!-- Info user yang sedang login -->
    <div style="text-align:center; padding: 8px; background:#1abc9c; margin-bottom:10px;">
        <small>👤 <?= $_SESSION['username']; ?></small><br>
        <small><?= $_SESSION['level']; ?></small>
    </div>

    <a href="index.php?page=dashboard" 
       class="<?= ($page=='dashboard') ? 'active' : '' ?>">🏠 Dashboard</a>

    <?php if ($_SESSION['level'] == 'admin') { ?>
        <a href="index.php?page=user" 
           class="<?= ($page=='user') ? 'active' : '' ?>">👥 User</a>
    <?php } ?>

    <a href="index.php?page=berita" 
       class="<?= ($page=='berita') ? 'active' : '' ?>">📰 Berita</a>

    <hr style="border-color: #ffffff50;">

    <a href="logout.php">🚪 Logout</a>
</div>