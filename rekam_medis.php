<?php
session_start();
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/models/BaseModel.php';
require_once __DIR__ . '/models/PatientModel.php'; // Opsional jika butuh data pasien

// Proteksi: Cek apakah sudah login (Admin atau Dokter biasanya yang boleh liat)
if (!isset($_SESSION['role'])) {
    header("Location: login.php");
    exit();
}

$db = Database::getInstance()->getConnection();

// Query mengambil semua data janji temu yang statusnya 'completed' (Rekam Medis)
$query = "SELECT a.*, p.name as patient_name, d.name as doctor_name 
          FROM appointments a 
          JOIN patients p ON a.patient_id = p.id 
          JOIN doctors d ON a.doctor_id = d.id 
          WHERE a.status = 'completed' 
          ORDER BY a.date DESC";

$stmt = $db->prepare($query);
$stmt->execute();
$records = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Rekam Medis - KlinikCare</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .container { max-width: 1000px; margin: 30px auto; padding: 20px; background: #fff; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border-bottom: 1px solid #eee; text-align: left; }
        th { background: #2c3e50; color: white; }
        .badge { background: #27ae60; color: white; padding: 4px 8px; border-radius: 4px; font-size: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <a href="dashboard_admin.php" style="text-decoration:none;">← Kembali</a>
        <h2>Laporan Hasil Kunjungan (Rekam Medis)</h2>
        <p>Menampilkan seluruh data pasien yang telah selesai diperiksa.</p>

        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Nama Pasien</th>
                    <th>Dokter</th>
                    <th>Keluhan</th>
                    <th>Diagnosa / Obat</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($records)): ?>
                    <tr><td colspan="6" style="text-align:center;">Belum ada riwayat pemeriksaan.</td></tr>
                <?php else: ?>
                    <?php foreach ($records as $row): ?>
                    <tr>
                        <td><?= date('d/m/Y', strtotime($row['date'])) ?></td>
                        <td><b><?= htmlspecialchars($row['patient_name']) ?></b></td>
                        <td>dr. <?= htmlspecialchars($row['doctor_name']) ?></td>
                        <td><small><?= htmlspecialchars($row['complaint']) ?></small></td>
                        <td>
                            <i><?= htmlspecialchars($row['diagnosis'] ?? 'Belum diisi') ?></i><br>
                            <small>Resep: <?= htmlspecialchars($row['prescription'] ?? '-') ?></small>
                        </td>
                        <td><span class="badge">Selesai</span></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>