<?php

namespace EsJournalingAi\ai;

use Override;

class ClaudeClient implements SummaryInterface{
    readonly private string $claudeApiKey;

    private const string $MODEL_AI = 'claude-sonnet-5-5';

    public function __construct(string $claudeApiKey){
        $this->claudeApiKey = $claudeApiKey;
    }

    #[Override]
    public function summaryEntries(string $systemPrompt, string $user): string
    {
        throw new \Exception('Not implemented');
    }
}