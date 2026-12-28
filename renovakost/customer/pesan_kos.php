<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'customer') {
    echo "<script>alert('Akses ditolak.'); window.location.href='login.php';</script>";
    exit();
}

require '../config/db.php';

if (isset($_GET['kos_id'])) {
    $kos_id = intval($_GET['kos_id']);
    $customer_id = $_SESSION['user_id'];

    // Ambil detail kos menggunakan prepared statements
    $kos_sql = "SELECT * FROM properti_kos WHERE id = ?";
    $stmt_kos = mysqli_prepare($conn, $kos_sql);
    mysqli_stmt_bind_param($stmt_kos, "i", $kos_id);
    mysqli_stmt_execute($stmt_kos);
    $kos_result = mysqli_stmt_get_result($stmt_kos);
    $kos = mysqli_fetch_assoc($kos_result);

    if (!$kos) {
        echo "<script>alert('Kos tidak ditemukan.'); window.location.href='dashboard_customer.php';</script>";
        exit();
    }

    if ($kos['jumlah_kamar'] <= 0) {
        echo "<script>alert('Kos sudah penuh.'); window.location.href='dashboard_customer.php';</script>";
        exit();
    }

    $penyedia_id = $kos['penyedia_id'];
} else {
    echo "<script>alert('ID Kos tidak ditemukan di URL.'); window.location.href='dashboard_customer.php';</script>";
    exit();
}

$alert = '';
$alert_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['tanggal_pemesanan'])) {
        $tanggal_pemesanan = $_POST['tanggal_pemesanan'];
        $tanggal_format = DateTime::createFromFormat('Y-m-d', $tanggal_pemesanan);
        if (!$tanggal_format || $tanggal_format->format('Y-m-d') !== $tanggal_pemesanan) {
            $alert = 'Tanggal pemesanan tidak valid.';
            $alert_type = 'danger';
        } else {
            // Hitung waktu_habis 2 jam dari sekarang
            $waktu_habis = date('Y-m-d H:i:s', strtotime('+2 hours'));

            // Mulai transaksi
            mysqli_begin_transaction($conn);

            try {
                // Insert pesanan dengan status_pemesanan = Menunggu Konfirmasi, status_pembayaran = Menunggu Pembayaran
                $sql = "INSERT INTO pemesanan_kos (kos_id, customer_id, status_pemesanan, status_pembayaran, waktu_habis, tanggal_pemesanan)
                        VALUES (?, ?, 'Menunggu Konfirmasi', 'Menunggu Pembayaran', ?, ?)";
                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, "iiss", $kos_id, $customer_id, $waktu_habis, $tanggal_pemesanan);
                if (!mysqli_stmt_execute($stmt)) {
                    throw new Exception('Gagal mengirim pesanan.');
                }

                // Kurangi jumlah kamar
                $update_kamar_sql = "UPDATE properti_kos SET jumlah_kamar = jumlah_kamar - 1 WHERE id = ? AND jumlah_kamar > 0";
                $stmt_update = mysqli_prepare($conn, $update_kamar_sql);
                mysqli_stmt_bind_param($stmt_update, "i", $kos_id);
                if (!mysqli_stmt_execute($stmt_update)) {
                    throw new Exception('Gagal memperbarui jumlah kamar.');
                }

                // Tambahkan notifikasi untuk penyedia kos
                $pesan_notifikasi = "Anda memiliki pengajuan pemesanan baru dari customer.";
                $notifikasi_sql = "INSERT INTO notifikasi (user_id, pesan, status, created_at) VALUES (?, ?, 'belum terbaca', NOW())";
                $stmt_notifikasi = mysqli_prepare($conn, $notifikasi_sql);
                mysqli_stmt_bind_param($stmt_notifikasi, "is", $penyedia_id, $pesan_notifikasi);
                if (!mysqli_stmt_execute($stmt_notifikasi)) {
                    throw new Exception('Gagal mengirim notifikasi.');
                }

                // Commit transaksi
                mysqli_commit($conn);

                // Redirect dengan pesan sukses
                echo "<script>
                        alert('Pesanan berhasil dikirim!');
                        window.location.href='status_pemesanan.php';
                      </script>";
                exit();
            } catch (Exception $e) {
                mysqli_rollback($conn);
                $alert = $e->getMessage();
                $alert_type = 'danger';
            }
        }
    } else {
        $alert = 'Harap pilih tanggal pemesanan.';
        $alert_type = 'danger';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pesan Kos</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome (optional) -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts (optional) -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background: linear-gradient(135deg, #f0f8ff, #e6e6fa);
            min-height: 100vh;
            padding-top: 50px;
            padding-bottom: 50px;
        }
        .card {
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            border: none;
            border-radius: 15px;
            background-color: rgba(255, 255, 255, 0.9);
        }
        .card-img-top {
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
            height: 300px;
            object-fit: cover;
        }
        .form-container {
            padding: 20px;
        }
        .alert {
            border-radius: 10px;
        }
        @media (max-width: 768px) {
            .card-img-top {
                height: 200px;
            }
        }
        @media (max-width: 576px) {
            .card-img-top {
                height: 150px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <?php if ($alert): ?>
            <div class="alert alert-<?php echo $alert_type; ?> alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars($alert); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        <div class="card">
            <div class="row g-0">
                <div class="col-md-6">
                    <?php if (!empty($kos['foto']) && file_exists("../uploads/" . $kos['foto'])): ?>
                        <img src="../uploads/<?php echo htmlspecialchars($kos['foto']); ?>" class="img-fluid rounded-start" alt="Foto Kos">
                    <?php else: ?>
                        <img src="https://via.placeholder.com/600x400?text=Foto+Kos+Tidak+Tersedia" class="img-fluid rounded-start" alt="Foto Kos Tidak Tersedia">
                    <?php endif; ?>
                </div>
                <div class="col-md-6">
                    <div class="card-body form-container">
                        <h5 class="card-title mb-3">Pesan Kos "<?php echo htmlspecialchars($kos['nama_kos']); ?>"</h5>
                        <p class="card-text"><strong>Alamat:</strong> <?php echo htmlspecialchars($kos['alamat']); ?></p>
                        <p class="card-text"><strong>Fasilitas:</strong> <?php echo htmlspecialchars($kos['fasilitas']); ?></p>
                        <p class="card-text"><strong>Kategori:</strong> <?php echo htmlspecialchars($kos['kategori']); ?></p>
                        <p class="card-text"><strong>Harga:</strong> Rp <?php echo number_format($kos['harga'], 0, ',', '.'); ?></p>
                        <p class="card-text"><strong>Ketersediaan Kamar:</strong> <?php echo htmlspecialchars($kos['jumlah_kamar']); ?> kamar</p>
                        <hr>
                        <form method="POST">
                            <div class="mb-3">
                                <label for="tanggal_pemesanan" class="form-label"><i class="fa fa-calendar-alt"></i> Tanggal Pemesanan:</label>
                                <input type="date" id="tanggal_pemesanan" name="tanggal_pemesanan" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100"><i class="fa fa-shopping-cart"></i> Pesan Sekarang</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS (Bundle includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Optional JavaScript for additional functionality -->
    <script>
        // Contoh: Validasi tanggal pemesanan minimal hari ini
        document.getElementById('tanggal_pemesanan').min = new Date().toISOString().split("T")[0];
    </script>
</body>
</html>
