<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'penyedia_kos') {
    echo "Akses ditolak.";
    exit();
}

require '../config/db.php';

// Pastikan session 'user_id' ada dan valid
if (!isset($_SESSION['user_id'])) {
    echo "Error: ID pengguna tidak ditemukan. Silakan login kembali.";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $penyedia_id = $_SESSION['user_id']; // ID user yang login
    $keluhan = trim($_POST['keluhan']);
    $detail = trim($_POST['detail']);

    // Validasi input
    if (empty($keluhan) || empty($detail)) {
        $error = "Silakan lengkapi semua field yang diperlukan.";
    } else {
        // Proses upload foto
        $foto = null;
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
            if (in_array($_FILES['foto']['type'], $allowed_types)) {
                $foto = uniqid() . '_' . basename($_FILES["foto"]["name"]);
                $target_file = "../uploads/" . $foto;
                if (!move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file)) {
                    $error = "Gagal mengupload foto.";
                }
            } else {
                $error = "Jenis file foto tidak diizinkan. Hanya JPG, PNG, dan GIF yang diperbolehkan.";
            }
        }

        if (!isset($error)) {
            // Insert data keluhan menggunakan prepared statements
            $stmt = $conn->prepare("INSERT INTO keluhan_renovasi (penyedia_id, keluhan, detail, foto, status) VALUES (?, ?, ?, ?, 'Pending')");
            $stmt->bind_param("isss", $penyedia_id, $keluhan, $detail, $foto);
            if ($stmt->execute()) {
                // Tambahkan notifikasi untuk Agen Renovasi jika diperlukan
                // Misalnya, notifikasi akan ditambahkan oleh Agen Renovasi saat memproses keluhan
                header("Location: list_keluhan.php?add=success");
                exit();
            } else {
                $error = "Error: " . $stmt->error;
            }
            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Keluhan Renovasi</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <h2 class="my-4">Tambah Keluhan Renovasi</h2>
        <div class="card p-4">
            <?php if(isset($error)): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="keluhan">Judul Keluhan <span class="text-danger">*</span>:</label>
                    <input type="text" name="keluhan" class="form-control" required value="<?php echo isset($keluhan) ? htmlspecialchars($keluhan) : ''; ?>">
                </div>
                <div class="form-group">
                    <label for="detail">Detail Keluhan <span class="text-danger">*</span>:</label>
                    <textarea name="detail" class="form-control" required><?php echo isset($detail) ? htmlspecialchars($detail) : ''; ?></textarea>
                </div>
                <div class="form-group">
                    <label for="foto">Foto Pendukung:</label>
                    <input type="file" name="foto" class="form-control-file" accept=".jpg,.jpeg,.png,.gif">
                </div>
                <button type="submit" class="btn btn-primary">Tambahkan Keluhan</button>
                <a href="list_keluhan.php" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</body>
</html>
