<?php
session_start();
include 'config.php';
include 'models/BaseModel.php';
include 'models/PatientModel.php';

$id = $_GET['id'];
$patientModel = new PatientModel();
$patient = $patientModel->getById($id); 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    
    header("Location: dashboard_admin.php?status=edit_ok");
}
?>
<!DOCTYPE html>
<html>
<head><title>Edit Pasien</title></head>
<body style="font-family: sans-serif; padding: 50px;">
    <h2>Edit Data Pasien</h2>
    <form method="POST">
        Nama: <input type="text" name="name" value="<?= $patient['name'] ?>"><br><br>
        Telepon: <input type="text" name="phone" value="<?= $patient['phone'] ?>"><br><br>
        <button type="submit">Simpan Perubahan</button>
        <a href="dashboard_admin.php">Batal</a>
    </form>
</body>
</html>