<?php
require_once '../core/Controller.php';
require_once '../app/models/User.php';

class AuthController extends Controller {
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'];
            $password = $_POST['password'];

            $userModel = new User();
            $user = $userModel->getByEmail($email);

            if ($user && password_verify($password, $user['password'])) {
                session_start();
                $_SESSION['user'] = $user;
                header('Location: /dashboard');
            } else {
                $this->view('auth/login', ['error' => 'Invalid credentials']);
            }
        } else {
            $this->view('auth/login');
        }
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userModel = new User();
            $userModel->register($_POST['name'], $_POST['email'], $_POST['password']);
            header('Location: /login');
        } else {
            $this->view('auth/register');
        }
    }

    public function logout() {
        session_start();
        session_destroy();
        header('Location: /login');
    }
}
?>
