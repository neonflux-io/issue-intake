<?php

namespace Tests\Feature\Api;

use App\Models\Issue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class IssueApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_returns_envelope_and_orders_latest_first(): void
    {
        $older = Issue::create([
            'title' => 'Older',
            'description' => str_repeat('a ', 6),
            'priority' => 'low',
            'category' => 'Cat',
            'status' => 'open',
        ]);
        DB::table('issues')->where('id', $older->id)->update(['created_at' => now()->subDay()]);

        $newer = Issue::create([
            'title' => 'Newer',
            'description' => str_repeat('b ', 6),
            'priority' => 'high',
            'category' => 'Cat',
            'status' => 'open',
        ]);

        $response = $this->getJson('/api/issues');

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'Issues retrieved.')
            ->assertJsonStructure(['success', 'message', 'data']);

        $ids = collect($response->json('data'))->pluck('id')->all();
        $this->assertSame($newer->id, $ids[0]);
        $this->assertSame($older->id, $ids[1]);
    }

    public function test_index_filters_by_status(): void
    {
        Issue::create([
            'title' => 'Open ticket',
            'description' => str_repeat('x ', 6),
            'priority' => 'medium',
            'category' => 'General',
            'status' => 'open',
        ]);
        Issue::create([
            'title' => 'Closed ticket',
            'description' => str_repeat('y ', 6),
            'priority' => 'medium',
            'category' => 'General',
            'status' => 'closed',
        ]);

        $response = $this->getJson('/api/issues?status=closed');

        $response->assertOk()->assertJsonPath('success', true);
        $this->assertCount(1, $response->json('data'));
        $this->assertSame('Closed ticket', $response->json('data.0.title'));
    }

    public function test_store_validation_error_shape(): void
    {
        $response = $this->postJson('/api/issues', [
            'title' => 'T',
            'description' => 'short',
            'priority' => 'invalid',
            'category' => 'C',
        ]);

        $response->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Validation failed.')
            ->assertJsonStructure(['success', 'message', 'errors', 'data'])
            ->assertJsonPath('data', null);
    }

    public function test_store_created_201(): void
    {
        $response = $this->postJson('/api/issues', [
            'title' => 'API issue',
            'description' => str_repeat('Valid description. ', 2),
            'priority' => 'medium',
            'category' => 'Network',
            'status' => 'open',
        ]);

        $response->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'Issue created.')
            ->assertJsonPath('data.title', 'API issue');
    }

    public function test_show_404_envelope(): void
    {
        $response = $this->getJson('/api/issues/99999');

        $response->assertNotFound()
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Issue not found.')
            ->assertJsonPath('data', null);
    }

    public function test_show_returns_single_issue_envelope(): void
    {
        $issue = Issue::create([
            'title' => 'Single view',
            'description' => str_repeat('Enough text for validation rules. ', 2),
            'priority' => 'medium',
            'category' => 'General',
            'status' => 'open',
        ]);

        $response = $this->getJson("/api/issues/{$issue->id}");

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'Issue retrieved.')
            ->assertJsonPath('data.id', $issue->id)
            ->assertJsonPath('data.title', 'Single view');
    }

    public function test_patch_updates_issue(): void
    {
        $issue = Issue::create([
            'title' => 'Original',
            'description' => str_repeat('d ', 6),
            'priority' => 'low',
            'category' => 'General',
            'status' => 'open',
        ]);

        $response = $this->patchJson("/api/issues/{$issue->id}", [
            'title' => 'Updated title',
        ]);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'Issue updated.')
            ->assertJsonPath('data.title', 'Updated title');
    }
}
