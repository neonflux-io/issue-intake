<?php

namespace Tests\Feature;

use App\Models\Issue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IssueAutomationFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config([
            'services.ai.provider' => '',
            'services.openai.key' => null,
        ]);
    }

    public function test_api_create_populates_rules_based_next_action_for_billing_keywords(): void
    {
        $response = $this->postJson('/api/issues', [
            'title' => 'Invoice mismatch',
            'description' => 'The customer noticed duplicate billing lines on the invoice and wants a payment review before month end.',
            'priority' => 'medium',
            'category' => 'Billing',
            'status' => 'open',
        ]);

        $response->assertCreated();
        $issue = Issue::findOrFail($response->json('data.id'));

        $this->assertNotEmpty($issue->summary);
        $this->assertStringContainsStringIgnoringCase('finance', $issue->suggested_next_action);
    }

    public function test_api_create_populates_rules_based_next_action_for_server_error_keywords(): void
    {
        $response = $this->postJson('/api/issues', [
            'title' => 'API instability',
            'description' => 'The public API returns HTTP 500 during deploy windows; server logs show repeated errors from the worker pool.',
            'priority' => 'medium',
            'category' => 'Platform',
            'status' => 'in_progress',
        ]);

        $response->assertCreated();
        $issue = Issue::findOrFail($response->json('data.id'));

        $this->assertStringContainsStringIgnoringCase('technical', $issue->suggested_next_action);
    }

    public function test_api_create_escalates_when_priority_is_urgent(): void
    {
        $response = $this->postJson('/api/issues', [
            'title' => 'Production outage',
            'description' => 'Customer-facing checkout is failing across regions and requires urgent engineering response and communication.',
            'priority' => 'urgent',
            'category' => 'Production',
            'status' => 'open',
        ]);

        $response->assertCreated();
        $data = $response->json('data');

        $this->assertTrue($data['is_escalated']);
        $this->assertStringContainsStringIgnoringCase('urgent', strtolower((string) $data['escalation_reason']));
    }

    public function test_api_create_escalates_when_high_and_open(): void
    {
        $response = $this->postJson('/api/issues', [
            'title' => 'Security patch window',
            'description' => 'High priority change request to patch exposed dependencies before the weekend scanning window closes.',
            'priority' => 'high',
            'category' => 'Security',
            'status' => 'open',
            'due_at' => now()->addWeek()->toDateTimeString(),
        ]);

        $response->assertCreated();
        $data = $response->json('data');

        $this->assertTrue($data['is_escalated']);
        $this->assertStringContainsStringIgnoringCase('high', strtolower((string) $data['escalation_reason']));
    }

    public function test_api_create_escalates_when_open_and_past_due(): void
    {
        $response = $this->postJson('/api/issues', [
            'title' => 'Overdue attestation',
            'description' => 'Quarterly access attestation for vendor accounts was due last week and remains incomplete for two business units.',
            'priority' => 'medium',
            'category' => 'Compliance',
            'status' => 'open',
            'due_at' => now()->subDays(3)->format('Y-m-d H:i:s'),
        ]);

        $response->assertCreated();
        $data = $response->json('data');

        $this->assertTrue($data['is_escalated']);
        $this->assertStringContainsStringIgnoringCase('due', strtolower((string) $data['escalation_reason']));
    }

    public function test_api_create_does_not_escalate_low_open_with_future_due(): void
    {
        $response = $this->postJson('/api/issues', [
            'title' => 'Low noise question',
            'description' => 'Team lead asked for documentation on optional headset models for the softphone pilot; no production impact.',
            'priority' => 'low',
            'category' => 'General',
            'status' => 'open',
            'due_at' => now()->addMonth()->format('Y-m-d H:i:s'),
        ]);

        $response->assertCreated();
        $this->assertFalse($response->json('data.is_escalated'));
        $this->assertNull($response->json('data.escalation_reason'));
    }
}
