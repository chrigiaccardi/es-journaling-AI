<?php

use EsJournalingAi\ai\FakeSummaryClient;
use EsJournalingAi\database\Connection;
use EsJournalingAi\repositories\JournalRepository;
use EsJournalingAi\services\JournalService;

require_once __DIR__ . '/../vendor/autoload.php';

$config = require __DIR__ . "/../src/config/config.php";

$connection = new Connection($config);

$pdo = $connection->getConnection();

$journalRepository = new JournalRepository($pdo);
$journalService = new JournalService($journalRepository);

$dailyBlock = $journalService->generateWeeklySummaryForUser(2, '2026-12-01', '2026-12-31');

$finto = new FakeSummaryClient();
$risposta = $finto->summaryEntries("Hola", "Christian Giaccardi");


echo '<pre>';
echo print_r($dailyBlock);
echo '</pre>';

echo "Hello";
