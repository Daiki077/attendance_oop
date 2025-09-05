<?php
require_once __DIR__ . '/User.php';

class Auth {
    public function login(string $username, string $password): bool {
        $userModel = new User();
        $user = $userModel->findByUsername($username);
        if (!$user) { return false; }
        if (!password_verify($password, $user['password_hash'])) { return false; }

        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        return true;
    }

    public function logout(): void {
        session_destroy();
    }
}


