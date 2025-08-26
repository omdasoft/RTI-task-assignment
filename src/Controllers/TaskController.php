<?php
namespace App\Controllers;

use App\Models\Task;
use App\Helpers\Response;

class TaskController 
{
    private Task $task;

    public function __construct() {
        $this->task = new Task();
    }

    public function index() {
        $filters = $_GET;
        $tasks = $this->task->getAll($filters, $_GET['limit'] ?? 10, $_GET['offset'] ?? 0);
        Response::json($tasks);
    }

    public function show($id) {
        $task = $this->task->getById($id);
        $task ? Response::json($task) : Response::json(["error" => "Not found"], 404);
    }

    public function store() {
        $data = json_decode(file_get_contents("php://input"), true);
        
        if (strlen($data['title']) < 5) {
            Response::json(["error" => "Title must be at least 5 characters"], 422);
        }
        $task = $this->task->create($data);
        Response::json($task, 201);
    }

    public function update($id) {
        $data = json_decode(file_get_contents("php://input"), true);
        $task = $this->task->update($id, $data);
        Response::json($task);
    }

    public function destroy($id) {
        $success = $this->task->delete($id);
        $success ? Response::json(["message" => "Deleted"]) : Response::json(["error" => "Not found"], 404);
    }
}
