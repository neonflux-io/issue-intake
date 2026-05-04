<?php

namespace Tests\Feature\Web;

use App\Models\Issue;
use App\Services\IssueSummaryService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IssueWebTest extends TestCase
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

    public function test_guest_can_create_issue_and_rules_summary_is_persisted(): void
    {
        $payload = [
            'title' => 'Login failure spike',
            'description' => 'Multiple users cannot login to the portal after password reset; access to SSO fails with generic errors.',
            'priority' => 'medium',
            'category' => 'Access',
            'status' => 'open',
        ];

        $response = $this->post(route('issues.store'), $payload);

        $issue = Issue::query()->first();
        $this->assertNotNull($issue);
        $response->assertRedirect(route('issues.show', $issue));

        $issue->refresh();
        $this->assertNotEmpty($issue->summary);
        $this->assertStringContainsStringIgnoringCase('access', $issue->suggested_next_action);
        $this->assertFalse($issue->is_escalated);
    }

    public function test_create_issue_validation_failure_for_short_description(): void
    {
        $response = $this->from(route('issues.create'))->post(route('issues.store'), [
            'title' => 'Bad ticket',
            'description' => 'short',
            'priority' => 'medium',
            'category' => 'General',
            'status' => 'open',
        ]);

        $response->assertRedirect(route('issues.create'));
        $response->assertSessionHasErrors(['description']);
        $this->assertDatabaseCount('issues', 0);
    }

    public function test_index_filters_issues_by_priority(): void
    {
        $this->seedTwoIssuesForFilter();

        $response = $this->get(route('issues.index', ['priority' => 'high']));

        $response->assertOk();
        $response->assertSee('High priority ticket', false);
        $response->assertDontSee('Low priority ticket', false);
    }

    public function test_show_page_displays_issue_fields(): void
    {
        $issue = Issue::create([
            'title' => 'Visible ticket',
            'description' => str_repeat('Description body for the ticket. ', 2),
            'priority' => 'low',
            'category' => 'General',
            'status' => 'open',
        ]);
        app(IssueSummaryService::class)->syncForIssue($issue);

        $response = $this->get(route('issues.show', $issue));

        $response->assertOk();
        $response->assertSee('Visible ticket', false);
        $response->assertSee($issue->summary ?? '', false);
    }

    public function test_guest_can_update_issue_via_patch(): void
    {
        $issue = Issue::create([
            'title' => 'Original title',
            'description' => str_repeat('Stable description text here. ', 2),
            'priority' => 'low',
            'category' => 'General',
            'status' => 'open',
        ]);
        app(IssueSummaryService::class)->syncForIssue($issue);

        $response = $this->patch(route('issues.update', $issue), [
            'title' => 'Updated web title',
        ]);

        $response->assertRedirect(route('issues.show', $issue));
        $this->assertSame('Updated web title', $issue->fresh()->title);
    }

    private function seedTwoIssuesForFilter(): void
    {
        $high = Issue::create([
            'title' => 'High priority ticket',
            'description' => str_repeat('High priority work item description. ', 2),
            'priority' => 'high',
            'category' => 'Network',
            'status' => 'open',
        ]);
        app(IssueSummaryService::class)->syncForIssue($high);

        $low = Issue::create([
            'title' => 'Low priority ticket',
            'description' => str_repeat('Low priority work item description. ', 2),
            'priority' => 'low',
            'category' => 'Network',
            'status' => 'open',
        ]);
        app(IssueSummaryService::class)->syncForIssue($low);
    }
}
