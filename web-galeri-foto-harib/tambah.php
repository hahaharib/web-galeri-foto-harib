<?php  
session_start();  
if (!isset($_SESSION['username'])) {  
    header("Location: index.php");  
    exit;
}

$upload_success = false;
$error = "";
$judul = $lokasi = $deskripsi = ""; // Untuk isi ulang jika error

// Proses upload langsung
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Cek checkbox
    if (!isset($_POST['setuju']) || $_POST['setuju'] !== 'on') {
        $error = "❌ Harap konfirmasi sebelum menambahkan foto.";
    } else {
        $judul = htmlspecialchars($_POST['judul'] ?? '');
        $lokasi = htmlspecialchars($_POST['lokasi'] ?? '');
        $deskripsi = htmlspecialchars($_POST['deskripsi'] ?? '');

        if (empty($judul) || empty($lokasi) || empty($deskripsi)) {
            $error = "❌ Semua field wajib diisi.";
        } elseif (isset($_FILES['foto']) && $_FILES['foto']['error'] === 0) {
            $allowed = ['jpg','jpeg','png'];
            $file_name = $_FILES['foto']['name'];
            $file_tmp = $_FILES['foto']['tmp_name'];
            $file_size = $_FILES['foto']['size'];
            $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

            if (!in_array($ext, $allowed)) {
                $error = "❌ Format file harus JPG, JPEG, atau PNG.";
            } elseif ($file_size > 1048576) {
                $error = "❌ Ukuran file maksimal 1MB.";
            } else {
                // Tambah validasi sederhana image (opsional: gunakan getimagesize($file_tmp))
                $dir = "uploads/";
                if (!is_dir($dir)) mkdir($dir, 0777, true);

                $new_name = uniqid("foto_") . "." . $ext;
                if (move_uploaded_file($file_tmp, $dir . $new_name)) {
                    $upload_success = true;
                    // TODO: Simpan ke DB di sini (lihat saran sebelumnya)
                } else {
                    $error = "❌ Gagal menyimpan foto.";
                }
            }
        } else {
            $error = "❌ Harap pilih file terlebih dahulu.";
        }
    }

    // Isi ulang form jika error
    if ($error && !$upload_success) {
        $judul = $_POST['judul'] ?? '';
        $lokasi = $_POST['lokasi'] ?? '';
        $deskripsi = $_POST['deskripsi'] ?? '';
    }
}
?>  

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambahkan Foto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #7eb2ff, #cfa2ff); /* 🌈 warna bebas, bisa diubah */
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .form-box {
            background-color: #ffffff; /* tengah putih */
            border-radius: 10px;
            width: 450px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.25);
            padding: 20px 25px;
        }

        .form-box h5 {
            font-weight: 600;
            margin-bottom: 15px;
        }

        .form-text {
            font-size: 0.9rem;
            color: #6c757d;
        }

        .btn-primary {
            background-color: #0d6efd;
            border: none;
        }

        .btn-secondary {
            background-color: #6c757d;
            border: none;
        }

        .btn-primary:hover, .btn-secondary:hover {
            opacity: 0.9;
        }

        /* Tambah style untuk btn-close agar lebih visible */
        .btn-close {
            opacity: 0.5;
        }
        .btn-close:hover {
            opacity: 1;
        }

        /* Custom File Input Styles (Minimal: Tombol di Kiri, Tanpa Border/Tabel) */
        .file-input-wrapper {
            position: relative;
            display: inline-block;
            width: 100%;
        }

        .file-input-wrapper input[type="file"] {
            position: absolute;
            left: -9999px; /* Sembunyikan input asli */
        }

        .file-input-custom {
            display: flex;
            align-items: center;
            justify-content: flex-start; /* Tombol selalu di kiri */
            background-color: transparent; /* Hapus background */
            border: none; /* Hapus border (hilangkan "tabel" kotak) */
            padding: 0; /* Hapus padding untuk minimalis */
            cursor: pointer;
            transition: none; /* Hapus hover effect jika tidak perlu */
            width: 100%;
            font-size: 1rem;
            line-height: 1.5;
            min-height: 38px; /* Konsisten tinggi */
        }

        .file-input-custom:hover {
            /* Opsional: Tetap ada subtle hover jika mau */
        }

        .file-input-custom.has-file {
            /* Saat ada file, tetap flex-start: tombol kiri, nama kanan */
            background-color: transparent;
        }

        .file-input-filename {
            flex-grow: 1;
            margin-left: 10px; /* Jarak dari tombol kiri */
            margin-right: 0;
            color: #28a745;
            font-weight: 500;
            font-size: 0.95rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis; /* Potong nama panjang */
        }

        .file-input-btn {
            background-color: #0d6efd;
            color: white;
            border: none;
            padding: 0.375rem 0.75rem; /* Padding tombol tetap */
            border-radius: 0.375rem;
            font-size: 0.875rem;
            cursor: pointer;
            white-space: nowrap;
            order: 1; /* Pastikan tombol di kiri (default) */
        }

        .file-input-btn:hover {
            background-color: #0b5ed7;
        }

        .file-input-btn.change {
            background-color: #ffc107; /* Kuning untuk "Ganti File" */
            color: #212529;
        }

        .file-input-btn.change:hover {
            background-color: #e0a800;
        }

        /* Preview Gambar (opsional) */
        .file-preview {
            margin-top: 10px;
            text-align: center;
        }

        .file-preview img {
            max-width: 100%;
            max-height: 150px;
            border-radius: 5px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

    <div class="form-box">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="m-0">Tambahkan Foto</h5>
            <a href="index.php" class="btn-close" aria-label="Tutup"></a>
        </div>

        <?php if ($upload_success): ?>
            <div class="alert alert-success text-center">✅ Foto berhasil ditambahkan!</div>
            <div class="d-flex justify-content-end">
                <a href="index.php" class="btn btn-primary">Kembali</a>
            </div>
        <?php else: ?>

            <?php if ($error): ?>
                <div class="alert alert-danger py-2 text-center"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label">Judul Foto</label>
                    <input type="text" name="judul" class="form-control" value="<?= htmlspecialchars($judul) ?>" required>
                    <div class="form-text">Misal: Gunung Bromo, Candi Borobudur, dst.</div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Lokasi Foto</label>
                    <input type="text" name="lokasi" class="form-control" value="<?= htmlspecialchars($lokasi) ?>" required>
                    <div class="form-text">Misal: Malang, Magelang, dst.</div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi Foto</label>
                    <textarea name="deskripsi" class="form-control" rows="3" required><?= htmlspecialchars($deskripsi) ?></textarea>
                    <div class="form-text">Misal: Candi Borobudur merupakan salah satu tempat wisata di wilayah Indonesia yang berada di wilayah Magelang, Jawa Tengah.</div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Upload Foto</label>
                    <!-- Custom File Input (Tombol di Kiri, Tanpa Border) -->
                    <div class="file-input-wrapper">
                        <input type="file" name="foto" id="fotoInput" accept=".jpg,.jpeg,.png" required style="display: none;">
                        <div class="file-input-custom" id="fileInputCustom">
                            <!-- Awalnya hanya button di kiri -->
                            <button type="button" class="file-input-btn" id="fileInputBtn">Pilih File</button>
                        </div>
                        <!-- Filename akan ditambahkan via JS di kanan tombol -->
                        <!-- Preview (opsional) -->
                        <div class="file-preview" id="filePreview" style="display: none;"></div>
                    </div>
                    <div class="form-text">Ketentuan: Ukuran gambar max.1MB (.png, .jpg, .jpeg).</div>
                </div>

                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="setuju" id="setuju" <?= (isset($_POST['setuju']) ? 'checked' : '') ?> required>
                    <label class="form-check-label" for="setuju">
                        Saya yakin ingin menambahkan foto baru.
                    </label>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="index.php" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Tambah</button>
                </div>
            </form>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // JavaScript untuk Custom File Input (Tombol di Kiri, Minimal)
        const fileInput = document.getElementById('fotoInput');
        const fileInputCustom = document.getElementById('fileInputCustom');
        const fileInputBtn = document.getElementById('fileInputBtn');
        const filePreview = document.getElementById('filePreview');

        let fileNameSpan = null; // Untuk simpan span nama file (dibuat dinamis)

        // Fungsi: Trigger pilih file saat klik tombol atau area custom
        fileInputCustom.addEventListener('click', function(e) {
            // Hanya trigger jika klik di button atau area kosong (bukan di filename)
            if (e.target === fileInputBtn || e.target === fileInputCustom) {
                fileInput.click();
            }
        });

        // Event: Saat file dipilih
        fileInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                // Hapus span lama jika ada
                if (fileNameSpan) {
                    fileNameSpan.remove();
                }

                // Buat span baru untuk nama file (di kanan tombol)
                fileNameSpan = document.createElement('span');
                fileNameSpan.className = 'file-input-filename';
                fileNameSpan.textContent = file.name + ' dipilih';

                // Ubah button jadi "Ganti File" dan tambah class
                fileInputBtn.textContent = 'Ganti File';
                fileInputBtn.classList.add('change');

                // Tambah span ke custom div (setelah button, untuk kanan)
                fileInputCustom.appendChild(fileNameSpan);

                // Tambah class has-file jika perlu styling tambahan
                fileInputCustom.classList.add('has-file');

                // Preview gambar (opsional)
                const reader = new FileReader();
                reader.onload = function(e) {
                    filePreview.innerHTML = '<img src="' + e.target.result + '" alt="Preview">';
                    filePreview.style.display = 'block';
                };
                reader.readAsDataURL(file);

                // Validasi ukuran (client-side, bonus)
                if (file.size > 1048576) {
                    alert('⚠️ Ukuran file terlalu besar! Maksimal 1MB.');
                    resetFileInput();
                }
            } else {
                // Jika batal pilih: Reset ke state awal (hanya tombol di kiri)
                resetFileInput();
            }
        });

        // Fungsi Reset: Kembali ke tombol "Pilih File" di kiri saja
        function resetFileInput() {
            fileInput.value = '';
            if (fileNameSpan) {
                fileNameSpan.remove();
                fileNameSpan = null;
            }
            fileInputBtn.textContent = 'Pilih File';
            fileInputBtn.classList.remove('change');
            fileInputCustom.classList.remove('has-file');
            filePreview.style.display = 'none';
            filePreview.innerHTML = '';
        }

        // Event: Klik "Ganti File" juga trigger pilih baru
        fileInputBtn.addEventListener('click', function(e) {
            e.stopPropagation(); // Cegah bubble ke wrapper
            fileInput.click(); // Selalu trigger pilih
        });
    </script>
</body>
</html>

