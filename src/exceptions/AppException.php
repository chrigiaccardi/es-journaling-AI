<?php

namespace EsJournalingAi\exceptions;

use Exception;

abstract class AppException extends Exception{
    abstract public function getStatusCode(): int;
}