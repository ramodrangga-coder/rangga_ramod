<?php
class AuthController extends Controller {
    protected $userModel;

    public function __construct() {
        $this->userModel = $this->model('User');
    }

    public function login() {
        if (isset($_SESSION['user'])) {
            header('Location: http://localhost/manajemen_tugas/dashboard');
            exit;
        }

        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username']);
            $password = $_POST['password'];

            if (empty($username) || empty($password)) {
                $error = 'Username dan Password wajib diisi!';
            } else {
              $user = $this->userModel->getByUsername($username);
                if ($user && password_verify($password, $user['password'])) {
                    $_SESSION['user'] = $user;
                    header('Location: http://localhost/manajemen_tugas/dashboard');
                    exit;
                } else {
                    $error = 'Username atau Password salah!';
                }
            }
        }
        $this->view('auth/login', ['error' => $error]);
    }

    public function register() {
        if (isset($_SESSION['user'])) {
            header('Location: http://localhost/manajemen_tugas/dashboard');
            exit;
        }

        $error = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username']);
            $password = $_POST['password'];

            if (empty($username) || empty($password)) {
                $error = 'Semua form wajib diisi!';
            } elseif (strlen($password) < 6) {
                $error = 'Password minimal harus 6 karakter!';
            } else {
                try {
                    $this->userModel->register($username, $password);
                    $success = 'Registrasi berhasil! Silakan login.';
                } catch (Exception $e) {
                    $error = $e->getMessage();
                }
            }
        }
        $this->view('auth/register', ['error' => $error, 'success' => $success]);
    }

    public function logout() {
        session_destroy();
        header('Location: http://localhost/manajemen_tugas/auth/login');
        exit;
    }
}