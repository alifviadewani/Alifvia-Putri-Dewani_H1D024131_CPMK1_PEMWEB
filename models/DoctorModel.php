<?php
class DoctorModel extends BaseModel {
    public function __construct() {
        parent::__construct();
        $this->table = 'doctors'; 
    }

    public function save($name, $specialist) {
        $query = "INSERT INTO {$this->table} (name, specialist) VALUES (:name, :specialist)";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([
            ':name' => $name,
            ':specialist' => $specialist
        ]);
    }
}