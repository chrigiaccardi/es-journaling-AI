<?php

namespace EsJournalingAi\exceptions;

class AiServiceException extends AppException{
      public function getStatusCode(): int {
        return 502;
    }
}