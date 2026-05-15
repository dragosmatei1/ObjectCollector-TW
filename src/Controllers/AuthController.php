<?php

class AuthController {
    private $authService;

    public function __construct($authService) {
        $this->authService = $authService;
    }

    public function handleLogin() {
        if (isset($_SESSION['user_id'])) {
            header("Location: index.php");
            exit;
        }

        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($this->authService->login($_POST['username'], $_POST['password'])) {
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
        $this->authService->logout();
        header("Location: login.php");
        exit;
    }
}