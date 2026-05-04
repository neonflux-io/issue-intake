<?php

namespace Tests\Unit;

use App\Models\Issue;
use App\Services\EscalationEvaluator;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class EscalationEvaluatorTest extends TestCase
{
    private EscalationEvaluator $evaluator;

    protected function setUp(): void
    {
        parent::setUp();
        $this->evaluator = new EscalationEvaluator;
    }

    public function test_urgent_is_always_escalated_even_when_closed(): void
    {
        $issue = $this->issue(priority: 'urgent', status: 'closed', dueAt: null);

        $result = $this->evaluator->assess($issue);

        $this->assertTrue($result['is_escalated']);
        $this->assertStringContainsString('urgent', strtolower((string) $result['escalation_reason']));
    }

    public function test_high_priority_only_escalates_when_open(): void
    {
        $open = $this->issue(priority: 'high', status: 'open');
        $inProgress = $this->issue(priority: 'high', status: 'in_progress');

        $this->assertTrue($this->evaluator->assess($open)['is_escalated']);
        $this->assertFalse($this->evaluator->assess($inProgress)['is_escalated']);
    }

    public function test_open_issue_past_due_is_escalated(): void
    {
        $issue = $this->issue(
            priority: 'low',
            status: 'open',
            dueAt: Carbon::now()->subDay(),
        );

        $result = $this->evaluator->assess($issue);

        $this->assertTrue($result['is_escalated']);
        $this->assertStringContainsStringIgnoringCase('due', (string) $result['escalation_reason']);
    }

    public function test_open_issue_future_due_is_not_escalated_for_due_alone(): void
    {
        $issue = $this->issue(
            priority: 'low',
            status: 'open',
            dueAt: Carbon::now()->addWeek(),
        );

        $this->assertFalse($this->evaluator->assess($issue)['is_escalated']);
    }

    public function test_high_resolved_with_past_due_is_not_escalated(): void
    {
        $issue = $this->issue(
            priority: 'high',
            status: 'resolved',
            dueAt: Carbon::now()->subDay(),
        );

        $this->assertFalse($this->evaluator->assess($issue)['is_escalated']);
    }

    public function test_combines_multiple_reasons(): void
    {
        $issue = $this->issue(
            priority: 'urgent',
            status: 'open',
            dueAt: Carbon::now()->subHour(),
        );

        $reason = $this->evaluator->assess($issue)['escalation_reason'];

        $this->assertStringContainsStringIgnoringCase('urgent', (string) $reason);
        $this->assertStringContainsStringIgnoringCase('due', (string) $reason);
    }

    private function issue(
        string $priority = 'medium',
        string $status = 'open',
        $dueAt = null,
    ): Issue {
        return new Issue([
            'title' => 'T',
            'description' => str_repeat('x ', 10),
            'priority' => $priority,
            'category' => 'General',
            'status' => $status,
            'due_at' => $dueAt,
        ]);
    }
}
