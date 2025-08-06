<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tentang Kami - Company Profile</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .hero-image {
      background-image: url('https://source.unsplash.com/1600x500/?technology,office');
      background-size: cover;
      background-position: center;
      height: 300px;
      position: relative;
      color: white;
    }

    .hero-text {
      position: absolute;
      bottom: 20px;
      left: 30px;
      background: rgba(0, 0, 0, 0.5);
      padding: 20px;
    }

    .section-image {
      max-width: 100%;
      border-radius: 10px;
    }

    .content-wrapper {
      margin-top: 30px;
      margin-bottom: 50px;
    }
  </style>
</head>
<body>

  <!-- Hero Section -->
  <div class="hero-image">
    <div class="hero-text">
      <h1 class="display-4">Tentang Kami</h1>
      <p>Mengenal lebih dekat PT Nusantara Kreatif Teknologi</p>
    </div>
  </div>

  <div class="container content-wrapper">
    <!-- Sejarah Perusahaan -->
    <div class="row align-items-center mb-5">
      <div class="col-md-6">
        <img src="https://source.unsplash.com/600x400/?startup,meeting" alt="Sejarah" class="section-image">
      </div>
      <div class="col-md-6">
        <h2>Sejarah Singkat</h2>
        <p>
          <strong>PT Nusantara Kreatif Teknologi</strong> didirikan pada tahun 2015 oleh sekelompok profesional muda yang memiliki visi besar dalam dunia digital. Berawal dari sebuah garasi kecil di Jakarta, kami tumbuh menjadi perusahaan teknologi yang dipercaya oleh berbagai sektor industri di Indonesia.
        </p>
        <p>
          Kami memulai dari layanan pengembangan web sederhana, hingga kini mampu memberikan solusi digital lengkap yang berskala enterprise.
        </p>
      </div>
    </div>

    <!-- Bidang Usaha -->
    <div class="row align-items-center mb-5 flex-md-row-reverse">
      <div class="col-md-6">
        <img src="https://source.unsplash.com/600x400/?technology,office" alt="Bidang Usaha" class="section-image">
      </div>
      <div class="col-md-6">
        <h2>Bidang Usaha Kami</h2>
        <ul>
          <li>Pengembangan Website dan Aplikasi Mobile</li>
          <li>Layanan Cloud dan Infrastruktur IT</li>
          <li>Konsultasi Transformasi Digital</li>
          <li>Pemasaran Digital dan SEO</li>
        </ul>
        <p>
          Kami selalu berkomitmen menghadirkan solusi teknologi yang tepat guna, efektif, dan inovatif.
        </p>
      </div>
    </div>

    <!-- Misi & Visi -->
    <div class="row text-center mb-5">
      <div class="col">
        <h2>Visi & Misi Kami</h2>
        <p class="lead">
          Menjadi mitra digital terbaik untuk transformasi bisnis di Indonesia.
        </p>
        <p>
          Kami percaya bahwa teknologi adalah kunci masa depan. Maka dari itu, kami terus berinovasi dan beradaptasi untuk memberikan layanan terbaik bagi klien kami.
        </p>
      </div>
    </div>

    <!-- Tombol Kembali -->
    <div class="text-center">
      <a href="index.php" class="btn btn-outline-primary btn-lg">← Kembali ke Beranda</a>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>