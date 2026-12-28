<?php
session_start();
if (!isset($_SESSION['role']) || ($_SESSION['role'] != 'agen_renovasi' && $_SESSION['role'] != 'penyedia_kos')) {
    echo "Akses ditolak.";
    exit();
}

require '../config/db.php';

// Tentukan role pengguna untuk redirect setelah mark as read
$role = $_SESSION['role'];
$redirect_page = ($role == 'agen_renovasi') ? '../views/dashboard_agen.php' : 'dashboard_penyedia.php';

if (isset($_GET['id'])) {
    $notifikasi_id = intval($_GET['id']);
    $user_id = $_SESSION['user_id'];

    // Query untuk memastikan bahwa notifikasi ini milik pengguna yang sedang login
    $stmt_cek = $conn->prepare("SELECT * FROM notifikasi WHERE id = ? AND user_id = ?");
    $stmt_cek->bind_param("ii", $notifikasi_id, $user_id);
    $stmt_cek->execute();
    $result_cek = $stmt_cek->get_result();

    if ($result_cek->num_rows > 0) {
        // Update status notifikasi menjadi 'terbaca'
        $stmt_update = $conn->prepare("UPDATE notifikasi SET status = 'terbaca' WHERE id = ?");
        $stmt_update->bind_param("i", $notifikasi_id);
        if ($stmt_update->execute()) {
            header("Location: $redirect_page");
            exit();
        } else {
            echo "Gagal menandai notifikasi sebagai terbaca: " . $stmt_update->error;
        }
    } else {
        echo "Notifikasi tidak ditemukan atau tidak milik Anda.";
    }
} else {
    echo "ID notifikasi tidak ditemukan.";
}
?>
