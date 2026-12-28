<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'agen_renovasi') {
    echo "Akses ditolak.";
    exit();
}

require '../config/db.php';

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);
    $agen_id = $_SESSION['user_id'];

    // Ambil data jasa renovasi
    $stmt_jasa = $conn->prepare("SELECT * FROM jasa_renovasi WHERE id = ? AND agen_id = ?");
    if ($stmt_jasa) {
        $stmt_jasa->bind_param("ii", $id, $agen_id);
        $stmt_jasa->execute();
        $result_jasa = $stmt_jasa->get_result();

        if ($result_jasa->num_rows > 0) {
            $jasa = $result_jasa->fetch_assoc();
        } else {
            echo "<script>alert('Jasa tidak ditemukan atau tidak milik Anda.'); window.location.href='list_jasa.php';</script>";
            exit();
        }
    } else {
        echo "<script>alert('Terjadi kesalahan pada server.'); window.location.href='list_jasa.php';</script>";
        exit();
    }
} else {
    echo "<script>alert('ID tidak ditemukan di URL!'); window.location.href='list_jasa.php';</script>";
    exit();
}

// Proses update jasa renovasi
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = intval($_POST['id']);
    $agen_id = $_SESSION['user_id'];
    $nama_jasa = trim($_POST['nama_jasa']);
    $deskripsi = trim($_POST['deskripsi']);
    $harga = floatval($_POST['harga']);

    // Validasi input
    if (empty($nama_jasa) || empty($deskripsi) || $harga <= 0) {
        $error = "Silakan lengkapi semua field dengan benar.";
    } else {
        // Cek jika ada foto yang di-upload
        $foto = $jasa['foto'];
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
            if (in_array($_FILES['foto']['type'], $allowed_types)) {
                $foto_baru = uniqid() . '_' . basename($_FILES["foto"]["name"]);
                $target_file = "../uploads/" . $foto_baru;
                if (move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file)) {
                    // Hapus foto lama jika ada
                    if (!empty($foto)) {
                        $file_path = "../uploads/" . $foto;
                        if (file_exists($file_path)) {
                            unlink($file_path);
                        }
                    }
                    $foto = $foto_baru;
                } else {
                    $error = "Gagal mengupload foto baru.";
                }
            } else {
                $error = "Jenis file foto tidak diizinkan.";
            }
        }

        if (!isset($error)) {
            // Update data jasa
            $stmt_update = $conn->prepare("
                UPDATE jasa_renovasi 
                SET nama_jasa = ?, deskripsi = ?, harga = ?, foto = ? 
                WHERE id = ? AND agen_id = ?
            ");
            if ($stmt_update) {
                mysqli_stmt_bind_param($stmt_update, "ssdssi", $nama_jasa, $deskripsi, $harga, $foto, $id, $agen_id);
                if ($stmt_update->execute()) {
                    header("Location: list_jasa.php?edit=success");
                    exit();
                } else {
                    $error = "Gagal memperbarui jasa renovasi: " . htmlspecialchars($stmt_update->error);
                }
            } else {
                $error = "Terjadi kesalahan pada server.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Jasa Properti</title>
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
<body>
<div class="container mt-5">
        <div class="card">
            <div class="card-header">
                <h4><i class="fa fa-edit"></i> Edit Jasa Properti</h4>
            </div>
            <div class="card-body">
                <?php if(isset($error)): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($jasa['id']); ?>">
                    <div class="mb-3">
                        <label for="nama_jasa" class="form-label"><i class="fa fa-building"></i> Nama Jasa</label>
                        <input type="text" name="nama_jasa" class="form-control" required value="<?php echo htmlspecialchars($jasa['nama_jasa']); ?>">
                    </div>
                    <div class="mb-3">
                        <label for="deskripsi" class="required"><i class="fas fa-file-alt"></i> Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" required><?php echo htmlspecialchars($jasa['deskripsi']); ?></textarea>
                    <div class="mb-3">
                        <label for="harga" class="required"><i class="fas fa-dollar-sign"></i> Harga (Rp)</label>
                        <input type="number" name="harga" step="0.01" class="form-control" required value="<?php echo htmlspecialchars($jasa['harga']); ?>">
                    </div>
                    <div class="mb-3">
                        <label for="foto" class="form-label"><i class="fa fa-image"></i> Upload Foto Baru</label>
                        <input type="file" name="foto" class="form-control" accept=".jpg,.jpeg,.png,.gif">
                        <?php if (!empty($kos['foto'])): ?>
                            <img src="../uploads/<?php echo htmlspecialchars($kos['foto']); ?>" alt="Foto Saat Ini" class="current-foto mt-2">
                        <?php endif; ?>
                    </div>
                    
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Perubahan</button>
                    <a href="../views/dashboard_agen.php" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-light text-center py-4 mt-5">
        <p>&copy; <?php echo date("Y"); ?> RenovaKost. All Rights Reserved.</p>
    </footer>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
