<?php


use EsJournalingAi\ai\FakeSummaryClient;
use EsJournalingAi\controllers\JournalController;
use EsJournalingAi\database\Connection;
use EsJournalingAi\helpers\Helpers;
use EsJournalingAi\repositories\JournalRepository;
use EsJournalingAi\services\JournalService;

require_once __DIR__ . '/../vendor/autoload.php';

$config = require __DIR__ . "/../src/config/config.php";

$connection = new Connection($config);

$pdo = $connection->getConnection();

$journalRepository = new JournalRepository($pdo);
$fakeSummaryClient = new FakeSummaryClient();
$journalService = new JournalService($journalRepository, $fakeSummaryClient);
$helpers = new Helpers();
$journalController = new JournalController($journalService, $helpers);


$summaryWeekly = $journalController->weeklySummary();

echo '<pre>';
echo $summaryWeekly;
echo '</pre>';

echo "Hello";
