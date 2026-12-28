<?php
session_start();
require '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = $_POST['fullname'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $upload_dir = '../uploads/';
    $ktp = $surat_kepemilikan = $kta = null;
    $phone = null;
    $nomor_rekening = null;

    // Validasi username
    if (empty($username)) {
        die("Username tidak boleh kosong. <a href='../views/register.php'>Coba lagi</a>");
    }

    // Cek username
    $stmt_check_username = mysqli_prepare($conn, "SELECT id FROM users WHERE username = ?");
    mysqli_stmt_bind_param($stmt_check_username, "s", $username);
    mysqli_stmt_execute($stmt_check_username);
    $result_check_username = mysqli_stmt_get_result($stmt_check_username);
    if (mysqli_num_rows($result_check_username) > 0) {
        die("Username sudah terdaftar. <a href='../views/register.php'>Coba lagi</a>");
    }

    // Cek email
    $stmt_check_email = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt_check_email, "s", $email);
    mysqli_stmt_execute($stmt_check_email);
    $result_check_email = mysqli_stmt_get_result($stmt_check_email);
    if (mysqli_num_rows($result_check_email) > 0) {
        die("Email sudah terdaftar. <a href='../views/register.php'>Coba lagi</a>");
    }

    // Upload file jika perlu, hanya simpan nama file di DB
    if ($role == 'penyedia_kos' || $role == 'agen_renovasi') {
        if (isset($_FILES['ktp']) && $_FILES['ktp']['error'] == 0) {
            $ktp_name = uniqid() . '_' . basename($_FILES['ktp']['name']);
            move_uploaded_file($_FILES['ktp']['tmp_name'], $upload_dir . $ktp_name);
            $ktp = $ktp_name; // Hanya nama file
        } else {
            die("KTP wajib diupload. <a href='../views/register.php'>Coba lagi</a>");
        }
    }

    if ($role == 'penyedia_kos') {
        if (isset($_FILES['surat_kepemilikan']) && $_FILES['surat_kepemilikan']['error'] == 0) {
            $sk_name = uniqid() . '_' . basename($_FILES['surat_kepemilikan']['name']);
            move_uploaded_file($_FILES['surat_kepemilikan']['tmp_name'], $upload_dir . $sk_name);
            $surat_kepemilikan = $sk_name; // Hanya nama file
        } else {
            die("Surat Kepemilikan wajib diupload. <a href='../views/register.php'>Coba lagi</a>");
        }

        $phone = $_POST['phone'];
        $nomor_rekening = $_POST['nomor_rekening'];
        // Hilangkan 0 depan, tambahkan +62
        $phone = ltrim($phone, '0');
        $phone = '+62' . $phone;
    }

    if ($role == 'agen_renovasi') {
        if (isset($_FILES['kta']) && $_FILES['kta']['error'] == 0) {
            $kta_name = uniqid() . '_' . basename($_FILES['kta']['name']);
            move_uploaded_file($_FILES['kta']['tmp_name'], $upload_dir . $kta_name);
            $kta = $kta_name; // Hanya nama file
        } else {
            die("KTA wajib diupload. <a href='../views/register.php'>Coba lagi</a>");
        }
    }

    // Tentukan verified
    // Customer langsung verified=1, lainnya verified=0
    $verified = ($role == 'customer') ? 1 : 0;

    $sql = "INSERT INTO users (fullname, username, email, password, role, ktp, surat_kepemilikan, kta, phone, nomor_rekening, status, verified) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Aktif', ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sssssssssss", $fullname, $username, $email, $password, $role, $ktp, $surat_kepemilikan, $kta, $phone, $nomor_rekening, $verified);
    if (mysqli_stmt_execute($stmt)) {
        echo "
            <html>
            <head>
                <style>
                    body {
                        display: flex;
                        justify-content: center;
                        align-items: center;
                        height: 100vh;
                        margin: 0;
                        background-color: #f3f4f6;
                        font-family: Arial, sans-serif;
                    }
                    .success-container {
                        text-align: center;
                        background: white;
                        padding: 40px;
                        border-radius: 12px;
                        box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.2);
                        animation: slideIn 0.5s ease-out;
                    }
                    @keyframes slideIn {
                        from { transform: translateY(-20px); opacity: 0; }
                        to { transform: translateY(0); opacity: 1; }
                    }
                    .checkmark-container {
                        position: relative;
                        width: 100px;
                        height: 100px;
                        margin: 0 auto 20px;
                    }
                    .checkmark-circle {
                        stroke-dasharray: 360;
                        stroke-dashoffset: 360;
                        stroke-width: 5;
                        stroke: #4CAF50;
                        fill: none;
                        animation: drawCircle 1s ease forwards;
                    }
                    @keyframes drawCircle {
                        to { stroke-dashoffset: 0; }
                    }
                    .checkmark {
                        stroke-dasharray: 50;
                        stroke-dashoffset: 50;
                        stroke-width: 5;
                        stroke: #4CAF50;
                        fill: none;
                        animation: drawCheck 0.5s 1s ease forwards;
                    }
                    @keyframes drawCheck {
                        to { stroke-dashoffset: 0; }
                    }
                    .success-message {
                        font-size: 1.5rem;
                        color: #333;
                        margin-top: 10px;
                    }
                    .redirect-message {
                        font-size: 1rem;
                        color: #777;
                        margin-top: 5px;
                    }
                </style>
            </head>
            <body>
                <div class='success-container'>
                    <div class='checkmark-container'>
                        <svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 52 52'>
                            <circle class='checkmark-circle' cx='26' cy='26' r='24'></circle>
                            <path class='checkmark' fill='none' d='M14 27l7 7 16-16'></path>
                        </svg>
                    </div>
                    <div class='success-message'>Registrasi Berhasil!</div>
                    <div class='redirect-message'>Anda akan diarahkan ke halaman login...</div>
                </div>
                <script>
                    setTimeout(function() {
                        window.location.href = '../views/login.php';
                    }, 3000);
                </script>
            </body>
            </html>
        ";
    } else {
        echo "Error saat registrasi: " . mysqli_error($conn) . " <a href='../views/register.php'>Coba lagi</a>";
    }
}
?>
