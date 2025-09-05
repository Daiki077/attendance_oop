<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/Database.php';

class User extends Database {
    public function __construct() {
        parent::__construct('users');
    }

    public function createUser(string $fullName, string $email, string $username, string $password, string $role, ?int $courseId, ?string $yearLevel): bool {
        $hashed = password_hash($password, PASSWORD_BCRYPT);
        return $this->create([
            'full_name' => $fullName,
            'email' => $email,
            'username' => $username,
            'password_hash' => $hashed,
            'role' => $role,
            'course_id' => $courseId,
            'year_level' => $yearLevel
        ]);
    }

    public function findByUsername(string $username): ?array {
        $sql = "SELECT * FROM users WHERE username = :u LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':u', $username);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function findById(int $id): ?array {
        return $this->readById($id) ?: null;
    }
}


