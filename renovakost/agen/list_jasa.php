<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'agen_renovasi') {
    echo "Akses ditolak.";
    exit();
}

require '../config/db.php';
$agen_id = $_SESSION['user_id'];

// Query untuk mendapatkan jasa renovasi
$stmt_jasa = $conn->prepare("SELECT * FROM jasa_renovasi WHERE agen_id = ?");
$stmt_jasa->bind_param("i", $agen_id);
$stmt_jasa->execute();
$result_jasa = $stmt_jasa->get_result();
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
        <?php if(isset($_GET['add']) && $_GET['add'] == 'success'): ?>
            <div class="alert alert-success">Jasa berhasil ditambahkan.</div>
        <?php endif; ?>
        <?php if(isset($_GET['edit']) && $_GET['edit'] == 'success'): ?>
            <div class="alert alert-success">Jasa berhasil diubah.</div>
        <?php endif; ?>
        <?php if(isset($_GET['delete']) && $_GET['delete'] == 'success'): ?>
            <div class="alert alert-success">Jasa berhasil dihapus.</div>
        <?php endif; ?>

        <div class="d-flex align-items-center mb-4">
            <h2 class="mb-0">Daftar Jasa Properti</h2>
        </div>

        <a href="add_jasa.php" class="btn btn-primary"><i class="fas fa-plus-circle"></i> Tambahkan Jasa Baru</a>
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>Nama Jasa</th>
                    <th>Deskripsi</th>
                    <th>Harga</th>
                    <th>Foto</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if($result_jasa->num_rows > 0): ?>
                    <?php while ($jasa = $result_jasa->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($jasa['nama_jasa']); ?></td>
                            <td><?php echo htmlspecialchars($jasa['deskripsi']); ?></td>
                            <td>Rp <?php echo number_format($jasa['harga'], 0, ',', '.'); ?></td>
                            <td>
                                <?php if (!empty($jasa['foto'])): ?>
                                    <img src="../uploads/<?php echo htmlspecialchars($jasa['foto']); ?>" alt="Foto Jasa" style="max-width: 100px; max-height: 100px;">
                                <?php else: ?>
                                    Tidak ada foto
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($jasa['status']); ?></td>
                            <td>
                                <a href="edit_jasa.php?id=<?php echo $jasa['id']; ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i> Edit</a>
                                <a href="delete_jasa.php?id=<?php echo $jasa['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus jasa ini?')"><i class="fas fa-trash"></i> Hapus</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center">Anda belum memposting jasa renovasi.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
        
        
        
            
            
    </div>
    </div>


    <!-- Bootstrap JS and dependencies -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>