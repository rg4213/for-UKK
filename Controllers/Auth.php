<?php
    require_once __DIR__ . '/../Models/UserModel.php';

    class Auth {
        private $userModel;

        public function __construct(){
            $this->userModel = new UserModel();
        }

        public function login($input) {
            $username = $input['username'];
            $password = $input['password'];

            $user = $this->userModel->getByUsername($username);

            if ($user && password_verify($password, $user['password'])) {
                // Login successful
                $_SESSION['user_id']  = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['nama']     = $user['nama'];
                $_SESSION['role']     = $user['role'];

                header('Location: index.php?page=dashboard');
                exit();
            } else {
                // Login failed
                echo "<script>alert('Login failed. Please check your username and password.'); window.location.href='index.php?page=login';</script>";
                exit();
            }
        }
    }

?>