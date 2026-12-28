<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'penyedia_kos') {
    echo "<script>alert('Akses ditolak.'); window.location.href='../views/login.php';</script>";
    exit();
}

require '../config/db.php';
$penyedia_id = $_SESSION['user_id'];

// Mengambil informasi profil penyedia kos menggunakan prepared statements
$sql = "SELECT fullname, username, email, phone, address, ktp, surat_kepemilikan, nomor_rekening 
        FROM users WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $penyedia_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

// Memproses update profil
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $nomor_rekening = trim($_POST['nomor_rekening']);

    // Validasi input
    if (empty($fullname) || empty($username) || empty($email) || empty($phone) || empty($address) || empty($nomor_rekening)) {
        echo "<script>alert('Semua field wajib diisi.'); window.location.href='profile_penyedia.php';</script>";
        exit();
    }

    // Validasi email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Format email tidak valid.'); window.location.href='profile_penyedia.php';</script>";
        exit();
    }

    // Mulai transaksi untuk memastikan konsistensi data
    mysqli_begin_transaction($conn);

    try {
        // Update informasi dasar
        $sql_update = "UPDATE users 
                       SET fullname = ?, username = ?, email = ?, phone = ?, address = ?, nomor_rekening = ? 
                       WHERE id = ?";
        $stmt_update = mysqli_prepare($conn, $sql_update);
        mysqli_stmt_bind_param($stmt_update, "ssssssi", $fullname, $username, $email, $phone, $address, $nomor_rekening, $penyedia_id);
        mysqli_stmt_execute($stmt_update);

        // Proses upload KTP jika ada
        if (isset($_FILES['ktp']) && $_FILES['ktp']['error'] == 0) {
            $allowed_types = ['jpg','jpeg','png','pdf'];
            $file_extension = strtolower(pathinfo($_FILES['ktp']['name'], PATHINFO_EXTENSION));
            if (!in_array($file_extension, $allowed_types)) {
                throw new Exception('Format file KTP tidak diizinkan.');
            }

            // Batasi ukuran file maksimal 2MB
            if ($_FILES['ktp']['size'] > 2 * 1024 * 1024) {
                throw new Exception('Ukuran file KTP terlalu besar. Maksimal 2MB.');
            }

            // Buat nama file unik
            $ktp_new_name = uniqid('ktp_', true) . '.' . $file_extension;
            $ktp_target_dir = "../uploads/";
            $ktp_target_file = $ktp_target_dir . $ktp_new_name;

            // Buat folder uploads jika belum ada
            if (!is_dir($ktp_target_dir)) {
                mkdir($ktp_target_dir, 0777, true);
            }

            if (move_uploaded_file($_FILES['ktp']['tmp_name'], $ktp_target_file)) {
                // Hapus KTP lama jika ada
                if (!empty($user['ktp'])) {
                    $ktp_lama = $ktp_target_dir . $user['ktp'];
                    if (file_exists($ktp_lama)) {
                        unlink($ktp_lama);
                    }
                }

                // Update database dengan nama file KTP baru
                $sql_update_ktp = "UPDATE users SET ktp = ? WHERE id = ?";
                $stmt_update_ktp = mysqli_prepare($conn, $sql_update_ktp);
                mysqli_stmt_bind_param($stmt_update_ktp, "si", $ktp_new_name, $penyedia_id);
                mysqli_stmt_execute($stmt_update_ktp);
            } else {
                throw new Exception('Gagal mengunggah KTP.');
            }
        }

        // Proses upload Surat Kepemilikan jika ada
        if (isset($_FILES['surat_kepemilikan']) && $_FILES['surat_kepemilikan']['error'] == 0) {
            $allowed_types = ['jpg','jpeg','png','pdf'];
            $file_extension = strtolower(pathinfo($_FILES['surat_kepemilikan']['name'], PATHINFO_EXTENSION));
            if (!in_array($file_extension, $allowed_types)) {
                throw new Exception('Format file Surat Kepemilikan tidak diizinkan.');
            }

            // Batasi ukuran file maksimal 2MB
            if ($_FILES['surat_kepemilikan']['size'] > 2 * 1024 * 1024) {
                throw new Exception('Ukuran file Surat Kepemilikan terlalu besar. Maksimal 2MB.');
            }

            // Buat nama file unik
            $sk_new_name = uniqid('sk_', true) . '.' . $file_extension;
            $sk_target_dir = "../uploads/";
            $sk_target_file = $sk_target_dir . $sk_new_name;

            // Buat folder uploads jika belum ada
            if (!is_dir($sk_target_dir)) {
                mkdir($sk_target_dir, 0777, true);
            }

            if (move_uploaded_file($_FILES['surat_kepemilikan']['tmp_name'], $sk_target_file)) {
                // Hapus Surat Kepemilikan lama jika ada
                if (!empty($user['surat_kepemilikan'])) {
                    $sk_lama = $sk_target_dir . $user['surat_kepemilikan'];
                    if (file_exists($sk_lama)) {
                        unlink($sk_lama);
                    }
                }

                // Update database dengan nama file Surat Kepemilikan baru
                $sql_update_sk = "UPDATE users SET surat_kepemilikan = ? WHERE id = ?";
                $stmt_update_sk = mysqli_prepare($conn, $sql_update_sk);
                mysqli_stmt_bind_param($stmt_update_sk, "si", $sk_new_name, $penyedia_id);
                mysqli_stmt_execute($stmt_update_sk);
            } else {
                throw new Exception('Gagal mengunggah Surat Kepemilikan.');
            }
        }

        // Commit transaksi
        mysqli_commit($conn);
        echo "<script>alert('Profil berhasil diperbarui.'); window.location.href='profile_penyedia.php';</script>";
        exit();
    } catch (Exception $e) {
        mysqli_rollback($conn);
        echo "<script>alert('Error: " . $e->getMessage() . "'); window.location.href='profile_penyedia.php';</script>";
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Penyedia Kos</title>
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
            background-color: #f8f9fa;
        }
        .container {
            max-width: 800px;
        }
        .card-header {
            background-color: #198754;
            color: white;
        }
        .current-file {
            margin-top: 10px;
            max-width: 200px;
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
        }
    </style>
