<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - RenovaKost</title>
    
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
        .login-container {
            background: rgba(255, 255, 255, 0.95);
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            max-width: 500px;
            width: 100%;
        }
        .login-container h2 {
            margin-bottom: 30px;
            color: #0d6efd;
            text-align: center;
        }
        .btn-login {
            background-color: #0d6efd;
            border: none;
            padding: 12px 25px;
            font-size: 1rem;
            border-radius: 50px;
            transition: background-color 0.3s, transform 0.3s;
            width: 100%;
        }
        .btn-login:hover {
            background-color: #0056b3;
            transform: scale(1.02);
        }
        .btn-register {
            background-color: #6c757d;
            border: none;
            padding: 12px 25px;
            font-size: 1rem;
            border-radius: 50px;
            transition: background-color 0.3s, transform 0.3s;
            width: 100%;
            margin-top: 15px;
        }
        .btn-register:hover {
            background-color: #5a6268;
            transform: scale(1.02);
        }
        .form-control {
            border-radius: 10px;
        }
        .form-label {
            font-weight: 500;
        }
        .text-center a {
            text-decoration: none;
            color: #0d6efd;
            font-weight: 500;
        }
        .text-center a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="login-container" data-aos="fade-up">
        <h2>Login</h2>
        <form method="POST" action="../actions/login_action.php">
            <div class="mb-4">
                <label for="username" class="form-label required"><i class="fas fa-user"></i> Username</label>
                <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
            </div>
            <div class="mb-4">
                <label for="password" class="form-label required"><i class="fas fa-lock"></i> Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
            </div>
            <button type="submit" class="btn btn-login mb-3"><i class="fas fa-sign-in-alt me-2"></i> Login</button>
            <a href="choose_role.php" class="btn btn-register"><i class="fas fa-user-plus me-2"></i> Registrasi</a>
            <div class="text-center mt-3">
                <a href="choose_role.php"><i class="fas fa-arrow-left me-2"></i>Kembali ke Pilih Role</a>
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
