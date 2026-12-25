<?php

namespace EsJournalingAi\ai;

class FakeSummaryClient implements SummaryInterface{

    function summaryEntries(string $systemPrompt, string $user): string {
        $caratteri = mb_strlen($user);
        return sprintf("Ho ricevuto %d caratteri", $caratteri);
    }
}