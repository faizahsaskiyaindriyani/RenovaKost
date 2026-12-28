<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'penyedia_kos') {
    echo "Akses ditolak.";
    exit();
}

require '../config/db.php';

// Mendapatkan daftar properti kos yang diposting oleh penyedia yang sedang login menggunakan prepared statements
$penyedia_id = $_SESSION['user_id'];
$sql = "SELECT * FROM properti_kos WHERE penyedia_id = ? ORDER BY tanggal DESC";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $penyedia_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Properti Kos</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <style>
        body {
            font-family: 'Roboto', sans-serif;
        }
        .badge {
            padding: 5px 10px;
            font-size: 14px;
        }
        .table td, .table th {
            vertical-align: middle;
        }
        .kos-image {
            width: 100px;
            height: auto;
            border-radius: 5px;
        }
        /* Mobile adjustments */
        @media (max-width: 576px) {
            .container {
                padding: 0 15px;
            }
            .badge {
                font-size: 12px;
                padding: 3px 7px;
            }
            .kos-image {
                width: 80px;
            }
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        <div class="d-flex align-items-center mb-4">
            <h2 class="mb-0">Daftar Properti Kos</h2>
        </div>
        
        <a href="add_kos.php" class="btn btn-primary mb-4"><i class="fa fa-plus-circle"></i> Tambah Properti</a>
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>Nama Kost</th>
                    <th>Alamat</th>
                    <th>Harga</th>
                    <th>Kategori</th>
                    <th>Fasilitas</th>
                    <th>Jumlah Kamar</th>
                    <th>Status</th>
                    <th>Foto</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['nama_kos']); ?></td>
                        <td><?php echo htmlspecialchars($row['alamat']); ?></td>
                        <td>Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></td>
                        <td><?php echo htmlspecialchars($row['kategori']); ?></td>
                        <td><?php echo htmlspecialchars($row['fasilitas']); ?></td>
                        <td><?php echo htmlspecialchars($row['jumlah_kamar']); ?></td>
                        <td><?php echo htmlspecialchars($row['status']); ?></td>
                        <td>
                            <?php if (!empty($row['foto'])): ?>
                                <img src="../uploads/<?php echo htmlspecialchars($row['foto']); ?>" alt="Foto Kos" class="kos-image">
                            <?php else: ?>
                                <span class="text-muted">Tidak ada foto</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="edit_kos.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm"><i class="fa fa-edit"></i> Edit</a>
                            <a href="delete_kos.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus properti ini?');"><i class="fa fa-trash-alt"></i> Hapus</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                <?php if (mysqli_num_rows($result) == 0): ?>
                    <tr>
                        <td colspan="9" class="text-center">Anda belum menambahkan properti kos.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <!-- Bootstrap JS (Bundle includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
