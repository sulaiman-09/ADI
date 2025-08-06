<?php
session_start();
if (!isset($_SESSION['login'])) {
  header("Location: login.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
  <div class="container">
    <h2 class="mb-4">Dashboard Admin</h2>
    <a href="logout.php" class="btn btn-danger mb-3">Logout</a>

    <form action="upload.php" method="POST" enctype="multipart/form-data">
      <div class="mb-3">
        <label for="file" class="form-label">Pilih file informasi:</label>
        <input class="form-control" type="file" id="file" name="file">
      </div>
      <button class="btn btn-success" type="submit">Upload</button>
    </form>
  </div>
</body>
</html>