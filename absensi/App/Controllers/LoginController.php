<?php
require_once __DIR__ . '/../Models/UserModel.php';

class LoginController {
    private $userModel;

    public function __construct() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        $this->userModel = new UserModel();
    }

    public function index() {
        if (isset($_SESSION['user_id'])) {
            header('Location: index.php?page=dashboard');
            exit();
        }
        
        require_once __DIR__ . '/../Views/Auth/login.php';
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $nip = $_POST['nip'] ?? '';
            $password = $_POST['password'] ?? '';

            if (empty($nip) || empty($password)) {
                $_SESSION['error'] = 'NIP dan Password harus diisi!';
                header('Location: index.php?page=login');
                exit();
            }

            $user = $this->userModel->getUserByNIP($nip);

            if ($user && $password === $user['password']) {
                // Simpan session
                $_SESSION['user_id'] = $user['id']; // penting!
                $_SESSION['nip'] = $user['nip'];
                $_SESSION['nama'] = $user['nama'];
                $_SESSION['role'] = $user['role'];

                // Redirect sesuai role
                if ($user['role'] == 'admin') {
                    header('Location: index.php?page=dashboard');
                } else {
                    header('Location: index.php?page=absensi');
                }
                exit();
            } else {
                $_SESSION['error'] = 'NIP atau Password salah!';
                header('Location: index.php?page=login');
                exit();
            }
        }
    }

    public function logout() {
        session_destroy();
        header('Location: index.php?page=login');
        exit();
    }
}
?>
