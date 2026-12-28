<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'penyedia_kos') {
    echo "Akses ditolak.";
    exit();
}

require '../config/db.php';

$pesanan_id = isset($_GET['pesanan_id']) ? intval($_GET['pesanan_id']) : 0;
if ($pesanan_id <= 0) {
    echo "<script>alert('ID tidak valid.'); window.location.href = 'daftar_pesanan_kos.php';</script>";
    exit();
}

$sql = "SELECT p.id, p.status_pemesanan, p.status_pembayaran, p.tanggal_pemesanan, p.waktu_habis, 
               p.bukti_pembayaran, u.username AS customer, k.nama_kos, k.harga 
        FROM pemesanan_kos p
        JOIN properti_kos k ON p.kos_id = k.id
        JOIN users u ON p.customer_id = u.id
        WHERE p.id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $pesanan_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$pesanan = mysqli_fetch_assoc($result);

if (!$pesanan) {
    echo "<script>alert('Pesanan tidak ditemukan.'); window.location.href = 'daftar_pesanan_kos.php';</script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Detail Pesanan</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .badge {
            padding: 5px 10px;
            font-size: 14px;
        }
        .table td {
            vertical-align: middle;
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        <h2>Detail Pesanan</h2>
        <table class="table table-bordered">
            <tr>
                <th>Customer</th>
                <td><?php echo htmlspecialchars($pesanan['customer']); ?></td>
            </tr>
            <tr>
                <th>Nama Kos</th>
                <td><?php echo htmlspecialchars($pesanan['nama_kos']); ?></td>
            </tr>
            <tr>
                <th>Harga</th>
                <td>Rp <?php echo number_format($pesanan['harga'], 0, ',', '.'); ?></td>
            </tr>
            <tr>
                <th>Status Pemesanan</th>
                <td>
                    <?php
                    $status_pemesanan = $pesanan['status_pemesanan'];
                    $badge_class = 'badge-warning';
                    if ($status_pemesanan == 'Dikonfirmasi') $badge_class = 'badge-success';
                    elseif ($status_pemesanan == 'Gagal' || $status_pemesanan == 'Ditolak') $badge_class = 'badge-danger';
                    ?>
                    <span class="badge <?php echo $badge_class; ?>">
                        <?php echo htmlspecialchars($status_pemesanan); ?>
                    </span>
                </td>
            </tr>
            <tr>
                <th>Status Pembayaran</th>
                <td>
                    <?php
                    $status_pembayaran = $pesanan['status_pembayaran'];
                    $badge_pembayaran = 'badge-secondary';
                    if ($status_pembayaran == 'Lunas') $badge_pembayaran = 'badge-success';
                    elseif ($status_pembayaran == 'Menunggu Konfirmasi Pembayaran') $badge_pembayaran = 'badge-warning';
                    ?>
                    <span class="badge <?php echo $badge_pembayaran; ?>">
                        <?php echo htmlspecialchars($status_pembayaran); ?>
                    </span>
                </td>
            </tr>
            <tr>
                <th>Tanggal Pemesanan</th>
                <td><?php echo ($pesanan['tanggal_pemesanan'] != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($pesanan['tanggal_pemesanan'])) : '-'; ?></td>
            </tr>
            <tr>
                <th>Waktu Habis</th>
                <td>
                    <?php 
                    if ($pesanan['waktu_habis']) {
                        $waktu_habis = new DateTime($pesanan['waktu_habis']);
                        echo $waktu_habis->format('d-m-Y H:i:s');
                    } else {
                        echo "Tidak Berlaku";
                    }
                    ?>
                </td>
            </tr>
            <?php if (!empty($pesanan['bukti_pembayaran'])): ?>
            <tr>
                <th>Bukti Pembayaran</th>
                <td>
                    <a href="../uploads/<?php echo htmlspecialchars($pesanan['bukti_pembayaran']); ?>" target="_blank" class="btn btn-primary btn-sm">Lihat Bukti</a>
                </td>
            </tr>
            <?php endif; ?>
        </table>
        <div>
            <?php if ($status_pemesanan == 'Menunggu Konfirmasi'): ?>
                <a href="konfirmasi.php?pesanan_id=<?php echo $pesanan['id']; ?>&action=confirm" class="btn btn-success">Konfirmasi</a>
                <a href="konfirmasi.php?pesanan_id=<?php echo $pesanan['id']; ?>&action=reject" class="btn btn-danger">Tolak</a>
            <?php elseif ($status_pemesanan == 'Dikonfirmasi' && $status_pembayaran == 'Menunggu Konfirmasi Pembayaran'): ?>
                <a href="konfirmasi.php?pesanan_id=<?php echo $pesanan['id']; ?>&action=confirm_payment" class="btn btn-success">Konfirmasi Pembayaran</a>
            <?php elseif ($status_pemesanan == 'Gagal'): ?>
                <span class="btn btn-danger disabled">Pesanan Gagal</span>
            <?php else: ?>
                <span class="btn btn-secondary disabled">Tidak ada aksi</span>
            <?php endif; ?>
            <a href="daftar_pesanan_kos.php" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</body>
</html>
