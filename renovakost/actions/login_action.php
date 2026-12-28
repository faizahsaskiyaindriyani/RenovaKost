<?php
session_start();
require '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    if ($user) {
        // Jika role bukan customer, cek verifikasi
        if ($user['role'] != 'customer') {
            if ($user['verified'] == 0) {
                echo "Akun Anda belum diverifikasi oleh admin. Silakan tunggu hingga diverifikasi.";
                exit();
            }
        }

        // Cek apakah status pengguna aktif
        if ($user['status'] == 'Nonaktif') {
            echo "Akun Anda telah dinonaktifkan. Silakan hubungi administrator.";
            exit();
        }

        // Verifikasi password
        if (password_verify($password, $user['password'])) {
            // Set session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];

            // Redirect berdasarkan peran
            if ($user['role'] == 'admin') {
                header("Location: ../views/dashboard_admin.php");
            } elseif ($user['role'] == 'penyedia_kos') {
                header("Location: ../views/dashboard_penyedia.php");
            } elseif ($user['role'] == 'agen_renovasi') {
                header("Location: ../views/dashboard_agen.php");
            } elseif ($user['role'] == 'customer') {
                header("Location: ../views/dashboard_customer.php");
            }
            exit();
        } else {
            echo "Password salah!";
        }
    } else {
        echo "Username tidak ditemukan!";
    }
}
?>
