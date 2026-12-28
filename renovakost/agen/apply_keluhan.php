<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'agen_renovasi') {
    echo "Akses ditolak.";
    exit();
}

require '../config/db.php';

if (isset($_GET['id'])) {
    $keluhan_id = intval($_GET['id']);
    $agen_id = $_SESSION['user_id']; // ID agen yang sedang login

    // Ambil data keluhan
    $stmt_keluhan = $conn->prepare("
        SELECT * FROM keluhan_renovasi 
        WHERE id = ? AND status = 'Pending'
    ");
    $stmt_keluhan->bind_param("i", $keluhan_id);
    $stmt_keluhan->execute();
    $result_keluhan = $stmt_keluhan->get_result();

    if ($result_keluhan->num_rows > 0) {
        $keluhan = $result_keluhan->fetch_assoc();
    } else {
        echo "Keluhan tidak ditemukan atau sudah diproses.";
        exit();
    }
} else {
    echo "ID keluhan tidak ditemukan.";
    exit();
}

// Proses pengajuan proposal
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $keluhan_id = intval($_POST['keluhan_id']);
    $estimasi_biaya = floatval($_POST['estimasi_biaya']);
    $waktu_penyelesaian = intval($_POST['waktu_penyelesaian']);
    $upah_agen = floatval($_POST['upah_agen']);
    $deskripsi_solusi = trim($_POST['deskripsi_solusi']);

    // Validasi input
    if ($estimasi_biaya <= 0 || $waktu_penyelesaian <= 0 || $upah_agen <= 0 || empty($deskripsi_solusi)) {
        $error = "Silakan lengkapi semua field dengan benar.";
    } else {
        // Proses upload foto solusi
        $foto_solusi = null;
        if (isset($_FILES['foto_solusi']) && $_FILES['foto_solusi']['error'] == 0) {
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
            if (in_array($_FILES['foto_solusi']['type'], $allowed_types)) {
                $foto_solusi = uniqid() . '_' . basename($_FILES["foto_solusi"]["name"]);
                $target_file = "../uploads/" . $foto_solusi;
                if (!move_uploaded_file($_FILES["foto_solusi"]["tmp_name"], $target_file)) {
                    $error = "Gagal mengupload foto solusi.";
                }
            } else {
                $error = "Jenis file foto solusi tidak diizinkan.";
            }
        }

        if (!isset($error)) {
            // Update keluhan dengan proposal agen
            $stmt_update = $conn->prepare("
                UPDATE keluhan_renovasi 
                SET agen_id = ?, status = 'Diajukan', 
                    estimasi_biaya = ?, 
                    waktu_penyelesaian = ?, 
                    upah_agen = ?, 
                    deskripsi_solusi = ?, 
                    foto_solusi = ? 
                WHERE id = ?
            ");
            $stmt_update->bind_param("iiddssi", $agen_id, $estimasi_biaya, $waktu_penyelesaian, $upah_agen, $deskripsi_solusi, $foto_solusi, $keluhan_id);
            if ($stmt_update->execute()) {
                // Tambahkan notifikasi untuk Penyedia Kos bahwa keluhan diterima
                $penyedia_id = $keluhan['penyedia_id'];
                $pesan = "Keluhan Anda telah diterima oleh agen.";
                $stmt_notif = $conn->prepare("
                    INSERT INTO notifikasi (user_id, pesan, status, created_at) 
                    VALUES (?, ?, 'belum terbaca', NOW())
                ");
                $stmt_notif->bind_param("is", $penyedia_id, $pesan);
                $stmt_notif->execute();

                header("Location: ../views/dashboard_agen.php?apply=success");
                exit();
            } else {
                $error = "Gagal memperbarui keluhan: " . $stmt_update->error;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajukan Proposal Perbaikan</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <a class="navbar-brand" href="dashboard_agen.php">RenovaKost - Agen Renovasi</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" 
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
    </nav>

    <div class="container mt-5">
        <h2>Ajukan Proposal Perbaikan</h2>
        <div class="card p-4">
            <?php if(isset($error)): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            <h4>Keluhan dari Penyedia Kos: <?php echo htmlspecialchars($keluhan['keluhan']); ?></h4>
            <p><strong>Detail:</strong> <?php echo htmlspecialchars($keluhan['detail']); ?></p>
            <?php if (!empty($keluhan['foto'])): ?>
                <p><strong>Foto Keluhan:</strong></p>
                <img src="../uploads/<?php echo htmlspecialchars($keluhan['foto']); ?>" alt="Foto Keluhan" style="max-width: 200px;">
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data" class="mt-4">
                <input type="hidden" name="keluhan_id" value="<?php echo $keluhan['id']; ?>">
                <div class="form-group">
                    <label for="estimasi_biaya" class="required"><i class="fas fa-money-bill-wave"></i> Estimasi Biaya</label>
                    <input type="number" name="estimasi_biaya" class="form-control" placeholder="Masukkan estimasi biaya" required step="0.01" value="<?php echo isset($estimasi_biaya) ? htmlspecialchars($estimasi_biaya) : ''; ?>">
                </div>
                <div class="form-group">
                    <label for="waktu_penyelesaian" class="required"><i class="fas fa-calendar-alt"></i> Waktu Penyelesaian (hari)</label>
                    <input type="number" name="waktu_penyelesaian" class="form-control" placeholder="Masukkan estimasi waktu penyelesaian" required value="<?php echo isset($waktu_penyelesaian) ? htmlspecialchars($waktu_penyelesaian) : ''; ?>">
                </div>
                <div class="form-group">
                    <label for="upah_agen" class="required"><i class="fas fa-hand-holding-usd"></i> Upah Agen</label>
                    <input type="number" name="upah_agen" class="form-control" placeholder="Masukkan upah agen" required step="0.01" value="<?php echo isset($upah_agen) ? htmlspecialchars($upah_agen) : ''; ?>">
                </div>
                <div class="form-group">
                    <label for="deskripsi_solusi" class="required"><i class="fas fa-clipboard"></i> Deskripsi Solusi</label>
                    <textarea name="deskripsi_solusi" class="form-control" rows="4" placeholder="Jelaskan solusi yang Anda tawarkan" required><?php echo isset($deskripsi_solusi) ? htmlspecialchars($deskripsi_solusi) : ''; ?></textarea>
                </div>
                <div class="form-group">
                    <label for="foto_solusi"><i class="fas fa-image"></i> Foto Solusi (Opsional)</label>
                    <input type="file" name="foto_solusi" class="form-control-file" accept=".jpg,.jpeg,.png,.gif">
                </div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane"></i> Ajukan Proposal</button>
                <a href="dashboard_agen.php" class="btn btn-secondary">Batal</a>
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
