<?php
include_once("config.php");
requireLogin();

// Pastikan ada ID di URL
if (!isset($_GET['id'])) { header('Location: index.php'); exit(); }

$id = (int)$_GET['id'];

// Ambil data mahasiswa berdasarkan ID
$result = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE id=$id");
if (mysqli_num_rows($result) == 0) { header('Location: index.php'); exit(); }

$row = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Mahasiswa - <?= htmlspecialchars($row['nama']) ?></title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #333; margin-bottom: 20px; }
        .foto-wrapper { text-align: center; margin-bottom: 20px; }
        .foto-wrapper img { width: 200px; height: 200px; object-fit: cover; border-radius: 8px; border: 3px solid #ddd; }
        .no-photo { width: 200px; height: 200px; background: #e0e0e0; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; font-size: 14px; color: #888; }
        table { width: 100%; border-collapse: collapse; }
        table td { padding: 10px 12px; border-bottom: 1px solid #eee; }
        table td:first-child { font-weight: bold; color: #555; width: 35%; }
        .btn { display: inline-block; padding: 8px 18px; border-radius: 4px; text-decoration: none; font-size: 14px; margin-top: 20px; margin-right: 8px; }
        .btn-secondary { background: #6c757d; color: #fff; }
        .btn-warning { background: #ffc107; color: #212529; }
        .btn-secondary:hover { background: #5a6268; }
        .btn-warning:hover { background: #e0a800; }
        .btn-group { text-align: center; margin-top: 24px; }
    </style>
</head>
<body>
<div class="container">
    <h2>Detail Mahasiswa</h2>

    <!-- Foto -->
    <div class="foto-wrapper">
        <?php if ($row['foto']): ?>
            <img src="uploads/mahasiswa/<?= htmlspecialchars($row['foto']) ?>" alt="Foto <?= htmlspecialchars($row['nama']) ?>">
        <?php else: ?>
            <div class="no-photo">Tidak ada foto</div>
        <?php endif; ?>
    </div>

    <!-- Data mahasiswa -->
    <table>
        <tr>
            <td>NIM</td>
            <td><?= htmlspecialchars($row['nim']) ?></td>
        </tr>
        <tr>
            <td>Nama Lengkap</td>
            <td><?= htmlspecialchars($row['nama']) ?></td>
        </tr>
        <tr>
            <td>Jurusan</td>
            <td><?= htmlspecialchars($row['jurusan']) ?></td>
        </tr>
        <tr>
            <td>Email</td>
            <td><?= htmlspecialchars($row['email']) ?></td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td><?= nl2br(htmlspecialchars($row['alamat'] ?? '-')) ?></td>
        </tr>
        <tr>
            <td>Tanggal Daftar</td>
            <td><?= date('d F Y, H:i', strtotime($row['created_at'])) ?></td>
        </tr>
    </table>

    <!-- Tombol aksi -->
    <div class="btn-group">
        <a href="index.php" class="btn btn-secondary">&larr; Kembali</a>
        <a href="detail.php?id=<?= $row["id"] ?>" class="btn btn-info">🔍 Detail</a>
        <a href="edit.php?id=<?= $row["id"] ?>" class="btn btn-warning">✏️ Edit</a>
    </div>
</div>
</body>
</html>
