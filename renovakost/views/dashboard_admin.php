<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    echo "Akses ditolak.";
    exit();
}

require '../config/db.php';

// Notifikasi
$message = "";

// Verifikasi pengguna
if (isset($_GET['verify_user'])) {
    $user_id = intval($_GET['verify_user']);
    $sql_verify = "UPDATE users SET verified = 1 WHERE id = '$user_id'";
    if (mysqli_query($conn, $sql_verify)) {
        $message = "Pengguna berhasil diverifikasi.";
    }
}

// Update status pengguna (aktif/nonaktif)
if (isset($_GET['suspend_user'])) {
    $user_id = intval($_GET['suspend_user']);
    $sql_suspend = "UPDATE users SET status = 'Nonaktif' WHERE id = '$user_id'";
    if (mysqli_query($conn, $sql_suspend)) {
        $message = "Pengguna berhasil dinonaktifkan.";
    }
}

if (isset($_GET['activate_user'])) {
    $user_id = intval($_GET['activate_user']);
    $sql_activate = "UPDATE users SET status = 'Aktif' WHERE id = '$user_id'";
    if (mysqli_query($conn, $sql_activate)) {
        $message = "Pengguna berhasil diaktifkan.";
    }
}

// Filter dan Pencarian
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$filter_role = isset($_GET['filter_role']) ? $_GET['filter_role'] : '';
$filter_status = isset($_GET['filter_status']) ? $_GET['filter_status'] : '';

// Query dasar pengguna
$sql_pengguna = "SELECT id, fullname, username, email, role, status, verified, ktp, surat_kepemilikan, kta FROM users WHERE 1=1";

// Terapkan filter role
if (!empty($filter_role)) {
    $sql_pengguna .= " AND role = '".mysqli_real_escape_string($conn, $filter_role)."'";
}

// Terapkan filter status
if (!empty($filter_status)) {
    $sql_pengguna .= " AND status = '".mysqli_real_escape_string($conn, $filter_status)."'";
}

// Terapkan pencarian ke username atau email
if (!empty($search)) {
    $search_esc = mysqli_real_escape_string($conn, $search);
    $sql_pengguna .= " AND (username LIKE '%$search_esc%' OR email LIKE '%$search_esc%')";
}

// Eksekusi query pengguna
$result_pengguna = mysqli_query($conn, $sql_pengguna);

// Query statistik total
$total_pengguna = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM users"));
$total_keluhan = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM keluhan_renovasi"));
$total_properti = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM properti_kos"));
$total_jasa = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM jasa_renovasi"));

