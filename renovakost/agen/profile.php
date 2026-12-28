<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'agen_renovasi') {
    echo "<script>alert('Akses ditolak.'); window.location.href='../views/login.php';</script>";
    exit();
}

require '../config/db.php';
$agen_id = $_SESSION['user_id'];

// Ambil informasi profil agen renovasi
$stmt_user = $conn->prepare("SELECT fullname, email, phone, address FROM users WHERE id = ?");
$stmt_user->bind_param("i", $agen_id);
$stmt_user->execute();
$result_user = $stmt_user->get_result();
$user = $result_user->fetch_assoc();

// Proses update profil
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    // Validasi input
    if (empty($fullname) || empty($phone) || empty($address)) {
        $error = "Silakan lengkapi semua field dengan benar.";
    } else {
        // Update profil
        $stmt_update = $conn->prepare("UPDATE users SET fullname = ?, phone = ?, address = ? WHERE id = ?");
        $stmt_update->bind_param("sssi", $fullname, $phone, $address, $agen_id);
        if ($stmt_update->execute()) {
            echo "<script>alert('Profil berhasil diupdate'); window.location.href='profile.php';</script>";
            exit();
        } else {
            $error = "Error: " . $stmt_update->error;
        }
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
                <?php if(isset($error)): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                    <?php endif; ?>
                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="fullname" class="form-label"><i class="fa fa-user"></i> Nama Lengkap</label>
                            <input type="text" name="fullname" class="form-control" value="<?php echo htmlspecialchars($user['fullname']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="fullname" class="form-label"><i class="fa fa-user"></i> Email</label>
                            <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
                        </div>
                        <div class="mb-3">
                            <label for="phone" class="required"><i class="fas fa-phone"></i> Nomor Telepon</label>
                            <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($user['phone']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="address" class="required"><i class="fas fa-map-marker-alt"></i> Alamat</label>
                            <textarea name="address" class="form-control" rows="3" required><?php echo htmlspecialchars($user['address']); ?></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update Profil</button>
                        <a href="../views/dashboard_agen.php" class="btn btn-secondary">Kembali</a>
                    </form>
                </div>
            </div>

    <!-- Footer -->
    <footer class="bg-light text-center py-4 mt-5">
        <p>&copy; <?php echo date("Y"); ?> RenovaKost. All Rights Reserved.</p>
    </footer>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
