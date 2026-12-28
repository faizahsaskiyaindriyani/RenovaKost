<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'customer') {
    echo "<script>alert('Akses ditolak.'); window.location.href='../login.php';</script>";
    exit();
}

require '../config/db.php';

$customer_id = $_SESSION['user_id'];

// Query untuk mengambil data pemesanan kos
$sql = "SELECT p.id, p.status_pemesanan, p.status_pembayaran, p.tanggal_pemesanan, p.waktu_habis, 
        p.bukti_pembayaran,
        k.nama_kos AS kos, k.alamat AS alamat, k.foto AS foto, u.phone, u.nomor_rekening
        FROM pemesanan_kos p
        JOIN properti_kos k ON p.kos_id = k.id
        JOIN users u ON k.penyedia_id = u.id
        WHERE p.customer_id = ?
        ORDER BY p.tanggal_pemesanan DESC";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $customer_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// Fetch notifications for dropdown
$notifikasi_sql = "SELECT * FROM notifikasi WHERE user_id = ? AND status = 'belum terbaca' ORDER BY created_at DESC";
$stmt_notifikasi = mysqli_prepare($conn, $notifikasi_sql);
mysqli_stmt_bind_param($stmt_notifikasi, "i", $customer_id);
mysqli_stmt_execute($stmt_notifikasi);
$notifikasi_result = mysqli_stmt_get_result($stmt_notifikasi);
$jumlah_notifikasi = mysqli_num_rows($notifikasi_result);

mysqli_close($conn);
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

<script>
        function startCountdown(expirationTime, elementId) {
            const countdownElement = document.getElementById(elementId);
            const targetTime = new Date(expirationTime).getTime();

            const interval = setInterval(() => {
                const now = new Date().getTime();
                const distance = targetTime - now;

                if (distance <= 0) {
                    clearInterval(interval);
                    countdownElement.innerHTML = "Waktu habis";
                } else {
                    const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                    const seconds = Math.floor((distance % 1000) / 1000);
                    countdownElement.innerHTML = `${hours}j ${minutes}m ${seconds}s`;
                }
            }, 1000);
        }
    </script>
