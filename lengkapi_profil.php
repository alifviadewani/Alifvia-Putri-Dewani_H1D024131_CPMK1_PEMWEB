<?php
session_start();
require_once 'config/Database.php';
require_once 'classes/Auth.php';
require_once 'classes/Patient.php';
require_once 'helpers.php';

Auth::checkRole(['pasien']);

$patientModel = new Patient();
$error = '';

if ($patientModel->findByUserId($_SESSION['user_id'])) {
    header("Location: dashboard_pasien.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $nik     = $_POST['nik'];
    $name    = $_POST['name'];
    $dob     = $_POST['dob'];
    $gender  = $_POST['gender'];
    $phone   = $_POST['phone'];
    $address = $_POST['address'];

    $isValid = $patientModel->validateNIK($nik, $dob, $gender);
    
    if ($isValid !== true) {
        $error = $isValid;
    } else {
        $data = [
            'user_id' => $_SESSION['user_id'],
            'nik'     => $nik,
            'name'    => $name,
            'dob'     => $dob,
            'gender'  => $gender,
            'phone'   => $phone,
            'address' => $address
        ];

        if ($patientModel->create($data)) {
            setFlash('success', 'Profil berhasil dilengkapi!');
            header("Location: dashboard_pasien.php");
            exit();
        } else {
            $error = "Terjadi kesalahan saat menyimpan data.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lengkapi Data Pasien - KlinikCare</title>
    <style>
        body { 
            background: linear-gradient(135deg, #5d8dbb, #2c3e50); 
            min-height: 100vh; margin: 0; font-family: 'Segoe UI', sans-serif; 
            display: flex; justify-content: center; padding: 40px 20px;
        }
        .form-card {
            background: white; border-radius: 15px; padding: 40px;
            width: 100%; max-width: 650px; box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .header-title {
            border-left: 5px solid #5d8dbb; padding-left: 15px;
            margin-bottom: 30px; color: #2c3e50;
        }
        .form-label { display: block; font-weight: bold; margin-bottom: 8px; color: #444; font-size: 14px; }
        .form-control {
            width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 8px;
            margin-bottom: 20px; box-sizing: border-box; font-size: 15px;
            transition: 0.3s;
        }
        .form-control:focus { border-color: #3498db; outline: none; box-shadow: 0 0 5px rgba(52,152,219,0.3); }
        
        .btn-submit {
            width: 100%; padding: 15px; background: #5d8dbb; color: white;
            border: none; border-radius: 10px; font-weight: bold; font-size: 16px;
            cursor: pointer; transition: 0.3s; margin-top: 10px;
        }
        .btn-submit:hover { background: #3498db; transform: translateY(-2px); }
        
        .alert { 
            background: #ffeaa7; color: #d63031; padding: 15px; 
            border-radius: 8px; margin-bottom: 25px; font-weight: bold; border-left: 5px solid #d63031;
        }
    </style>
</head>
<body>

<div class="form-card">
    <div class="header-title">
        <h2 style="margin:0;">Lengkapi Data Pasien</h2>
    </div>

    <?php if($error): ?>
        <div class="alert"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <label class="form-label">NIK (16 Digit) :</label>
        <input type="number" name="nik" class="form-control" 
               placeholder="Masukkan 16 digit NIK" 
               oninput="if (this.value.length > 16) this.value = this.value.slice(0, 16);" 
               required>

        <label class="form-label">Nama Lengkap :</label>
        <input type="text" name="name" class="form-control" placeholder="Nama Lengkap Anda" required>

        <div style="display: flex; gap: 20px;">
            <div style="flex: 1;">
                <label class="form-label">Tanggal Lahir :</label>
                <input type="date" name="dob" class="form-control" required>
            </div>
            <div style="flex: 1;">
                <label class="form-label">Jenis Kelamin :</label>
                <select name="gender" class="form-control" required>
                    <option value="">-- Pilih --</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>
        </div>

        <label class="form-label">Nomor HP :</label>
        <input type="text" name="phone" class="form-control" placeholder="08xxx" required>

        <label class="form-label">Alamat Lengkap :</label>
        <textarea name="address" class="form-control" rows="3" placeholder="Alamat Lengkap"></textarea>

        <button type="submit" class="btn-submit">Simpan Data Registrasi</button>
    </form>
</div>

</body>
</html>