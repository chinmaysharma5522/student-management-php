<?php
class Student {
    private PDO $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    public function getAll(): array {
        $stmt = $this->db->query("SELECT * FROM students ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    public function getById(int $id) {
        $stmt = $this->db->prepare("SELECT * FROM students WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create(string $name, string $email, string $course, string $grade): bool {
        $sql  = "INSERT INTO students (name, email, course, grade) VALUES (?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$name, $email, $course, $grade]);
    }

    public function update(int $id, string $name, string $email, string $course, string $grade): bool {
        $sql  = "UPDATE students SET name=?, email=?, course=?, grade=? WHERE id=?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$name, $email, $course, $grade, $id]);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM students WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
function clean(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
