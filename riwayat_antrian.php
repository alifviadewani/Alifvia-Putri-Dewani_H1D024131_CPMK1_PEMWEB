<?php
require_once 'config/Database.php';
require_once 'classes/Auth.php';

Auth::checkRole(['pasien']);

$db = Database::getInstance()->getConnection();

$stmt_p = $db->prepare("SELECT id FROM patients WHERE user_id = ?");
$stmt_p->execute([$_SESSION['user_id']]);
$patient = $stmt_p->fetch(PDO::FETCH_ASSOC);

if (!$patient) {
    echo "<script>alert('Silakan lengkapi profil terlebih dahulu!'); window.location='profil_pasien.php';</script>";
    exit;
}

$patient_id = $patient['id'];

$query = "SELECT a.*, d.name as doctor_name, d.specialization 
          FROM appointments a 
          JOIN doctors d ON a.doctor_id = d.id 
          WHERE a.patient_id = ? 
          ORDER BY a.date DESC, a.queue_number DESC";

$stmt_a = $db->prepare($query);
$stmt_a->execute([$patient_id]);
$antrian = $stmt_a->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Antrian - KlinikCare</title>
    <style>
        body { background: #f4f7f6; font-family: 'Segoe UI', sans-serif; margin: 0; padding: 20px; }
        .container { max-width: 900px; margin: auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #eee; margin-bottom: 20px; padding-bottom: 10px; }
        h2 { color: #2c3e50; margin: 0; font-size: 20px; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #f8f9fa; color: #666; text-align: left; padding: 12px; border-bottom: 2px solid #eee; font-size: 13px; }
        td { padding: 12px; border-bottom: 1px solid #eee; font-size: 14px; color: #333; }
        
        .badge { padding: 4px 8px; border-radius: 4px; font-size: 11px; font-weight: bold; }
        .badge-pending { background: #fff3cd; color: #856404; }
        .badge-completed { background: #d4edda; color: #155724; }
        
        .btn-ticket { 
            background: #3498db; 
            color: white; 
            text-decoration: none; 
            padding: 6px 12px; 
            border-radius: 5px; 
            font-size: 12px; 
            font-weight: bold;
            display: inline-block;
        }
        .btn-ticket:hover { background: #2980b9; }
        
        .no-data { text-align: center; padding: 40px; color: #999; }
        .btn-back { text-decoration: none; color: #3498db; font-weight: bold; font-size: 14px; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h2>Riwayat Antrian Saya</h2>
        <a href="dashboard_pasien.php" class="btn-back"> Kembali</a>
    </div>

    <?php if (count($antrian) > 0): ?>
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>No</th>
                <th>Dokter</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($antrian as $row): ?>
            <tr>
                <td><?= date('d/m/Y', strtotime($row['date'])) ?></td>
                <td><b style="color: #3498db;">#<?= $row['queue_number'] ?></b></td>
                <td>
                    <strong><?= htmlspecialchars($row['doctor_name']) ?></strong><br>
                    <small style="color: #888;"><?= htmlspecialchars($row['specialization']) ?></small>
                </td>
                <td>
                    <?php if ($row['status'] == 'pending'): ?>
                        <span class="badge badge-pending">Menunggu</span>
                    <?php else: ?>
                        <span class="badge badge-completed">Selesai</span>
                    <?php endif; ?>
                </td>
                <td>
                    <a href="cetak_antrian.php?id=<?= $row['id'] ?>" class="btn-ticket">
                        Lihat Tiket
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
        <div class="no-data">
            <p>Belum ada antrian. <a href="ambil_antrian.php" style="color:#3498db">Ambil sekarang?</a></p>
        </div>
    <?php endif; ?>
</div>

</body>
</html>