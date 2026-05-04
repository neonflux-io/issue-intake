<?php

namespace App\Services;

use App\Models\Issue;

class EscalationEvaluator
{
    public const HIGH_PRIORITY = 'high';

    public const URGENT_PRIORITY = 'urgent';

    public const STATUS_OPEN = 'open';

    public function assess(Issue $issue): array
    {
        $reasons = [];

        if ($this->matchesUrgentAlways($issue)) {
            $reasons[] = 'Priority is urgent';
        }

        if ($this->matchesHighOpen($issue)) {
            $reasons[] = 'High priority open issue';
        }

        if ($this->matchesOpenPastDue($issue)) {
            $reasons[] = 'Open issue past due date';
        }

        $reasons = array_values(array_unique($reasons));
        $isEscalated = $reasons !== [];

        return [
            'is_escalated' => $isEscalated,
            'escalation_reason' => $isEscalated ? implode('; ', $reasons) : null,
        ];
    }

    public function shouldEscalate(Issue $issue): bool
    {
        return $this->assess($issue)['is_escalated'];
    }

    private function matchesUrgentAlways(Issue $issue): bool
    {
        return $issue->priority === self::URGENT_PRIORITY;
    }

    private function matchesHighOpen(Issue $issue): bool
    {
        return $issue->priority === self::HIGH_PRIORITY
            && $issue->status === self::STATUS_OPEN;
    }

    private function matchesOpenPastDue(Issue $issue): bool
    {
        return $issue->status === self::STATUS_OPEN
            && $issue->due_at !== null
            && $issue->due_at->isPast();
    }
}
