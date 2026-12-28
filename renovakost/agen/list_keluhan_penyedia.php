<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'agen_renovasi') {
    echo "<script>alert('Akses ditolak.'); window.location.href='../views/login.php';</script>";
    exit();
}

require '../config/db.php';

$agen_id = $_SESSION['user_id'];

// Query untuk mengambil notifikasi yang belum terbaca
$sql_notifikasi = "SELECT id, pesan, status FROM notifikasi 
                   WHERE user_id = ? AND status = 'belum terbaca'
                   ORDER BY created_at DESC";
$stmt_notifikasi = mysqli_prepare($conn, $sql_notifikasi);
mysqli_stmt_bind_param($stmt_notifikasi, "i", $agen_id);
mysqli_stmt_execute($stmt_notifikasi);
$result_notifikasi = mysqli_stmt_get_result($stmt_notifikasi);
$jumlah_notifikasi = mysqli_num_rows($result_notifikasi);

// Query untuk mengambil keluhan yang statusnya 'Proses'
$sql_keluhan = "SELECT kr.id, kr.keluhan, kr.detail, kr.foto, kr.status, kr.penyedia_id, u.fullname AS penyedia_name, u.email AS penyedia_email
               FROM keluhan_renovasi kr
               JOIN users u ON kr.penyedia_id = u.id
               WHERE kr.status = 'Proses'
               ORDER BY kr.created_at DESC";
