<?php
require_once __DIR__ . '/../../Config/Database.php';

class AbsensiModel {
    private $db;
    private $table = 'absensi';

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function getAllAbsensi() {
        $query = "SELECT a.*, u.nip, u.nama, u.role 
                  FROM {$this->table} a 
                  JOIN users u ON a.user_id = u.id 
                  ORDER BY a.tanggal DESC, u.nama";
        $result = $this->db->query($query);
        
        $absensi = [];
        while ($row = $result->fetch_assoc()) {
            $absensi[] = $row;
        }
        return $absensi;
    }

    public function getAbsensiByUserId($user_id) {
        $user_id = (int)$user_id;
        $query = "SELECT a.*, u.nip, u.nama 
                  FROM {$this->table} a 
                  JOIN users u ON a.user_id = u.id 
                  WHERE a.user_id = $user_id 
                  ORDER BY a.tanggal DESC";
        $result = $this->db->query($query);
        
        $absensi = [];
        while ($row = $result->fetch_assoc()) {
            $absensi[] = $row;
        }
        return $absensi;
    }

    public function getAbsensiById($id) {
        $id = (int)$id;
        $query = "SELECT a.*, u.nip, u.nama 
                  FROM {$this->table} a 
                  JOIN users u ON a.user_id = u.id 
                  WHERE a.id = $id LIMIT 1";
        $result = $this->db->query($query);
        
        if ($result && $result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        return null;
    }

    public function createAbsensi($data) {
        $user_id = (int)$data['user_id'];
        $tanggal = $this->db->real_escape_string($data['tanggal']);
        $jam_masuk = $this->db->real_escape_string($data['jam_masuk']);
        $jam_keluar = $this->db->real_escape_string($data['jam_keluar']);
        $keterangan = $this->db->real_escape_string($data['keterangan']);
        
        $query = "INSERT INTO {$this->table} (user_id, tanggal, jam_masuk, jam_keluar, keterangan) 
                  VALUES ($user_id, '$tanggal', '$jam_masuk', '$jam_keluar', '$keterangan')";
        
        return $this->db->query($query);
    }

    public function updateAbsensi($id, $data) {
        $id = (int)$id;
        $user_id = (int)$data['user_id'];
        $tanggal = $this->db->real_escape_string($data['tanggal']);
        $jam_masuk = $this->db->real_escape_string($data['jam_masuk']);
        $jam_keluar = $this->db->real_escape_string($data['jam_keluar']);
        $keterangan = $this->db->real_escape_string($data['keterangan']);
        
        $query = "UPDATE {$this->table} SET 
                  user_id = $user_id, 
                  tanggal = '$tanggal', 
                  jam_masuk = '$jam_masuk', 
                  jam_keluar = '$jam_keluar', 
                  keterangan = '$keterangan' 
                  WHERE id = $id";
        
        return $this->db->query($query);
    }

    public function deleteAbsensi($id) {
        $id = (int)$id;
        $query = "DELETE FROM {$this->table} WHERE id = $id";
        return $this->db->query($query);
    }

    public function getStatistikAbsensi($user_id = null) {
        $where = '';
        if ($user_id) {
            $user_id = (int)$user_id;
            $where = "WHERE user_id = $user_id";
        }
        
        $query = "SELECT 
                  COUNT(*) as total,
                  SUM(CASE WHEN keterangan = 'hadir' THEN 1 ELSE 0 END) as hadir,
                  SUM(CASE WHEN keterangan = 'sakit' THEN 1 ELSE 0 END) as sakit,
                  SUM(CASE WHEN keterangan = 'izin' THEN 1 ELSE 0 END) as izin,
                  SUM(CASE WHEN keterangan = 'alpha' THEN 1 ELSE 0 END) as alpha
                  FROM {$this->table} $where";
        
        $result = $this->db->query($query);
        return $result->fetch_assoc();
    }
}
?>