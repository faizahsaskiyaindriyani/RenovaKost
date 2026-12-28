<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'penyedia_kos') {
    echo "<script>alert('Akses ditolak.'); window.location.href='../views/login.php';</script>";
    exit();
}

require '../config/db.php';

$penyedia_id = $_SESSION['user_id'];

// Query untuk mengambil semua jasa renovasi dari agen
$sql_jasa = "SELECT j.id, j.nama_jasa, j.deskripsi, j.harga, j.foto, j.status, u.fullname AS agen_name, u.phone AS agen_phone 
            FROM jasa_renovasi j
            JOIN users u ON j.agen_id = u.id
            WHERE j.status IN ('Pending', 'Diproses', 'Selesai')
            ORDER BY j.created_at DESC";
$stmt_jasa = mysqli_prepare($conn, $sql_jasa);
mysqli_stmt_execute($stmt_jasa);
$result_jasa = mysqli_stmt_get_result($stmt_jasa);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Jasa Renovasi Agen</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background: linear-gradient(135deg, #f5f7fa, #c3cfe2);
            min-height: 100vh;
        }
        .content {
            padding: 20px;
        }
        .jasa-card {
            transition: transform 0.3s, box-shadow 0.3s;
            height: 100%;
        }
        .jasa-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0,0,0,0.2);
        }
        .card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container-fluid">
            <a class="navbar-brand" href="dashboard_penyedia.php">Dashboard Penyedia Kos</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarJasa" aria-controls="navbarJasa" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarJasa">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <!-- Dropdown Profil -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="profilDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa fa-user-circle fa-lg"></i> Profil Saya
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profilDropdown">
                            <li><a class="dropdown-item" href="../penyedia_kos/profile_penyedia.php">Profil Saya</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="../actions/logout.php">Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Konten Utama -->
    <div class="container content">
        <h2 class="mb-4"><i class="fa fa-tools me-2"></i> Daftar Jasa Renovasi Agen</h2>
        <div class="row">
            <?php if (mysqli_num_rows($result_jasa) > 0): ?>
                <?php while ($jasa = mysqli_fetch_assoc($result_jasa)): ?>
                    <?php
                        // Badge Status Jasa Renovasi
                        $badge_jasa = 'secondary';
                        if ($jasa['status'] === 'Pending') {
                            $badge_jasa = 'warning';
                        } elseif ($jasa['status'] === 'Diproses') {
                            $badge_jasa = 'info';
                        } elseif ($jasa['status'] === 'Selesai') {
                            $badge_jasa = 'success';
                        }
                    ?>
                    <div class="col-md-4 mb-4">
                        <div class="card jasa-card h-100">
                            <?php if (!empty($jasa['foto'])): ?>
                                <img src="../uploads/<?php echo htmlspecialchars($jasa['foto']); ?>" class="card-img-top" alt="Foto Jasa" style="height: 150px; object-fit: cover;">
                            <?php else: ?>
                                <img src="https://via.placeholder.com/350x150.png?text=No+Image" class="card-img-top" alt="No Image">
                            <?php endif; ?>
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title"><?php echo htmlspecialchars($jasa['nama_jasa']); ?></h5>
                                <p class="card-text"><?php echo htmlspecialchars(substr($jasa['deskripsi'], 0, 80)) . '...'; ?></p>
                                <p><strong>Harga:</strong> Rp <?php echo number_format($jasa['harga'], 0, ',', '.'); ?></p>
                                <p><strong>Agen:</strong> <?php echo htmlspecialchars($jasa['agen_name']); ?></p>
                            </div>
                            <div class="card-footer">
                                <span class="badge bg-<?php echo $badge_jasa; ?>"><?php echo htmlspecialchars($jasa['status']); ?></span>
                                <a href="https://wa.me/<?php echo $jasa['agen_phone']; ?>?text=Halo%20saya%20tertarik%20dengan%20jasa%20Anda:%20<?php echo urlencode($jasa['nama_jasa']); ?>" 
                                   class="btn btn-primary btn-sm"><i class="fa fa-whatsapp me-1"></i> Hubungi</a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>Tidak ada jasa renovasi dari agen.</p>
            <?php endif; ?>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
