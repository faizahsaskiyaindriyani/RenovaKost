<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'penyedia_kos') {
    echo "<script>alert('Akses ditolak.'); window.location.href='../views/login.php';</script>";
    exit();
}

require '../config/db.php';

if (isset($_GET['pesanan_id']) && isset($_GET['action'])) {
    $pesanan_id = intval($_GET['pesanan_id']);
    $action = $_GET['action'];
    $penyedia_id = $_SESSION['user_id'];

    // Validasi aksi yang diizinkan
    if (!in_array($action, ['confirm', 'reject', 'confirm_payment'])) {
        echo "<script>alert('Aksi tidak valid.'); window.location.href='daftar_pesanan_kos.php';</script>";
        exit();
    }

    // Validasi kepemilikan pesanan oleh penyedia kos
    $sql_validasi = "SELECT p.*, k.penyedia_id, k.jumlah_kamar, k.nama_kos, k.id AS kos_id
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

    $pesanan = mysqli_fetch_assoc($result_validasi);

    // Menentukan status berdasarkan aksi
    if ($action == 'confirm') {
        $status_pemesanan = 'Dikonfirmasi';
        $notifikasi = "Pesanan Anda untuk kos '{$pesanan['nama_kos']}' telah dikonfirmasi oleh penyedia.";
        
        // Set batas waktu pembayaran +12 jam
        $current_time = date("Y-m-d H:i:s");
        $deadline_time = date("Y-m-d H:i:s", strtotime($current_time . ' +12 hours'));

        $sql_update = "UPDATE pemesanan_kos 
                       SET status_pemesanan = ?, waktu_habis = ?
                       WHERE id = ?";
        $stmt_update = mysqli_prepare($conn, $sql_update);
        mysqli_stmt_bind_param($stmt_update, "ssi", $status_pemesanan, $deadline_time, $pesanan_id);
        mysqli_stmt_execute($stmt_update);

    } elseif ($action == 'reject') {
        $status_pemesanan = 'Ditolak';
        $notifikasi = "Maaf, pesanan Anda untuk kos '{$pesanan['nama_kos']}' telah ditolak oleh penyedia.";

        // Mengembalikan jumlah kamar jika pesanan ditolak
        $sql_kembalikan_kamar = "UPDATE properti_kos 
                                 SET jumlah_kamar = jumlah_kamar + 1 
                                 WHERE id = ?";
        $stmt_kembalikan = mysqli_prepare($conn, $sql_kembalikan_kamar);
        mysqli_stmt_bind_param($stmt_kembalikan, "i", $pesanan['kos_id']);
        mysqli_stmt_execute($stmt_kembalikan);

        // Update status pemesanan
        $sql_update = "UPDATE pemesanan_kos 
                       SET status_pemesanan = ? 
                       WHERE id = ?";
        $stmt_update = mysqli_prepare($conn, $sql_update);
        mysqli_stmt_bind_param($stmt_update, "si", $status_pemesanan, $pesanan_id);
        mysqli_stmt_execute($stmt_update);
    } elseif ($action == 'confirm_payment') {
        // Konfirmasi pembayaran (tahap kedua)
        // Syarat: status_pemesanan='Dikonfirmasi', status_pembayaran='Menunggu Konfirmasi Pembayaran', bukti_pembayaran tidak null
        if ($pesanan['status_pemesanan'] === 'Dikonfirmasi' 
            && $pesanan['status_pembayaran'] === 'Menunggu Konfirmasi Pembayaran'
            && !empty($pesanan['bukti_pembayaran'])) {
            
            $status_pemesanan = 'Lunas';
            $status_pembayaran = 'Lunas';
            $notifikasi = "Pembayaran pesanan Anda untuk kos '{$pesanan['nama_kos']}' telah dikonfirmasi oleh penyedia.";

            $sql_update = "UPDATE pemesanan_kos 
                           SET status_pemesanan = ?, status_pembayaran = ?
                           WHERE id = ?";
            $stmt_update = mysqli_prepare($conn, $sql_update);
            mysqli_stmt_bind_param($stmt_update, "ssi", $status_pemesanan, $status_pembayaran, $pesanan_id);
            mysqli_stmt_execute($stmt_update);
        } else {
            echo "<script>alert('Tidak dapat mengonfirmasi pembayaran. Pastikan customer sudah upload bukti dan status pembayaran Menunggu Konfirmasi Pembayaran.'); window.location.href='daftar_pesanan_kos.php';</script>";
            exit();
        }
    }

    // Kirim notifikasi ke customer
    $sql_notifikasi = "INSERT INTO notifikasi (user_id, pesan, status, created_at) 
                       VALUES (?, ?, 'belum terbaca', NOW())";
    $stmt_notifikasi = mysqli_prepare($conn, $sql_notifikasi);
    mysqli_stmt_bind_param($stmt_notifikasi, "is", $pesanan['customer_id'], $notifikasi);
    mysqli_stmt_execute($stmt_notifikasi);

    // Redirect ke halaman daftar pesanan
    echo "<script>alert('Status pesanan berhasil diperbarui.'); window.location.href='daftar_pesanan_kos.php';</script>";
    exit();
} else {
    echo "<script>alert('Parameter tidak valid.'); window.location.href='daftar_pesanan_kos.php';</script>";
    exit();
}
?>
