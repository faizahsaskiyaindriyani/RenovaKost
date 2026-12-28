<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'penyedia_kos') {
    echo "Akses ditolak.";
    exit();
}

require '../config/db.php';

$penyedia_id = $_SESSION['user_id']; // Dapatkan ID user yang login

// Ambil keluhan yang ditambahkan oleh user yang login
$stmt_keluhan = $conn->prepare("SELECT * FROM keluhan_renovasi WHERE penyedia_id = ?");
$stmt_keluhan->bind_param("i", $penyedia_id);
$stmt_keluhan->execute();
$result_keluhan = $stmt_keluhan->get_result();

// Cek pesan sukses dari operasi sebelumnya
$add_success = isset($_GET['add']) && $_GET['add'] == 'success';
$edit_success = isset($_GET['edit']) && $_GET['edit'] == 'success';
$delete_success = isset($_GET['delete']) && $_GET['delete'] == 'success';
$konfirmasi_success = isset($_GET['konfirmasi']) && $_GET['konfirmasi'] == 'berhasil';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Keluhan Renovasi</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
        <div class="container mt-4">
        <div class="d-flex align-items-center mb-4">
            <h2 class="mb-0">Daftar Properti Kos</h2>
        </div>
        
        <!-- Tampilkan pesan sukses jika ada -->
        <?php if ($add_success): ?>
            <div class="alert alert-success">Keluhan berhasil ditambahkan.</div>
        <?php endif; ?>
        <?php if ($edit_success): ?>
            <div class="alert alert-success">Keluhan berhasil diubah.</div>
        <?php endif; ?>
        <?php if ($delete_success): ?>
            <div class="alert alert-success">Keluhan berhasil dihapus.</div>
        <?php endif; ?>
        <?php if ($konfirmasi_success): ?>
            <div class="alert alert-success">Konfirmasi berhasil dilakukan!</div>
        <?php endif; ?>


        
        <a href="add_keluhan.php" class="btn btn-primary mb-4"><i class="fa fa-plus"></i> Tambah Keluhan</a>
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>Judul Keluhan</th>
                    <th>Detail</th>
                    <th>Foto</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result_keluhan->num_rows > 0): ?>
                    <?php while ($row = $result_keluhan->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['keluhan']); ?></td>
                            <td><?php echo htmlspecialchars($row['detail']); ?></td>
                            <td>
                                <?php if (!empty($row['foto'])): ?>
                                    <img src="../uploads/<?php echo htmlspecialchars($row['foto']); ?>" width="100" alt="Foto Keluhan">
                                <?php else: ?>
                                    Tidak ada foto
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php 
                                    echo htmlspecialchars($row['status']);
                                    if ($row['status'] == 'Pending' && $row['konfirmasi_penyedia'] == 'Belum') {
                                        echo " (Menunggu Konfirmasi)";
                                    } elseif ($row['konfirmasi_penyedia'] == 'Diterima') {
                                        echo " (Diterima)";
                                    }
                                ?>
                            </td>
                            <td>
                                <?php if ($row['status'] == 'Selesai' && $row['konfirmasi_penyedia'] == 'Belum'): ?>
                                    <a href="konfirmasi_keluhan.php?id=<?php echo $row['id']; ?>" class="btn btn-success btn-sm">Konfirmasi</a>
                                <?php endif; ?>

                                <?php if ($row['konfirmasi_penyedia'] == 'Diterima'): ?>
                                    <a href="https://wa.me/<?php echo $row['agen_id']; ?>" class="btn btn-info btn-sm" target="_blank">Hubungi Agen</a>
                                <?php endif; ?>

                                <a href="edit_keluhan.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a href="delete_keluhan.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Anda yakin ingin menghapus keluhan ini?')">Hapus</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center">Tidak ada keluhan yang ditemukan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
