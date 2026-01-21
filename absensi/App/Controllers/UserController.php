<?php
require_once __DIR__ . '/../Models/UserModel.php';

class UserController {
    private $userModel;

    public function __construct() {
        $this->userModel = new UserModel();
        $this->checkAuth();
        $this->checkAdmin();
    }

    private function checkAuth() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=login');
            exit();
        }
    }

    private function checkAdmin() {
        if ($_SESSION['role'] != 'admin') {
            header('Location: index.php?page=dashboard');
            exit();
        }
    }

    public function index() {
        $users = $this->userModel->getAllUsers();
        require_once __DIR__ . '/../Views/User/index.php';
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'nip' => $_POST['nip'],
                'nama' => $_POST['nama'],
                'password' => $_POST['password'],
                'role' => $_POST['role']
            ];
            
            if ($this->userModel->createUser($data)) {
                $_SESSION['success'] = 'User berhasil ditambahkan!';
                header('Location: index.php?page=users');
                exit();
            } else {
                $_SESSION['error'] = 'Gagal menambahkan user!';
            }
        }
        
        require_once __DIR__ . '/../Views/User/create.php';
    }

    public function edit($id) {
        $user = $this->userModel->getUserById($id);
        
        if (!$user) {
            $_SESSION['error'] = 'User tidak ditemukan!';
            header('Location: index.php?page=users');
            exit();
        }
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'nip' => $_POST['nip'],
                'nama' => $_POST['nama'],
                'password' => $_POST['password'],
                'role' => $_POST['role']
            ];
            
            if ($this->userModel->updateUser($id, $data)) {
                $_SESSION['success'] = 'User berhasil diupdate!';
                header('Location: index.php?page=users');
                exit();
            } else {
                $_SESSION['error'] = 'Gagal mengupdate user!';
            }
        }
        
        require_once __DIR__ . '/../Views/User/edit.php';
    }

    public function delete($id) {
        if ($id == $_SESSION['user_id']) {
            $_SESSION['error'] = 'Tidak bisa menghapus diri sendiri!';
        } elseif ($this->userModel->deleteUser($id)) {
            $_SESSION['success'] = 'User berhasil dihapus!';
        } else {
            $_SESSION['error'] = 'Gagal menghapus user!';
        }
        
        header('Location: index.php?page=users');
        exit();
    }
}
?>