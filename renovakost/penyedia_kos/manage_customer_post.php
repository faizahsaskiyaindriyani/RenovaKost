<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'penyedia_kos') {
    echo "Akses ditolak.";
    exit();
}

require '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $penyedia_id = $_SESSION['user_id'];
    $nama_kos = $_POST['nama_kos'];
    $alamat = $_POST['alamat'];
    $harga = $_POST['harga'];
    $status = $_POST['status'];
    $kategori = $_POST['kategori'];
    $fasilitas = $_POST['fasilitas'];

    // Simpan informasi properti ke database
    $sql = "INSERT INTO properti_kos (penyedia_id, nama_kos, alamat, harga, status, kategori, fasilitas) 
            VALUES ('$penyedia_id', '$nama_kos', '$alamat', '$harga', '$status', '$kategori', '$fasilitas')";
    
    if (mysqli_query($conn, $sql)) {
        $properti_id = mysqli_insert_id($conn); // Mendapatkan ID properti yang baru saja ditambahkan

        // Proses unggahan beberapa foto
        foreach ($_FILES['foto']['name'] as $key => $name) {
            $target_dir = "../uploads/";
            $foto = basename($name);
            $target_file = $target_dir . $foto;

            // Pindahkan file ke folder uploads
            if (move_uploaded_file($_FILES['foto']['tmp_name'][$key], $target_file)) {
                // Simpan informasi foto ke tabel foto_properti
                $sql_foto = "INSERT INTO foto_properti (properti_id, foto) VALUES ('$properti_id', '$foto')";
                mysqli_query($conn, $sql_foto);
            }
        }

        // Redirect ke halaman list
        header("Location: list_kos.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Posting untuk Customer</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <h2 class="my-4">Tambah Posting untuk Customer</h2>
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="nama_kos">Nama Kos:</label>
                <input type="text" name="nama_kos" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="alamat">Alamat:</label>
                <textarea name="alamat" class="form-control" required></textarea>
            </div>
            <div class="form-group">
                <label for="harga">Harga:</label>
                <input type="number" name="harga" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="status">Status:</label>
                <select name="status" class="form-control">
                    <option value="Tersedia">Tersedia</option>
                    <option value="Penuh">Penuh</option>
                </select>
            </div>
            <div class="form-group">
                <label for="kategori">Kategori:</label>
                <select name="kategori" class="form-control">
                    <option value="Campur">Campur</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>
            <div class="form-group">
                <label for="fasilitas">Fasilitas:</label>
                <textarea name="fasilitas" class="form-control" placeholder="WiFi, AC, Kamar Mandi Dalam, Dapur Bersama, dll." required></textarea>
            </div>
            <div class="form-group">
                <label for="foto">Foto Kos (Bisa Pilih Lebih dari Satu):</label>
                <input type="file" name="foto[]" class="form-control" multiple>
            </div>
            <button type="submit" class="btn btn-primary">Tambahkan Posting</button>
        </form>
    </div>
</body>
</html>
