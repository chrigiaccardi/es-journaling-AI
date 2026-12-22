<?php

namespace EsJournalingAi\ai;

class ClaudeClient{
    private array $db;

    public function __construct(array $db){
        $this->db = $db;
    }
}