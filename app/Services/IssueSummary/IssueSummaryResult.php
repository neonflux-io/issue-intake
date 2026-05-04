<?php

namespace App\Services\IssueSummary;

readonly class IssueSummaryResult
{
    public function __construct(
        public string $summary,
        public string $suggestedNextAction,
    ) {}

    public function toArray(): array
    {
        return [
            'summary' => $this->summary,
            'next_action' => $this->suggestedNextAction,
        ];
    }
}
