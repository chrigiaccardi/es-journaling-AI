<?php

namespace EsJournalingAi\exceptions;

class EntriesNotFoundException extends AppException {
    public function getStatusCode(): int {
        return 404;
    }
}
