<?php

namespace EsJournalingAi\ai;

class FakeSummaryClient implements SummaryInterface{

    function summaryEntries(string $systemPrompt, string $user): string {
        $caratteriUser = mb_strlen($user);
        $caratteriSystem = mb_strlen($systemPrompt);
        $testo = <<<"EOT"
        Ho ricevuto $caratteriSystem caratteri per il prompt di sistema e $caratteriUser per il prompt user.
        EOT;

        return $testo;
    }
}