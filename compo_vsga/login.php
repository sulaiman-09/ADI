<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="min-height: 100vh;">
  <div class="card shadow p-4" style="width: 100%; max-width: 400px;">
    <a href="index.php" class="text-decoration-none text-secondary mb-3 d-inline-block">&larr; Kembali ke Halaman Awal</a>
    <h3 class="text-center mb-4">Login</h3>
    <form action="proses_login.php" method="post">
      <div class="mb-3">
        <label for="identity" class="form-label">Username atau Email</label>
        <input type="text" class="form-control" id="identity" name="identity" required>
      </div>
      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control" id="password" name="password" required>
      </div>
      <button type="submit" class="btn btn-primary w-100">Login</button>
    </form>
  </div>
</body>
</html>