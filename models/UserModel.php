<?php
class UserModel extends BaseModel {
    public function __construct() {
        parent::__construct();
        $this->table = 'users';
    }

    public function findByUsername($username) {
        $query = "SELECT * FROM {$this->table} WHERE username = :username";
        $stmt = $this->db->prepare($query);
        $stmt->execute(['username' => $username]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($username, $password, $role) {
        $query = "INSERT INTO {$this->table} (username, password, role) VALUES (:user, :pass, :role)";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([
            'user' => $username,
            'pass' => password_hash($password, PASSWORD_DEFAULT),
            'role' => $role
        ]);
    }
}