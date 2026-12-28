<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RenovaKost - Platform Kos dan Renovasi Terintegrasi</title>

    <!-- Bootstrap CSS -->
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
            scroll-behavior: smooth;
        }
        .hero {
            background: url('https://images.unsplash.com/photo-1600585154340-be6161a56a0c?ixlib=rb-4.0.3&auto=format&fit=crop&w=1950&q=80') no-repeat center center;
            background-size: cover;
            position: relative;
            height: 100vh;
            color: white;
        }
        .hero::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
        }
        .hero-content {
            position: relative;
            z-index: 1;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }
        .hero h1 {
            font-size: 4rem;
            font-weight: 700;
            margin-bottom: 20px;
        }
        .hero p {
            font-size: 1.5rem;
            margin-bottom: 30px;
        }
        .btn-login {
            padding: 15px 30px;
            font-size: 1.1rem;
            border-radius: 50px;
            transition: transform 0.3s, background-color 0.3s;
        }
        .btn-login:hover {
            transform: scale(1.05);
            background-color: #0d6efd;
            color: white;
        }
        .features {
            padding: 60px 0;
            background-color: #f8f9fa;
        }
        .feature-item {
            text-align: center;
            padding: 20px;
            transition: transform 0.3s;
        }
        .feature-item:hover {
            transform: translateY(-10px);
        }
        .feature-item i {
            font-size: 3rem;
            color: #0d6efd;
            margin-bottom: 20px;
        }
        .testimonial {
            padding: 60px 0;
            background-color: #ffffff;
        }
        .testimonial-item {
            text-align: center;
            padding: 20px;
        }
        .testimonial-item img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 50%;
            margin-bottom: 20px;
        }
        .footer {
            padding: 40px 0;
            background-color: #343a40;
            color: #ffffff;
        }
        .footer a {
            color: #ffffff;
            text-decoration: none;
        }
        .footer a:hover {
            text-decoration: underline;
        }
        .integration-section {
            padding: 60px 0;
            background-color: #f1f1f1;
        }
        .integration-item {
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 10px;
            transition: transform 0.3s;
        }
        .integration-item:hover {
            transform: translateY(-10px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content" data-aos="fade-up">
            <h1>Selamat Datang di RenovaKost</h1>
            <p>Solusi Terbaik untuk Sewa Kos dan Renovasi Properti</p>
            <a href="views/login.php" class="btn btn-primary btn-login"><i class="fas fa-sign-in-alt me-2"></i> Login Sekarang</a>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features">
        <div class="container">
            <div class="row">
                <!-- Feature 1 -->
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="feature-item">
                        <i class="fas fa-search-location"></i>
                        <h4>Cari Kos dengan Mudah</h4>
                        <p>Temukan kos terbaik sesuai dengan kebutuhan dan lokasi Anda dengan mudah.</p>
                    </div>
                </div>
                <!-- Feature 2 -->
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="feature-item">
                        <i class="fas fa-wallet"></i>
                        <h4>Harga Terjangkau</h4>
                        <p>Kami menyediakan kos dengan harga yang terjangkau tanpa mengurangi kualitas fasilitas.</p>
                    </div>
                </div>
                <!-- Feature 3 -->
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="feature-item">
                        <i class="fas fa-user-shield"></i>
                        <h4>Keamanan Terjamin</h4>
                        <p>Kami memastikan keamanan dan kenyamanan Anda selama tinggal di kos kami.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Integration with Renovation Agents -->
    <section class="integration-section">
        <div class="container">
            <h3 class="text-center mb-5" data-aos="fade-up">Kolaborasi dengan Agen Renovasi</h3>
            <div class="row">
                <!-- Integration Item 1 -->
                <div class="col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="integration-item">
                        <h5>Perbaikan dan Renovasi</h5>
                        <p>Ajukan keluhan terkait properti Anda dan dapatkan solusi cepat dari agen renovasi terpercaya.</p>
                    </div>
                </div>
                <!-- Integration Item 2 -->
                <div class="col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="integration-item">
                        <h5>Proyek Renovasi Khusus</h5>
                        <p>Bekerja sama dengan agen renovasi untuk mengembangkan fasilitas kos Anda sesuai kebutuhan.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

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

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- AOS JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000,
            once: true
        });
    </script>

</body>
</html>
