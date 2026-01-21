<?php
require_once __DIR__ . '/../Models/AbsensiModel.php';
require_once __DIR__ . '/../Models/UserModel.php';

class DashboardController {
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
        $role = $_SESSION['role'];
        
        if ($role == 'admin') {
            $this->dashboardAdmin();
        } else {
            $this->dashboardSantri();
        }
    }

    private function dashboardAdmin() {
        $totalUsers = count($this->userModel->getAllUsers());
        $statistik = $this->absensiModel->getStatistikAbsensi();
        $recentAbsensi = array_slice($this->absensiModel->getAllAbsensi(), 0, 5);
        
        require_once __DIR__ . '/../Views/Dashboard/admin.php';
    }

    private function dashboardSantri() {
        $user_id = $_SESSION['user_id'];
        $statistik = $this->absensiModel->getStatistikAbsensi($user_id);
        $recentAbsensi = array_slice($this->absensiModel->getAbsensiByUserId($user_id), 0, 5);
        
        require_once __DIR__ . '/../Views/Dashboard/santri.php';
    }
}
?>