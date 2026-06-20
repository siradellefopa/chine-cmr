<?php
require_once '../../app/models/User.php';

class AuthController {

    public function register() {
        $user = new user();
        $user->name = $_POST['name'];
        $user->email = $_POST['email'];
        $user->password = $_POST['password'];
        $user->role = $_POST['role'];

        if($user->register()) {
            header("Location: ../views/login.php");
        } else {
            echo "Erreur inscription";
        }
    }

    public function login() {
        session_start();
        $user = new user();
        $user->email = $_POST['email'];
        $user->password = $_POST['password'];

        $result = $user->login();

        if($result) {
            $_SESSION['user'] = $result;
            header("Location: ../../public/dashboard.php");
        } else {
            echo "Identifiants incorrects";
        }
    }
}
?>