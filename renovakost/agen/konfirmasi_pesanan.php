<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'agen_renovasi') {
    echo "<script>alert('Akses ditolak.'); window.location.href='../views/login.php';</script>";
    exit();
}

require '../config/db.php';

if (isset($_GET['jasa_id'])) {
    $jasa_id = intval($_GET['jasa_id']);
    $agen_id = $_SESSION['user_id'];

    // Cek apakah agen yang login adalah agen dari jasa tersebut
    $stmt_jasa = $conn->prepare("SELECT * FROM jasa_renovasi WHERE id = ? AND agen_id = ?");
    $stmt_jasa->bind_param("ii", $jasa_id, $agen_id);
    $stmt_jasa->execute();
    $result_jasa = $stmt_jasa->get_result();

    if ($result_jasa->num_rows == 0) {
        echo "<script>alert('Jasa tidak ditemukan atau Anda tidak memiliki akses.'); window.location.href='list_jasa.php';</script>";
        exit();
    }

    // Mengkonfirmasi pesanan
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $status_pesanan = 'Dikonfirmasi';

        $stmt_konfirmasi = $conn->prepare("UPDATE jasa_renovasi SET status_pesanan = ? WHERE id = ?");
        $stmt_konfirmasi->bind_param("si", $status_pesanan, $jasa_id);
        if ($stmt_konfirmasi->execute()) {
            header("Location: list_jasa.php?konfirmasi=success");
            exit();
        } else {
            echo "<script>alert('Gagal mengkonfirmasi pesanan.'); window.location.href='list_jasa.php';</script>";
            exit();
        }
    }
} else {
    echo "<script>alert('ID Jasa tidak ditemukan.'); window.location.href='list_jasa.php';</script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Konfirmasi Pesanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <h2 class="mb-4"><i class="fa fa-check-circle me-2"></i> Konfirmasi Pesanan Jasa Renovasi</h2>
        <form method="POST">
            <p>Apakah Anda yakin untuk mengkonfirmasi pemesanan jasa?</p>
            <button type="submit" class="btn btn-success">Konfirmasi</button>
            <a href="list_jasa.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
