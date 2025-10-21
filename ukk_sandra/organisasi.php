<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SMKN 4 Tasikmalaya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <style>
            body {
        background: #f5f9ff;
      }

      h2 {
        font-weight: 700;
        color: #0d6efd;
      }

      /* Kotak organisasi */
      .org-box {
        background: white;
        border-radius: 20px;
        padding: 20px;
        text-align: center;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
        border: 2px solid #e0e7ff;
        transition: all 0.3s ease;
        height: 220px; 
        display: flex;
        align-items: center;
        justify-content: center;
      }

      .org-box:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.12);
        border-color: #0d6efd;
      }

      /* Ukuran gambar  */
      .org-box img {
        width: 50%;     
        height: auto;       /* biar proporsional */
        border-radius: 15px;
      }

      /* SAMA */
      footer {
        background: #0d6efd;
        color: white;
        padding: 40px 0 10px;
      }
      footer a {
        color: white;
        text-decoration: none;
      }
      footer a:hover {
        text-decoration: underline;
      }
      iframe {
        border: 0;
        width: 100%;
        height: 250px;
        border-radius: 10px;
      }
    </style>
  </head>
  <body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top">
      <div class="container">
         <img src="image/logo.png" alt="Logo SMKN 4 Tasikmalaya" width="40" height="40" class="me-2">
        <a class="navbar-brand fw-bold" href="#">SMKN 4 Tasikmalaya</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
          <ul class="navbar-nav">
            <li class="nav-item"><a class="nav-link" href="beranda.php">Beranda</a></li>
            <li class="nav-item"><a class="nav-link" href="profilsekolah.php">Profil</a></li>
            <li class="nav-item"><a class="nav-link" href="ekstrakulikuler.php">Ekstrakulikuler</a></li>
            <li class="nav-item"><a class="nav-link active" href="organisasi.php">Organisasi</a></li>
            <li class="nav-item"><a class="nav-link" href="galeri.php">Galeri</a></li>
          </ul>
        </div>
      </div>
    </nav>

      <!-- Konten Organisasi -->
    <div class="container">
      <section class="py-5 mt-5 text-center">
        <div class="container">
          <h2 class="mb-4">Organisasi SMKN 4 Tasikmalaya</h2>
          <p class="mb-5 text-muted">Menumbuhkan kepemimpinan, tanggung jawab, dan kebersamaan siswa.</p>

          <div class="row g-4 justify-content-center">
            <div class="col-md-4 col-sm-6">
              <div class="org-box">
                <img src="image/osis.jpg" alt="OSIS">
              </div>
            </div>
            <div class="col-md-4 col-sm-6">
              <div class="org-box">
                <img src="image/MPK.jpg" alt="MPK">
              </div>
            </div>
            <div class="col-md-4 col-sm-6">
              <div class="org-box">
                <img src="image/PUB.jpg" alt="Paskibra">
              </div>
            </div>
          </div>
        </div>
      </section>
    </div>

    <!-- Footer -->
    <footer>
      <div class="container">
        <div class="row g-4">
          <div class="col-md-4">
            <h5 class="fw-bold mb-3">Alamat</h5>
            <iframe src="https://www.google.com/maps?q=SMKN+4+Tasikmalaya&output=embed" allowfullscreen></iframe>
          </div>

          <div class="col-md-4">
            <h5 class="fw-bold mb-3">Kontak</h5>
            <p><i class="bi bi-telephone-fill"></i> 0265-312059</p>
            <p><i class="bi bi-envelope-fill"></i> info@smkn4-tsm.sch.id</p>

            <h5 class="fw-bold mt-4 mb-3">Media Sosial</h5>
            <a href="#" class="me-3"><i class="bi bi-facebook fs-4"></i></a>
            <a href="#" class="me-3"><i class="bi bi-instagram fs-4"></i></a>
            <a href="#" class="me-3"><i class="bi bi-youtube fs-4"></i></a>
            <a href="#"><i class="bi bi-twitter fs-4"></i></a>
          </div>

          <div class="col-md-4">
            <h5 class="fw-bold mb-3">Link Lainnya</h5>
            <ul class="list-unstyled">
              <li><a href="https://www.kemdikbud.go.id" target="_blank">Kemdikbud</a></li>
              <li><a href="https://dapo.kemdikbud.go.id" target="_blank">Dapodiknasmen</a></li>
              <li><a href="https://psmk.kemdikbud.go.id" target="_blank">PSMK</a></li>
              <li><a href="https://disdik.jabarprov.go.id" target="_blank">Disdik Jabar</a></li>
            </ul>
          </div>
        </div>
        <hr class="my-4">
        <p class="text-center mb-0">© 2025 SMKN 4 Tasikmalaya. All Rights Reserved.</p>
      </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
