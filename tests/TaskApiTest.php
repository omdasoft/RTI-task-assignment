<?php

use App\Database;
use App\Database\DatabaseTestCase;

class TaskApiTest extends DatabaseTestCase
{
    protected \PDO $db;

    public function setup(): void
    {
        parent::setUp();
        $this->db = Database::getConnection();
        $this->db->exec("TRUNCATE TABLE tasks");
    }

    public function test_can_create_task(): void
    {
        $data = [
            "title" => "PHPUnit Task",
            "description" => "Testing create",
            "status" => "pending",
            "priority" => "medium",
            "due_date" => "2025-12-31"
        ];

        $res = $this->request("POST", '/api/tasks', $data);

        $this->assertEquals(201, $res["status"]);
        $this->assertArrayHasKey("id", $res["body"]);
    }

    public function test_can_show_task(): void
    {
        $taskId = $this->createTask();
        $res = $this->request("GET", "/api/tasks/$taskId");
        $this->assertEquals(200, $res["status"]);
    }

    public function test_can_update_task(): void
    {
        $taskId = $this->createTask();
        $data = [
            "title" => "PHPUnit Task Updated",
            "description" => "Updated description",
            "status" => "completed",
            "priority" => "high",
            "due_date" => "2026-01-01"
        ];
        $res = $this->request("PUT", "/api/tasks/$taskId", $data);
        $this->assertEquals(200, $res["status"]);
        $this->assertEquals("completed", $res["body"]["status"]);
    }

    public function test_can_delete_task(): void
    {
        $taskId = $this->createTask();
        $res = $this->request("DELETE", "/api/tasks/$taskId");
        $this->assertEquals(200, $res["status"]);
        $this->assertEquals("Deleted", $res["body"]["message"]);
    }

    protected function createTask(): int
    {
        $data = [
            "title" => "Test Task " . rand(100, 999),
            "description" => "Fake description",
            "status" => "pending",
            "priority" => "medium",
            "due_date" => date("Y-m-d", strtotime("+1 week"))
        ];

        $res = $this->request("POST", "/api/tasks", $data);
        $this->assertEquals(201, $res["status"]);
        $this->assertArrayHasKey("id", $res["body"]);
        return $res["body"]["id"];
    }
}
