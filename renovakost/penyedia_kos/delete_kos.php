<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'penyedia_kos') {
    echo "Akses ditolak.";
    exit();
}

require '../config/db.php';

// Validasi ID properti kos
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);
    $penyedia_id = $_SESSION['user_id'];

    // Validasi kepemilikan properti kos
    $sql_validasi = "SELECT foto FROM properti_kos WHERE id = ? AND penyedia_id = ?";
    $stmt_validasi = mysqli_prepare($conn, $sql_validasi);
    mysqli_stmt_bind_param($stmt_validasi, "ii", $id, $penyedia_id);
    mysqli_stmt_execute($stmt_validasi);
    $result_validasi = mysqli_stmt_get_result($stmt_validasi);

    if (mysqli_num_rows($result_validasi) === 1) {
        $row = mysqli_fetch_assoc($result_validasi);

        // Hapus file foto dari server jika ada
        if (!empty($row['foto'])) {
            $foto_path = '../uploads/' . $row['foto'];
            if (file_exists($foto_path)) {
                unlink($foto_path);
            }
        }

        // Hapus data properti kos dari database
        $sql_hapus = "DELETE FROM properti_kos WHERE id = ?";
        $stmt_hapus = mysqli_prepare($conn, $sql_hapus);
        mysqli_stmt_bind_param($stmt_hapus, "i", $id);

        if (mysqli_stmt_execute($stmt_hapus)) {
            echo "<script>alert('Properti kos berhasil dihapus.'); window.location.href='list_kos.php';</script>";
            exit();
        } else {
            echo "<script>alert('Gagal menghapus properti kos.'); window.location.href='list_kos.php';</script>";
            exit();
        }
    } else {
        echo "<script>alert('Properti kos tidak ditemukan atau Anda tidak memiliki akses.'); window.location.href='list_kos.php';</script>";
        exit();
    }
} else {
    echo "<script>alert('Parameter tidak valid.'); window.location.href='list_kos.php';</script>";
    exit();
}
?>
