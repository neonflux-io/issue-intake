<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateIssueRequest;
use App\Http\Requests\UpdateIssueRequest;
use App\Models\Issue;
use App\Services\IssueSummaryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class IssueController extends Controller
{
    public function __construct(
        private readonly IssueSummaryService $issueSummaryService
    ) {}

    public function index(Request $request): View
    {
        $issues = Issue::query()
            ->filter(
                $request->query('status'),
                $request->query('category'),
                $request->query('priority'),
            )
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('issues.index', compact('issues'));
    }

    public function create(): View
    {
        return view('issues.create');
    }

    public function store(CreateIssueRequest $request): RedirectResponse
    {
        $issue = Issue::create($request->validated());
        $this->issueSummaryService->syncForIssue($issue);

        return redirect()
            ->route('issues.show', $issue)
            ->with('status', 'Issue created.');
    }

    public function show(Issue $issue): View
    {
        return view('issues.show', compact('issue'));
    }

    public function edit(Issue $issue): View
    {
        return view('issues.edit', compact('issue'));
    }

    public function update(UpdateIssueRequest $request, Issue $issue): RedirectResponse
    {
        $issue->update($request->validated());
        $issue->refresh();
        $this->issueSummaryService->syncForIssue($issue);

        return redirect()
            ->route('issues.show', $issue)
            ->with('status', 'Issue updated.');
    }
}
