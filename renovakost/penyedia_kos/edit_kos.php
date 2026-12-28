<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'penyedia_kos') {
    echo "Akses ditolak.";
    exit();
}

require '../config/db.php';

// Mendapatkan ID properti dari URL dan validasi
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);
    $penyedia_id = $_SESSION['user_id'];

    // Validasi kepemilikan properti kos
    $sql_validasi = "SELECT * FROM properti_kos WHERE id = ? AND penyedia_id = ?";
    $stmt_validasi = mysqli_prepare($conn, $sql_validasi);
    mysqli_stmt_bind_param($stmt_validasi, "ii", $id, $penyedia_id);
    mysqli_stmt_execute($stmt_validasi);
    $result_validasi = mysqli_stmt_get_result($stmt_validasi);

    if (mysqli_num_rows($result_validasi) === 1) {
        $kos = mysqli_fetch_assoc($result_validasi);
    } else {
        echo "<script>alert('Properti kos tidak ditemukan atau Anda tidak memiliki akses.'); window.location.href='list_kos.php';</script>";
        exit();
    }
} else {
    echo "<script>alert('ID tidak valid.'); window.location.href='list_kos.php';</script>";
    exit();
}

// Memproses data saat form disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_kos = trim($_POST['nama_kos']);
    $alamat = trim($_POST['alamat']);
    $harga = floatval($_POST['harga']);
    $fasilitas = trim($_POST['fasilitas']);
    $jumlah_kamar = intval($_POST['jumlah_kamar']);
    $kategori = trim($_POST['kategori']);
    $status = trim($_POST['status']);

    // Validasi input
    if (empty($nama_kos) || empty($alamat) || empty($harga) || empty($fasilitas) || empty($jumlah_kamar) || empty($kategori) || empty($status)) {
        echo "<script>alert('Semua field harus diisi.'); window.location.href='edit_kos.php?id=$id';</script>";
        exit();
    }

    // Jika ada file foto yang diunggah
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $allowed_types = ['jpg','jpeg','png','gif'];
        $file_extension = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        if (!in_array($file_extension, $allowed_types)) {
            echo "<script>alert('Format file tidak diizinkan. Hanya JPG, JPEG, PNG, dan GIF yang diperbolehkan.'); window.location.href='edit_kos.php?id=$id';</script>";
            exit();
        }

        // Batasi ukuran file maksimal 2MB
        if ($_FILES['foto']['size'] > 2 * 1024 * 1024) {
            echo "<script>alert('Ukuran file terlalu besar. Maksimal 2MB.'); window.location.href='edit_kos.php?id=$id';</script>";
            exit();
        }

        // Buat nama file unik
        $new_name = uniqid('kos_', true) . '.' . $file_extension;
        $target_dir = "../uploads/";
        $target_file = $target_dir . $new_name;

        // Hapus foto lama jika ada
        if (!empty($kos['foto'])) {
            $foto_lama = $target_dir . $kos['foto'];
            if (file_exists($foto_lama)) {
                unlink($foto_lama);
            }
        }

        if (move_uploaded_file($_FILES['foto']['tmp_name'], $target_file)) {
            // Update data dengan foto baru
            $sql_update = "UPDATE properti_kos 
                           SET nama_kos = ?, alamat = ?, harga = ?, fasilitas = ?, foto = ?, jumlah_kamar = ?, kategori = ?, status = ?
                           WHERE id = ?";
            $stmt_update = mysqli_prepare($conn, $sql_update);
            mysqli_stmt_bind_param($stmt_update, "ssdsisssi", $nama_kos, $alamat, $harga, $fasilitas, $new_name, $jumlah_kamar, $kategori, $status, $id);
        } else {
            echo "<script>alert('Gagal mengunggah foto.'); window.location.href='edit_kos.php?id=$id';</script>";
            exit();
        }
    } else {
        // Update data tanpa mengubah foto
        $sql_update = "UPDATE properti_kos 
                       SET nama_kos = ?, alamat = ?, harga = ?, fasilitas = ?, jumlah_kamar = ?, kategori = ?, status = ?
                       WHERE id = ?";
        $stmt_update = mysqli_prepare($conn, $sql_update);
        mysqli_stmt_bind_param($stmt_update, "ssdsissi", $nama_kos, $alamat, $harga, $fasilitas, $jumlah_kamar, $kategori, $status, $id);
    }

    if (mysqli_stmt_execute($stmt_update)) {
        echo "<script>alert('Properti kos berhasil diperbarui!'); window.location.href='list_kos.php';</script>";
        exit();
    } else {
        echo "<script>alert('Gagal memperbarui properti kos.'); window.location.href='edit_kos.php?id=$id';</script>";
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Properti Kos</title>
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
        }
        .container {
            max-width: 800px;
        }
        .card-header {
            background-color: #ffc107;
            color: white;
        }
        .current-foto {
            margin-top: 10px;
            max-width: 150px;
            height: auto;
            border-radius: 5px;
        }
        /* Mobile adjustments */
        @media (max-width: 576px) {
            .container {
                padding: 0 15px;
            }
            .badge {
                font-size: 12px;
                padding: 3px 7px;
            }
        }
    </style>
