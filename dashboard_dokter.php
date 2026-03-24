<?php
require_once 'config/Database.php';
require_once 'classes/Auth.php';

Auth::checkRole(['dokter']);

$db = Database::getInstance()->getConnection();
$doctor_user_id = $_SESSION['user_id'];

$stmt_doc = $db->prepare("SELECT id, name, specialization FROM doctors WHERE user_id = ?");
$stmt_doc->execute([$doctor_user_id]);
$doctor = $stmt_doc->fetch(PDO::FETCH_ASSOC);

if (!$doctor) {
    die("<div class='container'><h2>Akses Ditolak</h2><p>Data profil dokter belum dikonfigurasi. <a href='logout.php'>Logout</a></p></div>");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['aksi_panggil'])) {
    $appt_id = $_POST['appointment_id'];
    
    
    $stmt_upd = $db->prepare("UPDATE appointments SET status = 'completed' WHERE id = ?");
    if ($stmt_upd->execute([$appt_id])) {
        $_SESSION['flash'] = "Pasien berhasil diselesaikan!";
        header("Location: dashboard_dokter.php");
        exit;
    }
}

$today = date('Y-m-d');

$query_today = "SELECT a.*, p.name as patient_name 
                FROM appointments a 
                JOIN patients p ON a.patient_id = p.id 
                WHERE a.doctor_id = :doc_id 
                AND a.date = :today 
                ORDER BY a.queue_number ASC";
$stmt_today = $db->prepare($query_today);
$stmt_today->execute(['doc_id' => $doctor['id'], 'today' => $today]);
$antrian_sekarang = $stmt_today->fetchAll(PDO::FETCH_ASSOC);

$query_history = "SELECT a.date, p.name as patient_name, a.queue_number, a.status, a.complaint 
                  FROM appointments a 
                  JOIN patients p ON a.patient_id = p.id 
                  WHERE a.doctor_id = :doc_id 
                  AND a.date BETWEEN DATE_SUB(NOW(), INTERVAL 30 DAY) AND NOW()
                  ORDER BY a.date DESC, a.queue_number DESC";
$stmt_hist = $db->prepare($query_history);
$stmt_hist->execute(['doc_id' => $doctor['id']]);
$history = $stmt_hist->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Dokter</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .badge { padding: 5px 10px; border-radius: 4px; font-size: 11px; font-weight: bold; text-transform: uppercase; }
        .badge-pending { background: #ffeaa7; color: #d63031; }
        .badge-success { background: #d4edda; color: #155724; }
        .btn-panggil { background: #3498db; color: white; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer; font-weight: bold; }
        .flash { background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 15px; text-align: center; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        th, td { padding: 12px; border-bottom: 1px solid #eee; text-align: left; }
        th { background: #f8f9fa; }
    </style>
</head>
<body>
    <div class="container">
        <div class="nav">
            <div>
                <h2>Dashboard Dokter</h2>
                <p>dr. <?= htmlspecialchars($doctor['name']) ?> (<?= htmlspecialchars($doctor['specialization']) ?>)</p>
            </div>
            <a href="logout.php" class="btn-logout">Logout</a>
        </div>

        <hr>

        <?php if (isset($_SESSION['flash'])): ?>
            <div class="flash"><?= $_SESSION['flash']; unset($_SESSION['flash']); ?></div>
        <?php endif; ?>

        <h3><span style="color: #3498db;">●</span> Antrian Pasien Hari Ini</h3>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Pasien</th>
                    <th>Keluhan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($antrian_sekarang)): ?>
                    <tr><td colspan="5" style="text-align:center; color: #999;">Tidak ada antrian untuk hari ini.</td></tr>
                <?php else: ?>
                    <?php foreach ($antrian_sekarang as $row): ?>
                    <tr>
                        <td><b>#<?= $row['queue_number'] ?></b></td>
                        <td><?= htmlspecialchars($row['patient_name']) ?></td>
                        <td><?= htmlspecialchars($row['complaint']) ?></td>
                        <td>
                            <?php if ($row['status'] == 'pending'): ?>
                                <span class='badge badge-pending'>Menunggu</span>
                            <?php else: ?>
                                <span class='badge badge-success'>Selesai</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($row['status'] == 'pending'): ?>
                                <form method="POST">
                                    <input type="hidden" name="appointment_id" value="<?= $row['id'] ?>">
                                    <button type="submit" name="aksi_panggil" class="btn-panggil">Panggil & Selesai</button>
                                </form>
                            <?php else: ?>
                                <span style="color: #27ae60; font-size: 13px;">✔ Selesai</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <h3>Riwayat Kunjungan Pasien (30 Hari Terakhir)</h3>
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Nama Pasien</th>
                    <th>No. Antri</th>
                    <th>Keluhan</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($history)): ?>
                    <tr><td colspan="5" style="text-align:center;">Belum ada riwayat.</td></tr>
                <?php else: ?>
                    <?php foreach ($history as $row): ?>
                    <tr>
                        <td><?= date('d M Y', strtotime($row['date'])) ?></td>
                        <td><?= htmlspecialchars($row['patient_name']) ?></td>
                        <td><span class="badge" style="background: #eee; color: #333;"><?= $row['queue_number'] ?></span></td>
                        <td><small><?= htmlspecialchars($row['complaint']) ?></small></td>
                        <td>
                            <?php 
                                $status_class = ($row['status'] == 'completed') ? 'badge-success' : 'badge-pending';
                                echo "<span class='badge $status_class'>" . ucfirst($row['status']) . "</span>";
                            ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <div style="margin-top: 30px;">
            <button onclick="window.location.href='periksa_pasien.php'">Input Rekam Medis Manual</button>
        </div>
    </div>
</body>
</html>