<?php
require_once __DIR__ . '/../../Config/Database.php';

class UserModel {
    private $db;
    private $table = 'users';

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function getUserByNIP($nip) {
        $nip = $this->db->real_escape_string($nip);
        $query = "SELECT * FROM {$this->table} WHERE nip = '$nip' LIMIT 1";
        $result = $this->db->query($query);
        
        if ($result && $result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        return null;
    }

    public function getAllUsers() {
        $query = "SELECT * FROM {$this->table} ORDER BY role, nama";
        $result = $this->db->query($query);
        
        $users = [];
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }
        return $users;
    }

    public function getUserById($id) {
        $id = (int)$id;
        $query = "SELECT * FROM {$this->table} WHERE id = $id LIMIT 1";
        $result = $this->db->query($query);
        
        if ($result && $result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        return null;
    }

    public function createUser($data) {
        $nip = $this->db->real_escape_string($data['nip']);
        $nama = $this->db->real_escape_string($data['nama']);
        $password = $this->db->real_escape_string($data['password']); // tanpa hash
        $role = $this->db->real_escape_string($data['role']);
        
        $query = "INSERT INTO {$this->table} (nip, nama, password, role) 
                  VALUES ('$nip', '$nama', '$password', '$role')";
        
        return $this->db->query($query);
    }

    public function updateUser($id, $data) {
        $id = (int)$id;
        $nip = $this->db->real_escape_string($data['nip']);
        $nama = $this->db->real_escape_string($data['nama']);
        $role = $this->db->real_escape_string($data['role']);
        
        $query = "UPDATE {$this->table} SET 
                  nip = '$nip', 
                  nama = '$nama', 
                  role = '$role'";

        if (!empty($data['password'])) {
            $password = $this->db->real_escape_string($data['password']); // tanpa hash
            $query .= ", password = '$password'";
        }
        
        $query .= " WHERE id = $id";
        
        return $this->db->query($query);
    }

    public function deleteUser($id) {
        $id = (int)$id;
        $query = "DELETE FROM {$this->table} WHERE id = $id";
        return $this->db->query($query);
    }
}
?>
