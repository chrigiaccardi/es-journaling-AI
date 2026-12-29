<?php

namespace EsJournalingAi\helpers;

class Helpers{
    function sendJson(mixed $data, int $statusCode = 200, array $headers = []): void {
        header('Content-Type: application/json');
        foreach ($headers as $header) {
            header($header);
        }
        http_response_code($statusCode);
        echo json_encode($data);
        exit;
    }

    function readJsonInput(): ?array {
        $data = json_decode(file_get_contents('php://input'), true);
        if (!is_array($data)) {
            return null;
        }
        return $data;
    }
}