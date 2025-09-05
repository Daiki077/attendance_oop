<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/Database.php';

class Course extends Database {
    public function __construct() {
        parent::__construct('courses');
    }

    public function addCourse(string $code, string $name): bool {
        return $this->create(['code' => $code, 'name' => $name]);
    }

    public function updateCourse(int $id, string $code, string $name): bool {
        return $this->update($id, ['code' => $code, 'name' => $name]);
    }

    public function all(): array {
        $sql = "SELECT * FROM courses ORDER BY code";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }
}