</head>
<body>
        <div class="container mt-4">
        <div class="d-flex align-items-center mb-4">
            <h2 class="mb-0">Status Pemesanan Kost</h2>
        </div>
            <div class="table-responsive">
            <table class="table table-striped table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Gambar Kos</th>
                            <th>Nama Kos</th>
                            <th>Alamat</th>
                            <th>Tanggal Pemesanan</th>
                            <th>Status Pemesanan</th>
                            <th>Status Pembayaran</th>
                            <th>Waktu Habis</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($result) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($result)):
                                $status_pemesanan = $row['status_pemesanan']; 
                                $status_pembayaran = $row['status_pembayaran']; 
                                $bukti_pembayaran = $row['bukti_pembayaran'];

                                // Tentukan badge status pesanan
                                $badge_class = 'bg-warning';
                                if ($status_pemesanan === 'Dikonfirmasi') {
                                    $badge_class = 'bg-success';
                                } elseif ($status_pemesanan === 'Gagal') {
                                    $badge_class = 'bg-danger';
                                }

                                // Tentukan tampilan status pembayaran
                                if ($status_pembayaran === 'Lunas') {
                                    $badge_pembayaran = 'bg-success';
                                    $status_bayar_tampil = 'Lunas';
                                } elseif ($status_pembayaran === 'Menunggu Konfirmasi Pembayaran') {
                                    $badge_pembayaran = 'bg-warning';
                                    $status_bayar_tampil = 'Menunggu Konfirmasi Pembayaran';
                                } else {
                                    // Menunggu Pembayaran
                                    $badge_pembayaran = 'bg-warning';
                                    $status_bayar_tampil = 'Menunggu Pembayaran';
                                }

                                // Waktu Habis
                                $waktuHabisDisplay = "<span class='text-muted'>Tidak Berlaku</span>";
                                if (!empty($row['waktu_habis'])) {
                                    $waktu_habis_timestamp = strtotime($row['waktu_habis']);
                                    $current_time = time();
                                    if (($status_pemesanan === 'Menunggu Konfirmasi' || $status_pemesanan === 'Dikonfirmasi')
                                        && $status_pembayaran !== 'Lunas'
                                        && $waktu_habis_timestamp > $current_time) {
                                        $waktuHabisDisplay = "<span id='countdown-{$row['id']}' class='countdown'></span>";
                                        echo "<script>startCountdown('{$row['waktu_habis']}', 'countdown-{$row['id']}');</script>";
                                    } elseif ($waktu_habis_timestamp <= $current_time && $status_pembayaran !== 'Lunas') {
                                        $waktuHabisDisplay = "<span class='text-danger'>Waktu Habis</span>";
                                    }
                                }
                            ?>
                                <tr>
                                    <td>
                                        <?php if (!empty($row['foto'])): ?>
                                            <img src="../uploads/<?php echo htmlspecialchars($row['foto']); ?>" class="kos-image img-thumbnail" alt="Gambar Kos">
                                        <?php else: ?>
                                            <img src="../uploads/no_image.png" class="kos-image img-thumbnail" alt="No Image">
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($row['kos']); ?></td>
                                    <td><?php echo htmlspecialchars($row['alamat']); ?></td>
                                    <td><?php echo date('d-m-Y H:i', strtotime($row['tanggal_pemesanan'])); ?></td>
                                    <td><span class="badge <?php echo $badge_class; ?>"><?php echo htmlspecialchars($status_pemesanan); ?></span></td>
                                    <td><span class="badge <?php echo $badge_pembayaran; ?>"><?php echo htmlspecialchars($status_bayar_tampil); ?></span></td>
                                    <td><?php echo $waktuHabisDisplay; ?></td>
                                    <td class="action-buttons">
                                        <?php if ($status_pemesanan === 'Menunggu Konfirmasi'): ?>
                                            <!-- Pesanan belum dikonfirmasi oleh penyedia, customer bisa membatalkan -->
                                            <a href="batal_pemesanan.php?pemesanan_id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm"
                                               onclick="return confirm('Yakin membatalkan pesanan ini?');">Batal</a>
                                        <?php elseif ($status_pemesanan === 'Dikonfirmasi'): ?>
                                            <?php if ($status_pembayaran === 'Menunggu Pembayaran'): ?>
                                                <?php if (empty($bukti_pembayaran)): ?>
                                                    <!-- Pesanan sudah dikonfirmasi penyedia (tahap pertama), tampilkan nomor rekening agar customer tahu ke mana harus transfer -->
                                                    <p class="mt-2"><strong>Nomor Rekening Penyedia:</strong> <?php echo htmlspecialchars($row['nomor_rekening']); ?></p>
                                                    <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#uploadModal-<?php echo $row['id']; ?>">
                                                        Upload Bukti
                                                    </button>
                                                <?php else: ?>
                                                    <!-- Customer sudah upload bukti, status di upload_bukti.php harus diubah ke Menunggu Konfirmasi Pembayaran -->
                                                    <p class="mt-2"><strong>Nomor Rekening Penyedia:</strong> <?php echo htmlspecialchars($row['nomor_rekening']); ?></p>
                                                    <span class="text-muted">Menunggu Verifikasi Pembayaran</span>
                                                <?php endif; ?>
                                            <?php elseif ($status_pembayaran === 'Menunggu Konfirmasi Pembayaran'): ?>
                                                <!-- Sudah upload bukti dan menunggu konfirmasi penyedia -->
                                                <p class="mt-2"><strong>Nomor Rekening Penyedia:</strong> <?php echo htmlspecialchars($row['nomor_rekening']); ?></p>
                                                <span class="text-muted">Menunggu Verifikasi Pembayaran</span>
                                            <?php else: ?>
                                                <!-- Tidak ada aksi -->
                                                <span class="text-muted">Tidak ada aksi</span>
                                            <?php endif; ?>
                                        <?php elseif ($status_pemesanan === 'Lunas' && $status_pembayaran === 'Lunas'): ?>
                                            <!-- Pesanan sudah Lunas, tampilkan tombol hubungi penyedia -->
                                            <?php if (!empty($row['phone'])): ?>
                                                <a href="https://wa.me/<?php echo htmlspecialchars($row['phone']); ?>" class="btn btn-primary btn-sm" target="_blank">Hubungi Penyedia</a>
                                            <?php else: ?>
                                                <span class="text-muted">No Telp tidak tersedia</span>
                                            <?php endif; ?>
                                        <?php elseif ($status_pemesanan === 'Gagal'): ?>
                                            <!-- Pesanan Gagal -->
                                            <span class="text-muted">Pesanan Gagal</span>
                                        <?php else: ?>
                                            <span class="text-muted">Tidak ada aksi</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>

                                <!-- Modal Upload Bukti Pembayaran -->
                                <?php if ($status_pemesanan === 'Dikonfirmasi' && $status_pembayaran === 'Menunggu Pembayaran' && empty($bukti_pembayaran)): ?>
                                <div class="modal fade" id="uploadModal-<?php echo $row['id']; ?>" tabindex="-1" aria-labelledby="uploadModalLabel-<?php echo $row['id']; ?>" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <form action="upload_bukti.php" method="POST" enctype="multipart/form-data">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="uploadModalLabel-<?php echo $row['id']; ?>">Upload Bukti Pembayaran</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <input type="hidden" name="pemesanan_id" value="<?php echo $row['id']; ?>">
                                                    <div class="mb-3">
                                                        <label for="bukti-<?php echo $row['id']; ?>" class="form-label">Pilih File Bukti (jpg, jpeg, png, pdf)</label>
                                                        <input type="file" name="bukti" id="bukti-<?php echo $row['id']; ?>" class="form-control" accept=".jpg,.jpeg,.png,.pdf" required>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-primary">Upload</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <?php endif; ?>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="8" class="text-center">Tidak ada pemesanan ditemukan.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS (Bundle includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script>
        // Tidak ada dark mode toggle, jadi tidak ada kode terkait

        // Countdown Timer Function
        function startCountdown(expirationTime, elementId) {
            const countdownElement = document.getElementById(elementId);
            const targetTime = new Date(expirationTime).getTime();

            const interval = setInterval(() => {
                const now = new Date().getTime();
                const distance = targetTime - now;

                if (distance <= 0) {
                    clearInterval(interval);
                    countdownElement.innerHTML = "Waktu habis";
                } else {
                    const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                    const seconds = Math.floor((distance % 1000) / 1000);
                    countdownElement.innerHTML = `${hours}j ${minutes}m ${seconds}s`;
                }
            }, 1000);
        }
    </script>
</body>
</html>
