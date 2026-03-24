<?php
require_once 'config/Database.php';

header('Content-Type: application/json');

$db = Database::getInstance()->getConnection();

if (isset($_GET['specialization'])) {
    $spec = $_GET['specialization'];
  
    $stmt = $db->prepare("SELECT id, name FROM doctors WHERE specialization = ?");
    $stmt->execute([$spec]);
    $doctors = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($doctors);
} else {
    echo json_encode([]);
}