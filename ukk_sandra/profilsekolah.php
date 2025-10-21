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
        background-color: #f8f9fa;

      }

      h2 {
        color: #0d6efd;
        text-transform: uppercase;
        letter-spacing: 1px;
      }

      section {
        scroll-margin-top: 100px;
      }

      /* Kotak melengkung lembut */
      .info-box {
        background-color: #ffffff;
        border: 2px solid #0d6efd33;
        border-radius: 20px;
        padding: 25px 30px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
      }

      .info-box:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 16px rgba(0,0,0,0.08);
      }

      /* IDENTITAS */
      .identitas-table {
        width: 100%;
        border-collapse: collapse;
      }

      .identitas-table td {
        padding: 6px 0;
        vertical-align: top;
      }

      .identitas-table td:first-child {
        width: 260px;
        color: #0d6efd;
        font-weight: 600;
      }

      .identitas-table td:nth-child(2) {
        width: 10px;
        text-align: center;
      }

      .identitas-table td:last-child {
        color: #333;
      }


      /* VISI */
      #visi .info-box {
        background: linear-gradient(to bottom right, #ffffff, #eef5ff);
        text-align: center;
      }

      #visi p {
        font-size: 1.2rem;
        font-style: italic;
        margin-bottom: 0;
      }

      /* MISI */
      ol {
        padding-left: 20px;
        margin-bottom: 0;
      }

      ol li {
        margin-bottom: 8px;
        line-height: 1.6;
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
            <li class="nav-item"><a class="nav-link active" href="profilsekolah.php">Profil</a></li>
            <li class="nav-item"><a class="nav-link" href="ekstrakulikuler.php">Ekstrakulikuler</a></li>
            <li class="nav-item"><a class="nav-link" href="organisasi.php">Organisasi</a></li>
            <li class="nav-item"><a class="nav-link" href="galeri.php">Galeri</a></li>
          </ul>
        </div>
      </div>
    </nav>

  <div class="container" style="padding-top: 90px; padding-bottom: 20px;">

      <!-- Identitas Sekolah -->
    <section id="identitas" class="py-5">
      <div class="container">
        <h2 class="text-center mb-4 fw-bold">Identitas Sekolah</h2>
        <div class="info-box mx-auto">
          <table class="identitas-table">
            <tr><td>Nama Sekolah</td><td>:</td><td>SMK Negeri 4 Kota Tasikmalaya</td></tr>
            <tr><td>NPSN</td><td>:</td><td>20276063</td></tr>
            <tr><td>Alamat</td><td>:</td><td>Jl Depok RT 02 RW 05, Kelurahan Sukamenak, Kecamatan Purbaratu, Kota Tasikmalaya, Provinsi Jawa Barat</td></tr>
            <tr><td>Telp/Faks</td><td>:</td><td>(0265) 7528981</td></tr>
            <tr><td>Email</td><td>:</td><td>info@smkn4-tsm.sch.id</td></tr>
            <tr><td>Tahun Berdiri/Beroperasi</td><td>:</td><td>2010</td></tr>
            <tr><td>Nomor SK Pendirian</td><td>:</td><td>420/9/SK-BPPT/2012</td></tr>
            <tr><td>Tanggal SK Pendirian</td><td>:</td><td>06 Februari 2012</td></tr>
            <tr><td>Kepemilikan</td><td>:</td><td>Pemerintah Daerah</td></tr>
          </table>
        </div>
      </div>
    </section>

    <!-- Visi -->
    <section id="visi" class="py-5 bg-light">
      <div class="container">
        <h2 class="text-center mb-4 fw-bold">Visi</h2>
        <div class="info-box mx-auto">
          <p>
            Terwujudnya lulusan yang Cerdas, Aktif, Kompetitif, Adaptif dan Produktif berlandaskan Iman dan Takwa<br>
            <strong>(CAKAP BERIMTAK)</strong>
          </p>
        </div>
      </div>
    </section>

    <!-- Misi -->
    <section id="misi" class="py-5">
      <div class="container">
        <h2 class="text-center mb-4 fw-bold">Misi</h2>
        <div class="info-box mx-auto">
          <ol>
            <li>Menyiapkan Sumber Daya Manusia yang cerdas dan kompeten baik hardskill maupun softskill.</li>
            <li>Meningkatkan dan mengembangkan aktifitas serta kreatifitas seluruh warga sekolah dalam berbagai kegiatan positif.</li>
            <li>Mewujudkan manajemen pengelolaan yang efektif, efisien, transparan, akuntabel dan layanan prima.</li>
            <li>Menumbuhkan dan mengembangkan potensi dan kemampuan Sumber Daya Manusia yang berdaya saing tinggi melalui berbagai kegiatan akademik maupun non akademik.</li>
            <li>Menyelenggarakan berbagai program kegiatan dalam upaya meningkatkan Sumber Daya Manusia yang mampu menyesuaikan dengan perkembangan.</li>
            <li>Mengembangkan sarana prasarana dan lingkungan sekolah yang menyenangkan sebagai wadah menumbuhkembangkan daya kreasi dan inovasi untuk menghasilkan produk teknologi tepat guna.</li>
            <li>Membangun jiwa wirausaha yang handal melalui pembelajaran Teaching Factory (TEFA) dan Kelas Industri.</li>
            <li>Menjalin dan mengembangkan kemitraan dengan Industri dan Dunia Kerja (IDUKA) serta lembaga lainnya yang relevan.</li>
            <li>Menanamkan dan membudayakan sikap dan perilaku yang baik pada aktivitas di sekolah maupun dalam kehidupan sehari-hari.</li>
          </ol>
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
