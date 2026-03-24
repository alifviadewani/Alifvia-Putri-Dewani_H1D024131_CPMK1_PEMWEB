<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { 
    header("Location: login.php"); 
    exit(); 
}

include 'config.php'; 

if (isset($_POST['add_doctor'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $spec = mysqli_real_escape_string($conn, $_POST['specialization']);
    
    
    $query = "INSERT INTO doctors (name, specialization) VALUES ('$name', '$spec')";
    
    if (mysqli_query($conn, $query)) {
        header("Location: data_dokter.php?status=tambah_sukses");
        exit();
    } else {
        $error_msg = mysqli_error($conn);
    }
}

if (isset($_GET['delete'])) {
    $id = mysqli_real_escape_string($conn, $_GET['delete']);
    mysqli_query($conn, "DELETE FROM doctors WHERE id = '$id'");
    header("Location: data_dokter.php?status=hapus_sukses");
    exit();
}

$doctors = mysqli_query($conn, "SELECT * FROM doctors ORDER BY name ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Dokter - KlinikCare</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; padding: 40px; margin: 0; }
        .container { max-width: 900px; margin: auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,0.08); }
        
        h2 { color: #2c3e50; margin-top: 0; }
        .btn-back { text-decoration: none; color: #6c5ce7; font-weight: bold; font-size: 14px; display: block; margin-bottom: 20px; }

        .form-box { background: #f9f9f9; padding: 20px; border-radius: 8px; border: 1px solid #eee; margin-bottom: 30px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-size: 13px; font-weight: bold; color: #7f8c8d; }
        input { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
        
        .btn { padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; transition: 0.3s; text-decoration: none; }
        .btn-add { background: #2ecc71; color: white; width: 100%; font-size: 16px; }
        .btn-add:hover { background: #27ae60; }
        .btn-del { background: #e74c3c; color: white; font-size: 12px; }

        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #34495e; color: white; padding: 15px; text-align: left; text-transform: uppercase; font-size: 12px; letter-spacing: 1px; }
        td { padding: 15px; border-bottom: 1px solid #eee; color: #333; }
        tr:hover { background: #fcfcfc; }

        .alert { padding: 10px; border-radius: 5px; margin-bottom: 20px; font-size: 14px; text-align: center; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
    </style>
</head>
<body>

<div class="container">
    <a href="dashboard_admin.php" class="btn-back">← Kembali ke Dashboard</a>
    
    <h2>Manajemen Data Dokter</h2>

    <?php if(isset($_GET['status'])): ?>
        <div class="alert alert-success">
            <?= ($_GET['status'] == 'tambah_sukses') ? "Data dokter berhasil ditambahkan!" : "Data dokter berhasil dihapus!"; ?>
        </div>
    <?php endif; ?>

    <div class="form-box">
        <form method="POST">
            <h4 style="margin-top:0; color:#2c3e50;">Tambah Dokter Baru</h4>
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name" placeholder="Contoh: dr. Andi Saputra, Sp.G" required>
            </div>
            <div class="form-group">
                <label>Spesialisasi</label>
                <input type="text" name="specialization" placeholder="Contoh: Gigi / Anak / Umum" required>
            </div>
            <button type="submit" name="add_doctor" class="btn btn-add">+ Simpan Dokter</button>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>Nama Dokter</th>
                <th>Spesialisasi</th>
                <th style="text-align: center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if(mysqli_num_rows($doctors) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($doctors)): ?>
                <tr>
                    <td><b style="color: #2c3e50;"><?= htmlspecialchars($row['name']); ?></b></td>
                    <td><span style="color: #7f8c8d;"><?= htmlspecialchars($row['specialization']); ?></span></td>
                    <td style="text-align: center;">
                        <a href="data_dokter.php?delete=<?= $row['id']; ?>" class="btn btn-del" onclick="return confirm('Apakah Anda yakin ingin menghapus data dokter ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="3" style="text-align:center; color: #95a5a6; padding: 40px;">Belum ada data dokter.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>