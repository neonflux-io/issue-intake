<?php

namespace App\Services\IssueSummary;

use App\Models\Issue;
use App\Services\EscalationEvaluator;
use App\Services\IssueSummary\Contracts\IssueSummaryGenerator;
use Illuminate\Support\Str;

class RulesBasedIssueSummarizer implements IssueSummaryGenerator
{
    private const SUMMARY_MAX_LENGTH = 160;

    public function summarize(Issue $issue): IssueSummaryResult
    {
        $summary = $this->buildSummary($issue);
        $next = $this->buildSuggestedNextAction($issue);

        return new IssueSummaryResult($summary, $next);
    }

    private function buildSummary(Issue $issue): string
    {
        $body = Str::squish(strip_tags($issue->description));
        if ($body === '') {
            $body = Str::squish(strip_tags($issue->title));
        }

        $sentence = Str::before($body, '.');
        if ($sentence !== '' && strlen($sentence) >= 20) {
            $core = $sentence;
        } else {
            $core = $body;
        }

        $line = Str::limit($core, self::SUMMARY_MAX_LENGTH, '');

        if (strlen($line) < 25 && $issue->title !== '') {
            $line = Str::limit(Str::squish($issue->title.': '.$body), self::SUMMARY_MAX_LENGTH, '');
        }

        return Str::limit(Str::squish($line), self::SUMMARY_MAX_LENGTH, '…');
    }

    private function buildSuggestedNextAction(Issue $issue): string
    {
        $haystack = Str::lower($issue->title.' '.$issue->description);

        $specific = $this->matchDescriptionKeywords($haystack);
        $base = $specific ?? $this->baselineFromStatus($issue->status);

        return $this->applyUrgentPriority($issue->priority, $base);
    }

    private function matchDescriptionKeywords(string $haystack): ?string
    {
        if ($this->containsAny($haystack, ['login', 'password', 'access'])) {
            return 'Review account and access logs for recent sign-ins, failed attempts, and permission changes before taking further action.';
        }

        if ($this->containsAny($haystack, ['payment', 'invoice', 'billing'])) {
            return 'Perform a finance and payment review: verify invoices, payment status, and billing records against the customer account.';
        }

        if ($this->containsAny($haystack, ['server', 'down', '500', 'error'])) {
            return 'Begin technical investigation: check service health, recent deployments, application and server logs, and reproduce the error in a controlled environment.';
        }

        return null;
    }

    private function baselineFromStatus(string $status): string
    {
        return match ($status) {
            'open' => 'Acknowledge the ticket and gather any missing details from the requester.',
            'in_progress' => 'Apply the planned fix and validate in a staging or sandbox environment.',
            'resolved' => 'Confirm resolution with the requester and close if satisfied.',
            default => 'Review ticket history and archive or reopen based on outcome.',
        };
    }

    private function applyUrgentPriority(string $priority, string $action): string
    {
        if (! in_array($priority, [EscalationEvaluator::HIGH_PRIORITY, EscalationEvaluator::URGENT_PRIORITY], true)) {
            return $action;
        }

        return 'Urgent — assign an owner immediately, execute the following within SLA, and post a brief status update: '.$action;
    }

    private function containsAny(string $haystack, array $needles): bool
    {
        foreach ($needles as $needle) {
            if (str_contains($haystack, $needle)) {
                return true;
            }
        }

        return false;
    }
}
