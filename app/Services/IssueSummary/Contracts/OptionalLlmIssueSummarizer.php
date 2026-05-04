<?php

namespace App\Services\IssueSummary\Contracts;

use App\Models\Issue;
use App\Services\IssueSummary\IssueSummaryResult;

interface OptionalLlmIssueSummarizer
{
    public function trySummarize(Issue $issue): ?IssueSummaryResult;
}
