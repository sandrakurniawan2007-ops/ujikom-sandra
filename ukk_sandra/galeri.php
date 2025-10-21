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

      .gallery-item {
        position: relative;
        overflow: hidden;
        border-radius: 20px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
      }

      .gallery-item:hover {
        transform: scale(1.03);
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.2);
      }

      .gallery-item img {
        width: 100%;
        height: 250px;
        object-fit: cover;
        border-radius: 20px;
      }

      .gallery-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(13, 110, 253, 0.6);
        color: white;
        opacity: 0;
        transition: opacity 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 1.2rem;
        border-radius: 20px;
        text-align: center;
        padding: 10px;
      }

      .gallery-item:hover .gallery-overlay {
        opacity: 1;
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
            <li class="nav-item"><a class="nav-link" href="organisasi.php">Organisasi</a></li>
            <li class="nav-item"><a class="nav-link active" href="galeri.php">Galeri</a></li>
          </ul>
        </div>
      </div>
    </nav>

   <?php
$galeri = [
    ["judul"=>"KOLASE KEGIATAN 2024-2025","link"=>"https://s.id/KOLSE-KEGIATAN-2024-2025","gambar"=>"image/G1.jpg"],
    ["judul"=>"TEAM BUILDING PANGANDARAN 2024","link"=>"https://s.id/TEAM-BUILDING-PANGANDARAN-2024","gambar"=>"image/G2.jpg"],
    ["judul"=>"DOKUMENTASI PHOTO GURU 2024","link"=>"https://s.id/FOTO-GURU-2024","gambar"=>"image/G3.jpg"],
    ["judul"=>"PHOTO GURU 2025","link"=>"https://s.id/FOTO_GURU_2025","gambar"=>"image/poto3.jpg"],
    ["judul"=>"DOKUMENTASI KEGIATAN 2025","link"=>"https://s.id/DOKUMENTASI-KEGIATAN-2025","gambar"=>"image/G5.jpg"],
    ["judul"=>"HARI GURU 2024","link"=>"https://s.id/HARI-GURU-2024","gambar"=>"image/poto3.jpg"],
    ["judul"=>"JOB FAIR 2024","link"=>"https://s.id/JOB-FAIR-2024","gambar"=>"image/G7.jpg"],
    ["judul"=>"PELEPASAN KELAS XII 2025","link"=>"https://s.id/PELEPASAN-KELASXII-2025","gambar"=>"image/G8.jpg"],
    ["judul"=>"TOURING MARCOPOLO PANGALENGAN 2024","link"=>"https://s.id/MARCOPOLO-PANGALENGAN-2024","gambar"=>"image/G9.jpg"],
    ["judul"=>"JALAN SEHAT 2025","link"=>"https://s.id/JALAN-SEHAT-MEI-2025","gambar"=>"image/G10.jpg"],
    ["judul"=>"AKSI EKOLOGI MPLS 2025","link"=>"https://s.id/EKOLOGI-MPLS2025","gambar"=>"image/G16.png"],
    ["judul"=>"SPMB JABAR 2025","link"=>"https://s.id/DOKUMENTASI-SPMB-2025","gambar"=>"image/G12.jpg"],
    ["judul"=>"TALKSHOW ENGLISH CLUB 2025","link"=>"https://s.id/ENGLISHCLUB-AMERICANSTUDENT2025","gambar"=>"image/G13.jpg"],
    ["judul"=>"WORKSHOP AI 2025","link"=>"https://s.id/WORKSHOP-ARTIFICIAL-INTELLIGENCE-2025","gambar"=>"image/G14.jpg"],
    ["judul"=>"MBG SMKN 4 TSM","link"=>"https://s.id/DOKUMENTASI-MBG-SMKN4TSM","gambar"=>"image/G15.jpg"],
    ["judul"=>"JALAN SEHAT HUT RI KE-80 2025","link"=>"https://s.id/JALAN-SEHAT-HUTRI-80","gambar"=>"image/G17.jpg"],
    ["judul"=>"KEGIATAN BOTRAM, JALAN SEHAT DAN EKOLOGI 2025","link"=>"https://s.id/KEGIATAN-BOTRAM-JALAN-SEHAT-DAN-EKOLOGI2025","gambar"=>"image/G18.jpg"]
];
?>

<!-- Galeri -->
<section class="py-5 mt-5 text-center">
  <div class="container">
    <h2 class="mb-4">Galeri Kegiatan SMKN 4 Tasikmalaya</h2>
    <p class="mb-5 text-muted">Momen terbaik dari berbagai kegiatan sekolah kami.</p>

    <div class="row g-4">
      <?php 
      // Semua kecuali 2 terakhir
      $normal_items = array_slice($galeri, 0, count($galeri)-2);
      foreach($normal_items as $item): ?>
        <div class="col-lg-4 col-md-6">
          <a href="<?= $item['link'] ?>" class="text-decoration-none" target="_blank">
            <div class="gallery-item">
              <img src="<?= $item['gambar'] ?>" alt="<?= $item['judul'] ?>">
              <div class="gallery-overlay"><?= $item['judul'] ?></div>
            </div>
          </a>
        </div>
      <?php endforeach; ?>
    </div>

    <!-- Dua terakhir rata tengah -->
    <div class="row justify-content-center g-4 mt-2">
      <?php 
      $last_two = array_slice($galeri, -2);
      foreach($last_two as $item): ?>
        <div class="col-lg-4 col-md-6">
          <a href="<?= $item['link'] ?>" class="text-decoration-none" target="_blank">
            <div class="gallery-item">
              <img src="<?= $item['gambar'] ?>" alt="<?= $item['judul'] ?>">
              <div class="gallery-overlay"><?= $item['judul'] ?></div>
            </div>
          </a>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>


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
