<?php

use Christianerita\EsJournalingAi\database\Connection;

require_once __DIR__ . '/../vendor/autoload.php';

$db = require __DIR__ . "/../src/config/config.php";

$connection = new Connection($db);

$pdo = $connection->getConnection();


echo "Hello World";

