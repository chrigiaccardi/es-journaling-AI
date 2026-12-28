<?php

namespace EsJournalingAi\exceptions;

class InvalidInputException extends AppException{
      public function getStatusCode(): int {
        return 422;
    }
}