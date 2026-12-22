<?php

use EsJournalingAi\database\Connection;
use EsJournalingAi\repositories\JournalRepository;
use EsJournalingAi\services\JournalService;

require_once __DIR__ . '/../vendor/autoload.php';

$db = require __DIR__ . "/../src/config/config.php";

$connection = new Connection($db);

$pdo = $connection->getConnection();

$journalRepository = new JournalRepository($pdo);
$journalService = new JournalService($journalRepository);

$arrayjournal = $journalService->generateWeeklySummaryForUser(2, '2026-12-01', '2026-12-31');

echo '<pre>';
echo var_dump($arrayjournal);
echo '</pre>';

echo "Hello";
