<?php
session_start();

// Validasi sesi penyedia kos
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'penyedia_kos') {
    echo "<script>alert('Akses ditolak.'); window.location.href='../views/login.php';</script>";
    exit();
}

require '../config/db.php';

// Validasi parameter `id` dan `action`
if (isset($_GET['id']) && isset($_GET['action'])) {
    $pesanan_id = intval($_GET['id']);
    $action = $_GET['action'];
    $penyedia_id = $_SESSION['user_id'];

    // Validasi aksi yang diizinkan
    if (!in_array($action, ['confirm', 'reject'])) {
        echo "<script>alert('Aksi tidak valid.'); window.location.href='daftar_pesanan_kos.php';</script>";
        exit();
    }

    // Validasi kepemilikan pesanan oleh penyedia kos
    $sql_validasi = "SELECT p.id, p.kos_id, p.customer_id, k.penyedia_id 
                     FROM pemesanan_kos p
                     JOIN properti_kos k ON p.kos_id = k.id
                     WHERE p.id = ? AND k.penyedia_id = ?";
    $stmt_validasi = mysqli_prepare($conn, $sql_validasi);
    mysqli_stmt_bind_param($stmt_validasi, "ii", $pesanan_id, $penyedia_id);
    mysqli_stmt_execute($stmt_validasi);
    $result_validasi = mysqli_stmt_get_result($stmt_validasi);

    if (mysqli_num_rows($result_validasi) == 0) {
        echo "<script>alert('Pesanan tidak valid atau Anda tidak memiliki akses.'); window.location.href='daftar_pesanan_kos.php';</script>";
        exit();
    }

    $row_validasi = mysqli_fetch_assoc($result_validasi);
    $kos_id = $row_validasi['kos_id'];
    $customer_id = $row_validasi['customer_id'];

    // Menentukan status berdasarkan aksi
    if ($action == 'confirm') {
        $status_pemesanan = 'Dikonfirmasi';
        $notifikasi = "Pesanan Anda untuk kos telah dikonfirmasi oleh penyedia.";
    } elseif ($action == 'reject') {
        $status_pemesanan = 'Ditolak';
        $notifikasi = "Maaf, pesanan Anda untuk kos telah ditolak oleh penyedia.";

        // Mengembalikan jumlah kamar jika pesanan ditolak
        $sql_kembalikan_kamar = "UPDATE properti_kos 
                                 SET jumlah_kamar = jumlah_kamar + 1 
                                 WHERE id = ?";
        $stmt_kembalikan = mysqli_prepare($conn, $sql_kembalikan_kamar);
        mysqli_stmt_bind_param($stmt_kembalikan, "i", $kos_id);
        mysqli_stmt_execute($stmt_kembalikan);
    }

    // Update status pemesanan di database
    $sql_update = "UPDATE pemesanan_kos 
                   SET status_pemesanan = ? 
                   WHERE id = ?";
    $stmt_update = mysqli_prepare($conn, $sql_update);
    mysqli_stmt_bind_param($stmt_update, "si", $status_pemesanan, $pesanan_id);

    if (mysqli_stmt_execute($stmt_update)) {
        // Kirim notifikasi ke customer
        $sql_notifikasi = "INSERT INTO notifikasi (user_id, pesan, status, created_at) 
                           VALUES (?, ?, 'belum terbaca', NOW())";
        $stmt_notifikasi = mysqli_prepare($conn, $sql_notifikasi);
        mysqli_stmt_bind_param($stmt_notifikasi, "is", $customer_id, $notifikasi);
        mysqli_stmt_execute($stmt_notifikasi);

        echo "<script>alert('Status pesanan berhasil diperbarui.'); window.location.href='daftar_pesanan_kos.php';</script>";
        exit();
    } else {
        echo "<script>alert('Gagal memperbarui status pesanan.'); window.location.href='daftar_pesanan_kos.php';</script>";
        exit();
    }
} else {
    echo "<script>alert('Parameter tidak valid.'); window.location.href='daftar_pesanan_kos.php';</script>";
    exit();
}
?>
