<?php
session_start();
require '../config/db.php';

if (isset($_GET['id']) && isset($_SESSION['user_id'])) {
    $notifikasi_id = intval($_GET['id']);
    $user_id = $_SESSION['user_id'];

    // Update status notifikasi menjadi terbaca menggunakan prepared statements
    $sql = "UPDATE notifikasi SET status = 'terbaca' WHERE id = ? AND user_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $notifikasi_id, $user_id);
    
    if (mysqli_stmt_execute($stmt)) {
        echo "<script>window.location.href='../views/dashboard_customer.php';</script>";
    } else {
        echo "<script>alert('Gagal menandai notifikasi sebagai terbaca.'); window.location.href='../views/dashboard_customer.php';</script>";
    }
} else {
    echo "<script>alert('ID notifikasi atau user tidak ditemukan.'); window.location.href='../views/dashboard_customer.php';</script>";
}
?>
