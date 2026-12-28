<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'penyedia_kos') {
    echo "Akses ditolak.";
    exit();
}

require '../config/db.php';

if (isset($_GET['pesanan_id']) && isset($_GET['action'])) {
    $pesanan_id = intval($_GET['pesanan_id']);
    $action = $_GET['action'];

    // Ambil data pesanan
    $stmt = $conn->prepare("SELECT * FROM jasa_renovasi WHERE id = ?");
    $stmt->bind_param("i", $pesanan_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $jasa = $result->fetch_assoc();
        $agen_id = $jasa['agen_id'];
        $penyedia_id = $jasa['penyedia_id'];

        if ($action == 'confirm') {
            $status_pesanan = 'Dikonfirmasi';
            $status_jasa = 'Diproses';
            $pesan = "Pesanan jasa renovasi '{$jasa['nama_jasa']}' telah dikonfirmasi oleh Penyedia Kos.";
        } elseif ($action == 'reject') {
            $status_pesanan = 'Ditolak';
            $status_jasa = 'Pending';
            $pesan = "Pesanan jasa renovasi '{$jasa['nama_jasa']}' telah ditolak oleh Penyedia Kos.";
        } else {
            echo "Aksi tidak valid.";
            exit();
        }

        // Update status pemesanan dan status jasa
        $stmt_update = $conn->prepare("UPDATE jasa_renovasi SET status_pesanan = ?, status = ? WHERE id = ?");
        $stmt_update->bind_param("ssi", $status_pesanan, $status_jasa, $pesanan_id);
        if ($stmt_update->execute()) {
            // Tambahkan notifikasi untuk agen
            $stmt_notif = $conn->prepare("INSERT INTO notifikasi (user_id, pesan, status, created_at) VALUES (?, ?, 'belum terbaca', NOW())");
            $stmt_notif->bind_param("is", $agen_id, $pesan);
            $stmt_notif->execute();

            header("Location: dashboard_penyedia.php?konfirmasi=success");
            exit();
        } else {
            echo "Gagal mengupdate status pemesanan: " . $stmt_update->error;
        }
    } else {
        echo "Pesanan tidak ditemukan.";
    }
} else {
    echo "ID pesanan atau aksi tidak ditemukan.";
}
?>
