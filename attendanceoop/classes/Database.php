<?php
require_once __DIR__ . '/config.php';

class Database {
    protected $pdo;
    protected $table;

    public function __construct($table) {
        $this->table = $table;
        $this->connect();
    }

    protected function connect() {
        try {
            $this->pdo = new PDO("mysql:host=" . DB_HOST . ";charset=utf8mb4", DB_USER, DB_PASS);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->pdo->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "`");
            $this->pdo->exec("USE `" . DB_NAME . "`");
            $this->ensureSchema();
        } catch (PDOException $e) {
            die("Connection failed: " . $e->getMessage());
        }
    }

    protected function ensureSchema() {
        $this->pdo->exec("CREATE TABLE IF NOT EXISTS courses (
            id INT AUTO_INCREMENT PRIMARY KEY,
            code VARCHAR(20) NOT NULL UNIQUE,
            name VARCHAR(100) NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        $this->pdo->exec("CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            full_name VARCHAR(120) NOT NULL,
            email VARCHAR(120) NOT NULL,
            username VARCHAR(60) NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            role ENUM('student','admin') NOT NULL DEFAULT 'student',
            course_id INT NULL,
            year_level ENUM('1st','2nd','3rd','4th') NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            CONSTRAINT fk_user_course FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        $this->pdo->exec("CREATE TABLE IF NOT EXISTS attendance (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            check_in_at DATETIME NOT NULL,
            status ENUM('Present','Absent','Excused') NOT NULL DEFAULT 'Present',
            is_present TINYINT(1) NOT NULL DEFAULT 1,
            CONSTRAINT fk_att_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        try {
            $this->pdo->exec("ALTER TABLE attendance ADD COLUMN IF NOT EXISTS is_present TINYINT(1) NOT NULL DEFAULT 1 AFTER status");
        } catch (PDOException $e) {
            try {
                $res = $this->pdo->query("SHOW COLUMNS FROM attendance LIKE 'is_present'");
                if ($res->rowCount() === 0) {
                    $this->pdo->exec("ALTER TABLE attendance ADD COLUMN is_present TINYINT(1) NOT NULL DEFAULT 1 AFTER status");
                }
            } catch (PDOException $e2) {
            }
        }
    }

    public function create($data) {
        $columns = implode(', ', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));
        
        $sql = "INSERT INTO {$this->table} ({$columns}) VALUES ({$placeholders})";
        $stmt = $this->pdo->prepare($sql);
        
        return $stmt->execute($data);
    }

    public function read() {
        $sql = "SELECT * FROM {$this->table} ORDER BY id DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function readById($id) {
        $sql = "SELECT * FROM {$this->table} WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id, $data) {
        $setClause = '';
        foreach(array_keys($data) as $column) {
            $setClause .= "{$column} = :{$column}, ";
        }
        $setClause = rtrim($setClause, ', ');
        
        $sql = "UPDATE {$this->table} SET {$setClause} WHERE id = :id";
        $data['id'] = $id;
        
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($data);
    }

    public function delete($id) {
        $sql = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function search($searchTerm) {
        $sql = "SELECT * FROM {$this->table} WHERE 
                full_name LIKE :search OR 
                email LIKE :search OR 
                course LIKE :search";
        $stmt = $this->pdo->prepare($sql);
        $searchPattern = "%{$searchTerm}%";
        $stmt->bindParam(':search', $searchPattern);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
