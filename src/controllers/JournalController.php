<?php

declare(strict_types = 1);

namespace EsJournalingAi\controllers;

use EsJournalingAi\exceptions\AiServiceException;
use EsJournalingAi\exceptions\EntriesNotFoundException;
use EsJournalingAi\exceptions\InvalidInputException;
use EsJournalingAi\helpers\Helpers;
use EsJournalingAi\services\JournalService;
use InvalidArgumentException;
use Throwable;

class JournalController{

    public function __construct(readonly private JournalService $journal_service, readonly private Helpers $helpers) {}

    public function weeklySummary(){

        $data = $this->helpers->readJsonInput();

        if (!is_array($data)) {
            $this->helpers->sendJson(['error' => 'Corpo vuoto o json malformato'], 400);
        }

        if (!array_key_exists('userId', $data) || !array_key_exists('startDate', $data) || !array_key_exists('endDate', $data)) {
            $this->helpers->sendJson(['error' => 'Manca un campo dati'], 400);
        }

        if (!is_int($data['userId'])) {
            $this->helpers->sendJson(['error' => 'Formato errato per userId'], 422);
        }

        if(!is_string($data['startDate']) || !is_string($data['endDate'])) {
            $this->helpers->sendJson(['error' => 'Formato errato per la data di inizio o di fine'], 422);
        }

        try {
            $summaryResponseClient = $this->journal_service->generateWeeklySummaryForUser($data['userId'],$data['startDate'],$data['endDate']);

            $this->helpers->sendJson($summaryResponseClient);
        } catch (AiServiceException $error) {
            $messageError = $error->getMessage();
            $statusCodeError = $error->getCode();
            $this->helpers->sendJson(['error' => $messageError], $statusCodeError);
        } catch(EntriesNotFoundException $error){
            $messageError = $error->getMessage();
            $statusCodeError = $error->getCode();
            $this->helpers->sendJson(['error' => $messageError], $statusCodeError);
        } catch(InvalidInputException $error){
            $messageError = $error->getMessage();
            $statusCodeError = $error->getCode();
            $this->helpers->sendJson(['error' => $messageError], $statusCodeError);
        } catch(Throwable $error){
            $this->helpers->sendJson(['error' => 'Errore generico riscontrato'], 422);
        }
    }
}