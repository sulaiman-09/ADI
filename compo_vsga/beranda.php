  <!DOCTYPE html>
  <html lang="id">
  <head>
    <meta charset="UTF-8">
    <title>Arsip Data Indonesia</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="asset/style.css">
  </head>
  <body>
    
    <header class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
      <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="#">
          <img src="asset/adi-3.svg" alt="Logo" width="40" height="40" class="rounded-circle me-2">
          <strong>Arsip Data Indonesia</strong>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link" href="#">Beranda</a></li>
            <li class="nav-item"><a class="nav-link" href="#intro">Tentang Kami</a></li>
            <li class="nav-item"><a class="nav-link" href="#visi-misi">Visi Misi</a></li>
            <li class="nav-item">
  <a class="nav-link" href="file.php">Upload File</a>
</li>
            <li class="nav-item"><a class="nav-link" href="#fitur">Fitur</a></li>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" id="artikelDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                Artikel
              </a>
              <ul class="dropdown-menu" aria-labelledby="artikelDropdown">
                <li><a class="dropdown-item" href="artikel1.php">Pentingnya Digitalisasi Arsip di Era Modern</a></li>
                <li><a class="dropdown-item" href="artikel2.php">5 Keuntungan Menggunakan Layanan Arsip Digital</a></li>
              </ul>
            </li>
            <li class="nav-item"><a class="nav-link" href="#testimoni">Testimoni</a></li>
            <li class="nav-item"><a class="nav-link" href="#kontak">Kontak</a></li>
          </ul>
          <nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container-fluid">
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link" href="index.php">Logout</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
        </div>
      </div>
    </header>

    <section class="hero d-flex align-items-center text-center text-dark bg-white" style="height: 100vh; background-image: url('asset/gedung.jpg'); background-size: cover; background-position: center;">
      <div class="container">
        <h1 class="display-4 fw-bold">Selamat Datang di Arsip Data Indonesia</h1>
        <p class="lead">Solusi modern untuk pengarsipan digital yang aman dan efisien.</p>
        <div class="text-center my-4">
  <a href="file_list.php" class="btn btn-dark btn-lg rounded-pill shadow-sm px-4">Lihat File Saya</a>
</div>
      </div>
    </section>

    <section id="intro" class="intro py-5 section-spacing">
      <div class="container text-center">
        <h2 class="fw-semibold mb-3">Tentang Website Kami</h2>
        <p class="text-muted">Website ini dirancang untuk membantu organisasi dan individu dalam mengelola arsip digital secara modern, efisien, dan aman. Dengan fitur-fitur canggih, kami menghadirkan kemudahan dalam mengakses, menyimpan, dan melindungi dokumen penting Anda.</p>
      </div>
    </section>

    <section id="visi-misi" class="py-5 section-spacing bg-light">
      <div class="container">
        <h2 class="text-center fw-semibold mb-4">Visi & Misi</h2>
        <div class="row justify-content-center">
          <div class="col-md-10">
            <div class="p-4 bg-white shadow rounded">
              <h5 class="fw-bold">Visi</h5>
              <p class="text-muted">Menjadi platform pengarsipan digital terdepan di Indonesia yang andal, aman, dan ramah pengguna untuk semua kalangan.</p>
              <h5 class="fw-bold mt-4">Misi</h5>
              <ul class="text-muted ps-3">
                <li>Mengembangkan teknologi pengarsipan yang inovatif dan berkelanjutan.</li>
                <li>Menyediakan akses yang cepat dan mudah terhadap dokumen penting.</li>
                <li>Menjaga keamanan dan privasi data pengguna secara optimal.</li>
                <li>Mendukung digitalisasi dokumen untuk efisiensi dan keberlanjutan.</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="fitur" class="py-5 bg-light section-spacing">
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

    <section id="testimoni" class="py-5 bg-white section-spacing">
      <div class="container">
        <h3 class="text-center mb-5">Apa Kata Mereka?</h3>
        <div class="row g-4">
          <div class="col-md-6">
            <div class="p-4 border rounded shadow-sm bg-light">
              <p class="mb-2">"Layanan arsip digital ini benar-benar mengubah cara kami menyimpan dokumen. Cepat, aman, dan efisien."</p>
              <h6 class="text-muted mb-0">— Andi, PT Artha Solusi</h6>
            </div>
          </div>
          <div class="col-md-6">
            <div class="p-4 border rounded shadow-sm bg-light">
              <p class="mb-2">"Kami bisa mengakses file penting dari mana saja, tanpa khawatir hilang atau rusak."</p>
              <h6 class="text-muted mb-0">— Rina, CV Global Indo</h6>
            </div>
          </div>
        </div>
      </div>
    </section>

    <footer class="bg-dark text-white py-4" id="kontak">
      <div class="container text-center">
        <p class="mb-1">&copy; 2025 Arsip Data Indonesia. Sulaiman.</p>
        <!-- <small>Jl. Contoh No. 123, Jakarta | Email: info@arsipindonesia.co.id</small> -->
      </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
  </html>
