<?php

/** @var string $method */
/** @var string $path */
/** @var object $helpers */
/** @var object $journalController */

switch ($path) {
    case '/api/summary/weekly':
        if ($method === 'POST') {
            $journalController->weeklySummary();
        } else {
            $helpers->sendJson(['error' => 'Metodo della richiesta errato'], 405, ['Allow: POST']);
        }

        break;
    
    default:
        $helpers->sendJson(['error' => 'Url richiesta non trovato'], 404);
        break;
}