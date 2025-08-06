<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Upload File</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-5 bg-light">

<div class="container">
    <a href="beranda.php" class="text-decoration-none text-secondary mb-3 d-inline-block">&larr; Kembali ke Beranda</a>
  <h3 class="mb-4">Upload File</h3>
  <form action="proses_file.php" method="post" enctype="multipart/form-data">
    <div class="mb-3">
      <label for="file" class="form-label">Pilih File:</label>
      <input type="file" class="form-control" name="file" id="file" required>
    </div>
    <button type="submit" class="btn btn-primary">Upload</button>
  </form>
</div>

</body>
</html>