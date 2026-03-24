<?php
require_once 'config/Database.php';
require_once 'classes/Auth.php';

Auth::checkRole(['pasien']);
$db = Database::getInstance()->getConnection();

if (!isset($_GET['id'])) {
    header("Location: dashboard_pasien.php");
    exit;
}

$appointment_id = $_GET['id'];

$query = "SELECT a.*, d.name as doctor_name, d.specialization, p.name as patient_name 
          FROM appointments a 
          JOIN doctors d ON a.doctor_id = d.id 
          JOIN patients p ON a.patient_id = p.id
          WHERE a.id = ?";
$stmt = $db->prepare($query);
$stmt->execute([$appointment_id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$data) { die("Data antrian tidak ditemukan."); }

$qrcode_text = "ID:" . $data['id'] . "|NO:" . $data['queue_number'] . "|DR:" . $data['doctor_name'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Antrian #<?= $data['queue_number'] ?></title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <style>
        body { background: #eee; font-family: 'Courier New', Courier, monospace; display: flex; justify-content: center; padding: 20px; }
        .ticket { background: white; width: 300px; padding: 20px; border: 1px dashed #000; text-align: center; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .clinic-name { font-size: 20px; font-weight: bold; margin-bottom: 5px; }
        .line { border-top: 1px dashed #000; margin: 10px 0; }
        .number { font-size: 60px; font-weight: bold; margin: 5px 0; }
        #qrcode { display: flex; justify-content: center; margin: 15px 0; }
        .btn-group { margin-top: 20px; }
        .btn { padding: 8px 15px; cursor: pointer; border: none; border-radius: 4px; font-family: sans-serif; text-decoration: none; font-size: 12px; }
        .btn-print { background: #333; color: white; }
        .btn-back { background: #ddd; color: #333; }
        @media print { .btn-group { display: none; } body { background: white; padding: 0; } .ticket { box-shadow: none; border: 1px solid #000; } }
    </style>
</head>
<body>

<div class="ticket">
    <div class="clinic-name">KLINIK CARE</div>
    <div style="font-size: 12px;">Jl. Kesehatan No. 123, Purworejo</div>
    <div class="line"></div>
    
    <div style="font-size: 14px;">NOMOR ANTRIAN</div>
    <div class="number"><?= $row['queue_number'] ?? $data['queue_number'] ?></div>
    
    <div style="text-align: left; font-size: 12px; line-height: 1.5;">
        Tanggal : <?= date('d/m/Y', strtotime($data['date'])) ?><br>
        Pasien  : <?= htmlspecialchars($data['patient_name']) ?><br>
        Dokter  : <?= htmlspecialchars($data['doctor_name']) ?><br>
        Spec    : <?= htmlspecialchars($data['specialization']) ?>
    </div>
    
    <div class="line"></div>
    
    <div id="qrcode"></div>
    <div style="font-size: 10px; color: #666;"><?= $qrcode_text ?></div>
    
    <div class="line"></div>
    <p style="font-size: 11px;">Harap datang 15 menit sebelum<br>jadwal pemeriksaan.</p>
    
    <div class="btn-group">
        <button class="btn btn-print" onclick="window.print()">Cetak Struk</button>
        <a href="dashboard_pasien.php" class="btn btn-back">Kembali</a>
    </div>
</div>

<script>
    
    new QRCode(document.getElementById("qrcode"), {
        text: "<?= $qrcode_text ?>",
        width: 128,
        height: 128,
        colorDark : "#000000",
        colorLight : "#ffffff",
        correctLevel : QRCode.CorrectLevel.H
    });
</script>

</body>
</html>