</head>
<div class="container mt-5">
        <div class="card">
            <div class="card-header">
                <h4><i class="fa fa-edit"></i> Edit Properti Kos</h4>
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="nama_kos" class="form-label"><i class="fa fa-building"></i> Nama Kos</label>
                        <input type="text" name="nama_kos" class="form-control" value="<?php echo htmlspecialchars($kos['nama_kos']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="alamat" class="form-label"><i class="fa fa-map-marker-alt"></i> Alamat</label>
                        <textarea name="alamat" class="form-control" rows="3" required><?php echo htmlspecialchars($kos['alamat']); ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="harga" class="form-label"><i class="fa fa-dollar-sign"></i> Harga (Rp)</label>
                        <input type="number" name="harga" class="form-control" step="0.01" min="0" value="<?php echo htmlspecialchars($kos['harga']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="jumlah_kamar" class="form-label"><i class="fa fa-bed"></i> Jumlah Kamar</label>
                        <input type="number" name="jumlah_kamar" class="form-control" min="1" value="<?php echo htmlspecialchars($kos['jumlah_kamar']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="kategori" class="form-label"><i class="fa fa-tags"></i> Kategori</label>
                        <select name="kategori" class="form-select" required>
                            <option value="">Pilih Kategori</option>
                            <option value="Campur" <?php if ($kos['kategori'] == 'Campur') echo 'selected'; ?>>Campur</option>
                            <option value="Laki-laki" <?php if ($kos['kategori'] == 'Laki-laki') echo 'selected'; ?>>Laki-laki</option>
                            <option value="Perempuan" <?php if ($kos['kategori'] == 'Perempuan') echo 'selected'; ?>>Perempuan</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="status" class="form-label"><i class="fa fa-info-circle"></i> Status</label>
                        <select name="status" class="form-select" required>
                            <option value="Tersedia" <?php if ($kos['status'] == 'Tersedia') echo 'selected'; ?>>Tersedia</option>
                            <option value="Penuh" <?php if ($kos['status'] == 'Penuh') echo 'selected'; ?>>Penuh</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="fasilitas" class="form-label"><i class="fa fa-list"></i> Fasilitas</label>
                        <textarea name="fasilitas" class="form-control" rows="3" required><?php echo htmlspecialchars($kos['fasilitas']); ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="foto" class="form-label"><i class="fa fa-image"></i> Ganti Foto Kos</label>
                        <input type="file" name="foto" class="form-control" accept=".jpg,.jpeg,.png,.gif">
                        <?php if (!empty($kos['foto'])): ?>
                            <img src="../uploads/<?php echo htmlspecialchars($kos['foto']); ?>" alt="Foto Saat Ini" class="current-foto mt-2">
                        <?php endif; ?>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Simpan Perubahan</button>
                    <a href="list_kos.php" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS (Bundle includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
