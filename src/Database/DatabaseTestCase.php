<?php

namespace App\Database;

use PHPUnit\Framework\TestCase;
use App\Database;

abstract class DatabaseTestCase extends TestCase
{
    protected $baseUrl;
    protected function setUp(): void
    {
        parent::setUp();

        putenv('DB_NAME=rti_task_assignment_test');

        putenv('APP_ENV=testing');

        $config = require __DIR__ . '/../../config/app.php';

        $this->baseUrl = $config['url'];
    }

    protected function request(string $method, string $end_point, array $data = [])
    {
        $ch = curl_init();
        $url = $this->baseUrl . $end_point;
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);

        if ($data) {
            curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }

        $response = curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return ["status" => $status, "body" => json_decode($response, true)];
    }
}
