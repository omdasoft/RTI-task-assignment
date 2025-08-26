<?php
namespace App\Models;

use App\Database;
use PDO;

class Task {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function getAll($filters = [], $limit = 10, $offset = 0, $sort = "created_at", $order = "DESC") {
        $sql = "SELECT * FROM tasks WHERE 1=1";
        $params = [];

        if (!empty($filters['status'])) {
            $sql .= " AND status = :status";
            $params[':status'] = $filters['status'];
        }

        if (!empty($filters['priority'])) {
            $sql .= " AND priority = :priority";
            $params[':priority'] = $filters['priority'];
        }

        if (!empty($filters['due_date_from'])) {
            $sql .= " AND due_date >= :from";
            $params[':from'] = $filters['due_date_from'];
        }

        if (!empty($filters['due_date_to'])) {
            $sql .= " AND due_date <= :to";
            $params[':to'] = $filters['due_date_to'];
        }

        if (!empty($filters['keyword'])) {
            $sql .= " AND title LIKE :keyword";
            $params[':keyword'] = "%" . $filters['keyword'] . "%";
        }

        $sql .= " ORDER BY $sort $order LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val);
        }
        $stmt->bindValue(":limit", (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(":offset", (int)$offset, PDO::PARAM_INT);

        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM tasks WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO tasks (title, description, status, priority, due_date) 
                                    VALUES (:title, :description, :status, :priority, :due_date)");
        $stmt->execute([
            ":title" => $data["title"],
            ":description" => $data["description"] ?? null,
            ":status" => $data["status"] ?? "pending",
            ":priority" => $data["priority"] ?? "medium",
            ":due_date" => $data["due_date"] ?? null
        ]);
        return $this->getById($this->db->lastInsertId());
    }

    public function update($id, $data) {
        $stmt = $this->db->prepare("UPDATE tasks SET title=:title, description=:description, status=:status,
                                    priority=:priority, due_date=:due_date WHERE id=:id");
        $stmt->execute([
            ":id" => $id,
            ":title" => $data["title"],
            ":description" => $data["description"] ?? null,
            ":status" => $data["status"],
            ":priority" => $data["priority"],
            ":due_date" => $data["due_date"] ?? null
        ]);
        return $this->getById($id);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM tasks WHERE id=?");
        return $stmt->execute([$id]);
    }
}
