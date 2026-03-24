<?php
require_once 'BaseModel.php';

class AppointmentModel extends BaseModel {
    protected $table = 'appointments';

    public function generateQueueNumber($doctor_id) {
        $today = date('Y-m-d');
        $query = "SELECT COUNT(id) as total FROM appointments WHERE doctor_id = :doc AND date = :tgl";
        $stmt = $this->db->prepare($query);
        $stmt->execute(['doc' => $doctor_id, 'tgl' => $today]);
        $res = $stmt->fetch(PDO::FETCH_ASSOC);
        return $res['total'] + 1;
    }
}