// Statistik per role
$roles = ['admin','penyedia_kos','agen_renovasi','customer'];
$role_counts = [];
foreach ($roles as $r) {
    $res_count = mysqli_query($conn, "SELECT COUNT(id) as cnt FROM users WHERE role='$r'");
    $data_count = mysqli_fetch_assoc($res_count);
    $role_counts[$r] = $data_count['cnt'];
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        .badge-notification {
            background-color: red;
            color: white;
            font-size: 12px;
            padding: 5px 10px;
            border-radius: 50%;
            position: absolute;
            top: -5px;
            right: -5px;
        }
        .table td {
            vertical-align: middle;
        }
        .table img {
            max-width: 100px;
            height: auto;
            cursor: pointer;
        }
    </style>
</head>
<body>
<div class="container">
    <h2 class="my-4">Dashboard Admin</h2>

    <!-- Pesan -->
    <?php if ($message): ?>
        <div class="alert alert-success"><?php echo $message; ?></div>
    <?php endif; ?>

    <!-- Statistik Global -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5>Total Pengguna</h5>
                    <h3><?php echo $total_pengguna; ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5>Total Keluhan</h5>
                    <h3><?php echo $total_keluhan; ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <h5>Total Properti Kos</h5>
                    <h3><?php echo $total_properti; ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-danger">
                <div class="card-body">
                    <h5>Total Jasa Renovasi</h5>
                    <h3><?php echo $total_jasa; ?></h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistik Per Role -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h5>Admin</h5>
                    <h3><?php echo $role_counts['admin']; ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h5>Penyedia Kos</h5>
                    <h3><?php echo $role_counts['penyedia_kos']; ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h5>Agen Renovasi</h5>
                    <h3><?php echo $role_counts['agen_renovasi']; ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h5>Customer</h5>
                    <h3><?php echo $role_counts['customer']; ?></h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter & Pencarian -->
    <form method="GET" class="form-inline mb-4">
        <input type="text" name="search" class="form-control mr-2" placeholder="Cari Username/Email" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
        <select name="filter_role" class="form-control mr-2">
            <option value="">Semua Role</option>
            <option value="admin" <?php if(isset($_GET['filter_role']) && $_GET['filter_role']=='admin') echo 'selected'; ?>>Admin</option>
            <option value="penyedia_kos" <?php if(isset($_GET['filter_role']) && $_GET['filter_role']=='penyedia_kos') echo 'selected'; ?>>Penyedia Kos</option>
            <option value="agen_renovasi" <?php if(isset($_GET['filter_role']) && $_GET['filter_role']=='agen_renovasi') echo 'selected'; ?>>Agen Renovasi</option>
            <option value="customer" <?php if(isset($_GET['filter_role']) && $_GET['filter_role']=='customer') echo 'selected'; ?>>Customer</option>
        </select>
        <select name="filter_status" class="form-control mr-2">
            <option value="">Semua Status</option>
            <option value="Aktif" <?php if(isset($_GET['filter_status']) && $_GET['filter_status']=='Aktif') echo 'selected'; ?>>Aktif</option>
            <option value="Nonaktif" <?php if(isset($_GET['filter_status']) && $_GET['filter_status']=='Nonaktif') echo 'selected'; ?>>Nonaktif</option>
        </select>
        <button type="submit" class="btn btn-primary">Filter</button>
        <a href="dashboard_admin.php" class="btn btn-secondary ml-2">Reset</a>
    </form>

    <!-- Tabel Pengguna -->
    <h4>Daftar Pengguna</h4>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Lengkap</th>
                <th>Username</th>
                <th>Email</th>
                <th>Role</th>
                <th>Status</th>
                <th>Verifikasi</th>
                <th>KTP</th>
                <th>Surat Kepemilikan</th>
                <th>KTA</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php mysqli_data_seek($result_pengguna, 0); // Pastikan cursor result set ke awal lagi ?>
            <?php if (mysqli_num_rows($result_pengguna) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result_pengguna)): 
                    // Pastikan jika ktp, surat_kepemilikan, kta tidak empty maka prefix dengan ../uploads/
                    $ktp_path = !empty($row['ktp']) ? "../uploads/" . htmlspecialchars($row['ktp']) : "";
                    $sk_path = !empty($row['surat_kepemilikan']) ? "../uploads/" . htmlspecialchars($row['surat_kepemilikan']) : "";
                    $kta_path = !empty($row['kta']) ? "../uploads/" . htmlspecialchars($row['kta']) : "";
                ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['fullname']); ?></td>
                        <td><?php echo htmlspecialchars($row['username']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo ucfirst($row['role']); ?></td>
                        <td>
                            <?php if ($row['status'] == 'Aktif'): ?>
                                <span class="badge badge-success">Aktif</span>
                            <?php else: ?>
                                <span class="badge badge-secondary">Nonaktif</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($row['verified'] == 1): ?>
                                <span class="badge badge-success">Terverifikasi</span>
                            <?php else: ?>
                                <?php if($row['role'] != 'customer'): // Customer auto verified
                                    ?>
                                    <a href="dashboard_admin.php?verify_user=<?php echo $row['id']; ?>" class="btn btn-info btn-sm">Verifikasi</a>
                                <?php else: ?>
                                    <span class="badge badge-success">Otomatis</span>
                                <?php endif; ?>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($ktp_path): ?>
                                <img src="<?php echo $ktp_path; ?>" alt="KTP" class="img-thumbnail" data-toggle="modal" data-target="#modalImage" data-image="<?php echo $ktp_path; ?>">
                            <?php else: ?>
                                Tidak ada
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($sk_path): ?>
                                <img src="<?php echo $sk_path; ?>" alt="Surat Kepemilikan" class="img-thumbnail" data-toggle="modal" data-target="#modalImage" data-image="<?php echo $sk_path; ?>">
                            <?php else: ?>
                                Tidak ada
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($kta_path): ?>
                                <img src="<?php echo $kta_path; ?>" alt="KTA" class="img-thumbnail" data-toggle="modal" data-target="#modalImage" data-image="<?php echo $kta_path; ?>">
                            <?php else: ?>
                                Tidak ada
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($row['status'] == 'Aktif'): ?>
                                <a href="dashboard_admin.php?suspend_user=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Nonaktifkan</a>
                            <?php else: ?>
                                <a href="dashboard_admin.php?activate_user=<?php echo $row['id']; ?>" class="btn btn-success btn-sm">Aktifkan</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="11" class="text-center">Tidak ada pengguna ditemukan.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- Modal Preview Gambar -->
    <div class="modal fade" id="modalImage" tabindex="-1" aria-labelledby="modalImageLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalImageLabel">Gambar</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body text-center">
                    <img src="" id="modalImagePreview" class="img-fluid" alt="Gambar Preview">
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).on('click', '.img-thumbnail', function () {
        const imageUrl = $(this).data('image');
        $('#modalImagePreview').attr('src', imageUrl);
    });
</script>
</body>
</html>
