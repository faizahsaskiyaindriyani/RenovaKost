<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'penyedia_kos') {
    echo "<script>alert('Akses ditolak.'); window.location.href='../views/login.php';</script>";
    exit();
}

require '../config/db.php';

$penyedia_id = $_SESSION['user_id'];

// Query untuk mengambil notifikasi yang belum terbaca menggunakan prepared statements
$sql_notifikasi = "SELECT id, pesan, status FROM notifikasi 
                   WHERE user_id = ? AND status = 'belum terbaca'
                   ORDER BY created_at DESC";
$stmt_notifikasi = mysqli_prepare($conn, $sql_notifikasi);
mysqli_stmt_bind_param($stmt_notifikasi, "i", $penyedia_id);
mysqli_stmt_execute($stmt_notifikasi);
$result_notifikasi = mysqli_stmt_get_result($stmt_notifikasi);
$jumlah_notifikasi = mysqli_num_rows($result_notifikasi);

// Query untuk mengambil pesanan customer terkait kos yang dimiliki penyedia (sekilas di dashboard)
$sql_pesanan = "SELECT p.id AS pesanan_id, p.customer_id, p.status_pemesanan, p.status_pembayaran, 
                p.tanggal_pemesanan, u.fullname AS customer_name, k.nama_kos 
                FROM pemesanan_kos p
                JOIN properti_kos k ON p.kos_id = k.id
                JOIN users u ON p.customer_id = u.id
                WHERE k.penyedia_id = ?
                ORDER BY p.tanggal_pemesanan DESC LIMIT 10"; // Batasi misal 10 record terbaru
$stmt_pesanan = mysqli_prepare($conn, $sql_pesanan);
mysqli_stmt_bind_param($stmt_pesanan, "i", $penyedia_id);
mysqli_stmt_execute($stmt_pesanan);
$result_pesanan = mysqli_stmt_get_result($stmt_pesanan);

// Query untuk mengambil postingan jasa renovasi dari agen yang telah dipesan oleh penyedia
$sql_jasa = "SELECT j.id, j.nama_jasa, j.deskripsi, j.harga, j.foto, j.status, j.status_pesanan, u.fullname AS agen_name 
            FROM jasa_renovasi j
            JOIN users u ON j.agen_id = u.id
            WHERE j.status IN ('Pending', 'Diproses', 'Selesai') AND j.penyedia_id = ?
            ORDER BY j.created_at DESC LIMIT 10"; // Pastikan 'created_at' ada atau gunakan kolom lain
