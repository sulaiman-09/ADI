<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Arsip Data Indonesia</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f8f9fa;
      margin: 0;
      padding: 0;
    }
    .hero {
      background: url('asset/gedung.jpg') no-repeat center center;
      background-size: cover;
      height: 100vh;
      display: flex;
      align-items: center;
      text-align: center;
      color: #fff;
      position: relative;
    }
    .hero-overlay {
      background: rgba(0, 0, 0, 0.5);
      width: 100%;
      height: 100%;
      padding: 60px 20px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }
    .hero h1 {
      font-size: 3.5rem;
      font-weight: 700;
    }
    .hero p {
      font-size: 1.2rem;
      margin: 20px 0 30px;
    }
    .btn-custom {
      padding: 10px 25px;
      border-radius: 30px;
      font-weight: 500;
    }
    .btn-dark {
      margin-right: 10px;
    }
    .section {
      padding: 80px 20px;
      background-color: #fff;
      text-align: center;
    }
    .section h2 {
      font-size: 2.2rem;
      font-weight: 600;
      margin-bottom: 20px;
    }
    .section p {
      font-size: 1rem;
      color: #555;
      max-width: 800px;
      margin: 0 auto 40px;
    }
    .feature {
      margin-bottom: 30px;
    }
    footer {
      background-color: #343a40;
      color: white;
      text-align: center;
      padding: 30px 10px;
    }
  </style>
</head>
<body>

  <section class="hero">
    <div class="hero-overlay">
      <h1>Arsip Data Indonesia</h1>
      <p>Platform pengarsipan digital yang modern, aman, dan terpercaya.</p>
      <div>
        <a href="login.php" class="btn btn-dark btn-custom">Login</a>
        <a href="daftar.php" class="btn btn-outline-light btn-custom">Daftar Akun</a>
      </div>
    </div>
  </section>

  <section class="section bg-white">
  <div class="container text-center">
    <h2 class="fw-bold mb-4">Mengapa Memilih Kami?</h2>
    <p class="text-muted mb-5 mx-auto" style="max-width: 750px;">
      Kami menyediakan solusi pengarsipan digital berbasis cloud yang dapat diakses dengan mudah, cepat, dan aman.
      Cocok untuk institusi pemerintah, perusahaan, dan individu.
    </p>

    <div class="container">
        <div class="row text-center">
          <div class="col-md-4 mb-4">
            <div class="card h-100 border-0 shadow-sm">
              <div class="card-body">
                <img src="asset/akses cepat.png" alt="Akses Cepat" class="mb-3" style="width: 60px;">
                <h5 class="card-title">Akses Cepat</h5>
                <p class="card-text">Dapatkan dokumen Anda di mana saja dan kapan saja secara instan.</p>
              </div>
            </div>
          </div>
          <div class="col-md-4 mb-4">
            <div class="card h-100 border-0 shadow-sm">
              <div class="card-body">
                <img src="asset/keamanan.png" alt="Keamanan" class="mb-3" style="width: 60px;">
                <h5 class="card-title">Keamanan Tinggi</h5>
                <p class="card-text">Dilengkapi sistem enkripsi dan backup untuk perlindungan data maksimal.</p>
              </div>
            </div>
          </div>
          <div class="col-md-4 mb-4">
            <div class="card h-100 border-0 shadow-sm">
              <div class="card-body">
                <img src="asset/efisiensi.png" alt="Efisiensi" class="mb-3" style="width: 60px;">
                <h5 class="card-title">Efisiensi Biaya</h5>
                <p class="card-text">Hemat ruang, hemat biaya, dan ramah lingkungan.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
</section>

  <footer>
    <div class="container">
      <small>&copy; 2025 Arsip Data Indonesia. Sulaiman.</small><br>
      <!-- <small>Jl. Contoh No. 123, Jakarta | Email: info@arsipindonesia.co.id</small> -->
    </div>
  </footer>

</body>
</html>
