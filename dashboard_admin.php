<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php"); 
    exit();
}

include 'config.php'; 

$tgl_sekarang = date('Y-m-d');

$search = "";
if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    
    $query_pasien = "SELECT * FROM patients 
                     WHERE name LIKE '%$search%' 
                     OR nik LIKE '%$search%' 
                     ORDER BY name ASC";
} else {
    
    $query_pasien = "SELECT * FROM patients ORDER BY id DESC LIMIT 10"; 
}
$result_pasien = mysqli_query($conn, $query_pasien);

$count_pasien = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM patients"));
$count_dokter = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM doctors"));

$sql_antrian_hari_ini = "SELECT id FROM appointments WHERE date LIKE '$tgl_sekarang%'";
$count_antrian = mysqli_num_rows(mysqli_query($conn, $sql_antrian_hari_ini));

$query_live = "SELECT a.*, p.name as patient_name, d.name as doctor_name 
               FROM appointments a
               JOIN patients p ON a.patient_id = p.id
               JOIN doctors d ON a.doctor_id = d.id
               WHERE a.date LIKE '$tgl_sekarang%'
               ORDER BY a.queue_number ASC";
$result_live = mysqli_query($conn, $query_live);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - KlinikCare</title>
    <style>
        body { background-color: #f4f7f6; margin: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .navbar { background: #2c3e50; color: white; padding: 15px 40px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .navbar a { color: #ecf0f1; text-decoration: none; margin-left: 20px; font-weight: bold; font-size: 14px; }
        
        .container { max-width: 1200px; margin: 30px auto; padding: 0 20px; }
        
        .stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); border-top: 5px solid #3498db; }
        .stat-card h3 { margin: 0; color: #7f8c8d; font-size: 13px; text-transform: uppercase; letter-spacing: 1px; }
        .stat-card p { margin: 10px 0 0; font-size: 32px; font-weight: bold; color: #2c3e50; }
        
        .main-card { background: white; border-radius: 10px; padding: 25px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); margin-bottom: 30px; }
        .header-flex { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 15px; }
        .section-title { border-left: 5px solid #3498db; padding-left: 15px; font-weight: bold; font-size: 18px; color: #2c3e50; }

        .search-box { display: flex; gap: 5px; }
        .search-box input { padding: 10px 15px; border: 1px solid #ddd; border-radius: 5px 0 0 5px; width: 250px; outline: none; }
        .btn-search { background: #3498db; color: white; border: none; padding: 10px 20px; border-radius: 0 5px 5px 0; cursor: pointer; font-weight: bold; }
        .btn-search:hover { background: #2980b9; }

        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 14px; text-align: left; border-bottom: 1px solid #eee; font-size: 14px; }
        th { background: #f8f9fa; color: #333; font-weight: 600; }
        
        .badge { padding: 5px 10px; border-radius: 4px; font-size: 11px; font-weight: bold; text-transform: uppercase; }
        .bg-blue { background: #e1f5fe; color: #0288d1; }
        .bg-green { background: #d4edda; color: #155724; }
        .bg-orange { background: #fff3cd; color: #856404; }

        .btn-action { text-decoration: none; padding: 6px 12px; border-radius: 4px; font-size: 12px; font-weight: bold; display: inline-block; }
        .btn-edit { background: #f1c40f; color: white; margin-right: 5px; }
        .btn-delete { background: #e74c3c; color: white; }
        
        .empty-row { text-align: center; padding: 30px !important; color: #95a5a6; font-style: italic; }
    </style>
</head>
<body>

    <nav class="navbar">
        <div style="font-size: 20px; letter-spacing: 1px; font-weight: bold;">KLINIKCARE <span style="font-weight: 300;">ADMIN</span></div>
        <div>
            <a href="dashboard_admin.php">Dashboard</a>
            <a href="data_dokter.php">Data Dokter</a>
            <a href="logout.php" style="color: #e74c3c;">Keluar</a>
        </div>
    </nav>

    <div class="container">
        
        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Pasien</h3>
                <p><?= $count_pasien; ?></p>
            </div>
            <div class="stat-card" style="border-top-color: #9b59b6;">
                <h3>Total Dokter</h3>
                <p><?= $count_dokter; ?></p>
            </div>
            <div class="stat-card" style="border-top-color: #2ecc71;">
                <h3>Antrian Hari Ini</h3>
                <p><?= $count_antrian; ?></p>
            </div>
        </div>

        <div class="main-card" style="border-top: 4px solid #2ecc71;">
            <div class="header-flex">
                <div class="section-title">Antrian Pasien Aktif (<?= date('d M Y'); ?>)</div>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>No. Antri</th>
                        <th>Nama Pasien</th>
                        <th>Dokter Tujuan</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($result_live) > 0): ?>
                        <?php while($antri = mysqli_fetch_assoc($result_live)): ?>
                        <tr>
                            <td><b style="font-size: 16px; color: #2ecc71;">#<?= $antri['queue_number']; ?></b></td>
                            <td><?= htmlspecialchars($antri['patient_name']); ?></td>
                            <td>dr. <?= htmlspecialchars($antri['doctor_name']); ?></td>
                            <td>
                                <?php 
                                    $st = $antri['status'];
                                    $color = ($st == 'completed') ? 'bg-green' : 'bg-orange';
                                    echo "<span class='badge $color'>$st</span>";
                                ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="4" class="empty-row">Belum ada antrian yang terdaftar untuk hari ini.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="main-card">
            <div class="header-flex">
                <div class="section-title">Database Seluruh Pasien</div>
                
                <form class="search-box" method="GET" action="dashboard_admin.php">
                    <input type="text" name="search" placeholder="Cari Nama atau NIK..." value="<?= htmlspecialchars($search); ?>">
                    <button type="submit" class="btn-search">Cari Pasien</button>
                    <?php if($search): ?>
                        <a href="dashboard_admin.php" style="font-size: 12px; align-self: center; margin-left: 10px; color: #e74c3c;">Reset</a>
                    <?php endif; ?>
                </form>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>NIK</th>
                        <th>Nama Lengkap</th>
                        <th>Gender</th>
                        <th>No. Telepon</th>
                        <th style="text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($result_pasien) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($result_pasien)): ?>
                        <tr>
                            <td><span class="badge bg-blue"><?= htmlspecialchars($row['nik']); ?></span></td>
                            <td><b><?= htmlspecialchars($row['name']); ?></b></td>
                            <td><?= $row['gender']; ?></td>
                            <td><?= htmlspecialchars($row['phone']); ?></td>
                            <td style="text-align: center;">
                                <a href="edit_pasien.php?id=<?= $row['id']; ?>" class="btn-action btn-edit">Edit</a>
                                <a href="hapus_pasien.php?id=<?= $row['id']; ?>" class="btn-action btn-delete" onclick="return confirm('Yakin ingin menghapus data pasien ini?')">Hapus</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="empty-row">Data pasien tidak ditemukan. Pastikan Nama atau NIK benar.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>
</body>
</html>