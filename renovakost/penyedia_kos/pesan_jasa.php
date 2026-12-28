<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'penyedia_kos') {
    echo "<script>alert('Akses ditolak.'); window.location.href='../views/login.php';</script>";
    exit();
}

require '../config/db.php';

// Pastikan penyedia_id terisi
$penyedia_id = $_SESSION['user_id'];

if (isset($_GET['jasa_id'])) {
    $jasa_id = intval($_GET['jasa_id']);

    // Ambil detail jasa renovasi
    $stmt_jasa = $conn->prepare("SELECT j.*, u.fullname AS agen_name FROM jasa_renovasi j JOIN users u ON j.agen_id = u.id WHERE j.id = ?");
    $stmt_jasa->bind_param("i", $jasa_id);
    $stmt_jasa->execute();
    $result_jasa = $stmt_jasa->get_result();

    if ($result_jasa->num_rows == 0) {
        echo "Jasa tidak ditemukan.";
        exit();
    }

    $jasa = $result_jasa->fetch_assoc();
} else {
    echo "ID Jasa tidak ditemukan.";
    exit();
}

// Proses pemesanan
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $jasa_id = intval($_POST['jasa_id']);
    $tanggal_pesanan = $_POST['tanggal_pesanan'];

    // Cek apakah jasa masih tersedia untuk dipesan
    $stmt_check = $conn->prepare("SELECT status_pesanan FROM jasa_renovasi WHERE id = ?");
    $stmt_check->bind_param("i", $jasa_id);
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();
    $jasa_check = $result_check->fetch_assoc();

    // Jika status jasa tidak "Tersedia", maka tidak dapat dipesan
    if ($jasa_check['status_pesanan'] != 'Tersedia') {
        $error = "Jasa sudah dipesan atau tidak tersedia untuk pemesanan.";
    } else {
        // Update pemesanan di tabel jasa_renovasi
        $status_pesanan = 'Menunggu Konfirmasi'; // Status setelah pemesanan
        $waktu_pesanan = date('H:i:s');

        $stmt_pesan = $conn->prepare("UPDATE jasa_renovasi SET penyedia_id = ?, status_pesanan = ?, tanggal_pesanan = ?, waktu_pesanan = ? WHERE id = ?");
        $stmt_pesan->bind_param("isssi", $penyedia_id, $status_pesanan, $tanggal_pesanan, $waktu_pesanan, $jasa_id);
        if ($stmt_pesan->execute()) {
            // Tambahkan notifikasi untuk agen
            $agen_id = $jasa['agen_id'];
            $pesan = "Penyedia Kos ID {$penyedia_id} telah memesan jasa renovasi '{$jasa['nama_jasa']}' pada tanggal $tanggal_pesanan.";
            $stmt_notif = $conn->prepare("INSERT INTO notifikasi (user_id, pesan, status, created_at) VALUES (?, ?, 'belum terbaca', NOW())");
            $stmt_notif->bind_param("is", $agen_id, $pesan);
            $stmt_notif->execute();

            header("Location: ../views/dashboard_penyedia.php?pesan=success");
            exit();
        } else {
            $error = "Gagal melakukan pemesanan: " . $stmt_pesan->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pemesanan Jasa Renovasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <h2 class="mb-4"><i class="fa fa-shopping-cart me-2"></i> Pesan Jasa Renovasi</h2>
        <?php if(isset($error)): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <form method="POST">
            <input type="hidden" name="jasa_id" value="<?php echo htmlspecialchars($jasa['id']); ?>">
            <div class="mb-3">
                <label class="form-label"><strong>Nama Jasa:</strong></label>
                <p><?php echo htmlspecialchars($jasa['nama_jasa']); ?></p>
            </div>
            <div class="mb-3">
                <label class="form-label"><strong>Deskripsi:</strong></label>
                <p><?php echo htmlspecialchars($jasa['deskripsi']); ?></p>
            </div>
            <div class="mb-3">
                <label class="form-label"><strong>Harga:</strong></label>
                <p>Rp <?php echo number_format($jasa['harga'], 0, ',', '.'); ?></p>
            </div>
            <div class="mb-3">
                <label class="form-label"><strong>Agen Renovasi:</strong></label>
                <p><?php echo htmlspecialchars($jasa['agen_name']); ?></p>
            </div>
            <div class="mb-3">
                <label class="form-label"><strong>Tanggal Pemesanan:</strong></label>
                <input type="date" name="tanggal_pesanan" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fa fa-shopping-cart me-2"></i> Pesan Jasa</button>
            <a href="../views/dashboard_penyedia.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
