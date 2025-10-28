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
    .gallery-container { padding: 20px 0; }
    .gallery-title { text-align: center; margin: 30px 0; color: #343a40; }
    .gallery-item {
      margin-bottom: 30px;
      overflow: hidden;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      transition: transform 0.3s ease;
      position: relative;
    }
    .gallery-item:hover { transform: scale(1.03); }
    .gallery-item img {
      width: 100%;
      height: 250px;
      object-fit: cover;
    }
    .image-caption { padding: 15px; background-color: white; text-align: center; }
    .welcome-text { margin-right: 15px; color: #fff; font-size: 16px; }

    /* 🔥 Animasi hapus */
    @keyframes burnOut {
      0%   { opacity: 1; filter: brightness(1) blur(0px); transform: scale(1); }
      50%  { opacity: 0.6; filter: brightness(0.5) blur(2px); transform: scale(0.98); }
      100% { opacity: 0; filter: brightness(0) blur(5px); transform: scale(0.95); }
    }
    .gallery-item.removing {
      position: absolute;
      animation: burnOut 1s forwards;
      z-index: 10;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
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
            <button class="btn btn-primary btn-sm" onclick="lihat(this)">Lihat</button>
            <button class="btn btn-success btn-sm" onclick="window.location.href='tambah.php'">Tambah</button>
<button class="btn btn-warning btn-sm text-white" onclick="window.location.href='tambah.php'">Edit</button>

            <button class="btn btn-danger btn-sm" onclick="hapus(this,'Pantai Sebatik')">Hapus</button>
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
            <button class="btn btn-primary btn-sm" onclick="lihat(this)">Lihat</button>
            <button class="btn btn-success btn-sm" onclick="window.location.href='tambah.php'">Tambah</button>
<button class="btn btn-warning btn-sm text-white" onclick="window.location.href='tambah.php'">Edit</button>

            <button class="btn btn-danger btn-sm" onclick="hapus(this,'Mentarang')">Hapus</button>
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
            <button class="btn btn-primary btn-sm" onclick="lihat(this)">Lihat</button>
          <button class="btn btn-success btn-sm" onclick="window.location.href='tambah.php'">Tambah</button>
<button class="btn btn-warning btn-sm text-white" onclick="window.location.href='tambah.php'">Edit</button>

            <button class="btn btn-danger btn-sm" onclick="hapus(this,'Air Terjun Semolon')">Hapus</button>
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
            <button class="btn btn-primary btn-sm" onclick="lihat(this)">Lihat</button>
          <button class="btn btn-success btn-sm" onclick="window.location.href='tambah.php'">Tambah</button>
<button class="btn btn-warning btn-sm text-white" onclick="window.location.href='tambah.php'">Edit</button>

            <button class="btn btn-danger btn-sm" onclick="hapus(this,'Pulau Bunyu')">Hapus</button>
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
            <button class="btn btn-primary btn-sm" onclick="lihat(this)">Lihat</button>
          <button class="btn btn-success btn-sm" onclick="window.location.href='tambah.php'">Tambah</button>
<button class="btn btn-warning btn-sm text-white" onclick="window.location.href='tambah.php'">Edit</button>

            <button class="btn btn-danger btn-sm" onclick="hapus(this,'Hutan Mangrove')">Hapus</button>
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
            <button class="btn btn-primary btn-sm" onclick="lihat(this)">Lihat</button>
            <button class="btn btn-success btn-sm" onclick="window.location.href='tambah.php'">Tambah</button>
<button class="btn btn-warning btn-sm text-white" onclick="window.location.href='tambah.php'">Edit</button>

            <button class="btn btn-danger btn-sm" onclick="hapus(this,'Pantai Amal')">Hapus</button>
          </div>
        </div>
      </div>
    </div>

  </div>
</div>

<!-- Modal Lihat -->
<div class="modal fade" id="lihatModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="lihatJudul">Detail Foto</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body text-center">
        <img id="lihatGambar" src="" alt="" class="img-fluid rounded">
        <p class="mt-3 text-muted" id="lihatDeskripsi"></p>
      </div>
    </div>
  </div>
</div>

      </form>
    </div>
  </div>
</div>

<!-- Script -->
<script>
  // 🔍 Lihat Gambar
  function lihat(btn) {
    const card = btn.closest(".gallery-item");
    const img = card.querySelector("img");
    const judul = card.querySelector("h5").innerText;
    const deskripsi = card.querySelector("p").innerText;

    document.getElementById("lihatGambar").src = img.src;
    document.getElementById("lihatJudul").innerText = judul;
    document.getElementById("lihatDeskripsi").innerText = deskripsi;

    new bootstrap.Modal(document.getElementById("lihatModal")).show();
  }

  // 🔥 Hapus dengan animasi
  function hapus(btn, tempat) {
    if (confirm("Yakin ingin menghapus " + tempat + "?")) {
      const galleryItem = btn.closest(".gallery-item");

      // Kunci ukuran biar grid tidak geser
      const rect = galleryItem.getBoundingClientRect();
      galleryItem.style.width = rect.width + "px";
      galleryItem.style.height = rect.height + "px";

      // Tambah class animasi
      galleryItem.classList.add("removing");

      // Setelah animasi selesai -> hapus
      setTimeout(() => {
        galleryItem.remove();
      }, 1000);
    }
  }

  // ✏️ Edit function
  let currentEdit = null;
  function edit(button) {
    const caption = button.closest(".image-caption");
    const judul = caption.querySelector("h5");
    const deskripsi = caption.querySelector("p");

    currentEdit = { judul, deskripsi };
    document.getElementById("editJudul").value = judul.innerText;
    document.getElementById("editDeskripsi").value = deskripsi.innerText;

    new bootstrap.Modal(document.getElementById("editModal")).show();
  }

  document.getElementById("editForm").addEventListener("submit", function(e) {
    e.preventDefault();
    if (currentEdit) {
      currentEdit.judul.innerText = document.getElementById("editJudul").value;
      currentEdit.deskripsi.innerText = document.getElementById("editDeskripsi").value;
    }
    bootstrap.Modal.getInstance(document.getElementById("editModal")).hide();
  });
</script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> buatkan php baru agar saat menekan tombol tambah dan edit akan menampilkan seperti di foto yang saya berikan harus sama\