$stmt_jasa = mysqli_prepare($conn, $sql_jasa);
mysqli_stmt_bind_param($stmt_jasa, "i", $penyedia_id);
mysqli_stmt_execute($stmt_jasa);
$result_jasa = mysqli_stmt_get_result($stmt_jasa);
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
            <a href="../penyedia_kos/list_kos.php" class="me-3">Kelola Properti</a>
            <a href="../penyedia_kos/list_keluhan.php">Kelola Keluhan</a>
            <a href="../penyedia_kos/daftar_pesanan_kos.php">Pesanan Customer</a>
            <a href="../penyedia_kos/list_jasa_agen.php">Jasa Renovasi Agen</a>
            <div class="dropdown">
                <a href="#" class="dropbtn">Profil Saya</a>
                <div class="dropdown-content">
                    <a href="../penyedia_kos/profile_penyedia.php">Profil Saya</a>
                    <a href="../actions/logout.php">Logout</a>
                </div>
            </div>
        </nav>
    </div>

            <!-- Konten Utama -->
            <div class="container content" data-aos="fade-up">
                <!-- Pesan Sukses -->
                <?php if (isset($_GET['pesan']) && $_GET['pesan'] == 'success'): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        Pemesanan berhasil dilakukan.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <!-- Daftar Pesanan Terbaru -->
                <div class="containsection">
                    <div class="search-section">
                        <h2><i class="fa fa-shopping-cart me-2"></i> Daftar Pesanan Terbaru</h2>
                        
                    
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                    <tr>
                                        <th>Nama Kost</th>
                                        <th>Customer</th>
                                        <th>Status Pemesanan</th>
                                        <th>Status Pembayaran</th>
                                        <th>Tanggal Pemesanan</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (mysqli_num_rows($result_pesanan) > 0): ?>
                                        <?php while ($pesanan = mysqli_fetch_assoc($result_pesanan)): ?>
                                            <?php
                                                // Badge Status Pemesanan
                                                $badge_pemesanan = 'warning';
                                                if ($pesanan['status_pemesanan'] === 'Dikonfirmasi') {
                                                    $badge_pemesanan = 'success';
                                                } elseif (in_array($pesanan['status_pemesanan'], ['Ditolak', 'Gagal', 'Dibatalkan'])) {
                                                    $badge_pemesanan = 'danger';
                                                }

                                                // Badge Status Pembayaran
                                                $badge_pembayaran = 'secondary';
                                                $status_pembayaran_tampil = 'Menunggu Pembayaran';
                                                if ($pesanan['status_pembayaran'] === 'Lunas') {
                                                    $badge_pembayaran = 'success';
                                                    $status_pembayaran_tampil = 'Lunas';
                                                } elseif ($pesanan['status_pembayaran'] === 'Menunggu Konfirmasi Pembayaran') {
                                                    $badge_pembayaran = 'warning';
                                                    $status_pembayaran_tampil = 'Menunggu Konfirmasi Pembayaran';
                                                } elseif (in_array($pesanan['status_pembayaran'], ['Menunggu Pembayaran', 'Belum Lunas'])) {
                                                    $badge_pembayaran = 'warning';
                                                    $status_pembayaran_tampil = $pesanan['status_pembayaran'];
                                                }
                                            ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($pesanan['nama_kos']); ?></td>
                                                <td><?php echo htmlspecialchars($pesanan['customer_name']); ?></td>
                                                <td><span class="badge bg-<?php echo $badge_pemesanan; ?>"><?php echo htmlspecialchars($pesanan['status_pemesanan']); ?></span></td>
                                                <td><span class="badge bg-<?php echo $badge_pembayaran; ?>"><?php echo htmlspecialchars($status_pembayaran_tampil); ?></span></td>
                                                <td><?php echo date('d-m-Y H:i:s', strtotime($pesanan['tanggal_pemesanan'])); ?></td>
                                                <td>
                                                    <?php if ($pesanan['status_pemesanan'] === 'Menunggu Konfirmasi'): ?>
                                                        <a href="../penyedia_kos/konfirmasi_pesanan.php?pesanan_id=<?php echo $pesanan['pesanan_id']; ?>&action=confirm" class="btn btn-success btn-sm"><i class="fa fa-check"></i> Konfirmasi</a>
                                                        <a href="../penyedia_kos/konfirmasi_pesanan.php?pesanan_id=<?php echo $pesanan['pesanan_id']; ?>&action=reject" class="btn btn-danger btn-sm"><i class="fa fa-times"></i> Batalkan</a>
                                                    <?php else: ?>
                                                        <span class="badge bg-secondary">Tidak Ada Aksi</span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="6" class="text-center">Tidak ada pesanan ditemukan.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                                
                        </div>
                        
                        <a href="../penyedia_kos/daftar_pesanan_kos.php" class="btn btn-primary">Lihat Semua Pesanan</a>
                    </div>
                </div>

                <!-- Post Jasa Renovasi dari Agen -->
                <div class="row mb-4">
                    <div class="col-12">
                        <h3 class="mb-3"><i class="fa fa-tools me-2"></i> Post Jasa Renovasi dari Agen</h3>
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

                                        // Badge Status Pemesanan
                                        $badge_pesanan = 'secondary';
                                        if ($jasa['status_pesanan'] === 'Menunggu Konfirmasi') {
                                            $badge_pesanan = 'warning';
                                        } elseif ($jasa['status_pesanan'] === 'Dikonfirmasi') {
                                            $badge_pesanan = 'success';
                                        } elseif ($jasa['status_pesanan'] === 'Ditolak') {
                                            $badge_pesanan = 'danger';
                                        } elseif ($jasa['status_pesanan'] === 'Selesai') {
                                            $badge_pesanan = 'success';
                                        }
                                    ?>
                                    <div class="col-md-4 mb-4" data-aos="zoom-in">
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
                                                <span class="badge bg-<?php echo $badge_pesanan; ?> ms-2"><?php echo htmlspecialchars($jasa['status_pesanan']); ?></span>
                                                <?php if ($jasa['status_pesanan'] != 'Menunggu Konfirmasi' && $jasa['status_pesanan'] != 'Selesai'): ?>
                                                    <a href="../penyedia_kos/pesan_jasa.php?jasa_id=<?php echo $jasa['id']; ?>" class="btn btn-primary btn-sm float-end"><i class="fa fa-shopping-cart me-1"></i> Pesan</a>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <p>Tidak ada jasa renovasi dari agen.</p>
                            <?php endif; ?>
                        </div>
                        <a href="../penyedia_kos/list_jasa_agen.php" class="btn btn-primary">Lihat Semua Jasa Renovasi</a>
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
<!-- Footer -->
<footer class="footer">
        <div class="container text-center">
            <div class="mb-3">
                <a href="#"><i class="fab fa-facebook fa-2x me-3"></i></a>
                <a href="#"><i class="fab fa-twitter fa-2x me-3"></i></a>
                <a href="#"><i class="fab fa-instagram fa-2x me-3"></i></a>
                <a href="#"><i class="fab fa-linkedin fa-2x"></i></a>
            </div>
            <p>&copy; <?php echo date("Y"); ?> RenovaKost. All rights reserved.</p>
            <p>
                <a href="#">Syarat &amp; Ketentuan</a> | 
                <a href="#">Kebijakan Privasi</a>
            </p>
        </div>
    </footer>
