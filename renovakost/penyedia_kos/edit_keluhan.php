<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'penyedia_kos') {
    echo "Akses ditolak.";
    exit();
}

require '../config/db.php';

// Mendapatkan ID keluhan dari URL dan validasi
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);
    $penyedia_id = $_SESSION['user_id'];

    // Validasi kepemilikan keluhan
    $sql_validasi = "SELECT * FROM keluhan_renovasi WHERE id = ? AND penyedia_id = ?";
    $stmt_validasi = mysqli_prepare($conn, $sql_validasi);
    if ($stmt_validasi) {
        mysqli_stmt_bind_param($stmt_validasi, "ii", $id, $penyedia_id);
        mysqli_stmt_execute($stmt_validasi);
        $result_validasi = mysqli_stmt_get_result($stmt_validasi);

        if (mysqli_num_rows($result_validasi) === 1) {
            $keluhan = mysqli_fetch_assoc($result_validasi);
        } else {
            echo "<script>alert('Keluhan tidak ditemukan atau Anda tidak memiliki akses.'); window.location.href='list_keluhan.php';</script>";
            exit();
        }
    } else {
        echo "<script>alert('Terjadi kesalahan pada server.'); window.location.href='list_keluhan.php';</script>";
        exit();
    }
} else {
    echo "<script>alert('ID tidak valid.'); window.location.href='list_keluhan.php';</script>";
    exit();
}

// Memproses data saat form disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $keluhan_title = trim($_POST['keluhan']);
    $detail = trim($_POST['detail']);

    // Validasi input
    if (empty($keluhan_title) || empty($detail)) {
        echo "<script>alert('Semua field harus diisi.'); window.location.href='edit_keluhan.php?id=$id';</script>";
        exit();
    }

    // Jika ada file foto yang diunggah
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
        $file_extension = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        if (!in_array($file_extension, $allowed_types)) {
            echo "<script>alert('Format file tidak diizinkan. Hanya JPG, JPEG, PNG, dan GIF yang diperbolehkan.'); window.location.href='edit_keluhan.php?id=$id';</script>";
            exit();
        }

        // Batasi ukuran file maksimal 2MB
        if ($_FILES['foto']['size'] > 2 * 1024 * 1024) {
            echo "<script>alert('Ukuran file terlalu besar. Maksimal 2MB.'); window.location.href='edit_keluhan.php?id=$id';</script>";
            exit();
        }

        // Buat nama file unik
        $new_name = uniqid('keluhan_', true) . '.' . $file_extension;
        $target_dir = "../uploads/";
        $target_file = $target_dir . $new_name;

        // Hapus foto lama jika ada
        if (!empty($keluhan['foto'])) {
            $foto_lama = $target_dir . $keluhan['foto'];
            if (file_exists($foto_lama)) {
                unlink($foto_lama);
            }
        }

        if (move_uploaded_file($_FILES['foto']['tmp_name'], $target_file)) {
            // Update data dengan foto baru
            $sql_update = "UPDATE keluhan_renovasi 
                           SET keluhan = ?, detail = ?, foto = ?
                           WHERE id = ? AND penyedia_id = ?";
            $stmt_update = mysqli_prepare($conn, $sql_update);
            if ($stmt_update) {
                // Hanya mengikat 5 parameter
                mysqli_stmt_bind_param($stmt_update, "sssii", $keluhan_title, $detail, $new_name, $id, $penyedia_id);
            }
        } else {
            echo "<script>alert('Gagal mengunggah foto.'); window.location.href='edit_keluhan.php?id=$id';</script>";
            exit();
        }
    } else {
        // Update data tanpa mengubah foto
        $sql_update = "UPDATE keluhan_renovasi 
                       SET keluhan = ?, detail = ?
                       WHERE id = ? AND penyedia_id = ?";
        $stmt_update = mysqli_prepare($conn, $sql_update);
        if ($stmt_update) {
            // Hanya mengikat 4 parameter
            mysqli_stmt_bind_param($stmt_update, "ssii", $keluhan_title, $detail, $id, $penyedia_id);
        }
    }

    if (isset($stmt_update) && mysqli_stmt_execute($stmt_update)) {
        echo "<script>alert('Keluhan berhasil diperbarui!'); window.location.href='list_keluhan.php';</script>";
        exit();
    } else {
        echo "<script>alert('Gagal memperbarui keluhan.'); window.location.href='edit_keluhan.php?id=$id';</script>";
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Keluhan Renovasi</title>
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
            background-color: #dc3545;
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
                <h4><i class="fa fa-edit"></i> Edit Keluhan Renovasi</h4>
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="keluhan" class="form-label"><i class="fa fa-exclamation-circle"></i> Judul Keluhan</label>
                        <input type="text" name="keluhan" class="form-control" value="<?php echo htmlspecialchars($keluhan['keluhan']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="detail" class="form-label"><i class="fa fa-info-circle"></i> Detail Keluhan</label>
                        <textarea name="detail" class="form-control" rows="4" required><?php echo htmlspecialchars($keluhan['detail']); ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="foto" class="form-label"><i class="fa fa-image"></i> Ganti Foto Keluhan</label>
                        <input type="file" name="foto" class="form-control" accept=".jpg,.jpeg,.png,.gif">
                        <?php if (!empty($keluhan['foto'])): ?>
                            <img src="../uploads/<?php echo htmlspecialchars($keluhan['foto']); ?>" alt="Foto Saat Ini" class="current-foto mt-2">
                        <?php endif; ?>
                    </div>
                    <button type="submit" class="btn btn-danger"><i class="fa fa-save"></i> Simpan Perubahan</button>
                    <a href="list_keluhan.php" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS (Bundle includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
