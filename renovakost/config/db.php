<?php
$host = 'localhost';
$dbname = 'asal';
$username = 'root';
$password = '';

// Koneksi database
$conn = mysqli_connect($host, $username, $password, $dbname);

// Jika koneksi gagal
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Set karakter encoding
mysqli_set_charset($conn, "utf8");
?>
    