<?php
require_once 'BaseModel.php';

class PatientModel extends BaseModel {
    protected $table = 'patients';

    public function validateNIK($nik, $dob) {
        if (strlen($nik) !== 16) return false;

        $nik_date = substr($nik, 6, 2);
        $dob_day = date('d', strtotime($dob));

        return (intval($nik_date) % 40 == intval($dob_day) % 40);
    }

    public function searchPatient($keyword) {
        $query = "SELECT * FROM patients WHERE name LIKE :key OR nik LIKE :key";
        $stmt = $this->db->prepare($query);
        $stmt->execute(['key' => "%$keyword%"]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function delete($id) {

        $sql = "DELETE FROM patients WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}