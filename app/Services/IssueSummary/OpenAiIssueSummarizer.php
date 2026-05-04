<?php

namespace App\Services\IssueSummary;

use App\Models\Issue;
use App\Services\IssueSummary\Contracts\OptionalLlmIssueSummarizer;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class OpenAiIssueSummarizer implements OptionalLlmIssueSummarizer
{
    public function trySummarize(Issue $issue): ?IssueSummaryResult
    {
        try {
            return $this->requestCompletion($issue);
        } catch (Throwable $e) {
            Log::warning('OpenAI summarizer failed', [
                'issue_id' => $issue->id,
                'message' => $e->getMessage(),
            ]);

            return null;
        }
    }

    private function requestCompletion(Issue $issue): ?IssueSummaryResult
    {
        $model = config('services.openai.model', 'gpt-4o-mini');
        $endpoint = rtrim((string) config('services.openai.endpoint', 'https://api.openai.com/v1'), '/').'/chat/completions';

        $response = Http::withToken((string) config('services.openai.key'))
            ->timeout((int) config('services.openai.timeout', 25))
            ->acceptJson()
            ->post($endpoint, [
                'model' => $model,
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'Support triage assistant. Reply with JSON only: summary (one sentence, max ~160 chars), next_action (one step). No markdown.',
                    ],
                    [
                        'role' => 'user',
                        'content' => $this->buildPromptBody($issue),
                    ],
                ],
                'response_format' => [
                    'type' => 'json_object',
                ],
            ]);

        if (! $response->successful()) {
            return null;
        }

        $content = data_get($response->json(), 'choices.0.message.content');
        if (! is_string($content) || $content === '') {
            return null;
        }

        $decoded = json_decode($content, true);
        if (! is_array($decoded)) {
            return null;
        }

        $summary = isset($decoded['summary']) ? trim((string) $decoded['summary']) : '';
        $next = isset($decoded['next_action']) ? trim((string) $decoded['next_action']) : '';

        if ($summary === '' || $next === '') {
            return null;
        }

        return new IssueSummaryResult(
            Str::limit($summary, 160, '…'),
            Str::limit($next, 1000, '…'),
        );
    }

    private function buildPromptBody(Issue $issue): string
    {
        $due = $issue->due_at?->toIso8601String() ?? 'none';

        return implode("\n", [
            'Title: '.$issue->title,
            'Category: '.$issue->category,
            'Priority: '.$issue->priority,
            'Status: '.$issue->status,
            'Due: '.$due,
            'Description:',
            $issue->description,
        ]);
    }
}
