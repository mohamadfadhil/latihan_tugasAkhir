<?php
class Database {
    private $host = "localhost";
    private $username = "root";
    private $password = "";
    private $database = "absensi_db";
    private $connection;

    public function __construct() {
        $this->connection = new mysqli($this->host, $this->username, $this->password, $this->database);
        
        if ($this->connection->connect_error) {
            die("Koneksi database gagal: " . $this->connection->connect_error);
        }
    }

    public function getConnection() {
        return $this->connection;
    }

    public function escapeString($string) {
        return $this->connection->real_escape_string($string);
    }

    public function query($sql) {
        return $this->connection->query($sql);
    }
}
?>