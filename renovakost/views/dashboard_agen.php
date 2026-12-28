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

// Query untuk mengambil semua keluhan yang dapat diaplikasikan oleh agen
$sql_keluhan = "SELECT kr.id, kr.keluhan, kr.detail, kr.foto, kr.status, u.fullname AS penyedia_name, u.phone AS penyedia_phone
               FROM keluhan_renovasi kr
               JOIN users u ON kr.penyedia_id = u.id
               WHERE kr.status IN ('Pending', 'Diterima', 'Diproses')
               ORDER BY kr.created_at DESC";
$stmt_keluhan = mysqli_prepare($conn, $sql_keluhan);
mysqli_stmt_execute($stmt_keluhan);
$result_keluhan = mysqli_stmt_get_result($stmt_keluhan);
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>RenovaKost - Cari Kos</title>

    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC"
      crossorigin="anonymous"
    />

    <link
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"
      rel="stylesheet"
    />
    <link
      href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="style.css" />
  </head>
  <body>
    <div class="container">
      <!-- Header Section -->
      <div class="header">
        <div class="logo">
          <img
            alt="Logo"
            height="50"
            src="image/logo renovakost.png"
            width="50"
          />
          <span>RENOVAKOST</span>
        </div>
        
        <!-- Navbar -->
         <nav class="nav position-relative">
            <a href="../agen/list_jasa.php">Kelola Jasa Renovasi</a>
            
            <!-- Notifikasi Dropdown -->
            <div class="dropdown me-3">
                <button class="btn" type="button" id="dropdownNotifikasi" data-bs-toggle="dropdown" aria-expanded="false">
                    Notifikasi
                    <?php if ($jumlah_notifikasi > 0): ?>
                        <span class="badge bg-danger rounded-pill"><?php echo $jumlah_notifikasi; ?></span>
                        <?php endif; ?>
                </button>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownNotifikasi">
                    <?php if ($jumlah_notifikasi > 0): ?>
                        <?php while ($notifikasi_row = mysqli_fetch_assoc($notifikasi_result)): ?>
                            <li><a class="dropdown-item" href="../customer/mark_as_read.php?id=<?php echo $notifikasi_row['id']; ?>"><?php echo htmlspecialchars($notifikasi_row['pesan']); ?></a></li>
                            <?php endwhile; ?>
                            <?php else: ?>
                                <li><a class="dropdown-item text-muted" href="#">Tidak ada notifikasi baru</a></li>
                                <?php endif; ?>
                </ul>    
            </div>
            <div class="dropdown">
                <a href="#" class="dropbtn">Profil Saya</a>
                <div class="dropdown-content">
                    <a href="../agen/profile.php">Profil Saya</a>
                    <a href="../actions/logout.php">Logout</a>
                </div>
            </div>
        </nav>
    </div>


            <!-- Konten Utama -->
            <div class="container mt-4">
                <h3><i class="fa fa-exclamation-circle me-2"></i> Daftar Keluhan dari Penyedia Kos</h3>
                <div class="table-responsive">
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
                                            <a href="https://wa.me/<?php echo $keluhan['penyedia_phone']; ?>?text=Halo%20saya%20agen%20renovasi,%20saya%20tertarik%20untuk%20membantu%20keluhan%20Anda:%20<?php echo urlencode($keluhan['keluhan']); ?>" 
                                               class="btn btn-success btn-sm"><i class="fa fa-paper-plane me-1"></i> Hubungi</a>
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
            </div>
        </div>

    <!-- Bootstrap JS (Bundle includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>