<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Role - RenovaKost</title>
    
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
        .role-container {
            background: rgba(255, 255, 255, 0.95);
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
            max-width: 900px;
            width: 100%;
        }
        .role-card {
            border: 2px solid transparent;
            border-radius: 10px;
            padding: 20px;
            cursor: pointer;
            transition: transform 0.3s, border-color 0.3s, box-shadow 0.3s;
            text-align: center;
            background-color: #ffffff;
        }
        .role-card:hover {
            transform: translateY(-10px);
            border-color: #0d6efd;
            box-shadow: 0 12px 24px rgba(0,0,0,0.15);
        }
        .role-card.selected {
            border-color: #0d6efd;
            box-shadow: 0 12px 24px rgba(0,0,0,0.15);
            background-color: #eaf4ff;
        }
        .role-card img {
            width: 100px;
            height: 100px;
            object-fit: contain;
            margin-bottom: 15px;
        }
        .btn-lanjutkan {
            margin-top: 30px;
            padding: 15px 30px;
            font-size: 1.1rem;
            border-radius: 50px;
            transition: background-color 0.3s, transform 0.3s;
        }
        .btn-lanjutkan:hover {
            background-color: #0056b3;
            transform: scale(1.05);
        }
        @media (max-width: 768px) {
            .role-card {
                margin-bottom: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="role-container" data-aos="fade-up">
        <h2 class="text-center mb-5">Pilih Role Anda</h2>
        <form action="register.php" method="GET">
            <div class="row g-4">
                <!-- Role Customer -->
                <div class="col-md-4">
                    <div class="role-card" data-role="customer">
                        <img src="https://cdn-icons-png.flaticon.com/512/1077/1077063.png" alt="Customer">
                        <h4>Customer</h4>
                        <p>Mencari kos yang sesuai dengan kebutuhan dan budget Anda.</p>
                        <input type="radio" name="role" value="customer" id="role-customer" required>
                    </div>
                </div>
                <!-- Role Penyedia Kos -->
                <div class="col-md-4">
                    <div class="role-card" data-role="penyedia_kos">
                        <img src="https://cdn-icons-png.flaticon.com/512/2922/2922510.png" alt="Penyedia Kos">
                        <h4>Penyedia Kos</h4>
                        <p>Mendaftarkan dan mengelola properti kos Anda dengan mudah.</p>
                        <input type="radio" name="role" value="penyedia_kos" id="role-penyedia_kos" required>
                    </div>
                </div>
                <!-- Role Agen Renovasi -->
                <div class="col-md-4">
                    <div class="role-card" data-role="agen_renovasi">
                        <img src="https://cdn-icons-png.flaticon.com/512/2632/2632093.png" alt="Agen Renovasi">
                        <h4>Agen Renovasi</h4>
                        <p>Menyediakan layanan renovasi properti kos dengan profesional.</p>
                        <input type="radio" name="role" value="agen_renovasi" id="role-agen_renovasi" required>
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-lanjutkan">Lanjutkan</button>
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
        
        // Handle role selection
        const roleCards = document.querySelectorAll('.role-card');
        roleCards.forEach(card => {
            card.addEventListener('click', () => {
                // Deselect all cards
                roleCards.forEach(c => c.classList.remove('selected'));
                // Select clicked card
                card.classList.add('selected');
                // Check the corresponding radio input
                card.querySelector('input').checked = true;
            });
        });
    </script>
</body>
</html>
