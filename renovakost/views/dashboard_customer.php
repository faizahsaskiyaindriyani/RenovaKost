<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'customer') {
    echo "<script>alert('Akses ditolak.'); window.location.href='../login.php';</script>";
    exit();
}

require '../config/db.php';

// Mengambil ID customer dari sesi
$customer_id = $_SESSION['user_id'];

// Mengambil notifikasi yang belum terbaca
$notifikasi_sql = "SELECT * FROM notifikasi WHERE user_id = ? AND status = 'belum terbaca' ORDER BY created_at DESC";
$stmt_notifikasi = mysqli_prepare($conn, $notifikasi_sql);
mysqli_stmt_bind_param($stmt_notifikasi, "i", $customer_id);
mysqli_stmt_execute($stmt_notifikasi);
$notifikasi_result = mysqli_stmt_get_result($stmt_notifikasi);
$jumlah_notifikasi = mysqli_num_rows($notifikasi_result);

// Mengambil parameter pencarian dan penyaringan
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$category = isset($_GET['category']) ? trim($_GET['category']) : '';
$price_min = isset($_GET['price_min']) ? intval($_GET['price_min']) : '';
$price_max = isset($_GET['price_max']) ? intval($_GET['price_max']) : '';
$location = isset($_GET['location']) ? trim($_GET['location']) : '';
$sort = isset($_GET['sort']) ? trim($_GET['sort']) : '';

// Membangun query dasar
$sql = "SELECT pk.*, u.fullname AS penyedia_nama 
        FROM properti_kos pk
        JOIN users u ON pk.penyedia_id = u.id
        WHERE pk.jumlah_kamar > 0 AND pk.status = 'Tersedia'";

// Menambahkan kondisi pencarian
$params = [];
$types = "";

if (!empty($search)) {
    $sql .= " AND pk.nama_kos LIKE ?";
    $params[] = "%" . $search . "%";
    $types .= "s";
}

if (!empty($category)) {
    $sql .= " AND pk.kategori = ?";
    $params[] = $category;
    $types .= "s";
}

if (!empty($price_min) && !empty($price_max)) {
    $sql .= " AND pk.harga BETWEEN ? AND ?";
    $params[] = $price_min;
    $params[] = $price_max;
    $types .= "ii";
}

if (!empty($location)) {
    $sql .= " AND pk.alamat LIKE ?";
    $params[] = "%" . $location . "%";
    $types .= "s";
}

// Menambahkan sorting
switch ($sort) {
    case 'harga_terendah':
        $sql .= " ORDER BY pk.harga ASC";
        break;
    case 'harga_tertinggi':
        $sql .= " ORDER BY pk.harga DESC";
        break;
    default:
        $sql .= " ORDER BY pk.nama_kos ASC";
        break;
}

// Menyiapkan statement
$stmt = mysqli_prepare($conn, $sql);

