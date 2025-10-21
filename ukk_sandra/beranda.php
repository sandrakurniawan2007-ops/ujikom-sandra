<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SMKN 4 Tasikmalaya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <style>
      .hero {
        background: url('https://smkn4-tsm.sch.id/img/slides/1.jpg') center center/cover no-repeat;
        height: 100vh;
      }
      .jurusan-logo {
        width: 120px;
        height: 120px;
        object-fit: contain;
        margin: 0 auto;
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
            <li class="nav-item"><a class="nav-link active" href="beranda.php">Beranda</a></li>
            <li class="nav-item"><a class="nav-link" href="profilsekolah.php">Profil</a></li>
            <li class="nav-item"><a class="nav-link" href="ekstrakulikuler.php">Ekstrakulikuler</a></li>
            <li class="nav-item"><a class="nav-link" href="organisasi.php">Organisasi</a></li>
            <li class="nav-item"><a class="nav-link" href="galeri.php">Galeri</a></li>
          </ul>
        </div>
      </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero mt-5">
      <img src="image/G12.jpg">
    </section>

    <!-- Statistik -->
    <section class="py-5 text-center bg-light">
      <div class="container">
        <div class="row g-4">
          <div class="col-md-3">
            <h2 class="fw-bold text-primary">82</h2>
            <p>Guru</p>
          </div>
          <div class="col-md-3">
            <h2 class="fw-bold text-primary">1500</h2>
            <p>Siswa</p>
          </div>
          <div class="col-md-3">
            <h2 class="fw-bold text-primary">10</h2>
            <p>Stap TU</p>
          </div>
          <div class="col-md-3">
            <h2 class="fw-bold text-primary">18</h2>
            <p>Ekstrakulikuler</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Sambutan Kepala Sekolah -->
    <section class="py-5">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-md-4 text-center">
            <img src="image/BAPAK.png" class="img-fluid rounded-3 shadow bg-light" alt="Kepala Sekolah">
          </div>
          <div class="col-md-8">
            <h4 class="fw-bold">Kurniawan S.Pd, M.Pd</h4>
      <p><em>Assalamualaikum Warahmatullahi Wabarakatuh</em></p>
      <p>
        Segala puji dan syukur kita panjatkan kehadirat Allah SWT, semoga kita semua ada dalam lindungan-Nya. 
        Dan atas perkenan-Nya pula kami dapat menghadirkan website SMK Negeri 4 Tasikmalaya ini. 
        Kami berharap dengan adanya website ini para pengunjung dapat mengenal lebih jauh tentang sekolah kami sehingga dapat mempererat tali silaturrahmi antara sekolah dengan masyarakat demi kemajuan kita bersama.
      </p>
      <p>
        Tiada gading yang tak retak, website kami ini masih dalam proses pengembangan, masih banyak kekurangan yang harus kami perbaiki. 
        Kritik dan sarannya yang membangun sangat kami harapkan untuk pengembangan ke depan.
      </p>
      <p>
        Akhirnya, saya mengucapkan terimakasih yang sebesar-besarnya kepada semua pihak yang tidak dapat disebutkan satu persatu atas bantuannya. 
        Semoga semua yang kita lakukan bermanfaat bagi masyarakat.
      </p>
      <p><em>Wassalamu’alaikum Warahmatullahi Wabarakatuh</em></p>
          </div>
        </div>
      </div>
    </section>

    <!-- Jurusan -->
    <section class="py-5 bg-light">
      <div class="container">
        <h3 class="text-center fw-bold mb-4">Program Keahlian</h3>
        <div class="row justify-content-center g-4">
          <div class="col-md-2 col-sm-6 text-center">
            <div class="card p-3 h-100 shadow-sm">
              <img src="image/tjkt.jpg" alt="TJKT" class="jurusan-logo">
              <h6 class="mt-3 fw-bold">TJKT</h6>
              <p>Teknik Jaringan Komputer & Telekomunikasi</p>
            </div>
          </div>
          <div class="col-md-2 col-sm-6 text-center">
            <div class="card p-3 h-100 shadow-sm">
              <img src="image/pplg.jpg" alt="PPLG" class="jurusan-logo">
              <h6 class="mt-3 fw-bold">PPLG</h6>
              <p>Pengembangan Perangkat Lunak & Gim</p>
            </div>
          </div>
          <div class="col-md-2 col-sm-6 text-center">
            <div class="card p-3 h-100 shadow-sm">
              <img src="image/tbsm.jpg" alt="TBSM" class="jurusan-logo">
              <h6 class="mt-3 fw-bold">TBSM</h6>
              <p>Teknik & Bisnis Sepeda Motor</p>
            </div>
          </div>
          <div class="col-md-2 col-sm-6 text-center">
            <div class="card p-3 h-100 shadow-sm">
              <img src="image/dkv.jpg" alt="DKV" class="jurusan-logo">
              <h6 class="mt-3 fw-bold">DKV</h6>
              <p>Desain Komunikasi Visual</p>
            </div>
          </div>
          <div class="col-md-2 col-sm-6 text-center">
            <div class="card p-3 h-100 shadow-sm">
              <img src="image/toi.jpg" alt="TOI" class="jurusan-logo">
              <h6 class="mt-3 fw-bold">TOI</h6>
              <p>Teknik Otomasi Industri</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Berita -->
    <section class="py-5">
      <div class="container">
        <h3 class="text-center fw-bold mb-4">Berita Terbaru</h3>
        <div class="row g-4">
          <div class="col-md-4">
            <div class="card h-100 shadow-sm">
              <img src="https://smkn4tsm-frida.vercel.app/_nuxt/iduka.s8irtgUs.jpg" class="card-img-top" alt="Berita 1">
              <div class="card-body">
                <h5 class="card-text">Kamis, 12 Okt 2023</h5>
                <p class="card-title">SMKN 4 Tasikmalaya Koneksikan Iduka dengan Pencari Kerja</p>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card h-100 shadow-sm">
              <img src="https://smkn4tsm-frida.vercel.app/_nuxt/expocreannnova.CJyStG3I.jpg" class="card-img-top" alt="Berita 2">
              <div class="card-body">
                <h5 class="card-text">Senin 27 Feb 2023</h5>
                <p class="card-title">Siswa SMKN 4 Tasikmalaya Adu Inovasi dan Kreativitas di Expo Creanova</p>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card h-100 shadow-sm">
              <img src="https://smkn4tsm-frida.vercel.app/_nuxt/honda.CoycI2fR.jpeg" class="card-img-top" alt="Berita 3">
              <div class="card-body">
                <h5 class="card-text">Senin, 20 Mei 2024</h5>
                <p class="card-title">Honda Resmikan Safety Riding Lab di SMKN 4 Tasikmalaya, Ciptakan Bibit Keselamatan di Jawa Barat</p>
              </div>
            </div>
          </div>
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
