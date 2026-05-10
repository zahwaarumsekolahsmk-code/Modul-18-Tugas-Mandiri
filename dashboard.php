<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>🏠 Dashboard</h3>
</div>

<?php if ($_SESSION['level'] == 'admin') { ?>
    <!-- Tampilan untuk Admin -->
    <div class="row">
        <div class="col-md-4">
            <div style="background:#1abc9c; color:white; padding:20px; border-radius:8px; margin-bottom:15px;">
                <h5>👥 Manajemen User</h5>
                <p>Kelola data user yang terdaftar</p>
                <a href="index.php?page=user" style="color:white; font-weight:bold;">Lihat User →</a>
            </div>
        </div>
        <div class="col-md-4">
            <div style="background:#3498db; color:white; padding:20px; border-radius:8px; margin-bottom:15px;">
                <h5>📰 Manajemen Berita</h5>
                <p>Kelola data berita yang tersedia</p>
                <a href="index.php?page=berita" style="color:white; font-weight:bold;">Lihat Berita →</a>
            </div>
        </div>
        <div class="col-md-4">
            <div style="background:#e74c3c; color:white; padding:20px; border-radius:8px; margin-bottom:15px;">
                <h5>⚙️ Level Akses</h5>
                <p>Anda login sebagai <strong>Admin</strong></p>
                <small>Bisa akses semua fitur</small>
            </div>
        </div>
    </div>

<?php } else { ?>
    <!-- Tampilan untuk User biasa -->
    <div style="background:#3498db; color:white; padding:30px; border-radius:8px;">
        <h4>👋 Selamat Datang, <?= $_SESSION['username']; ?>!</h4>
        <p>Anda login sebagai <strong>User</strong></p>
        <p>Anda hanya bisa melihat data berita.</p>
        <a href="index.php?page=berita" style="color:white; font-weight:bold;">📰 Lihat Berita →</a>
    </div>

<?php } ?>