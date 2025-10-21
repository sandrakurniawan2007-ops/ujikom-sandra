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

      .card-eskul {
        background: white;
        border-radius: 25px;
        padding: 30px 20px;
        text-align: center;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        border: 2px solid #e0e7ff;
      }

      .card-eskul:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.12);
        border-color: #0d6efd;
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
            <li class="nav-item"><a class="nav-link active" href="ekstrakulikuler.php">Ekstrakulikuler</a></li>
            <li class="nav-item"><a class="nav-link" href="organisasi.php">Organisasi</a></li>
            <li class="nav-item"><a class="nav-link" href="galeri.php">Galeri</a></li>
          </ul>
        </div>
      </div>
    </nav>

 <?php
    $ekstrakurikuler = [
        ["nama" => "Paskibra", "deskripsi" => "Menumbuhkan kedisiplinan, tanggung jawab, dan semangat nasionalisme."],
        ["nama" => "PKS", "deskripsi" => "Melatih ketertiban, kedisiplinan, dan jiwa kepemimpinan siswa di sekolah."],
        ["nama" => "PMR", "deskripsi" => "Mengembangkan kepedulian sosial dan keterampilan pertolongan pertama."],
        ["nama" => "Futsal", "deskripsi" => "Menumbuhkan sportivitas dan semangat kerja sama tim dalam olahraga."],
        ["nama" => "Basket", "deskripsi" => "Mengasah ketangkasan dan kerjasama tim di lapangan basket."],
        ["nama" => "Voly", "deskripsi" => "Menumbuhkan semangat sportifitas dan daya juang yang tinggi."],
        ["nama" => "Seni", "deskripsi" => "Menyalurkan kreativitas melalui musik, tari, dan seni rupa."],
        ["nama" => "Cinematography", "deskripsi" => "Belajar membuat film, editing video, dan produksi konten kreatif."],
        ["nama" => "English Club", "deskripsi" => "Meningkatkan kemampuan berbahasa Inggris secara menyenangkan."],
        ["nama" => "Badminton", "deskripsi" => "Menjaga kebugaran dan semangat kompetisi di dunia bulu tangkis."],
        ["nama" => "Pramuka", "deskripsi" => "Membentuk karakter mandiri, disiplin, dan bertanggung jawab."],
        ["nama" => "Sepak Bola", "deskripsi" => "Melatih kerja sama, strategi, dan ketangkasan di lapangan hijau."],
        ["nama" => "Irma", "deskripsi" => "Ikatan remaja masjid yang membina keimanan dan kepedulian sosial."],
        ["nama" => "Perisai Diri", "deskripsi" => "Melatih bela diri tradisional untuk pembentukan karakter dan disiplin."],
        ["nama" => "Laskar Pustaka", "deskripsi" => "Mengembangkan budaya literasi dan kecintaan terhadap membaca."],
        ["nama" => "Boxing", "deskripsi" => "Melatih ketangkasan, ketahanan, dan kedisiplinan dalam bertanding."]
    ];
    ?>

    <!-- Section Ekstrakurikuler -->
    <section class="py-5 mt-5 text-center">
      <div class="container">
        <h2 class="mb-4">Ekstrakurikuler SMKN 4 Tasikmalaya</h2>
        <p class="mb-5 text-muted">
          Tempat seru untuk menyalurkan bakat, minat, dan semangat kamu!
        </p>
        <div class="row g-4">
          <?php foreach ($ekstrakurikuler as $eskul): ?>
            <div class="col-md-3 col-sm-6">
              <div class="card-eskul">
                <h5 class="fw-bold text-primary"><?= $eskul['nama'] ?></h5>
                <p><?= $eskul['deskripsi'] ?></p>
              </div>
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