$stmt_keluhan = mysqli_prepare($conn, $sql_keluhan);
mysqli_stmt_execute($stmt_keluhan);
$result_keluhan = mysqli_stmt_get_result($stmt_keluhan);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Keluhan Renovasi</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- AOS CSS for Animations -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background: linear-gradient(135deg, #f5f7fa, #c3cfe2);
            min-height: 100vh;
        }
        .sidebar {
            min-height: 100vh;
            background-color: #ffffff;
            box-shadow: 2px 0 5px rgba(0,0,0,0.1);
        }
        .sidebar .nav-link {
            color: #333333;
            font-weight: 500;
        }
        .sidebar .nav-link:hover {
            background-color: #f1f1f1;
            color: #0d6efd;
        }
        .content {
            padding: 20px;
        }
        .notification-badge {
            position: absolute;
            top: 8px;
            right: 10px;
            background: red;
            color: white;
            border-radius: 50%;
            padding: 3px 7px;
            font-size: 12px;
        }
        .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
        }
        .table th, .table td {
            vertical-align: middle;
        }
        /* Mobile adjustments */
        @media (max-width: 768px) {
            .sidebar {
                display: none;
            }
            .navbar-toggler {
                display: block;
            }
        }
        @media (min-width: 769px) {
            .navbar-toggler {
                display: none;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="d-flex">
        <nav class="sidebar col-md-2 d-none d-md-block bg-light sidebar">
            <div class="position-sticky pt-3">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link active" href="#">
                            <i class="fa fa-tachometer-alt me-2"></i>
                            Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../agen/list_jasa.php">
                            <i class="fa fa-tools me-2"></i>
                            Kelola Jasa Renovasi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../agen/list_keluhan.php">
                            <i class="fa fa-exclamation-circle me-2"></i>
                            Kelola Keluhan
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

        <!-- Main Content -->
        <div class="flex-grow-1">
            <!-- Navbar -->
            <nav class="navbar navbar-expand-lg navbar-light bg-light">
                <div class="container-fluid">
                    <button class="btn btn-primary d-md-none me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasSidebar" aria-controls="offcanvasSidebar">
                        <i class="fa fa-bars"></i>
                    </button>
                    <a class="navbar-brand" href="#">Dashboard Agen Renovasi</a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarAgen" aria-controls="navbarAgen" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarAgen">
                        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                            <!-- Notifikasi Dropdown -->
                            <li class="nav-item dropdown me-3">
                                <a class="nav-link position-relative" href="#" id="notifikasiDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fa fa-bell fa-lg"></i>
                                    <?php if ($jumlah_notifikasi > 0): ?>
                                        <span class="notification-badge"><?php echo $jumlah_notifikasi; ?></span>
                                    <?php endif; ?>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="notifikasiDropdown">
                                    <?php if ($jumlah_notifikasi > 0): ?>
                                        <?php while ($notifikasi = mysqli_fetch_assoc($result_notifikasi)): ?>
                                            <li><a class="dropdown-item" href="mark_as_read.php?id=<?php echo $notifikasi['id']; ?>"><?php echo htmlspecialchars($notifikasi['pesan']); ?></a></li>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <li><a class="dropdown-item text-muted" href="#">Tidak ada notifikasi baru</a></li>
                                    <?php endif; ?>
                                </ul>
                            </li>
                            <!-- Dropdown Profil -->
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="profilDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fa fa-user-circle fa-lg"></i> Profil Saya
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profilDropdown">
                                    <li><a class="dropdown-item" href="../agen_renovasi/profile_agen.php">Profil Saya</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item text-danger" href="../actions/logout.php">Logout</a></li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>

            <!-- Offcanvas Sidebar for Mobile -->
            <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasSidebar" aria-labelledby="offcanvasSidebarLabel">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title" id="offcanvasSidebarLabel">Menu</h5>
                    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>
                <div class="offcanvas-body">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link active" href="#">
                                <i class="fa fa-tachometer-alt me-2"></i>
                                Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="list_jasa.php">
                                <i class="fa fa-tools me-2"></i>
                                Kelola Jasa Renovasi
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../agen_renovasi/list_keluhan.php">
                                <i class="fa fa-exclamation-circle me-2"></i>
                                Kelola Keluhan
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Konten Utama -->
            <div class="container content" data-aos="fade-up">
                <!-- Pesan Sukses -->
                <?php if (isset($_GET['apply']) && $_GET['apply'] == 'success'): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        Anda telah berhasil mengaplikasikan diri untuk menangani keluhan ini.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <!-- Daftar Keluhan dari Penyedia Kos -->
                <div class="row mb-4">
                    <div class="col-12">
                        <h3 class="mb-3"><i class="fa fa-exclamation-circle me-2"></i> Daftar Keluhan dari Penyedia Kos</h3>
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Judul Keluhan</th>
                                        <th>Detail</th>
                                        <th>Foto</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (mysqli_num_rows($result_keluhan) > 0): ?>
                                        <?php while ($keluhan = mysqli_fetch_assoc($result_keluhan)): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($keluhan['keluhan']); ?></td>
                                                <td><?php echo htmlspecialchars($keluhan['detail']); ?></td>
                                                <td>
                                                    <?php if (!empty($keluhan['foto'])): ?>
                                                        <img src="../uploads/<?php echo htmlspecialchars($keluhan['foto']); ?>" width="100" alt="Foto Keluhan">
                                                    <?php else: ?>
                                                        Tidak ada foto
                                                    <?php endif; ?>
                                                </td>
                                                <td><?php echo htmlspecialchars($keluhan['status']); ?></td>
                                                <td>
                                                    <?php if ($keluhan['status'] == 'Proses'): ?>
                                                        <a href="../agen_renovasi/apply_keluhan.php?id=<?php echo $keluhan['id']; ?>" class="btn btn-success btn-sm"><i class="fa fa-paper-plane me-1"></i> Apply</a>
                                                    <?php else: ?>
                                                        <span class="badge bg-secondary">Tidak Ada Aksi</span>
                                                    <?php endif; ?>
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
                        <a href="../agen_renovasi/list_keluhan.php" class="btn btn-primary">Lihat Semua Keluhan</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- AOS JS for Animations -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <!-- Bootstrap JS (Bundle includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Initialize AOS -->
    <script>
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });
    </script>
</body>
</html>
