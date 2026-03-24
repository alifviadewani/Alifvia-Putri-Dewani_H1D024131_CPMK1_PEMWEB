<?php

class Patient {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function findByUserId($user_id) {
        $stmt = $this->db->prepare("SELECT * FROM patients WHERE user_id = ?");
        $stmt->execute([$user_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function validateNIK($nik, $dob, $gender) {
        if (strlen($nik) !== 16) {
            return "NIK harus berjumlah 16 digit.";
        }
        
        return true;
    }

    public function create($data) {
        
        $sql = "INSERT INTO patients (user_id, nik, name, birth_date, gender, phone, address) 
                VALUES (:user_id, :nik, :name, :birth_date, :gender, :phone, :address)";

        $stmt = $this->db->prepare($sql);

        
        return $stmt->execute([
            ':user_id'    => $data['user_id'],
            ':nik'        => $data['nik'],
            ':name'       => $data['name'],
            ':birth_date' => $data['dob'],    
            ':gender'     => $data['gender'],
            ':phone'      => $data['phone'],
            ':address'    => $data['address']
        ]);
    }
} 