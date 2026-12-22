<?php

namespace EsJournalingAi\services;

use EsJournalingAi\repositories\JournalRepository;
use InvalidArgumentException;
use Exception;

class JournalService{
    public function __construct(readonly private JournalRepository $journal_repository){}

    private function validateDateRange(string $startDate, string $endDate) { 
        if ($startDate > $endDate) {
            throw new InvalidArgumentException("La data di fine impostata è minore rispetto alla data di inizio.", 422);
        }
    }

    private function validateDate(string $date) {
        $pattern = "#^(\d{4})-(\d{2})-(\d{2})$#";

        $resultDate = preg_match($pattern, $date, $matches);

        if ($resultDate) {
            $year = $matches[1];
            $month = $matches[2];
            $day = $matches[3];
        }

        if (!$resultDate || !checkdate($month, $day, $year)) {
            throw new InvalidArgumentException("La data che è stata inserita non esiste o ha formato non corretto", 422);
        }
    }

    public function generateWeeklySummaryForUser(int $userId, string $startDate, string $endDate){
        $this->validateDate($startDate);
        $this->validateDate($endDate);
        $this->validateDateRange($startDate, $endDate);

        $entries = $this->journal_repository->getUserEntriesInRange($userId, $startDate, $endDate);

        if(!$entries){
            throw new Exception("Nessun diario trovato per il periodo richiesto", 404);
        }

        return $entries;
    }
}