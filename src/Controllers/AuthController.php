<?php

namespace Controllers;

use Core\Controller;
use Models\User;

class AuthController extends Controller {
    public function loginView() {
        if (isset($_SESSION['user_id'])) {
            $this->redirect('/admin/dashboard');
        }
        $this->view('auth/login', ['title' => 'Connexion']);
    }

    public function loginSubmit() {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        $logFile = __DIR__ . "/../../../debug_auth.log";
        $log = date('Y-m-d H:i:s') . " - Login Login attempt for: '$username'\n";

        try {
            $userModel = new User();
            $pdo = \Core\Database::getInstance()->getConnection();
            $dbName = $pdo->query("SELECT DATABASE()")->fetchColumn();
            $log .= "Connected to DB: $dbName\n";

            $allUsers = $pdo->query("SELECT * FROM users")->fetchAll();
            $log .= "All users in DB: " . print_r($allUsers, true) . "\n";

            $user = $userModel->findByUsername($username);

            if ($user) {
                $log .= "User found: " . print_r($user, true) . "\n";
                if (password_verify($password, $user['password'])) {
                    $log .= "Success!\n";
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user'] = $user['username'];
                    $_SESSION['role'] = $user['role'];
                    $_SESSION['full_name'] = $user['full_name'];
                    $this->redirect('/admin/dashboard');
                } else {
                    $log .= "Password verify failed. Input: '$password', DB Hash: '{$user['password']}'\n";
                }
            } else {
                $log .= "User NOT found in DB.\n";
            }
        } catch (\Exception $e) {
            $log .= "EXCEPTION: " . $e->getMessage() . "\n";
        }

        die("<pre>" . $log . "</pre>");
        $_SESSION['error'] = "Identifiants invalides";
        $this->redirect('/login');
    }

    public function logout() {
        session_destroy();
        session_start();
        header("Location: " . BASE_URL . "/login");
        exit();
    }
}
