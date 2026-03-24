<?php
session_start();

require_once __DIR__ . '/config/Database.php';    

require_once __DIR__ . '/models/BaseModel.php';   
require_once __DIR__ . '/models/PatientModel.php'; 

include 'config.php'; 

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $patientModel = new PatientModel();
    
    if ($patientModel->delete($id)) {
        header("Location: dashboard_admin.php?status=sukses_hapus");
    } else {
        echo "Gagal menghapus data.";
    }
}