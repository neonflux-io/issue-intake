<?php

namespace Tests\Unit;

use App\Models\Issue;
use App\Services\IssueSummary\RulesBasedIssueSummarizer;
use PHPUnit\Framework\TestCase;

class RulesBasedIssueSummarizerTest extends TestCase
{
    private RulesBasedIssueSummarizer $summarizer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->summarizer = new RulesBasedIssueSummarizer;
    }

    public function test_login_keyword_suggests_access_logs(): void
    {
        $issue = $this->makeIssue(description: 'User cannot login to the portal after reset.');

        $result = $this->summarizer->summarize($issue);

        $this->assertStringContainsStringIgnoringCase('access', $result->suggestedNextAction);
        $this->assertStringContainsStringIgnoringCase('log', $result->suggestedNextAction);
    }

    public function test_billing_keyword_suggests_finance_review(): void
    {
        $issue = $this->makeIssue(description: 'The invoice total does not match the payment we sent.');

        $result = $this->summarizer->summarize($issue);

        $this->assertStringContainsStringIgnoringCase('finance', $result->suggestedNextAction);
        $this->assertStringContainsStringIgnoringCase('payment', $result->suggestedNextAction);
    }

    public function test_error_keyword_suggests_technical_investigation(): void
    {
        $issue = $this->makeIssue(description: 'Application returns 500 on checkout submit.');

        $result = $this->summarizer->summarize($issue);

        $this->assertStringContainsStringIgnoringCase('technical', $result->suggestedNextAction);
        $this->assertStringContainsStringIgnoringCase('log', $result->suggestedNextAction);
    }

    public function test_urgent_priority_prefixes_action(): void
    {
        $issue = $this->makeIssue(
            description: 'Something vague that has no special keywords at all in the body text here.',
            priority: 'urgent',
        );

        $result = $this->summarizer->summarize($issue);

        $this->assertStringContainsStringIgnoringCase('urgent', $result->suggestedNextAction);
        $this->assertStringContainsString('SLA', $result->suggestedNextAction);
    }

    public function test_summary_is_bounded(): void
    {
        $long = str_repeat('word ', 80);
        $issue = $this->makeIssue(description: $long);

        $result = $this->summarizer->summarize($issue);

        $this->assertLessThanOrEqual(160, strlen($result->summary));
    }

    private function makeIssue(
        string $description,
        string $title = 'Ticket',
        string $priority = 'medium',
        string $status = 'open',
        string $category = 'General',
    ): Issue {
        return new Issue([
            'title' => $title,
            'description' => $description,
            'priority' => $priority,
            'category' => $category,
            'status' => $status,
        ]);
    }
}
