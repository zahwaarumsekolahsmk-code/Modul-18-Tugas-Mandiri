<?php
// Ambil data user dari database
$sql = "SELECT * FROM users ORDER BY id ASC";
$result = $conn->query($sql);
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>👥 Manajemen User</h3>
    <a href="form_user.php" class="btn btn-success">+ Tambah User</a>
</div>

<table class="table table-bordered table-striped table-hover">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Username</th>
            <th>Password</th>
            <th>Level</th>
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
            <td><?= $row['username']; ?></td>
            <td><?= $row['password']; ?></td>
            <td>
                <?php if ($row['level'] == 'admin') { ?>
                    <span class="badge bg-danger">Admin</span>
                <?php } else { ?>
                    <span class="badge bg-primary">User</span>
                <?php } ?>
            </td>
            <td>
                <a href="edit_user.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="hapus_user.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus user ini?')">Hapus</a>
            </td>
        </tr>
    <?php } ?>
    </tbody>
</table>