</head>
<body>
    <div class="container mt-5 mb-5">
        <div class="card">
            <div class="card-header">
                <h4><i class="fa fa-user"></i> Profil Saya</h4>
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="fullname" class="form-label"><i class="fa fa-user"></i> Nama Lengkap</label>
                        <input type="text" name="fullname" class="form-control" value="<?php echo htmlspecialchars($user['fullname']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="username" class="form-label"><i class="fa fa-user-circle"></i> Username</label>
                        <input type="text" name="username" class="form-control" value="<?php echo htmlspecialchars($user['username']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label"><i class="fa fa-envelope"></i> Email</label>
                        <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="phone" class="form-label"><i class="fa fa-phone"></i> Nomor Telepon</label>
                        <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($user['phone']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="address" class="form-label"><i class="fa fa-map-marker-alt"></i> Alamat</label>
                        <textarea name="address" class="form-control" rows="3" required><?php echo htmlspecialchars($user['address']); ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="nomor_rekening" class="form-label"><i class="fa fa-university"></i> Nomor Rekening</label>
                        <input type="text" name="nomor_rekening" class="form-control" value="<?php echo htmlspecialchars($user['nomor_rekening']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="ktp" class="form-label"><i class="fa fa-id-card-alt"></i> Upload KTP</label>
                        <input type="file" name="ktp" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
                        <?php if (!empty($user['ktp'])): ?>
                            <img src="../uploads/<?php echo htmlspecialchars($user['ktp']); ?>" alt="KTP Saat Ini" class="current-file mt-2">
                        <?php endif; ?>
                    </div>
                    <div class="mb-3">
                        <label for="surat_kepemilikan" class="form-label"><i class="fa fa-file-alt"></i> Upload Surat Kepemilikan</label>
                        <input type="file" name="surat_kepemilikan" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
                        <?php if (!empty($user['surat_kepemilikan'])): ?>
                            <img src="../uploads/<?php echo htmlspecialchars($user['surat_kepemilikan']); ?>" alt="Surat Kepemilikan Saat Ini" class="current-file mt-2">
                        <?php endif; ?>
                    </div>
                    <button type="submit" class="btn btn-success"><i class="fa fa-save"></i> Update Profil</button>
                    <a href="../views/dashboard_penyedia.php" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS (Bundle includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
