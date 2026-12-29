<?php


use EsJournalingAi\ai\FakeSummaryClient;
use EsJournalingAi\controllers\JournalController;
use EsJournalingAi\database\Connection;
use EsJournalingAi\helpers\Helpers;
use EsJournalingAi\repositories\JournalRepository;
use EsJournalingAi\services\JournalService;

require_once __DIR__ . '/../vendor/autoload.php';


$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$helpers = new Helpers();
try {
    $config = require __DIR__ . "/../src/config/config.php";
    $connection = new Connection($config);
    $pdo = $connection->getConnection();

    $journalRepository = new JournalRepository($pdo);
    $fakeSummaryClient = new FakeSummaryClient();
    $journalService = new JournalService($journalRepository, $fakeSummaryClient);
    $journalController = new JournalController($journalService, $helpers);
    require __DIR__ . "/../src/routes/Routes.php";

} catch (Throwable $e) {
    error_log('[Index] ' . get_class($e) . ': ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
    $helpers->sendJson(['error' => 'Errore del server, rirpova più tardi'], 500);
    
}



