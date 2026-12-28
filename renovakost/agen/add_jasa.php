<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'agen_renovasi') {
    echo "Akses ditolak.";
    exit();
}

require '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $agen_id = $_SESSION['user_id'];
    $nama_jasa = trim($_POST['nama_jasa']);
    $deskripsi = trim($_POST['deskripsi']);
    $harga = floatval($_POST['harga']);

    // Validasi input
    if (empty($nama_jasa) || empty($deskripsi) || $harga <= 0) {
        $error = "Silakan lengkapi semua field dengan benar.";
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
                $error = "Jenis file foto tidak diizinkan.";
            }
        }

        if (!isset($error)) {
            // Insert data jasa
            $stmt_insert = $conn->prepare("
                INSERT INTO jasa_renovasi (agen_id, nama_jasa, deskripsi, harga, foto, status) 
                VALUES (?, ?, ?, ?, ?, 'Pending')
            ");
            $stmt_insert->bind_param("issds", $agen_id, $nama_jasa, $deskripsi, $harga, $foto);
            if ($stmt_insert->execute()) {
                header("Location: list_jasa.php?add=success");
                exit();
            } else {
                $error = "Error: " . $stmt_insert->error;
            }
        }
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
                <h4><i class="fa fa-plus-circle"></i> Tambah Jasa Properti</h4>
            </div>

            <div class="card-body">
                <?php if(isset($error)): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="nama_jasa" class="required"><i class="fa-solid fa-building"></i> Nama Kontraktor</label>
                        <input type="text" name="nama_jasa" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="deskripsi" class="required"><i class="fa-solid fa-audio-description"></i> Deskripsi</label>
                        <textarea type="deskripsi" name="deskripsi" class="form-control" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="harga" class="form-label"><i class="fa fa-dollar-sign"></i> Harga (Rp)</label>
                        <input type="number" name="harga" class="form-control" step="0.01" min="0" required>
                    </div>
                    <div class="mb-3">
                        <label for="foto" class="form-label"><i class="fa fa-image"></i> Foto </label>
                        <input type="file" name="foto" class="form-control" accept=".jpg,.jpeg,.png,.gif" required>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Tambah</button>
                    <a href="list_jasa.php" class="btn btn-secondary">Kembali</a>
                </form>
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
