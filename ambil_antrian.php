<?php
require_once 'config/Database.php';
require_once 'classes/Auth.php';
require_once 'classes/Patient.php';

Auth::checkRole(['pasien']);

$db = Database::getInstance()->getConnection();

$stmt_p = $db->prepare("SELECT id FROM patients WHERE user_id = ?");
$stmt_p->execute([$_SESSION['user_id']]);
$patient = $stmt_p->fetch(PDO::FETCH_ASSOC);

if (!$patient) {
    die("Profil pasien belum diatur. Silakan hubungi admin.");
}

$stmt_spec = $db->query("SELECT DISTINCT specialization FROM doctors");
$specializations = $stmt_spec->fetchAll(PDO::FETCH_COLUMN);

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_antrian'])) {
    $doctor_id = $_POST['doctor_id'];
    $complaint = $_POST['complaint'];
    $today = date('Y-m-d');

    $stmt_q = $db->prepare("SELECT MAX(queue_number) as last_q FROM appointments WHERE doctor_id = ? AND date = ?");
    $stmt_q->execute([$doctor_id, $today]);
    $last_queue = $stmt_q->fetch(PDO::FETCH_ASSOC)['last_q'] ?? 0;
    $new_queue = $last_queue + 1;

    $stmt_ins = $db->prepare("INSERT INTO appointments (patient_id, doctor_id, date, queue_number, status, complaint) VALUES (?, ?, ?, ?, 'pending', ?)");
    
    if ($stmt_ins->execute([$patient['id'], $doctor_id, $today, $new_queue, $complaint])) {
        
        $last_id = $db->lastInsertId(); 
        
        $_SESSION['flash'] = "Berhasil mengambil antrian! Nomor Anda: " . $new_queue;
        
        
        header("Location: cetak_antrian.php?id=" . $last_id);
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ambil Antrian - KlinikCare</title>
    <style>
        body { background: #f0f2f5; font-family: 'Segoe UI', sans-serif; margin: 0; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .form-card { background: white; border-radius: 12px; padding: 25px; width: 100%; max-width: 400px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .header-title { border-left: 4px solid #3498db; padding-left: 12px; margin-bottom: 20px; }
        .header-title h3 { margin: 0; color: #2c3e50; font-size: 18px; }
        .form-label { display: block; font-weight: 600; margin-bottom: 5px; color: #555; font-size: 13px; }
        .form-control { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; margin-bottom: 15px; box-sizing: border-box; font-size: 14px; }
        .btn-submit { width: 100%; padding: 12px; background: #27ae60; color: white; border: none; border-radius: 6px; font-weight: bold; cursor: pointer; font-size: 14px; transition: 0.2s; }
        .btn-submit:hover { background: #219150; }
        .btn-back { display: block; text-align: center; margin-top: 15px; font-size: 12px; color: #888; text-decoration: none; }
    </style>
</head>
<body>

<div class="form-card">
    <div class="header-title">
        <h3>Ambil Antrian</h3>
    </div>

    <form method="POST">
        <label class="form-label">Layanan Spesialis</label>
        <select id="specialization" class="form-control" required onchange="fetchDoctors(this.value)">
            <option value="">-- Pilih Spesialis --</option>
            <?php foreach($specializations as $spec): ?>
                <option value="<?= htmlspecialchars($spec) ?>"><?= htmlspecialchars($spec) ?></option>
            <?php endforeach; ?>
        </select>

        <label class="form-label">Pilih Dokter</label>
        <select id="doctor_id" name="doctor_id" class="form-control" required>
            <option value="">-- Pilih Dokter Dulu --</option>
        </select>

        <label class="form-label">Keluhan</label>
        <textarea name="complaint" class="form-control" rows="3" placeholder="Apa yang Anda rasakan?" required></textarea>

        <button type="submit" name="submit_antrian" class="btn-submit">Ambil Nomor Antrian</button>
        <a href="dashboard_pasien.php" class="btn-back">Kembali ke Dashboard</a>
    </form>
</div>

<script>

function fetchDoctors(spec) {
    const doctorSelect = document.getElementById('doctor_id');
    
    if(spec === "") {
        doctorSelect.innerHTML = '<option value="">-- Pilih Dokter Dulu --</option>';
        return;
    }

    doctorSelect.innerHTML = '<option value="">Memuat...</option>';


    fetch('get_doctors.php?specialization=' + encodeURIComponent(spec))
        .then(response => {
            if (!response.ok) throw new Error("Gagal memuat data");
            return response.json();
        })
        .then(data => {
            doctorSelect.innerHTML = '<option value="">-- Pilih Dokter --</option>';
            data.forEach(doc => {
                let opt = document.createElement('option');
                opt.value = doc.id;
                opt.textContent = doc.name;
                doctorSelect.appendChild(opt);
            });
        })
        .catch(error => {
            console.error(error);
            doctorSelect.innerHTML = '<option value="">Gagal mengambil data</option>';
        });
}
</script>

</body>
</html>