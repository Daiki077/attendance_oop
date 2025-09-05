<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/Database.php';

class Attendance extends Database {
    public function __construct() {
        parent::__construct('attendance');
    }

    public function checkIn(int $userId, string $status, bool $isPresent): bool {
        return $this->create([
            'user_id' => $userId,
            'check_in_at' => date('Y-m-d H:i:s'),
            'status' => $status,
            'is_present' => $isPresent ? 1 : 0,
        ]);
    }

    public function forStudent(int $userId): array {
        $sql = "SELECT a.*, c.code AS course_code, u.year_level
                FROM attendance a
                JOIN users u ON a.user_id = u.id
                LEFT JOIN courses c ON u.course_id = c.id
                WHERE a.user_id = :uid
                ORDER BY a.check_in_at DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':uid', $userId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public function filterByCourseAndYear(?int $courseId, ?string $yearLevel): array {
        $sql = "SELECT a.*, u.full_name, u.username, u.year_level, c.code AS course_code
                FROM attendance a
                JOIN users u ON a.user_id = u.id
                LEFT JOIN courses c ON u.course_id = c.id";
        $conds = [];
        $params = [];
        if ($courseId !== null) { $conds[] = 'u.course_id = :cid'; $params[':cid'] = $courseId; }
        if (!empty($yearLevel)) { $conds[] = 'u.year_level = :yl'; $params[':yl'] = $yearLevel; }
        if ($conds) { $sql .= ' WHERE ' . implode(' AND ', $conds); }
        $sql .= ' ORDER BY a.check_in_at DESC';
        $stmt = $this->pdo->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }
}


