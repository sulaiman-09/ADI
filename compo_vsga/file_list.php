<?php
session_start();
include 'koneksi.php';

// Cek jika belum login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$sql = "SELECT * FROM uploads ORDER BY uploaded_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Daftar File</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container mt-5">
    <a href="beranda.php" class="text-decoration-none text-secondary mb-3 d-inline-block">&larr; Kembali ke Beranda</a>
    <h3 class="mb-4">📁 Daftar File yang Telah Diupload</h3>
    <table class="table table-bordered table-hover bg-white">
      <thead class="table-dark">
        <tr>
          <th>No</th>
          <th>Nama File</th>
          <th>Tanggal Upload</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $no = 1;
        while ($row = $result->fetch_assoc()):
        ?>
        <tr>
          <td><?= $no++ ?></td>
          <td><?= htmlspecialchars($row['filename']) ?></td>
          <td><?= $row['uploaded_at'] ?></td>
          <td>
            <a href="uploads/<?= $row['filename'] ?>" class="btn btn-sm btn-primary" download>⬇ Download</a>
            <a href="uploads/<?= $row['filename'] ?>" class="btn btn-sm btn-secondary" target="_blank">👁️ Lihat</a>
            <a href="hapus_file.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus file ini?')">🗑️ Hapus</a>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</body>
</html>