<?php

class AuthController {
    private $authService;

    public function __construct($authService) {
        $this->authService = $authService;
    }

    public function handleLogin() {
        if (isset($_COOKIE['auth_token'])) {
            header("Location: index.php");
            exit;
        }

        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $this->authService->login($_POST['username'], $_POST['password']);
            
            if ($token) {
                setcookie("auth_token", $token, [
                    'expires' => time() + 3600,
                    'path' => '/',
                    'httponly' => true,
                    'samesite' => 'Strict'
                ]);
                
                header("Location: index.php");
                exit;
            } else {
                $error = "Date invalide!";
            }
        }
        return ['error' => $error];
    }

    public function handleRegister() {
        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $this->authService->register($_POST['username'], $_POST['email'], $_POST['password']);
                header("Location: login.php");
                exit;
            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        }
        return ['error' => $error];
    }

    public function handleLogout() {
        setcookie("auth_token", "", time() - 3600, "/");
        header("Location: login.php");
        exit;
    }
}