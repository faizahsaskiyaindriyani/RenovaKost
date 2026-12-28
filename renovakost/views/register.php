<?php
$role = $_GET['role'] ?? null;

if (!$role) {
    echo "Role tidak dipilih. Silakan <a href='choose_role.php'>pilih role</a> terlebih dahulu.";
    exit;
}

// Menentukan judul berdasarkan role
$role_titles = [
    'customer' => 'Customer',
    'penyedia_kos' => 'Penyedia Kos',
    'agen_renovasi' => 'Agen Renovasi'
];

$role_title = isset($role_titles[$role]) ? $role_titles[$role] : 'Pengguna';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - <?= htmlspecialchars($role_title) ?> - RenovaKost</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    
    <!-- AOS CSS for Animations -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background: linear-gradient(135deg, #e0f7fa, #ffffff);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .register-container {
            background: rgba(255, 255, 255, 0.95);
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            max-width: 700px;
            width: 100%;
        }
        .register-container h2 {
            margin-bottom: 30px;
            color: #0d6efd;
            text-align: center;
        }
        .btn-register {
            background-color: #0d6efd;
            border: none;
            padding: 12px 25px;
            font-size: 1rem;
            border-radius: 50px;
            transition: background-color 0.3s, transform 0.3s;
            width: 100%;
        }
        .btn-register:hover {
            background-color: #0056b3;
            transform: scale(1.02);
        }
        .form-control, .form-select {
            border-radius: 10px;
        }
        .form-label {
            font-weight: 500;
        }
        .required::after {
            content:" *";
            color: red;
        }
        .form-group {
            position: relative;
        }
    </style>
</head>
<body>
    <div class="register-container" data-aos="fade-up">
        <h2>Registrasi <?= htmlspecialchars($role_title) ?></h2>
        <form method="POST" action="../actions/register_action.php" enctype="multipart/form-data">
            <input type="hidden" name="role" value="<?= htmlspecialchars($role) ?>">
            <div class="mb-3">
                <label for="username" class="form-label required"><i class="fas fa-user"></i> Username</label>
                <input type="text" name="username" class="form-control" placeholder="Masukkan username unik" required>
            </div>
            <div class="mb-3">
                <label for="fullname" class="form-label required"><i class="fas fa-user-circle"></i> Nama Lengkap</label>
                <input type="text" name="fullname" class="form-control" placeholder="Masukkan nama lengkap" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label required"><i class="fas fa-envelope"></i> Email</label>
                <input type="email" name="email" class="form-control" placeholder="Masukkan email" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label required"><i class="fas fa-lock"></i> Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
            </div>
            
            <?php if ($role == 'penyedia_kos' || $role == 'agen_renovasi'): ?>
                <div class="mb-3">
                    <label for="ktp" class="form-label required"><i class="fas fa-id-card-alt"></i> KTP</label>
                    <input type="file" name="ktp" class="form-control" accept=".jpg,.jpeg,.png,.pdf" required>
                </div>
            <?php endif; ?>
            
            <?php if ($role == 'penyedia_kos'): ?>
                <div class="mb-3">
                    <label for="surat_kepemilikan" class="form-label required"><i class="fas fa-file-alt"></i> Surat Kepemilikan Kos</label>
                    <input type="file" name="surat_kepemilikan" class="form-control" accept=".jpg,.jpeg,.png,.pdf" required>
                </div>
                <div class="mb-3">
                    <label for="phone" class="form-label required"><i class="fas fa-phone"></i> Nomor HP</label>
                    <input type="text" name="phone" class="form-control" placeholder="Misal: 6281234567890" required>
                </div>
                <div class="mb-3">
                    <label for="nomor_rekening" class="form-label required"><i class="fas fa-university"></i> Nomor Rekening</label>
                    <input type="text" name="nomor_rekening" class="form-control" placeholder="Masukkan nomor rekening" required>
                </div>
            <?php elseif ($role == 'agen_renovasi'): ?>
                <div class="mb-3">
                    <label for="kta" class="form-label required"><i class="fas fa-id-badge"></i> KTA</label>
                    <input type="file" name="kta" class="form-control" accept=".jpg,.jpeg,.png,.pdf" required>
                </div>
            <?php endif; ?>
            
            <button type="submit" class="btn btn-register"><i class="fas fa-user-plus me-2"></i> Registrasi</button>
            <div class="text-center mt-3">
                <a href="login.php" class="text-decoration-none">Sudah punya akun? <strong>Login di sini</strong></a>
            </div>
        </form>
    </div>
    
    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- AOS JS for Animations -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    
    <!-- Custom JS -->
    <script>
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });
    </script>
</body>
</html>
