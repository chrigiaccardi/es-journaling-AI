<?php

namespace EsJournalingAi\repositories;

use PDO;

class JournalRepository{
    private const TABLE_NAME_DIARI = 'diari';
    private const TABLE_NAME_RIASSUNTI = 'riassunti';

    // Utilizziamo self:: che indica il nome della classe corrente per non riscriverlo per esteso

    public function __construct(readonly private PDO $pdo) {}

    public function getUserEntriesInRange(int $userId, string $startDate, string $endDate): array {
        $query = "SELECT testo, data FROM " . self::TABLE_NAME_DIARI . " WHERE utente_id = :userId
            AND data BETWEEN :startDate AND :endDate ORDER BY data, utente_id  ASC";
        
        $stmt = $this->pdo->prepare($query);

        $stmt->bindValue(':userId', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':startDate', $startDate, PDO::PARAM_STR);
        $stmt->bindValue(':end_date', $endDate, PDO::PARAM_STR);

        $stmt->execute();

        $rows = $stmt->fetchAll();

        return $rows;
    }

    public function saveWeeklySummary(int $userId, string $startDate, string $endDate, string $text):int {
        $query = "INSERT INTO " . self::TABLE_NAME_RIASSUNTI . " (utente_id, periodo_inizio, periodo_fine, testo)
        VALUES (:userId, :startDate, :endDate, :text)";

        $stmt = $this->pdo->prepare($query);

        $stmt->bindValue(':userId', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':startDate', $startDate, PDO::PARAM_STR);
        $stmt->bindValue(':endDate', $endDate, PDO::PARAM_STR);
        $stmt->bindValue(':text', $text, PDO::PARAM_STR);

        $stmt->execute();

        $summaryId = (int) $this->pdo->lastInsertId();

        return $summaryId;
    }

}