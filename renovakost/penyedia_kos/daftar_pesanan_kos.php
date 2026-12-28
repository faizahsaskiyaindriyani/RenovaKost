<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'penyedia_kos') {
    header('Location: ../views/login.php');
    exit();
}

require '../config/db.php';

$penyedia_id = $_SESSION['user_id'];

// Query untuk mengambil daftar pesanan menggunakan prepared statements
$sql = "SELECT p.id AS pesanan_id, p.status_pemesanan, p.status_pembayaran, p.waktu_habis, 
               p.bukti_pembayaran, p.tanggal_pemesanan, u.fullname AS customer_name, 
               k.nama_kos, k.id AS kos_id
        FROM pemesanan_kos p
        JOIN properti_kos k ON p.kos_id = k.id
        JOIN users u ON p.customer_id = u.id
        WHERE k.penyedia_id = ?
        ORDER BY p.tanggal_pemesanan DESC";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $penyedia_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Pesanan Kos</title>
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
        .countdown {
            font-weight: bold;
            color: #dc3545;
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
                    countdownElement.innerHTML = "Waktu Habis";
                } else {
                    const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                    const seconds = Math.floor((distance % 1000) / 1000);
                    countdownElement.innerHTML = `${hours}j ${minutes}m ${seconds}s`;
                }
            }, 1000);
        }

        function showBuktiModal(pemesananId, fileName) {
            const modal = new bootstrap.Modal(document.getElementById('buktiModal-' + pemesananId));
            const modalBody = document.getElementById('buktiModalBody-' + pemesananId);

            // Cek ekstensi file
            const ext = fileName.split('.').pop().toLowerCase();
            if (['jpg','jpeg','png'].includes(ext)) {
                modalBody.innerHTML = `<img src="../uploads/${fileName}" class="img-fluid" alt="Bukti Pembayaran">`;
            } else if (ext === 'pdf') {
                modalBody.innerHTML = `<embed src="../uploads/${fileName}" type="application/pdf" width="100%" height="500px" />`;
            } else {
                modalBody.innerHTML = `<a href="../uploads/${fileName}" target="_blank">Lihat Bukti</a>`;
            }

            modal.show();
        }
    </script>
