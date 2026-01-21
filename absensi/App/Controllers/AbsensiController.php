<?php
require_once __DIR__ . '/../Models/AbsensiModel.php';
require_once __DIR__ . '/../Models/UserModel.php';

class AbsensiController {
    private $absensiModel;
    private $userModel;

    public function __construct() {
        $this->absensiModel = new AbsensiModel();
        $this->userModel = new UserModel();
        $this->checkAuth();
    }

    private function checkAuth() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=login');
            exit();
        }
    }

    public function index() {
        if ($_SESSION['role'] == 'admin') {
            $absensi = $this->absensiModel->getAllAbsensi();
        } else {
            $absensi = $this->absensiModel->getAbsensiByUserId($_SESSION['user_id']);
        }
        
        require_once __DIR__ . '/../Views/Absensi/index.php';
    }

    public function create() {
        $this->checkAdmin();
        $users = $this->userModel->getAllUsers();
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'user_id' => $_POST['user_id'],
                'tanggal' => $_POST['tanggal'],
                'jam_masuk' => $_POST['jam_masuk'],
                'jam_keluar' => $_POST['jam_keluar'],
                'keterangan' => $_POST['keterangan']
            ];
            
            if ($this->absensiModel->createAbsensi($data)) {
                $_SESSION['success'] = 'Absensi berhasil ditambahkan!';
                header('Location: index.php?page=absensi');
                exit();
            } else {
                $_SESSION['error'] = 'Gagal menambahkan absensi!';
            }
        }
        
        require_once __DIR__ . '/../Views/Absensi/create.php';
    }

    public function edit($id) {
        $this->checkAdmin();
        $absensi = $this->absensiModel->getAbsensiById($id);
        $users = $this->userModel->getAllUsers();
        
        if (!$absensi) {
            $_SESSION['error'] = 'Absensi tidak ditemukan!';
            header('Location: index.php?page=absensi');
            exit();
        }
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'user_id' => $_POST['user_id'],
                'tanggal' => $_POST['tanggal'],
                'jam_masuk' => $_POST['jam_masuk'],
                'jam_keluar' => $_POST['jam_keluar'],
                'keterangan' => $_POST['keterangan']
            ];
            
            if ($this->absensiModel->updateAbsensi($id, $data)) {
                $_SESSION['success'] = 'Absensi berhasil diupdate!';
                header('Location: index.php?page=absensi');
                exit();
            } else {
                $_SESSION['error'] = 'Gagal mengupdate absensi!';
            }
        }
        
        require_once __DIR__ . '/../Views/Absensi/edit.php';
    }

    public function delete($id) {
        $this->checkAdmin();
        
        if ($this->absensiModel->deleteAbsensi($id)) {
            $_SESSION['success'] = 'Absensi berhasil dihapus!';
        } else {
            $_SESSION['error'] = 'Gagal menghapus absensi!';
        }
        
        header('Location: index.php?page=absensi');
        exit();
    }

    private function checkAdmin() {
        if ($_SESSION['role'] != 'admin') {
            header('Location: index.php?page=dashboard');
            exit();
        }
    }
}
?>