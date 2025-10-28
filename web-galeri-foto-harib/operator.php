<?php 
session_start(); 

if (!isset($_SESSION['username'])) { 
  header("Location: index.php"); 
} 
?> 

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Galeri Foto Pesona Kalimantan Utara</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .gallery-container {
      padding: 20px 0;
    }
    .gallery-title {
      text-align: center;
      margin: 30px 0;
      color: #343a40;
    }
    .gallery-item {
      margin-bottom: 30px;
      overflow: hidden;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      transition: transform 0.3s ease;
    }
    .gallery-item:hover {
      transform: scale(1.03);
    }
    .gallery-item img {
      width: 100%;
      height: 250px;
      object-fit: cover;
    }
    .image-caption {
      padding: 15px;
      background-color: white;
      text-align: center;
    }
    .welcome-text {
      margin-right: 15px;
      color: #fff;
      font-size: 16px;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
      <!-- Kiri -->
      <a class="navbar-brand fw-bold" href="#">Galeri Foto</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav me-auto">
          <li class="nav-item"><a class="nav-link active" href="index.php">Beranda</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Tentang</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Kontak</a></li>
        </ul>

        <!-- Kanan -->
        <div class="d-flex align-items-center">
          <span class="welcome-text">👤 Selamat datang, <b><?php echo $_SESSION['username']; ?></b>!</span>
          <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
        </div>
      </div>
    </div>
  </nav>

  <!-- Konten Galeri -->
  <div class="container gallery-container">
    <h1 class="gallery-title">🌴 Wisata Kalimantan Utara 🌴</h1>
    <div class="row">

      <!-- Foto 1 -->
      <div class="col-md-4 col-sm-6 col-12">
        <div class="gallery-item">
          <img src="sebatik.JPEG" alt="Pulau Sebatik">
          <div class="image-caption">
            <h5>Pantai Sebatik (Nunukan)</h5>
            <p class="text-muted">Pantai dengan laut indah</p>
            <div class="d-flex justify-content-center gap-2">
              <button class="btn btn-primary btn-sm" onclick="lihat('Pantai Sebatik')">Lihat</button>
              <button class="btn btn-success btn-sm" onclick="tambah()">Tambah</button>
              <button class="btn btn-warning btn-sm text-white" onclick="edit('Pantai Sebatik')">Edit</button>
            
            </div>
          </div>
        </div>
      </div>

      <!-- Foto 2 -->
      <div class="col-md-4 col-sm-6 col-12">
        <div class="gallery-item">
          <img src="Mentarang.JPEG" alt="Mentarang">
          <div class="image-caption">
            <h5>Mentarang (Malinau)</h5>
            <p class="text-muted">Hutan tropis dengan kabut pagi yang indah dan suara satwa liar alami.</p>
            <div class="d-flex justify-content-center gap-2">
              <button class="btn btn-primary btn-sm" onclick="lihat('Mentarang')">Lihat</button>
              <button class="btn btn-success btn-sm" onclick="tambah()">Tambah</button>
              <button class="btn btn-warning btn-sm text-white" onclick="edit('Mentarang')">Edit</button>
            </div>
          </div>
        </div>
      </div>

      <!-- Foto 3 -->
      <div class="col-md-4 col-sm-6 col-12">
        <div class="gallery-item">
          <img src="semelon.JPEG" alt="Air Terjun Semolon">
          <div class="image-caption">
            <h5>Air Terjun Semolon (Malinau)</h5>
            <p class="text-muted">Air terjun unik dengan sumber air panas dan dingin yang mengalir bersama.</p>
            <div class="d-flex justify-content-center gap-2">
              <button class="btn btn-primary btn-sm" onclick="lihat('Air Terjun Semolon')">Lihat</button>
              <button class="btn btn-success btn-sm" onclick="tambah()">Tambah</button>
              <button class="btn btn-warning btn-sm text-white" onclick="edit('Air Terjun Semolon')">Edit</button>
           
            </div>
          </div>
        </div>
      </div>

      <!-- Foto 4 -->
      <div class="col-md-4 col-sm-6 col-12">
        <div class="gallery-item">
          <img src="bunyu.JPEG" alt="Pulau Bunyu">
          <div class="image-caption">
            <h5>Pulau Bunyu (Bulungan)</h5>
            <p class="text-muted">Pulau dengan pantai indah, suasana alami, dan pemandangan laut biru.</p>
            <div class="d-flex justify-content-center gap-2">
              <button class="btn btn-primary btn-sm" onclick="lihat('Pulau Bunyu')">Lihat</button>
              <button class="btn btn-success btn-sm" onclick="tambah()">Tambah</button>
              <button class="btn btn-warning btn-sm text-white" onclick="edit('Pulau Bunyu')">Edit</button>
         
            </div>
          </div>
        </div>
      </div>

      <!-- Foto 5 -->
      <div class="col-md-4 col-sm-6 col-12">
        <div class="gallery-item">
          <img src="Mangrove.JPEG" alt="Hutan Mangrove">
          <div class="image-caption">
            <h5>Hutan Mangrove (Tarakan)</h5>
            <p class="text-muted">Jalur kayu di tengah rimbunnya bakau, tempat melihat bekantan dan burung liar.</p>
            <div class="d-flex justify-content-center gap-2">
              <button class="btn btn-primary btn-sm" onclick="lihat('Hutan Mangrove')">Lihat</button>
              <button class="btn btn-success btn-sm" onclick="tambah()">Tambah</button>
              <button class="btn btn-warning btn-sm text-white" onclick="edit('Hutan Mangrove')">Edit</button>
             
            </div>
          </div>
        </div>
      </div>

      <!-- Foto 6 -->
      <div class="col-md-4 col-sm-6 col-12">
        <div class="gallery-item">
          <img src="amal.JPEG" alt="Pantai Amal">
          <div class="image-caption">
            <h5>Pantai Amal (Tarakan)</h5>
            <p class="text-muted">Pantai populer di Tarakan dengan panorama sunset dan kuliner laut khas.</p>
            <div class="d-flex justify-content-center gap-2">
              <button class="btn btn-primary btn-sm" onclick="lihat('Pantai Amal')">Lihat</button>
              <button class="btn btn-success btn-sm" onclick="tambah()">Tambah</button>
              <button class="btn btn-warning btn-sm text-white" onclick="edit('Pantai Amal')">Edit</button>
           
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>

  <!-- Script -->
  <script>
    function lihat(tempat) {
      alert("Lihat detail: " + tempat);
    }
    function tambah() {
      alert("Tambah data baru ke galeri.");
    }
    function edit(tempat) {
      alert("Edit data: " + tempat);
    }
    function hapus(tempat) {
      if (confirm("Yakin ingin menghapus " + tempat + "?")) {
        alert(tempat + " berhasil dihapus!");
      }
    }
  </script>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>