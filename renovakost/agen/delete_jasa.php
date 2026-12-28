<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'agen_renovasi') {
    echo "Akses ditolak.";
    exit();
}

require '../config/db.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $agen_id = $_SESSION['user_id'];

    // Ambil nama file foto dari database untuk dihapus
    $stmt_foto = $conn->prepare("SELECT foto FROM jasa_renovasi WHERE id = ? AND agen_id = ?");
    $stmt_foto->bind_param("ii", $id, $agen_id);
    $stmt_foto->execute();
    $result_foto = $stmt_foto->get_result();

    if ($result_foto->num_rows > 0) {
        $data_foto = $result_foto->fetch_assoc();
        if (!empty($data_foto['foto'])) {
            $file_path = "../uploads/" . $data_foto['foto'];
            if (file_exists($file_path)) {
                unlink($file_path); // Hapus file foto dari server
            }
        }

        // Hapus jasa dari tabel jasa_renovasi
        $stmt_delete = $conn->prepare("DELETE FROM jasa_renovasi WHERE id = ? AND agen_id = ?");
        $stmt_delete->bind_param("ii", $id, $agen_id);
        if ($stmt_delete->execute()) {
            header("Location: list_jasa.php?delete=success");
            exit();
        } else {
            echo "Error: " . $stmt_delete->error;
        }
    } else {
        echo "Jasa tidak ditemukan atau tidak milik Anda.";
    }
} else {
    echo "ID tidak ditemukan.";
}
?>
