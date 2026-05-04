<?php

namespace App\Services;

use App\Models\Issue;
use App\Services\IssueSummary\Contracts\OptionalLlmIssueSummarizer;
use App\Services\IssueSummary\Contracts\IssueSummaryGenerator;
use App\Services\IssueSummary\IssueSummaryResult;
use Illuminate\Support\Facades\Log;
use Throwable;

class IssueSummaryService
{
    public function __construct(
        private readonly IssueSummaryGenerator $rules,
        private readonly OptionalLlmIssueSummarizer $llm,
        private readonly EscalationEvaluator $escalation,
    ) {}

    public function syncForIssue(Issue $issue): void
    {
        $generated = $this->resolveSummary($issue);
        $escalation = $this->escalation->assess($issue);

        $issue->summary = $generated->summary;
        $issue->suggested_next_action = $generated->suggestedNextAction;
        $issue->is_escalated = $escalation['is_escalated'];
        $issue->escalation_reason = $escalation['escalation_reason'];
        $issue->save();
    }

    private function resolveSummary(Issue $issue): IssueSummaryResult
    {
        if ($this->shouldAttemptLlm()) {
            try {
                $fromLlm = $this->llm->trySummarize($issue);
                if ($fromLlm !== null) {
                    return $fromLlm;
                }
            } catch (Throwable $e) {
                Log::warning('LLM summary failed, using rules', [
                    'issue_id' => $issue->id,
                    'message' => $e->getMessage(),
                ]);
            }
        }

        return $this->rules->summarize($issue);
    }

    private function shouldAttemptLlm(): bool
    {
        $p = strtolower((string) config('services.ai.provider', ''));

        return $p !== '' && $p !== 'none' && $p !== 'off'
            && $p === 'openai'
            && filled(config('services.openai.key'));
    }
}
