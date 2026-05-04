<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateIssueRequest;
use App\Http\Requests\UpdateIssueRequest;
use App\Http\Responses\ApiJson;
use App\Models\Issue;
use App\Services\IssueSummaryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class IssueController extends Controller
{
    public function __construct(
        private readonly IssueSummaryService $issueSummaryService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $issues = Issue::query()
            ->filter(
                $request->query('status'),
                $request->query('category'),
                $request->query('priority'),
            )
            ->orderByDesc('created_at')
            ->get();

        return ApiJson::success($issues, 'Issues retrieved.');
    }

    public function store(CreateIssueRequest $request): JsonResponse
    {
        $issue = Issue::create($request->validated());
        $this->issueSummaryService->syncForIssue($issue);

        return ApiJson::created($issue->fresh());
    }

    public function show(Issue $issue): JsonResponse
    {
        return ApiJson::success($issue, 'Issue retrieved.');
    }

    public function update(UpdateIssueRequest $request, Issue $issue): JsonResponse
    {
        $issue->update($request->validated());
        $issue->refresh();
        $this->issueSummaryService->syncForIssue($issue);

        return ApiJson::success($issue->fresh(), 'Issue updated.');
    }
}
