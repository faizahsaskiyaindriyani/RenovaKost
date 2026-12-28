<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'customer') {
    echo "Akses ditolak.";
    exit();
}

require '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['pemesanan_id'])) {
    $pemesanan_id = intval($_POST['pemesanan_id']);
    $customer_id = $_SESSION['user_id'];

    // Validasi pemesanan milik customer
    $sql_validate = "SELECT * FROM pemesanan_kos WHERE id = ? AND customer_id = ?";
    $stmt_validate = mysqli_prepare($conn, $sql_validate);
    mysqli_stmt_bind_param($stmt_validate, "ii", $pemesanan_id, $customer_id);
    mysqli_stmt_execute($stmt_validate);
    $result_validate = mysqli_stmt_get_result($stmt_validate);

    if (mysqli_num_rows($result_validate) > 0) {
        $pesanan = mysqli_fetch_assoc($result_validate);

        // Upload file
        if (isset($_FILES['bukti']) && $_FILES['bukti']['error'] == 0) {
            $allowed = ['jpg','jpeg','png','pdf'];
            $ext = strtolower(pathinfo($_FILES['bukti']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, $allowed)) {
                echo "<script>alert('Format file tidak diizinkan.'); window.location.href='status_pemesanan.php';</script>";
                exit();
            }
            $new_name = uniqid().'.'.$ext;
            $upload_path = '../uploads/'.$new_name;

            if (move_uploaded_file($_FILES['bukti']['tmp_name'], $upload_path)) {
                // Update bukti_pembayaran dan ubah status_pembayaran ke Menunggu Konfirmasi Pembayaran
                $sql_update = "UPDATE pemesanan_kos SET bukti_pembayaran = ?, status_pembayaran = 'Menunggu Konfirmasi Pembayaran' WHERE id = ?";
                $stmt_update = mysqli_prepare($conn, $sql_update);
                mysqli_stmt_bind_param($stmt_update, "si", $new_name, $pemesanan_id);
                mysqli_stmt_execute($stmt_update);

                echo "<script>alert('Bukti pembayaran berhasil diupload. Menunggu verifikasi penyedia.'); window.location.href='status_pemesanan.php';</script>";
                exit();
            } else {
                echo "<script>alert('Gagal mengupload bukti pembayaran.'); window.location.href='status_pemesanan.php';</script>";
            }
        } else {
            echo "<script>alert('Harap pilih file bukti pembayaran.'); window.location.href='status_pemesanan.php';</script>";
        }
    } else {
        echo "<script>alert('Pemesanan tidak valid.'); window.location.href='status_pemesanan.php';</script>";
    }
} else {
    echo "<script>alert('Parameter tidak valid.'); window.location.href='status_pemesanan.php';</script>";
}
?>
