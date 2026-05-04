<?php

namespace App\Services\IssueSummary\Contracts;

use App\Models\Issue;
use App\Services\IssueSummary\IssueSummaryResult;

interface IssueSummaryGenerator
{
    public function summarize(Issue $issue): IssueSummaryResult;
}
