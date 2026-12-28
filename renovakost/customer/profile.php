<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'customer') {
    echo "<script>alert('Akses ditolak.'); window.location.href='../views/login.php';</script>";
    exit();
}

require '../config/db.php';
$customer_id = $_SESSION['user_id'];

// Mengambil informasi profil customer menggunakan prepared statements
$sql = "SELECT fullname, username, email, phone, address 
        FROM users WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $customer_id);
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

    // Validasi input
    if (empty($fullname) || empty($username) || empty($email) || empty($phone) || empty($address)) {
        echo "<script>alert('Semua field wajib diisi.'); window.location.href='profile_customer.php';</script>";
        exit();
    }

    // Validasi email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Format email tidak valid.'); window.location.href='profile_customer.php';</script>";
        exit();
    }

    // Update profil menggunakan prepared statements
    $sql_update = "UPDATE users 
                   SET fullname = ?, username = ?, email = ?, phone = ?, address = ? 
                   WHERE id = ?";
    $stmt_update = mysqli_prepare($conn, $sql_update);
    mysqli_stmt_bind_param($stmt_update, "sssssi", $fullname, $username, $email, $phone, $address, $customer_id);

    if (mysqli_stmt_execute($stmt_update)) {
        echo "<script>alert('Profil berhasil diperbarui.'); window.location.href='profile_customer.php';</script>";
        exit();
    } else {
        echo "<script>alert('Gagal memperbarui profil.'); window.location.href='profile_customer.php';</script>";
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
                    <?php if(isset($error)): ?>
                        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                        <?php endif; ?>
                        <div class="mb-3">
                            <label for="fullname" class="required"><i class="fas fa-user"></i> Nama Lengkap</label>
                            <input type="text" name="fullname" class="form-control" value="<?php echo htmlspecialchars($user['fullname']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="username"><i class="fas fa-envelope"></i> Username</label>
                            <input type="username" name="username" class="form-control" value="<?php echo htmlspecialchars($user['username']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="email"><i class="fas fa-envelope"></i> Email</label>
                            <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="phone" class="required"><i class="fas fa-phone"></i> Nomor Telepon</label>
                            <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($user['phone']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="address" class="required"><i class="fas fa-map-marker-alt"></i> Alamat</label>
                            <textarea name="address" class="form-control" rows="3" required><?php echo htmlspecialchars($user['address']); ?></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
                        <a href="../views/dashboard_customer.php" class="btn btn-secondary btn-custom">
                            <i class="fas fa-cancel"></i> Batal
                        </a>
                    </form>
                </div>
            </div>
             


    <!-- Bootstrap JS (Bundle includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
