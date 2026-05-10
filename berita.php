<?php
// Ambil data berita dari database
$sql = "SELECT * FROM news ORDER BY id DESC";
$result = $conn->query($sql);
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>📰 Manajemen Berita</h3>
    <?php if ($_SESSION['level'] == 'admin') { ?>
        <a href="form_berita.php" class="btn btn-success">+ Tambah Berita</a>
    <?php } ?>
</div>

<table class="table table-bordered table-striped table-hover">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Content</th>
            <th>Author</th>
            <th>Gambar</th>
            <th>Tanggal</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
    <?php
    $no = 1;
    while($row = $result->fetch_assoc()) {
    ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $row['title']; ?></td>
            <td><?= substr(strip_tags($row['content']), 0, 80); ?>...</td>
            <td><?= $row['author']; ?></td>
            <td><img src="Modul17/upload/<?= $row['image']; ?>" width="70" class="rounded"></td>
            <td><?= $row['date']; ?></td>
            <td>
                <a href="detail_berita.php?id=<?= $row['id']; ?>" class="btn btn-info btn-sm">Detail</a>
                <?php if ($_SESSION['level'] == 'admin') { ?>
                    <a href="edit_berita.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="hapus_berita.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</a>
                <?php } ?>
            </td>
        </tr>
    <?php } ?>
    </tbody>
</table>