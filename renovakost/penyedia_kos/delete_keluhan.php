<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'penyedia_kos') {
    echo "Akses ditolak.";
    exit();
}

require '../config/db.php';

if (isset($_GET['id'])) {
    $keluhan_id = intval($_GET['id']);
    $penyedia_id = $_SESSION['user_id'];

    // Ambil nama file foto untuk dihapus dari server
    $stmt_foto = $conn->prepare("SELECT foto FROM keluhan_renovasi WHERE id = ? AND penyedia_id = ?");
    $stmt_foto->bind_param("ii", $keluhan_id, $penyedia_id);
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

        // Hapus keluhan dari tabel keluhan_renovasi
        $stmt_delete = $conn->prepare("DELETE FROM keluhan_renovasi WHERE id = ? AND penyedia_id = ?");
        $stmt_delete->bind_param("ii", $keluhan_id, $penyedia_id);
        if ($stmt_delete->execute()) {
            header("Location: list_keluhan.php?delete=success");
            exit();
        } else {
            echo "Error: " . $stmt_delete->error;
        }
        $stmt_delete->close();
    } else {
        echo "Keluhan tidak ditemukan atau tidak milik Anda.";
    }
    $stmt_foto->close();
} else {
    echo "ID tidak ditemukan.";
}
?>
