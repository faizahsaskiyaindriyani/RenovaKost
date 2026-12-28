<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'customer') {
    echo "<script>alert('Akses ditolak.'); window.location.href='../login.php';</script>";
    exit();
}

require '../config/db.php';

if (isset($_GET['pemesanan_id'])) {
    $pemesanan_id = intval($_GET['pemesanan_id']);
    $customer_id = $_SESSION['user_id'];

    // Validasi
    $sql = "SELECT p.*, k.id AS kos_id FROM pemesanan_kos p 
            JOIN properti_kos k ON p.kos_id = k.id
            WHERE p.id = ? AND p.customer_id = ? AND p.status_pemesanan = 'Menunggu Konfirmasi'";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $pemesanan_id, $customer_id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($res) > 0) {
        $pesanan = mysqli_fetch_assoc($res);

        // Update status_pemesanan menjadi Gagal
        $sql_update = "UPDATE pemesanan_kos SET status_pemesanan = 'Gagal' WHERE id = ?";
        $stmt_up = mysqli_prepare($conn, $sql_update);
        mysqli_stmt_bind_param($stmt_up, "i", $pemesanan_id);
        mysqli_stmt_execute($stmt_up);

        // Kembalikan jumlah kamar
        $sql_kembali = "UPDATE properti_kos SET jumlah_kamar = jumlah_kamar + 1 WHERE id = ?";
        $stmt_kem = mysqli_prepare($conn, $sql_kembali);
        mysqli_stmt_bind_param($stmt_kem, "i", $pesanan['kos_id']);
        mysqli_stmt_execute($stmt_kem);

        echo "<script>alert('Pesanan dibatalkan.'); window.location.href='status_pemesanan.php';</script>";
    } else {
        echo "<script>alert('Pesanan tidak bisa dibatalkan.'); window.location.href='status_pemesanan.php';</script>";
    }
} else {
    echo "<script>alert('Parameter tidak valid.'); window.location.href='status_pemesanan.php';</script>";
}
?>
