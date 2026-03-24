<?php
session_start();
require_once 'config/Database.php';
require_once 'classes/Auth.php';

Auth::checkRole(['pasien']);

$db = Database::getInstance()->getConnection();
$user_id = $_SESSION['user_id'];

$stmt = $db->prepare("SELECT * FROM patients WHERE user_id = ?");
$stmt->execute([$user_id]);
$currentPatient = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$currentPatient) {
    header("Location: lengkapi_profil.php");
    exit();
}

$stmt_hist = $db->prepare("SELECT a.*, d.name as doctor_name 
                           FROM appointments a 
                           JOIN doctors d ON a.doctor_id = d.id 
                           WHERE a.patient_id = ? AND a.status = 'completed' 
                           ORDER BY a.date DESC LIMIT 5");
$stmt_hist->execute([$currentPatient['id']]);
$riwayat_medis = $stmt_hist->fetchAll(PDO::FETCH_ASSOC);

function displayFlash() {
    if (isset($_SESSION['flash'])) {
        echo "<div style='padding:15px; background:#dcfce7; color:#166534; border-radius:10px; margin-bottom:20px; text-align:center;'>
                " . $_SESSION['flash'] . "
              </div>";
        unset($_SESSION['flash']);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pasien - KlinikCare</title>
    <style>
        body { 
            background: linear-gradient(135deg, #5d8dbb, #2c3e50); 
            min-height: 100vh; margin: 0; font-family: 'Segoe UI', sans-serif; 
            display: flex; justify-content: center; align-items: center; padding: 20px;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 25px;
            padding: 40px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 900px;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 30px;
            border-bottom: 2px solid #f0f0f0;
            padding-bottom: 20px;
        }

        .welcome-text h2 { margin: 0; font-size: 28px; color: #2c3e50; }
        .welcome-text p { margin: 5px 0 0; color: #777; font-size: 15px; }

        .logout-btn {
            background: #ff7675; color: white; padding: 8px 15px; 
            border-radius: 8px; text-decoration: none; font-weight: bold; font-size: 13px;
            transition: 0.3s;
        }
        .logout-btn:hover { background: #d63031; }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .menu-item {
            background: #fff;
            padding: 25px 15px;
            border-radius: 20px;
            text-align: center;
            text-decoration: none;
            color: #333;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            transition: 0.3s;
            border: 1px solid #eee;
        }

        .menu-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            border-color: #3498db;
        }

        .icon { font-size: 35px; display: block; margin-bottom: 10px; }
        .menu-item strong { display: block; font-size: 16px; margin-bottom: 5px; color: #2c3e50; }
        .menu-item span { font-size: 11px; color: #999; }

        .record-section {
            margin-bottom: 30px;
        }
        .record-section h3 { color: #2c3e50; font-size: 20px; margin-bottom: 15px; }
        
        .record-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        .record-table th { background: #f8f9fa; padding: 15px; text-align: left; font-size: 13px; color: #7f8c8d; }
        .record-table td { padding: 15px; border-top: 1px solid #eee; font-size: 14px; }
        .diag-text { color: #2c3e50; font-weight: bold; }
        .prescription { color: #e74c3c; font-style: italic; font-size: 12px; }

        .info-banner {
            background: #f1f7fe;
            padding: 20px;
            border-radius: 15px;
            border-left: 5px solid #3498db;
        }
        .info-banner h4 { margin: 0 0 5px 0; color: #2c3e50; }
        .info-banner p { margin: 0; font-size: 13px; color: #666; line-height: 1.6; }
    </style>
</head>
<body>

    <div class="glass-card">
        <div class="header-content">
            <div class="welcome-text">
                <h2>Halo, <?= htmlspecialchars($currentPatient['name']) ?>!</h2>
                <p>NIK: <?= htmlspecialchars($currentPatient['nik']) ?> | Pasien Terverifikasi</p>
            </div>
            <a href="logout.php" class="logout-btn">Keluar</a>
        </div>

        <?php displayFlash(); ?>

        <div class="menu-grid">
            <a href="ambil_antrian.php" class="menu-item">
                <span class="icon">📅</span>
                <strong>Daftar Antrian</strong>
                <span>Ambil nomor antrian</span>
            </a>
            <a href="riwayat_antrian.php" class="menu-item">
                <span class="icon">🎟️</span>
                <strong>Tiket Saya</strong>
                <span>Cetak kartu & QR Code</span>
            </a>
            <a href="profil_pasien.php" class="menu-item">
                <span class="icon">👤</span>
                <strong>Profil Medis</strong>
                <span>Data diri & Rekam Medis</span>
            </a>
        </div>

        <div class="record-section">
            <h3>Hasil Kunjungan Terakhir</h3>
            <table class="record-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Dokter</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($riwayat_medis)): ?>
                        <tr>
                            <td colspan="3" style="text-align:center; color:#999; padding: 30px;">
                                Belum ada riwayat pemeriksaan selesai.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($riwayat_medis as $row): ?>
                        <tr>
                            <td><?= date('d/m/Y', strtotime($row['date'])) ?></td>
                            <td>dr. <?= htmlspecialchars($row['doctor_name']) ?></td>
                            <td>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="info-banner">
            <h4>Informasi Klinik</h4>
            <p>
                Jam Operasional: 08:00 - 21:00 WIB<br>
                Hasil diagnosa akan muncul otomatis setelah dokter menyelesaikan pemeriksaan.
            </p>
        </div>
    </div>

</body>
</html>