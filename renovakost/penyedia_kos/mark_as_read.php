<?php
session_start();
require '../config/db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'penyedia_kos') {
    echo "<script>alert('Akses ditolak.'); window.location.href='../login.php';</script>";
    exit();
}

if (isset($_GET['id'])) {
    $notifikasi_id = intval($_GET['id']);
    $customer_id = $_SESSION['user_id'];

    // Update status notifikasi menjadi 'terbaca' menggunakan prepared statements
    $update_sql = "UPDATE notifikasi SET status = 'terbaca' WHERE id = ? AND user_id = ?";
    $stmt_update = mysqli_prepare($conn, $update_sql);
    mysqli_stmt_bind_param($stmt_update, "ii", $notifikasi_id, $customer_id);
    if (mysqli_stmt_execute($stmt_update)) {
        // Redirect kembali ke dashboard_customer.php
        header("Location: ../views/dashboard_penyedia.php");
        exit();
    } else {
        echo "<script>alert('Terjadi kesalahan saat menandai notifikasi.'); window.location.href='dashboard_customer.php';</script>";
    }
} else {
    echo "<script>alert('ID notifikasi tidak ditemukan.'); window.location.href='dashboard_customer.php';</script>";
}
?>
