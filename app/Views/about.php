<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>TIBRA HARDWARE</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f8f9fa;
      overflow-x: hidden;
    }

    .navbar {
      background-color: white;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
      padding: 10px 0;
    }

    .navbar-brand h4 {
      color: #2c3e50;
      font-weight: 700;
    }

    .menu-bar {
      background-color: #55778E;
      color: white;
      padding: 10px 0;
    }

    .menu-bar ul {
      list-style: none;
      padding: 0;
      margin: 0;
      display: flex;
      align-items: center;
    }

    .menu-bar li {
      margin-right: 20px;
    }

    .menu-bar a {
      color: white;
      text-decoration: none;
    }

    .menu-bar input {
      padding: 5px 10px;
      border-radius: 4px;
      border: none;
    }

    .profile-sidebar {
      position: fixed;
      top: 0;
      right: -350px;
      width: 350px;
      height: 100%;
      background-color: white;
      box-shadow: -5px 0 15px rgba(0, 0, 0, 0.1);
      z-index: 1050;
      transition: right 0.3s ease;
      padding: 20px;
      overflow-y: auto;
    }

    .profile-sidebar.open {
      right: 0;
    }

    .overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0, 0, 0, 0.5);
      z-index: 1040;
      display: none;
    }

    .overlay.show {
      display: block;
    }

    .close-btn {
      position: absolute;
      top: 10px;
      right: 10px;
      font-size: 1.5rem;
      cursor: pointer;
      color: #6c757d;
    }

    .about {
      padding: 40px 0;
    }

    .tab {
      background-color: white;
      border-radius: 8px;
      padding: 30px;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
      max-width: 800px;
      margin: 0 auto;
    }

    .tab h3 {
      color: #2c3e50;
      margin-bottom: 20px;
      font-weight: 600;
    }

    .tab p {
      color: #555;
      line-height: 1.6;
      margin-bottom: 15px;
    }

    footer {
      background-color: #55778E;
      color: white;
      padding: 20px 0;
      margin-top: 40px;
    }

    @media (max-width: 768px) {
      .menu-bar ul {
        flex-wrap: wrap;
      }

      .menu-bar li {
        margin-bottom: 5px;
      }

      .tab {
        padding: 20px;
      }
    }
  </style>
</head>
<body>
  <!-- Navbar -->
  <!-- Navbar -->
<?php $session = session(); ?>
<?= view('partials/navbar') ?>
  <!-- Menu Bar -->
  <div class="menu-bar">
  <div class="container">
    <div class="row align-items-center">
      <!-- Menu link -->
      <div class="col-12 col-md-auto mb-2 mb-md-0">
        <ul class="d-flex flex-wrap align-items-center mb-0">
          <li class="me-3"><a href="/">Beranda</a></li>
          <li class="me-3"><a href="<?= base_url('kategori') ?>">Kategori</a></li>
          <li class="me-3"><a href="<?= base_url('about') ?>">Tentang</a></li>
        </ul>
      </div>

      <!-- Search form -->
      <div class="col">
        <form action="<?= base_url('kategori') ?>" method="get" class="d-flex">
          <input type="text" class="form-control me-2" name="q" placeholder="Search .." />
          <button class="btn btn-light" type="submit"><i class="fas fa-search"></i></button>
        </form>
      </div>
    </div>
  </div>
</div>

  <!-- About Content -->
  <div class="about">
    <div class="container">
      <div class="tab">
        <h3 style="text-align:center;">About US</h3>
        <p>TIBRA HARDWARE adalah sebuah perusahaan importir hardware komputer terlengkap di indonesia</p>
        <p>Visi kami adalah menjadi penyedia perangkat keras terkemuka di Indonesia, sementara misi kami adalah memberikan pengalaman berbelanja yang mudah, aman, dan menyenangkan bagi semua pelanggan kami.</p>
        <p>Mengapa Memilih TIBRA HARDWARE?
        <p>Produk Resmi & Bergaransi</p> 
        <p>Harga Kompetitif karena Impor Langsung</p>
        <p>Jaringan Distribusi Luas ke toko-toko komputer, e-commerce, dan proyek IT</p>
        <p>Layanan Customer Service & Technical Support yang responsif</p>
      </div>
    </div>
  </div>

  <!-- Footer -->
  <footer class="text-white text-center p-4">
    <p>©️ 2025 TIBRA HARDWARE. Seluruh hak cipta dilindungi undang-undang.</p>
    <p>
      Alamat: Jl. Karapitan No. 116, Bandung, Indonesia<br />
      Email: tibra@technology.id | Telp: +62 812 3456 7890
    </p>
  </footer>

  <!-- Overlay -->
  <div class="overlay" id="overlay" onclick="toggleProfileSidebar()"></div>

  <!-- JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    function toggleProfileSidebar() {
      const sidebar = document.getElementById('profileSidebar');
      const overlay = document.getElementById('overlay');
      sidebar.classList.toggle('open');
      overlay.classList.toggle('show');
      document.body.style.overflow = sidebar.classList.contains('open') ? 'hidden' : 'auto';
    }

    document.getElementById("hamburgerBtn").addEventListener("click", function (e) {
      e.stopPropagation();
      toggleProfileSidebar();
    });

    document.addEventListener("click", function (e) {
      const sidebar = document.getElementById('profileSidebar');
      const overlay = document.getElementById('overlay');
      if (
        !sidebar.contains(e.target) &&
        !document.getElementById('hamburgerBtn').contains(e.target) &&
        sidebar.classList.contains('open')
      ) {
        toggleProfileSidebar();
      }
    });
  </script>
</body>
</html>