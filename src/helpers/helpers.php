<?php

namespace EsJournalingAi\helpers;

class Helpers{
    function sendJson(mixed $data, int $statusCode = 200): void {
        header('Content-Type: application/json');
        http_response_code($statusCode);
        echo json_encode($data);
        exit;
    }

    function readJsonInput(): ?array {
        $data = json_decode(file_get_contents('php://input'), true);
        return $data;
    }
}