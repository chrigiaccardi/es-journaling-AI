<?php
namespace EsJournalingAi\ai;

interface SummaryInterface{
    public function summaryEntries(string $systemPrompt, string $user): string;
}

