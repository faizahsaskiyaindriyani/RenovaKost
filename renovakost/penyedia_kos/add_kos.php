<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'penyedia_kos') {
    echo "Akses ditolak.";
    exit();
}

require '../config/db.php';

$penyedia_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Menggunakan prepared statements untuk mencegah SQL Injection
    $nama_kos = trim($_POST['nama_kos']);
    $alamat = trim($_POST['alamat']);
    $harga = floatval($_POST['harga']);
    $fasilitas = trim($_POST['fasilitas']);
    $jumlah_kamar = intval($_POST['jumlah_kamar']);
    $kategori = trim($_POST['kategori']);

    // Validasi input
    if (empty($nama_kos) || empty($alamat) || empty($harga) || empty($fasilitas) || empty($jumlah_kamar) || empty($kategori)) {
        echo "<script>alert('Semua field harus diisi.'); window.location.href='add_kos.php';</script>";
        exit();
    }

    // Proses upload foto
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $allowed_types = ['jpg','jpeg','png','gif'];
        $file_extension = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        if (!in_array($file_extension, $allowed_types)) {
            echo "<script>alert('Format file tidak diizinkan. Hanya JPG, JPEG, PNG, dan GIF yang diperbolehkan.'); window.location.href='add_kos.php';</script>";
            exit();
        }

        // **Hapus Pembatasan Ukuran File Maksimal 2MB**
        /*
        // Batasi ukuran file maksimal 2MB
        if ($_FILES['foto']['size'] > 2 * 1024 * 1024) {
            echo "<script>alert('Ukuran file terlalu besar. Maksimal 2MB.'); window.location.href='add_kos.php';</script>";
            exit();
        }
        */

        // Buat nama file unik
        $new_name = uniqid('kos_', true) . '.' . $file_extension;
        $target_dir = "../uploads/";
        $target_file = $target_dir . $new_name;

        // Buat folder uploads jika belum ada
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        if (move_uploaded_file($_FILES['foto']['tmp_name'], $target_file)) {
            // Insert data ke database
            $sql = "INSERT INTO properti_kos (penyedia_id, nama_kos, alamat, harga, fasilitas, foto, status, jumlah_kamar, kategori, tanggal)
                    VALUES (?, ?, ?, ?, ?, ?, 'Tersedia', ?, ?, NOW())";
            $stmt = mysqli_prepare($conn, $sql);
            
            // **Perbaiki String Tipe untuk bind_param**
            mysqli_stmt_bind_param($stmt, "issdssis", $penyedia_id, $nama_kos, $alamat, $harga, $fasilitas, $new_name, $jumlah_kamar, $kategori);

            if (mysqli_stmt_execute($stmt)) {
                echo "<script>alert('Properti kos berhasil ditambahkan!'); window.location.href='list_kos.php';</script>";
                exit();
            } else {
                echo "<script>alert('Gagal menambahkan properti kos.'); window.location.href='add_kos.php';</script>";
                exit();
            }
        } else {
            echo "<script>alert('Gagal mengunggah foto.'); window.location.href='add_kos.php';</script>";
            exit();
        }
    } else {
        echo "<script>alert('Harap unggah foto properti kos.'); window.location.href='add_kos.php';</script>";
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Properti Kos</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f2f2f2;
        }
        .container {
            max-width: 800px;
        }
        .card-header {
            background-color: #0d6efd;
            color: white;
        }
        /* Mobile adjustments */
        @media (max-width: 576px) {
            .container {
                padding: 0 15px;
            }
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="card">
            <div class="card-header">
                <h4><i class="fa fa-plus-circle"></i> Tambah Properti Kost</h4>
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="nama_kos" class="form-label"><i class="fa fa-building"></i> Nama Kos</label>
                        <input type="text" name="nama_kos" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="alamat" class="form-label"><i class="fa fa-map-marker-alt"></i> Alamat</label>
                        <textarea name="alamat" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="harga" class="form-label"><i class="fa fa-dollar-sign"></i> Harga (Rp)</label>
                        <input type="number" name="harga" class="form-control" step="0.01" min="0" required>
                    </div>
                    <div class="mb-3">
                        <label for="jumlah_kamar" class="form-label"><i class="fa fa-bed"></i> Jumlah Kamar</label>
                        <input type="number" name="jumlah_kamar" class="form-control" min="1" required>
                    </div>
                    <div class="mb-3">
                        <label for="kategori" class="form-label"><i class="fa fa-tags"></i> Kategori</label>
                        <select name="kategori" class="form-select" required>
                            <option value="">Pilih Kategori</option>
                            <option value="Campur">Campur</option>
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="fasilitas" class="form-label"><i class="fa fa-list"></i> Fasilitas</label>
                        <textarea name="fasilitas" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="foto" class="form-label"><i class="fa fa-image"></i> Foto Kos</label>
                        <input type="file" name="foto" class="form-control" accept=".jpg,.jpeg,.png,.gif" required>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Tambah</button>
                    <a href="list_kos.php" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS (Bundle includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