// Mengikat parameter jika ada
if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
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
                <a href="#" class="me-3">Tentang Kami</a>
                <a href="../customer/status_pemesanan.php" class="me-3">Status pesanan</a>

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
                    <a href="../customer/profile.php">Profil Saya</a>
                    <a href="../actions/logout.php">Logout</a>
                </div>
            </div>
            </nav>
        </div>

        <div class="containsection">
        <div class="search-section">
          <h1>Temukan Kost Impian Anda</h1>
          <p>
            Dapatkan infonya dan langsung sewa di RenovaKost. Mudah, Cepat, dan
            Aman!
          </p>
        <!-- Pencarian dan Penyaringan -->
        <div class="mb-4">
            <form method="GET" class="row g-3 search-filter">    
            <div class="col-md-3">
                    <input type="text" name="search" class="form-control" placeholder="Cari nama kos..." value="<?php echo htmlspecialchars($search); ?>">
                </div>
                <div class="col-md-2">
                    <select name="category" class="form-select">
                        <option value="">Semua Kategori</option>
                        <option value="Campur" <?php if ($category == 'Campur') echo 'selected'; ?>>Campur</option>
                        <option value="Laki-laki" <?php if ($category == 'Laki-laki') echo 'selected'; ?>>Laki-laki</option>
                        <option value="Perempuan" <?php if ($category == 'Perempuan') echo 'selected'; ?>>Perempuan</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="number" name="price_min" class="form-control" placeholder="Harga Min" value="<?php echo htmlspecialchars($price_min); ?>">
                </div>
                <div class="col-md-2">
                    <input type="number" name="price_max" class="form-control" placeholder="Harga Max" value="<?php echo htmlspecialchars($price_max); ?>">
                </div>
                <div class="col-md-3">
                    <input type="text" name="location" class="form-control" placeholder="Lokasi" value="<?php echo htmlspecialchars($location); ?>">
                </div>
                <div class="col-md-2">
                    <select name="sort" class="form-select">
                        <option value="">Urutkan</option>
                        <option value="harga_terendah" <?php if ($sort == 'harga_terendah') echo 'selected'; ?>>Harga Terendah</option>
                        <option value="harga_tertinggi" <?php if ($sort == 'harga_tertinggi') echo 'selected'; ?>>Harga Tertinggi</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100"><i class="fas fa-search"></i> Cari</button>
                </div>
                <div class="col-md-2">
                    <a href="dashboard_customer.php" class="btn btn-danger w-100"><i class="fas fa-sync-alt"></i> Reset</a>
                </div>
            </form>
        </div>

        <!-- Daftar Kos -->
        <div class="row">
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($kos = mysqli_fetch_assoc($result)): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            <?php if (!empty($kos['foto']) && file_exists("../uploads/" . $kos['foto'])): ?>
                                <img src="../uploads/<?php echo htmlspecialchars($kos['foto']); ?>" class="card-img-top" alt="Foto Kos">
                            <?php else: ?>
                                <img src="https://via.placeholder.com/400x200?text=Foto+Kos+Tidak+Tersedia" class="card-img-top" alt="Foto Kos Tidak Tersedia">
                            <?php endif; ?>
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title"><?php echo htmlspecialchars($kos['nama_kos']); ?></h5>
                                <p class="card-text">
                                    <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($kos['alamat']); ?><br>
                                    <i class="fas fa-user"></i> <?php echo htmlspecialchars($kos['kategori']); ?><br>
                                    <strong>Rp <?php echo number_format($kos['harga'], 0, ',', '.'); ?> / bulan</strong><br>
                                    <strong>Kamar Tersedia:</strong> <?php echo htmlspecialchars($kos['jumlah_kamar']); ?>
                                </p>
                                <div class="mt-auto">
                                    <a href="../customer/pesan_kos.php?kos_id=<?php echo $kos['id']; ?>" class="btn btn-primary w-100"><i class="fas fa-shopping-cart"></i> Pesan Sekarang</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-info text-center" role="alert">
                        Tidak ada properti kos yang tersedia saat ini. Silakan cek kembali nanti.
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Promo Banner -->
        <div class="promo-banner">
          <h2>Coba cara baru bayar kos!</h2>
          <p>
            Biar bayar kos lebih gampang dan aman, coba sistem pembayaran khusus
            buat anak kos. Nikmati kemudahan pembayaran dan dapatkan cashback
            hingga 5%!
          </p>
          <a href="#" class="cta-button">Mau coba dong</a>
        </div>

        <!-- Promo Info -->
        <div class="promo-info">
          <div>
            <h2>Kost Yang Dikelola RenovaKost, Terjamin Nyaman!</h2>
            <p>
              Disurvey langsung oleh Tim RenovaKost. Lokasi terverifikasi, dengan bangunan
              kost yang lolos seleksi dengan ketat dan standar kebersihan dan keamanan terjaga.
            </p>
          </div>
          <img
            alt="Singgahsini Apik logo"
            height="40"
            src="image/logo renovakost.png"
            width="100"
          />
        </div>
    </div>

    <!-- Bootstrap JS (Bundle includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Optional JavaScript for additional functionality -->
    <script>
        // Script untuk menandai notifikasi sebagai terbaca saat diklik
        document.addEventListener('DOMContentLoaded', function() {
            const notifLinks = document.querySelectorAll('.dropdown-item');
            notifLinks.forEach(function(link) {
                link.addEventListener('click', function() {
                    // Tombol akan mengarahkan ke halaman mark_as_read.php dengan parameter ID notifikasi
                    // Anda bisa menambahkan AJAX untuk menandai notifikasi sebagai terbaca tanpa reload halaman
                });
            });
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
