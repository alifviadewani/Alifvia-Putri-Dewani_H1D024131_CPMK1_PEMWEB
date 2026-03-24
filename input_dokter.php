<?php
require_once __DIR__ . '/config/Database.php';    
require_once __DIR__ . '/models/BaseModel.php';   
require_once __DIR__ . '/models/DoctorModel.php'; 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $specialist = $_POST['specialist'];

    $doctorModel = new DoctorModel();
    if ($doctorModel->save($name, $specialist)) {
        header("Location: data_dokter.php?status=sukses");
    } else {
        echo "Gagal simpan data!";
    }
}