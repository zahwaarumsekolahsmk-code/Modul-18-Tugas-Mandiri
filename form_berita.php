<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'admin') {
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $author = $_POST['author'];

    // Upload gambar
    $image = $_FILES['image']['name'];
    $image_baru = time() . '_' . basename($image);
    $tmp = $_FILES['image']['tmp_name'];
    $target = "upload/" . $image_baru;

    // Validasi ekstensi
    $ext = strtolower(pathinfo($image, PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'gif'];

    if (!in_array($ext, $allowed)) {
        die("Format gambar tidak valid!");
    }

    if (move_uploaded_file($tmp, $target)) {
        $sql = "INSERT INTO news (title, content, author, image) 
                VALUES ('$title', '$content', '$author', '$image_baru')";
        if ($conn->query($sql)) {
            header("Location: index.php?page=berita");
            exit();
        } else {
            echo "Error: " . $conn->error;
        }
    } else {
        echo "Gagal upload gambar!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Berita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">➕ Tambah Berita</h4>
        </div>
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label">Judul</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Konten</label>
                    <textarea name="content" class="form-control" rows="5" required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Author</label>
                    <input type="text" name="author" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Gambar</label>
                    <input type="file" name="image" class="form-control" required>
                </div>
                <a href="index.php?page=berita" class="btn btn-secondary">← Kembali</a>
                <button type="submit" class="btn btn-success">Simpan</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>