</head>
<body>
    <div class="container mt-4">
        <h2 class="mb-4">Daftar Pesanan Kos</h2>
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>Nama Kos</th>
                    <th>Customer</th>
                    <th>Status Pemesanan</th>
                    <th>Status Pembayaran</th>
                    <th>Waktu Habis</th>
                    <th>Tanggal Pemesanan</th>
                    <th>Bukti Pembayaran</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): 
                        $status_pemesanan = $row['status_pemesanan'];
                        $status_pembayaran = $row['status_pembayaran'];
                        $bukti_pembayaran = $row['bukti_pembayaran'];

                        // Badge Status Pemesanan
                        $badge_pemesanan = 'warning';
                        if ($status_pemesanan === 'Dikonfirmasi') {
                            $badge_pemesanan = 'success';
                        } elseif (in_array($status_pemesanan, ['Ditolak', 'Gagal', 'Dibatalkan'])) {
                            $badge_pemesanan = 'danger';
                        }

                        // Badge Status Pembayaran
                        $badge_pembayaran = 'secondary';
                        $status_pembayaran_tampil = 'Menunggu Pembayaran';
                        if ($status_pembayaran === 'Lunas') {
                            $badge_pembayaran = 'success';
                            $status_pembayaran_tampil = 'Lunas';
                        } elseif ($status_pembayaran === 'Menunggu Konfirmasi Pembayaran') {
                            $badge_pembayaran = 'warning';
                            $status_pembayaran_tampil = 'Menunggu Konfirmasi Pembayaran';
                        } elseif (in_array($status_pembayaran, ['Belum Lunas', 'Menunggu Pembayaran'])) {
                            $badge_pembayaran = 'warning';
                            $status_pembayaran_tampil = $status_pembayaran;
                        }

                        // Countdown Waktu Habis
                        $waktuHabisDisplay = "<span class='text-muted'>Tidak Berlaku</span>";
                        if ($status_pemesanan === 'Dikonfirmasi' && $status_pembayaran !== 'Lunas' && !empty($row['waktu_habis'])) {
                            $waktu_habis_timestamp = strtotime($row['waktu_habis']);
                            $current_time = time();
                            if ($waktu_habis_timestamp > $current_time) {
                                $waktuHabisDisplay = "<span id='countdown-{$row['pesanan_id']}' class='countdown'></span>";
                                echo "<script>startCountdown('{$row['waktu_habis']}', 'countdown-{$row['pesanan_id']}');</script>";
                            } elseif ($waktu_habis_timestamp <= $current_time && $status_pembayaran !== 'Lunas') {
                                $waktuHabisDisplay = "<span class='text-danger'>Waktu Habis</span>";
                            }
                        }
                    ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['nama_kos']); ?></td>
                            <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
                            <td><span class="badge bg-<?php echo $badge_pemesanan; ?>"><?php echo htmlspecialchars($status_pemesanan); ?></span></td>
                            <td><span class="badge bg-<?php echo $badge_pembayaran; ?>"><?php echo htmlspecialchars($status_pembayaran_tampil); ?></span></td>
                            <td><?php echo $waktuHabisDisplay; ?></td>
                            <td><?php echo date('d-m-Y H:i:s', strtotime($row['tanggal_pemesanan'])); ?></td>
                            <td>
                                <?php if ($bukti_pembayaran): ?>
                                    <button type="button" class="btn btn-info btn-sm" onclick="showBuktiModal('<?php echo $row['pesanan_id']; ?>', '<?php echo htmlspecialchars($bukti_pembayaran); ?>')">
                                        Lihat Bukti
                                    </button>
                                <?php else: ?>
                                    <span class="text-muted">Belum Ada</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php 
                                if ($status_pemesanan === 'Menunggu Konfirmasi'): ?>
                                    <a href="konfirmasi_pesanan.php?pesanan_id=<?php echo $row['pesanan_id']; ?>&action=confirm" class="btn btn-success btn-sm">Konfirmasi</a>
                                    <a href="konfirmasi_pesanan.php?pesanan_id=<?php echo $row['pesanan_id']; ?>&action=reject" class="btn btn-danger btn-sm">Batalkan</a>
                                <?php elseif ($status_pemesanan === 'Dikonfirmasi' && $status_pembayaran === 'Menunggu Konfirmasi Pembayaran'): ?>
                                    <a href="konfirmasi_pesanan.php?pesanan_id=<?php echo $row['pesanan_id']; ?>&action=confirm_payment" class="btn btn-success btn-sm">Konfirmasi Pembayaran</a>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Tidak Ada Aksi</span>
                                <?php endif; ?>
                            </td>
                        </tr>

                        <!-- Modal Preview Bukti Pembayaran -->
                        <div class="modal fade" id="buktiModal-<?php echo $row['pesanan_id']; ?>" tabindex="-1" aria-labelledby="buktiModalLabel-<?php echo $row['pesanan_id']; ?>" aria-hidden="true">
                          <div class="modal-dialog modal-dialog-centered modal-lg">
                            <div class="modal-content">
                              <div class="modal-header">
                                <h5 class="modal-title" id="buktiModalLabel-<?php echo $row['pesanan_id']; ?>">Bukti Pembayaran</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                              </div>
                              <div class="modal-body" id="buktiModalBody-<?php echo $row['pesanan_id']; ?>">
                                <!-- Konten bukti pembayaran diisi dinamis via JS -->
                              </div>
                              <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                              </div>
                            </div>
                          </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="text-center">Tidak ada pesanan ditemukan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Bootstrap JS (Bundle includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
