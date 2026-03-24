<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'dokter') {
    header("Location: login.php"); exit();
}

include 'config.php';

$appointment_id = mysqli_real_escape_string($conn, $_GET['id']);

$sql = "SELECT a.*, p.name as nama_pasien, p.id as patient_id 
        FROM appointments a 
        JOIN patients p ON a.patient_id = p.id 
        WHERE a.id = '$appointment_id'";
$result = mysqli_query($conn, $sql);
$data = mysqli_fetch_assoc($result);

if (isset($_POST['simpan_pemeriksaan'])) {
    $patient_id = $data['patient_id'];
    $doctor_id  = $data['doctor_id'];
    $diagnosis  = mysqli_real_escape_string($conn, $_POST['diagnosis']);
    $notes      = mysqli_real_escape_string($conn, $_POST['notes']); 
    $date       = date('Y-m-d');

    $query_record = "INSERT INTO medical_records (patient_id, doctor_id, diagnosis, notes, date) 
                     VALUES ('$patient_id', '$doctor_id', '$diagnosis', '$notes', '$date')";

    $query_update_status = "UPDATE appointments SET status = 'completed' WHERE id = '$appointment_id'";

    if (mysqli_query($conn, $query_record) && mysqli_query($conn, $query_update_status)) {
        header("Location: dashboard_dokter.php?status=selesai");
        exit();
    } else {
        die("Gagal memproses data: " . mysqli_error($conn));
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pemeriksaan Pasien - KlinikCare</title>
    <style>
        body { background: #f4f7f6; font-family: sans-serif; margin: 0; padding: 20px; }
        .card { background: white; max-width: 600px; margin: auto; padding: 25px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .header { border-bottom: 2px solid #eee; margin-bottom: 20px; padding-bottom: 10px; }
        label { display: block; font-weight: bold; margin-bottom: 8px; font-size: 14px; }
        textarea, input { width: 100%; padding: 12px; margin-bottom: 20px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
        .btn-save { background: #00b894; color: white; border: none; padding: 15px; width: 100%; border-radius: 6px; cursor: pointer; font-weight: bold; }
        .patient-info { background: #e1f5fe; padding: 15px; border-radius: 6px; margin-bottom: 20px; font-size: 14px; }
    </style>
</head>
<body>

<div class="card">
    <div class="header">
        <h2 style="margin:0; color: #2c3e50;">Form Pemeriksaan</h2>
    </div>

    <div class="patient-info">
        <strong>Pasien:</strong> <?= htmlspecialchars($data['nama_pasien']); ?><br>
        <strong>Tanggal:</strong> <?= date('d M Y'); ?>
    </div>

    <form method="POST">
        <label>Keluhan & Diagnosa:</label>
        <textarea name="diagnosis" rows="4" placeholder="Contoh: Demam tinggi, gejala flu..." required></textarea>

        <label>Resep Obat / Catatan Medis:</label>
        <textarea name="notes" rows="4" placeholder="Contoh: Paracetamol 500mg 3x1..." required></textarea>

        <button type="submit" name="simpan_pemeriksaan" class="btn-save">Selesaikan & Simpan Rekam Medis</button>
        <a href="dashboard_dokter.php" style="display:block; text-align:center; margin-top:15px; color:#636e72; text-decoration:none; font-size:13px;">Batal</a>
    </form>
</div>

</body>
</html>